# Changelog

All notable changes to this fork are documented in this file. Upstream's own changes are in
[catalyst/moodle-tool_objectfs](https://github.com/catalyst/moodle-tool_objectfs/commits/MOODLE_404_STABLE);
the fork patches and their upstream status are in `FORK.md`.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## Unreleased

### Audit of December 2026

- **Files cut short while they are copied back** from the store are no longer stored: the copy goes to a temporary
  name, its content hash is checked, and only then it gets its final name. Files the old code truncated are replaced
  by the external copy: the deleter does it for the files it handles, "Reconcile the filedir" for all others.
- **A deletion that is rolled back no longer loses the content.** Deleted local files go to core's trash, which core
  empties once a day, and every reader finds them there. With "Delete completely", the object of a file deleted inside
  a database transaction, or while the store does not answer, is deleted by a background task after the commit.
- **README:** the GDPR section says that Moodle gives up on a background deletion after 12 failed attempts, and that the
  orphan clean-up, off by default, is what deletes the objects left behind.
- **Orphan clean-up:** it checks each object again right before deleting it, keeps the metadata of an object the store
  did not delete and tries again, stops at the maximum task run time and goes on from there in the next run, and
  deletes nothing from the store while the background tasks are off. Content that comes back into use starts its
  minimum age anew.
- **An outage of an S3, Spaces or Cloud Storage store is no longer recorded as missing files,** neither by the tasks nor
  when a user opens a file. Only the store's own "not found" is.
- **A store that does not answer no longer blocks the site:** connections, stalled reads and questions about an object
  have time limits, and for 30 seconds after a failure files that are on disk are served from it at once.
- **TLS:** the requests for Cloud Storage tokens and signatures, and proxied range requests, verify the server's
  certificate.
- **Cloud CDN:** a file goes through the CDN only when it is stored under the type it is served with, and never as
  HTML, SVG, other XML or JavaScript; new objects of those types are stored as `application/octet-stream`.
- Cached Cloud Storage tokens and signed URLs expire from the cache.
- **Status report:** made once a day, and only while the background tasks are on. It reads the filedir only when the
  new setting "Compare the report with the filedir" is on (off by default); without it the "Filedir" and "Delta" rows
  are left out. The file type report counts files instead of distinct sizes.
- Range requests for the last bytes of a file (`bytes=-500`) get the last bytes when ranges are proxied.
- With tagging off, no store client is built for each object that changes location.
- **Tag sources:** the settings page says that the tagging environment is not set, where it printed an unfilled `{$a}`.

### Upstream 2026102101 (sync 2026-11-18)

- Merged upstream `MOODLE_404_STABLE` up to 66f7792 (release `2026102101`, `2026102101+uai.1`): phase 1 of the
  location-bits refactor (#771). `tool_objectfs_objects` gains `in_filedir`, `in_mdl_files` and `in_remote` with
  the index `ix_location_bits`; an adhoc task (`migrate_object_locations`) fills them in batches and the
  connection check reports its progress; candidate queries read the bits once it completes. The location report
  no longer joins `{files}` and the migration backfills missing file sizes (#505); a CLI resets the migration
  (`cli/objectfs_reset_location_bits.php`).
- Fork step `2026111800` adds the bit columns and starts the migration on sites upgraded from the fork's
  `2026111000`, which skipped upstream's `2026102100` step (`FORK.md` P25).
- Upstream sorted the `presignpublicurls*` strings itself; the fork's P8 is no longer a patch.

### Added

- Google Cloud Storage store (`\tool_objectfs\gcs_file_system`): the Cloud Storage XML API through core's AWS
  SDK, with path-style addressing, no canned ACL (works with uniform bucket-level access), no SDK flexible
  checksums, tagging reported unsupported, objects verified by the CRC32C/MD5 digests Cloud Storage reports
  before a local copy is deleted, and range requests read on the authenticated client instead of through a
  pre-signed URL. A bucket used through the S3 store can switch without moving objects. Design and later
  stages (keyless authentication, Cloud CDN, load-balancer check) in `docs/gcp/DESIGN.md`.
- Keyless authentication for the Cloud Storage store:
  - **Attached service account:** the service account of the VM, GKE workload or Cloud Run service, through the
    metadata server; no key is stored.
  - **Service-account key file:** read from disk.
  - In both modes the requests carry an OAuth bearer token, and signed URLs are V4 URLs signed by the service
    account: through IAM `signBlob`, cached, or locally with the key file.
  - Non-ASCII download names are sent in the RFC 6266 form.
  - A site that already has an HMAC key keeps using it until another mode is chosen.
- Cloud CDN for the Cloud Storage store:
  - **Signing method "Cloud CDN for media":** inline audio, image and video files (the list is configurable)
    redirect to Cloud CDN signed URLs (Expires, KeyName, HMAC-SHA1 Signature), one per object.
  - **Downloads stay on Cloud Storage URLs,** because a backend bucket leaves the download name out of its cache key.
  - **File names through the CDN** are signed into CDN URLs only when switched on.
  - **Cache-Control:** an optional value applied to every new object.
  - The signing-method select shows the store's own choices.
- Status checks for the Cloud Storage store, listed under Reports > System status when that store is selected:
  - **Bucket probe:** writes an object without an ACL and checks the digest Cloud Storage reports for it.
  - **Client address:** behind the load balancer, checks that Moodle records the address the load balancer saw:
    X-Forwarded-For read, Client-IP ignored, the load balancer in reverseproxyignore, and no client-supplied entry
    used.
  - **docs/gcp/infrastructure.md:** builds the bucket, the CDN and a dev stack, and lists the checks to run against
    them.

### Changed

- Moodle 5.3 only: `requires` 5.3 (`2026100500`), `supported = [503, 503]`, PHP 8.3+. The 5.1/5.2 line is
  frozen on `MOODLE_501_STABLE` (tag `archive/501-final`).
- Merged upstream `MOODLE_404_STABLE` up to e2ac620 (release `2026041012`): connection status check next to
  the store settings, SDK credential provider chain check, `preferexternal` moved to the general settings,
  presigning refused for long-lived public cache headers (#469), pre-signed URL normalisation in editor
  content (#368).
- Merged upstream `MOODLE_404_STABLE` up to 60d2e29 (release `2026041013`, `2026041013+uai.1`): upstream's
  composer publishing and `supported` up to 5.3 (#768, CI and version only, not taken over), and #774's Swift
  upload override, which the fork removes again (see Fixed).
- Release names follow `<upstream release>+uai.<N>`; `$plugin->version` follows upstream's date scheme.
- CI: one MAH job for `MOODLE_503_STABLE`.

### Fixed

- The deleter no longer unlinks the local copy unless the external object has the same size as the local file
  and the recorded size (a wrong object at the key could destroy the only good copy).
- The orphan grace period (`maxorphanedage`) counts from the moment of orphaning, not from the last
  duplication; the upgrade stamps existing orphaned rows with the upgrade time. The metadata-only removal no
  longer deletes a row whose content hash still has a `{files}` row.
- `reconcile_filedir` skips files of unknown age and never removes a file younger than one day.
- The failure message of the S3 range-request proxy no longer includes the signed query string.
- The tag-migration task status badge renders on Bootstrap 5.
- With external deletion set to full, orphans past the grace period also lose their remote object (upstream
  #693, ported ahead of its merge).
- `mutations/gates.conf`: mutation spec holding each fork guard to the test written for it.
- Cron tasks no longer die on classes filelib declares: the Cloud Storage token providers and IAM signer load
  it before building a `\curl`, and a failed local directory creation in the puller throws `file_exception`
  instead of "Class not found". The Swift stream wrapper's write-guard warning calls `trigger_error` (it called
  an undefined `tigger_error`).
- Swift: pushes no longer go through upstream #774's override, which uploaded each object under its local
  path instead of its `ab/cd/<hash>` key and never reported success, so the object stayed local and was
  uploaded again on every pusher run. Objects above 5 GiB still go up as large objects through the stream
  wrapper.
- Redirects to pre-signed and Cloud CDN URLs no longer go through core `redirect()`, which wrote a new
  `core/htmlpurifier` cache entry, never read again, on every file request (upstream #776, ported ahead of
  its merge).
- The mime type report counts images, videos and H5P packages under categories of their own; on MariaDB images
  and videos had an empty category (upstream #479, ported ahead of its merge).
- The DigitalOcean Spaces client takes the upload limit and the pre-signed URL settings from the configuration.
  Without the limit the pusher selected no file at all, and pre-signed URLs expired after two minutes whatever
  the setting (upstream #413, ported ahead of its merge).

### Added

- `FORK.md` (branch model, sync procedure, patch ledger), `CLAUDE.md`, `COPYING.txt`, `phpcs.xml`.

## 2026081202 (MOODLE_501_STABLE, before this changelog)

- Moodle 5.1/5.2 AWS SDK fixes (#740, #685), keyset pagination for the checker and orphaner candidate
  scans, composite index on `tool_objectfs_objects`, status check registration fix, upstream merges up to
  #762.
