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

namespace tool_objectfs\task;

use tool_objectfs\local\manager;
use tool_objectfs\tests\controllable_test_client;
use tool_objectfs\tests\controllable_test_file_system;
use tool_objectfs\tests\testcase;

/**
 * Tests for the external branch of the orphan removal: which deleteexternal modes remove the remote object.
 *
 * @covers \tool_objectfs\task\delete_orphaned_object_metadata
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class delete_orphaned_object_metadata_external_test extends testcase {
    /**
     * Create a remote object, drop its files rows and mark it orphaned at the given time.
     *
     * @param string $content File content.
     * @param int $orphanedat Value of timeduplicated, the orphaning time.
     * @return string Content hash.
     */
    private function create_orphaned_remote_object(string $content, int $orphanedat): string {
        global $DB;
        $object = $this->create_remote_object($content);
        $DB->delete_records('files', ['contenthash' => $object->contenthash]);
        $DB->set_field('tool_objectfs_objects', 'location', OBJECT_LOCATION_ORPHANED, ['id' => $object->id]);
        $DB->set_field('tool_objectfs_objects', 'timeduplicated', $orphanedat, ['id' => $object->id]);
        return $object->contenthash;
    }

    /**
     * Run the task with a 30 day grace period and the given deleteexternal mode.
     *
     * @param int $mode One of the TOOL_OBJECTFS_DELETE_EXTERNAL_* constants.
     * @param int $enabletasks Whether the background tasks are on.
     * @return string What the task printed.
     */
    private function run_task(int $mode, int $enabletasks = 1): string {
        global $CFG;
        set_config('enabletasks', $enabletasks, 'tool_objectfs');
        // The base class forces deleteexternal off, and a forced setting wins over set_config().
        $CFG->forced_plugin_settings['tool_objectfs']['deleteexternal'] = $mode;
        set_config('maxorphanedage', 30 * DAYSECS, 'tool_objectfs');
        set_config('filesystem', '\\tool_objectfs\\tests\\controllable_test_file_system', 'tool_objectfs');
        ob_start();
        (new delete_orphaned_object_metadata())->execute();
        return ob_get_clean();
    }

    /**
     * A store that works.
     */
    protected function setUp(): void {
        parent::setUp();
        controllable_test_client::reset();
    }

    /**
     * In full deletion mode an orphan past the grace period loses its remote object too (upstream #693);
     * an orphan inside the grace period keeps both (control).
     */
    public function test_full_mode_removes_the_remote_object_of_an_expired_orphan(): void {
        global $DB;
        $expired = $this->create_orphaned_remote_object('expired orphan', time() - (31 * DAYSECS));
        $recent = $this->create_orphaned_remote_object('recent orphan', time() - DAYSECS);
        $this->assertTrue($this->is_externally_readable_by_hash($expired));

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);

        $this->assertFalse($this->is_externally_readable_by_hash($expired));
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $expired]));
        $this->assertTrue($this->is_externally_readable_by_hash($recent));
        $this->assertTrue($DB->record_exists('tool_objectfs_objects', ['contenthash' => $recent]));
    }

    /**
     * With external deletion off the remote object stays, only the metadata goes.
     */
    public function test_no_external_deletion_keeps_the_remote_object(): void {
        global $DB;
        $expired = $this->create_orphaned_remote_object('expired orphan kept remotely', time() - (31 * DAYSECS));

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_NO);

        $this->assertTrue($this->is_externally_readable_by_hash($expired));
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $expired]));
    }

    /**
     * The row of an object the store did not delete stays, so that a later run deletes it; one deleted (control) goes.
     */
    public function test_failed_deletion_keeps_the_row(): void {
        global $DB;
        $refused = $this->create_orphaned_remote_object('refused', time() - (31 * DAYSECS));
        $deleted = $this->create_orphaned_remote_object('deleted', time() - (31 * DAYSECS));
        controllable_test_client::$undeletable = [$refused];

        $output = $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_TRASH);

        $this->assertTrue($DB->record_exists('tool_objectfs_objects', ['contenthash' => $refused]));
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $deleted]));
        $this->assertStringContainsString('Deleted 1 orphaned files', $output);
        $this->assertStringContainsString('did not delete 1 orphaned files', $output);

        controllable_test_client::reset();
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_TRASH);
        $this->assertFalse($this->is_externally_readable_by_hash($refused));
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $refused]));
    }

    /**
     * An object that is already gone from the store loses its row, though its deletion is answered with an error; while
     * the store does not answer (control) the row stays.
     */
    public function test_absent_object_loses_its_row(): void {
        global $DB;
        $gone = $this->create_orphaned_remote_object('gone already', time() - (31 * DAYSECS));
        unlink($this->get_external_path_from_hash($gone));
        controllable_test_client::$failure = new \Exception('HTTP 503');

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertTrue($DB->record_exists('tool_objectfs_objects', ['contenthash' => $gone]));

        controllable_test_client::reset();
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $gone]));
    }

    /**
     * A store that refuses everything ends the run, and the next run starts after the objects already tried.
     */
    public function test_run_gives_up_and_the_next_one_goes_on(): void {
        global $DB;
        $hashes = [];
        for ($i = 0; $i < 12; $i++) {
            $hashes[] = $this->create_orphaned_remote_object("orphan $i", time() - (31 * DAYSECS));
        }
        controllable_test_client::$undeletable = ['*'];
        $output = $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertStringContainsString('did not delete 10 orphaned files', $output);

        // The first ten still fail; the last two are reached all the same.
        controllable_test_client::$undeletable = array_slice($hashes, 0, 10);
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $kept = array_filter($hashes, fn($hash) => $DB->record_exists('tool_objectfs_objects', ['contenthash' => $hash]));
        $this->assertSame(array_slice($hashes, 0, 10), array_values($kept));

        // The pass is complete, so the next run starts over.
        controllable_test_client::reset();
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertSame(0, $DB->count_records('tool_objectfs_objects', ['location' => OBJECT_LOCATION_ORPHANED]));
    }

    /**
     * Content that comes back into use while the run goes through its list keeps its object and its row.
     */
    public function test_object_in_use_again_is_spared(): void {
        global $DB;
        $first = $this->create_orphaned_remote_object('deleted first', time() - (31 * DAYSECS));
        $moved = $this->create_orphaned_remote_object('its row left the orphans', time() - (31 * DAYSECS));
        $used = $this->create_orphaned_remote_object('it has a file again', time() - (31 * DAYSECS));
        $late = $this->create_orphaned_remote_object('uploaded during its own deletion', time() - (31 * DAYSECS));
        controllable_test_client::$afterdelete = function (string $path) use ($first, $moved, $used, $late): void {
            global $DB;
            if (basename($path) === $first) {
                manager::update_object_by_hash($moved, OBJECT_LOCATION_EXTERNAL);
                $row = $DB->get_record('files', [], '*', IGNORE_MULTIPLE);
                unset($row->id);
                $row->contenthash = $used;
                $row->pathnamehash = sha1('restored');
                $DB->insert_record('files', $row);
            } else if (basename($path) === $late) {
                manager::update_object_by_hash($late, OBJECT_LOCATION_LOCAL);
            }
        };

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);

        $this->assertFalse($this->is_externally_readable_by_hash($first));
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $first]));
        foreach ([$moved, $used] as $hash) {
            $this->assertTrue($this->is_externally_readable_by_hash($hash));
            $this->assertTrue($DB->record_exists('tool_objectfs_objects', ['contenthash' => $hash]));
        }
        $conditions = ['contenthash' => $late, 'location' => OBJECT_LOCATION_LOCAL];
        $this->assertTrue($DB->record_exists('tool_objectfs_objects', $conditions));
    }

    /**
     * An object another process holds is left for a later run.
     */
    public function test_locked_object_is_left_alone(): void {
        global $DB;
        $locked = $this->create_orphaned_remote_object('being moved', time() - (31 * DAYSECS));
        controllable_test_file_system::$locked = [$locked];

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertTrue($this->is_externally_readable_by_hash($locked));
        $this->assertTrue($DB->record_exists('tool_objectfs_objects', ['contenthash' => $locked]));

        controllable_test_client::reset();
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertFalse($this->is_externally_readable_by_hash($locked));
    }

    /**
     * With the background tasks off nothing is deleted from the store, nor the rows that know about it.
     */
    public function test_tasks_switched_off_delete_nothing_from_the_store(): void {
        global $DB;
        $expired = $this->create_orphaned_remote_object('the original site uses this', time() - (31 * DAYSECS));

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL, 0);
        $this->assertTrue($this->is_externally_readable_by_hash($expired));
        $this->assertTrue($DB->record_exists('tool_objectfs_objects', ['contenthash' => $expired]));

        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL, 1);
        $this->assertFalse($this->is_externally_readable_by_hash($expired));
        $this->assertFalse($DB->record_exists('tool_objectfs_objects', ['contenthash' => $expired]));
    }

    /**
     * A run that has no time left stops, and says so to the next one by its cursor.
     */
    public function test_run_stops_at_the_time_limit(): void {
        $expired = $this->create_orphaned_remote_object('not reached', time() - (31 * DAYSECS));
        set_config('maxtaskruntime', 0, 'tool_objectfs');
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertTrue($this->is_externally_readable_by_hash($expired));

        set_config('maxtaskruntime', MINSECS, 'tool_objectfs');
        $this->run_task(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $this->assertFalse($this->is_externally_readable_by_hash($expired));
    }
}
