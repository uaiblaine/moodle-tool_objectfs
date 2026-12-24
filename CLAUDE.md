# Claude instructions for `tool_objectfs`

This file is auto-loaded as context whenever Claude works in this plugin's directory tree.
**Fleet-wide standards live in `~/dev/CLAUDE.md`** — not repeated here. This file keeps what is
true for this plugin, as rules with a one-line reason each; keep it under ~250 lines.

Plugin context: an admin **tool** plugin ("Object storage file system") and a **fork** of
`catalyst/moodle-tool_objectfs`. It replaces Moodle's file system (`$CFG->alternative_file_system_class`)
with one that pushes file content to an object store (S3 and S3-compatible stores such as Google Cloud
Storage through its XML API, Azure Blob, DigitalOcean Spaces, OpenStack Swift) and can redirect
downloads to pre-signed URLs (S3 or CloudFront). It owns `tool_objectfs_objects` (one row per content
hash and its location), `tool_objectfs_reports`, `tool_objectfs_report_data`, and the tagging tables.
Supports Moodle **5.3 only** (`$plugin->requires = 2026100500`, `$plugin->supported = [503, 503]`),
hence PHP 8.3+. CI is the moodle-an-hochschulen reusable workflow, one job per supported branch in
`.github/workflows/ci.yml` — **update those jobs when `supported` changes**.

**Read `FORK.md` before touching any file upstream also owns**: branch roles, the sync procedure and
the patch ledger live there, and a change to an upstream file without a ledger row is lost at the
next sync.

## Agent orchestration budget (fleet rule, repeated here on purpose)

Section 6 of `~/dev/CLAUDE.md` (`moodle-dev/CLAUDE.fleet.md`) is the authority and says why.
This short copy reaches sessions that do not load that file: cloud sessions and checkouts
outside `~/dev`. Every subagent gets the model and effort of its role from its agent
definition, and none runs on the session model.

| Role | model | effort | agent |
|---|---|---|---|
| Mechanical sweeps, greps, renames, counts, log reading | `haiku` | `medium` | `fleet-sweeper` |
| Checklists against evidence (handoff counts, spec lines against a sweep log, lang lockstep) | `haiku` | `high` | `fleet-checker` |
| Readers, measurers, graders | `sonnet` | `medium` | `fleet-reader` |
| Refuters and verifiers of a blocking finding | `sonnet` | `high` | `fleet-verifier` |
| Well-scoped implementation (established cause, settled design, written recipe) | `sonnet` | `medium` | `fleet-fixer` |
| Non-trivial implementation (open design, several files, long tasks) | `opus` | `medium`, `high` for tier 3 | `fleet-implementer` |
| Consolidators, critics, estimators, ADR and documentation drafters | `opus` | `medium` | `fleet-synthesist` |

- Launch the `Agent` tool with `subagent_type: "fleet-*"`; the definition carries the role's
  model and effort (`mdl claude-setup` installs them). Where they are not installed, pass
  `model` and `effort`. Aliases only; never `fable`; raise an implementer to `high` for a tier-3
  change (SQL, upgrade steps, privacy, web services, authentication, capabilities, file serving),
  to `xhigh` only for a long-horizon task whose prompt says why; never `xhigh`/`max` on Sonnet or
  Haiku.
- No long command inside a subagent: `mdl ci --matrix`, `mdl mutate` and Behat run from the
  main session in a background Bash command; a subagent runs the fast gate its prompt names and
  reports the command with its counts.
- Workflows only on the user's opt-in, every `agent()` with `agentType: 'fleet-*'`, under 10
  agents. Advisor off by default.
- Check once, in proportion: the tests of what you changed once, the tier's gate once on the
  final head, no benchmark or re-run of a passing test unless asked. Checks a rule requires
  (refusal tests, mutation sweep) stay, and a tier-3 change or a bug that is hard to reproduce
  gets as much checking as it needs.
- Do what was asked; list other work worth doing at the end and leave it alone. The same defect
  at a sibling is part of the fix.
- Think independently: another agent's finding or objection is a claim to check against the
  source, not an order, and only the owner authorises a commit, a push or a merge.

## Commands

