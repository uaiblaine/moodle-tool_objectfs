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
 * Deletes one object from the store after the deletion of its file is committed.
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_objectfs\task;

use tool_objectfs\local\store\object_file_system;

/**
 * Deletes one object from the store, for a file deleted while that could not be done at once.
 *
 * With "Delete completely" the request that deletes a file deletes its object too. Inside a database transaction that
 * would lose the content if the transaction is rolled back, so this task is queued instead: its row is part of the
 * transaction and disappears with it. The same task retries a deletion the store did not carry out.
 */
class delete_external_object extends \core\task\adhoc_task {
    /** @var int Seconds to wait for the object lock before leaving the object to a later run. */
    const LOCK_TIMEOUT = 30;

    /**
     * Queues the deletion of an object, once per object.
     *
     * @param string $contenthash File content hash.
     * @return void
     */
    public static function queue(string $contenthash): void {
        $task = new self();
        $task->set_component('tool_objectfs');
        $task->set_custom_data(['contenthash' => $contenthash]);
        \core\task\manager::queue_adhoc_task($task, true);
    }

    /**
     * Task name.
     *
     * @return string
     */
    public function get_name() {
        return get_string('delete_external_object_task', 'tool_objectfs');
    }

    /**
     * Deletes the object unless its content is in use again.
     *
     * @return void
     * @throws \moodle_exception When the store did not delete the object; core runs the task again later.
     */
    public function execute() {
        global $DB;

        $contenthash = $this->get_custom_data()->contenthash;
        $filesystem = get_file_storage()->get_file_system();
        if (!$filesystem instanceof object_file_system || !$filesystem->deletes_external_files()) {
            mtrace("ObjectFS: external deletion is off, $contenthash stays in the store.");
            return;
        }

        $lock = $filesystem->acquire_object_lock($contenthash, self::LOCK_TIMEOUT);
        if (!$lock) {
            throw new \moodle_exception('locktimeout');
        }
        try {
            if ($DB->record_exists('files', ['contenthash' => $contenthash])) {
                mtrace("ObjectFS: $contenthash is in use again and stays in the store.");
                return;
            }
            if (!$filesystem->delete_external_file_from_hash($contenthash)) {
                throw new \moodle_exception('externaldeletefailed', 'tool_objectfs', '', $contenthash);
            }
        } finally {
            $lock->release();
        }
    }
}
