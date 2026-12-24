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
use tool_objectfs\task\reconcile_filedir;

/**
 * Test the reconcile_filedir scheduled task.
 *
 * @covers \tool_objectfs\task\reconcile_filedir
 * @package   tool_objectfs
 * @author    Alex Damsted <alexdamsted@catalyst-au.net>
 * @copyright Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class task_reconcile_filedir_test extends testcase {
    public function test_reconcile_filedir_behaviours(): void {
        global $DB, $CFG;

        $this->resetAfterTest(true);

        // Enable ObjectFS test filesystem.
        $this->enable_filesystem_and_set_tagging(false);

        // Ensure deletions work immediately for tests.
        set_config('deletelocal', 1, 'tool_objectfs');
        // Minorphanage needs to be young enough to find deletions.
        set_config('minorphanedage', 0, 'tool_objectfs');
        // Set an empty last hash.
        set_config('reconcile_file_lasthash', '', 'tool_objectfs');

        // 1. Orphan file (exists on disk, not in mdl_files).
        $orphanfile = $this->create_local_file('orphan content');
        // The task never removes a file younger than a day, whatever minorphanedage says.
        touch($this->get_local_path_from_storedfile($orphanfile), time() - (2 * DAYSECS));
        $this->delete_draft_files($orphanfile->get_contenthash());

        // 2. File exists in mdl_files but not in ObjectFS, should insert.
        $insertfile = $this->create_local_file('insert content');
        $DB->delete_records('tool_objectfs_objects', ['contenthash' => $insertfile->get_contenthash()]);

        // 3. File already duplicated in ObjectFS, should remain unchanged.
        $existingfile = $this->create_duplicated_file('existing content');

        // 4. File marked EXTERNAL but exists locally, should update to DUPLICATED.
        $remotefile = $this->create_local_file('remote content');
        $DB->set_field(
            'tool_objectfs_objects',
            'location',
            OBJECT_LOCATION_EXTERNAL,
            ['contenthash' => $remotefile->get_contenthash()]
        );

        // Execute scheduled task.
        ob_start();
        $task = new reconcile_filedir();
        $task->execute();
        ob_end_clean();

        // Assertions.

        // 1. Orphan file should be deleted from disk.
        $this->assertFalse(
            $this->is_locally_readable_by_hash($orphanfile->get_contenthash()),
            'Orphan file should have been deleted.'
        );

        // 2. Inserted file should now exist in ObjectFS.
        $this->assertTrue(
            $DB->record_exists('tool_objectfs_objects', ['contenthash' => $insertfile->get_contenthash()]),
            'Inserted file should exist in ObjectFS.'
        );
        $this->assertTrue(
            $this->is_locally_readable_by_hash($insertfile->get_contenthash()),
            'Inserted file should still be locally readable.'
        );

        // 3. Existing duplicated file should still exist.
        $this->assertTrue(
            $DB->record_exists('tool_objectfs_objects', ['contenthash' => $existingfile->get_contenthash()]),
            'Existing duplicated file should still exist in ObjectFS.'
        );
        $this->assertTrue(
            $this->is_locally_readable_by_hash($existingfile->get_contenthash()),
            'Existing duplicated file should still be locally readable.'
        );

        // 4. External file should now be marked as DUPLICATED.
        $updatedobject = $DB->get_record(
            'tool_objectfs_objects',
            ['contenthash' => $remotefile->get_contenthash()],
            '*',
            MUST_EXIST
        );
        $this->assertEquals(
            OBJECT_LOCATION_DUPLICATED,
            $updatedobject->location,
            'External file should now be marked as DUPLICATED.'
        );

        // 5. Resume hash should be cleared after full run.
        $this->assertSame(
            '',
            get_config('tool_objectfs', 'reconcile_file_lasthash'),
            'Last hash should be cleared after full reconciliation.'
        );
    }

    /**
     * A fresh unreferenced file survives even with minorphanedage = 0; an old one (control) is removed.
     */
    public function test_reconcile_filedir_keeps_fresh_file_when_minorphanedage_is_zero(): void {
        $this->resetAfterTest(true);
        $this->enable_filesystem_and_set_tagging(false);
        set_config('deletelocal', 1, 'tool_objectfs');
        set_config('minorphanedage', 0, 'tool_objectfs');
        set_config('reconcile_file_lasthash', '', 'tool_objectfs');

        $fresh = $this->create_local_file('fresh unreferenced content');
        $freshpath = $this->get_local_path_from_storedfile($fresh);
        $this->delete_draft_files($fresh->get_contenthash());

        $old = $this->create_local_file('old unreferenced content');
        touch($this->get_local_path_from_storedfile($old), time() - (2 * DAYSECS));
        $this->delete_draft_files($old->get_contenthash());

        ob_start();
        (new reconcile_filedir())->execute();
        ob_end_clean();

        $this->assertTrue(is_readable($freshpath), 'A file younger than a day must be kept.');
        $this->assertFalse($this->is_locally_readable_by_hash($old->get_contenthash()), 'Control: an old orphan is removed.');
    }

    /**
     * Run the task from the start on the controllable store.
     *
     * @return string What the task printed.
     */
    private function reconcile(): string {
        $this->enable_filesystem_and_set_tagging(false);
        set_config('filesystem', '\\' . controllable_test_file_system::class, 'tool_objectfs');
        set_config('deletelocal', 1, 'tool_objectfs');
        set_config('minorphanedage', 0, 'tool_objectfs');
        set_config('reconcile_file_lasthash', '', 'tool_objectfs');
        ob_start();
        (new reconcile_filedir())->execute();
        return ob_get_clean();
    }

    /**
     * A truncated file is replaced by the external copy, whatever its recorded location; with no good external copy it
     * is kept, and its object is not recorded as duplicated.
     */
    public function test_reconcile_filedir_repairs_truncated_files(): void {
        global $DB;
        controllable_test_client::reset();
        $files = [];
        foreach (['external', 'duplicated', 'no row', 'no good copy'] as $case) {
            $content = str_repeat("$case ", 40);
            $file = $this->create_duplicated_file($content);
            $hash = $file->get_contenthash();
            file_put_contents($this->get_local_path_from_hash($hash), substr($content, 0, 20));
            if ($case === 'no row') {
                $DB->delete_records('tool_objectfs_objects', ['contenthash' => $hash]);
            } else if ($case !== 'duplicated') {
                manager::update_object_by_hash($hash, OBJECT_LOCATION_EXTERNAL);
            }
            if ($case === 'no good copy') {
                file_put_contents($this->get_external_path_from_hash($hash), 'something else');
            }
            $files[$case] = [$file, $content];
        }

        $this->reconcile();

        foreach ($files as $case => [$file, $content]) {
            $stored = file_get_contents($this->get_local_path_from_storedfile($file));
            $object = $DB->get_record('tool_objectfs_objects', ['contenthash' => $file->get_contenthash()], '*', MUST_EXIST);
            $good = $case !== 'no good copy';
            $this->assertSame($good ? $content : substr($content, 0, 20), $stored, $case);
            $this->assertEquals($good ? OBJECT_LOCATION_DUPLICATED : OBJECT_LOCATION_EXTERNAL, $object->location, $case);
            $this->assertEquals(strlen($content), $object->filesize, $case);
        }
    }

    /**
     * A store that does not answer does not stop the task: the file is registered as local.
     */
    public function test_reconcile_filedir_survives_an_outage(): void {
        global $DB;
        controllable_test_client::reset();
        $file = $this->create_local_file('no row and no store');
        $DB->delete_records('tool_objectfs_objects', ['contenthash' => $file->get_contenthash()]);
        controllable_test_client::$failure = new \Exception('HTTP 503');

        $output = $this->reconcile();

        $this->assertStringContainsString('Filedir reconciliation complete', $output);
        $conditions = ['contenthash' => $file->get_contenthash(), 'location' => OBJECT_LOCATION_LOCAL];
        $this->assertTrue($DB->record_exists('tool_objectfs_objects', $conditions));
    }

    /**
     * An unreferenced file goes to the trash, where a request that was using it again still finds it.
     */
    public function test_reconcile_filedir_moves_unreferenced_files_to_the_trash(): void {
        global $DB;
        controllable_test_client::reset();
        $file = $this->create_local_file('reused by an open transaction');
        $row = $DB->get_record('files', ['id' => $file->get_id()]);
        touch($this->get_local_path_from_storedfile($file), time() - (2 * DAYSECS));
        $this->delete_draft_files($file->get_contenthash());

        $this->reconcile();
        $this->assertFalse($this->is_locally_readable_by_hash($file->get_contenthash()));

        $DB->insert_record('files', $row);
        $this->assertSame('reused by an open transaction', $this->filesystem->get_content($file));
    }
}