```sh
mdl ci moodle-tool_objectfs-503 --matrix          # tier-3 gate (repo dir name, not a path); at home one leg per host
mdl ci moodle-tool_objectfs-503 --only phpunit     # one leg, fast iteration
mdl phpunit m503 tool_objectfs                     # the checkout is mounted on m503 and m503b
```

The 5.3 checkout is `~/dev/moodle-tool_objectfs-503` (a worktree of `~/dev/moodle-tool_objectfs`,
branch `main`), mounted on m503, m503b and the mini cluster (`plugins.conf`, `auto` from
`$plugin->supported`). The plugin is installed there but no stack sets `alternative_file_system_class`,
so the file system in use stays core's until a task configures it. The frozen `MOODLE_501_STABLE`
checkout (`~/dev/moodle-tool_objectfs`) is mounted nowhere.

## Code layout

```
classes/local/manager.php                 config, client factory, location lookups
classes/local/store/object_file_system.php  the \file_system subclass core calls; local vs external reads
classes/local/store/<store>/client.php    one client per store; define_client_section() adds its settings
classes/local/store/signed_url.php        pre-signed URL value object; CloudFront lives in the S3 client
classes/local/object_manipulator/         pusher/puller/deleter/checker/orphaner/recoverer + candidates
classes/local/tag/                        object tagging sources and sync
classes/task/                             scheduled and adhoc tasks driving the manipulators
classes/check/                            \core\check checks (connection, credentials, tagging, proxy range)
FORK.md                                   branch model, sync procedure, patch ledger
```

## Architecture gotchas

- **`tool_objectfs_objects` carries both `location` and upstream's three bit columns** (`in_filedir`,
  `in_mdl_files`, `in_remote`) since phase 1 of upstream's refactor (step `2026102100`, merged 2026-11-18).
  `manager::upsert_object()` writes both; `location_query` decides which one a query reads (`location`
  until the adhoc `migrate_object_locations` task reports complete, the bits after). Write locations only
  through `upsert_object()` or `update_object_by_hash()`, never `set_field('location')` in production
  code, and build new location predicates with `location_query`: phase 2 drops `location`.
- **Never install `sync/bits-preview` on a site that has data you keep** — see `FORK.md`.
- The `\core_files\hook\before_editor_content_saved` callback in `db/hooks.php` (upstream #368) targets a
  hook class core 5.3 does not have; it is dormant until core ships it, so the pre-signed URL
  normalisation in editor content does not run.
- The AWS SDK is core's (`public/lib/aws-sdk`); `local_aws` must not be installed beside it (a second
  SDK shadows core's). `ensure_sdk_loaded()` in the S3 client exists because `Aws\manifest()` is a
  namespaced function PHP cannot autoload.
- Version numbers follow upstream's date scheme, not the fleet's `20261005XX` namespace: `FORK.md`,
  "Sync procedure", says why.
  An incoming upstream savepoint below the fork's version is skipped on fork sites: add a catch-up step
  (`FORK.md` P25).
- **Ask the client, not the stream wrapper, whether an object exists.** `is_readable('s3://...')` is a silent false
  for any failure. `object_client::object_exists()` answers false only for the store's own "not found";
  `is_file_readable_externally_by_hash()` throws `storage_exception` for the rest, and every caller says what an
  outage means for it (`FORK.md` P31). A reader that failed calls `check_object_after_failed_read()`; it never writes
  `OBJECT_LOCATION_ERROR` itself.
- **A file gets its final filedir name only once its SHA-1 is checked** (PHP's `copy()` returns true for a source that
  ends early), and leaves the filedir through `delete_local_file_from_hash()`, never `unlink()`: the deletion may be
  rolled back (`FORK.md` P27, P29). The deleter's own `unlink()` is the exception, after its check of the external copy.
- A `\curl` of the plugin comes from `verified_curl::create()`; core's default does not verify the certificate.
- Never put a total `timeout` on a store client: it also moves files of any size.

## Testing notes

- Store clients are exercised against the `test_file_system` / `unavailable_test_file_system` doubles
  in `classes/tests/`; `controllable_test_file_system` can fail, refuse deletions and count its calls. Real-store integration tests need credentials in `config.php`
  (`$CFG->phpunit_objectfs_*`, see `TESTING.md`) and are skipped without them.

## When in doubt

Follow the patterns in existing files, and the upstream's patterns in upstream files.
