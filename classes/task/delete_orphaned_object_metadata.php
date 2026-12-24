<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Task that checks for old orphaned objects
 *
 * And removes their metadata (record)
 * and external file (if delete external enabled) as it is no longer useful/relevant.
 *
 * @package   tool_objectfs
 * @author    Kevin Pham <kevinpham@catalyst-au.net>
 * @copyright Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_objectfs\task;

use tool_objectfs\local\object_manipulator\candidates\candidates_cursor;
use tool_objectfs\local\store\object_file_system;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../lib.php');

/**
 * [Description delete_orphaned_object_metadata]
 */
class delete_orphaned_object_metadata extends task {
    /** @var string $stringname */
    protected $stringname = 'delete_orphaned_object_metadata_task';

    /** @var int Deletions the store may refuse in a row before the run gives up. */
    const MAX_CONSECUTIVE_FAILURES = 10;

    /**
     * Execute task
     */
    public function execute() {
        global $DB;

        $ageforremoval = $this->config->maxorphanedage ?? null;
        if (empty($ageforremoval)) {
            mtrace('Skipping deletion of orphaned object metadata as maxorphanedage is set to an empty value.');
            return;
        }

        $params = [
            'location' => OBJECT_LOCATION_ORPHANED,
            'ageforremoval' => time() - $ageforremoval,
        ];

        if (
            !empty($this->config->deleteexternal) &&
            in_array($this->config->deleteexternal, [TOOL_OBJECTFS_DELETE_EXTERNAL_TRASH, TOOL_OBJECTFS_DELETE_EXTERNAL_FULL])
        ) {
            // The same switch as for the tasks that move objects: a copy of a site that has them off must not delete
            // from a store the original still uses. The metadata stays with the object.
            if (!$this->enabled_tasks()) {
                return;
            }

            // We need to delete the external files as well as the orphaned data.
            $filesystem = new $this->config->filesystem();

            // A run stops at its time limit or when the store refuses; the next one goes on after the last object
            // reached, so the same failing objects do not hold back the others.
            $cursor = new candidates_cursor('orphancleanup_lastid', 0);
            $lastid = (int)$cursor->get();
            $finishtime = time() + (int)$this->config->maxtaskruntime;

            // Join with files table to make extra sure we aren't deleting something that already exists.
            $sql = 'SELECT o.*
                      FROM {tool_objectfs_objects} o
                 LEFT JOIN {files} f ON o.contenthash = f.contenthash
                     WHERE f.id is null AND o.location = :location AND timeduplicated < :ageforremoval AND o.id > :lastid
                  ORDER BY o.id';

            $objects = $DB->get_recordset_sql($sql, $params + ['lastid' => $lastid]);
            $count = 0;
            $failed = 0;
            $failedinarow = 0;
            $finished = true;
            foreach ($objects as $object) {
                if (time() >= $finishtime || $failedinarow >= self::MAX_CONSECUTIVE_FAILURES) {
                    $finished = false;
                    break;
                }
                $lastid = $object->id;
                $deleted = $this->delete_orphan($filesystem, $object, $params);
                if ($deleted === null) {
                    continue;
                }
                $count += $deleted ? 1 : 0;
                $failed += $deleted ? 0 : 1;
                $failedinarow = $deleted ? 0 : $failedinarow + 1;
            }
            $objects->close();
            if ($finished) {
                $cursor->reset();
            } else {
                $cursor->set($lastid);
            }
            mtrace("Deleted $count orphaned files and their metadata (orphaned tool_objectfs_objects)");
            if ($failed) {
                mtrace("The external storage did not delete $failed orphaned files: their metadata is kept to try again.");
            }
        } else {
            // Delete external files is turned off, we only delete the metadata.
            // A file recreated with the same content hash must keep its row, as in the branch above.
            $wheresql = 'location = :location AND timeduplicated < :ageforremoval
                     AND NOT EXISTS (SELECT 1 FROM {files} f WHERE f.contenthash = {tool_objectfs_objects}.contenthash)';
            $count = $DB->count_records_select('tool_objectfs_objects', $wheresql, $params);
            if (!empty($count)) {
                mtrace("Deleting $count records with orphaned metadata (orphaned tool_objectfs_objects)");
                $DB->delete_records_select('tool_objectfs_objects', $wheresql, $params);
            }
        }
    }

    /**
     * Deletes one orphaned object from the store, and then its row.
     *
     * The list was read when the run started, which may be long ago: under the object lock, the row and {files} are
     * asked again.
     *
     * @param object_file_system $filesystem
     * @param \stdClass $object Row of tool_objectfs_objects.
     * @param array $params The location and ageforremoval of an expired orphan.
     * @return bool|null Whether the object was deleted; null when it is not an expired orphan now, or is locked.
     */
    private function delete_orphan(object_file_system $filesystem, \stdClass $object, array $params): ?bool {
        global $DB;

        $lock = $filesystem->acquire_object_lock($object->contenthash);
        if (!$lock) {
            return null;
        }
        try {
            $wheresql = 'id = :id AND location = :location AND timeduplicated < :ageforremoval';
            $params['id'] = $object->id;
            if (
                !$DB->record_exists_select('tool_objectfs_objects', $wheresql, $params) ||
                $DB->record_exists('files', ['contenthash' => $object->contenthash])
            ) {
                return null;
            }
            if (!$filesystem->delete_external_file_from_hash($object->contenthash, true)) {
                return false;
            }
            // The same condition again: an upload of the content meanwhile owns the row now.
            $DB->delete_records_select('tool_objectfs_objects', $wheresql, $params);
            return true;
        } finally {
            $lock->release();
        }
    }
}
