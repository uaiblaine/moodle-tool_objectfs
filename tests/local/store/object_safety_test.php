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

namespace tool_objectfs\local\store;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use tool_objectfs\local\manager;
use tool_objectfs\task\delete_external_object;
use tool_objectfs\tests\controllable_test_client;
use tool_objectfs\tests\controllable_test_file_system;
use tool_objectfs\tests\testcase;

/**
 * No step loses a good copy, or takes a store that does not answer for one that lost the object (FORK.md P27, P29 to P32).
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(object_file_system::class)]
#[CoversClass(delete_external_object::class)]
final class object_safety_test extends testcase {
    /**
     * Use the controllable store, for core's file API as well.
     *
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        controllable_test_client::reset();
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_NO);
    }

    /**
     * Rebuild the file system, core's one included, with a deletion mode.
     *
     * @param int $deleteexternal One of TOOL_OBJECTFS_DELETE_EXTERNAL_*.
     * @return void
     */
    private function use_file_system(int $deleteexternal): void {
        global $CFG;
        $CFG->alternative_file_system_class = '\\' . controllable_test_file_system::class;
        $CFG->forced_plugin_settings['tool_objectfs']['deleteexternal'] = $deleteexternal;
        get_file_storage(true);
        $this->filesystem = get_file_storage()->get_file_system();
        $this->assertInstanceOf(controllable_test_file_system::class, $this->filesystem);
    }

    /**
     * The recorded location of a file's object.
     *
     * @param \stored_file $file
     * @return int
     */
    private function recorded_location(\stored_file $file): int {
        global $DB;
        $conditions = ['contenthash' => $file->get_contenthash()];
        return (int)$DB->get_field('tool_objectfs_objects', 'location', $conditions, MUST_EXIST);
    }

    /**
     * Delete a file the way a request does that fails afterwards.
     *
     * @param \stored_file $file
     * @return void
     */
    private function delete_and_roll_back(\stored_file $file): void {
        global $DB;
        $transaction = $DB->start_delegated_transaction();
        $file->delete();
        try {
            $transaction->rollback(new \Exception('The next step was refused.'));
        } catch (\Exception $e) {
            $this->assertSame('The next step was refused.', $e->getMessage());
        }
        $this->assertTrue($DB->record_exists('files', ['id' => $file->get_id()]));
    }

    /**
     * Files a pull left in the directory of a hash.
     *
     * @param string $contenthash
     * @return string[]
     */
    private function files_beside(string $contenthash): array {
        return array_values(array_diff(scandir(dirname($this->get_local_path_from_hash($contenthash))), ['.', '..']));
    }

    /**
     * A pull that ends early leaves no file under the final name and the object external; a whole one is stored.
     */
    public function test_pull_cut_short_leaves_no_local_file(): void {
        $content = str_repeat('half of this never arrives ', 50);
        $file = $this->create_remote_file($content);
        $contenthash = $file->get_contenthash();
        $externalpath = $this->get_external_path_from_hash($contenthash);
        // PHP's copy() returns true for this source, as for a store that stops sending.
        file_put_contents($externalpath, substr($content, 0, 600));

        $location = $this->filesystem->copy_object_from_external_to_local_by_hash($contenthash);

        $this->assertSame(OBJECT_LOCATION_EXTERNAL, $location);
        $this->assertSame([], $this->files_beside($contenthash));

        file_put_contents($externalpath, $content);
        $location = $this->filesystem->copy_object_from_external_to_local_by_hash($contenthash);
        $this->assertSame(OBJECT_LOCATION_DUPLICATED, $location);
        $this->assertSame([$contenthash], $this->files_beside($contenthash));
        $this->assertSame($content, $this->filesystem->get_content($file));
    }

    /**
     * The deleter replaces a truncated local file, and then deletes it as usual: the content is whole again.
     */
    public function test_deleter_repairs_a_truncated_local_copy(): void {
        $content = str_repeat('whole in the store, cut on disk ', 50);
        $file = $this->create_duplicated_file($content);
        $contenthash = $file->get_contenthash();
        file_put_contents($this->get_local_path_from_hash($contenthash), substr($content, 0, 100));
        $this->assertNotSame($content, $this->filesystem->get_content($file));

        $this->expectOutputRegex('/replaced the damaged local copy/');
        $location = $this->filesystem->delete_object_from_local_by_hash($contenthash, strlen($content));

        $this->assertSame(OBJECT_LOCATION_EXTERNAL, $location);
        $this->assertSame($content, $this->filesystem->get_content($file));
    }

    /**
     * With no good external copy the local file stays as it is, whatever it holds.
     */
    public function test_truncated_local_copy_is_kept_when_the_external_one_is_damaged(): void {
        $content = str_repeat('cut on both sides ', 50);
        $file = $this->create_duplicated_file($content);
        $contenthash = $file->get_contenthash();
        $localpath = $this->get_local_path_from_hash($contenthash);
        file_put_contents($localpath, substr($content, 0, 100));
        file_put_contents($this->get_external_path_from_hash($contenthash), substr($content, 0, 50));

        $this->expectOutputRegex('/no good external copy/');
        $location = $this->filesystem->delete_object_from_local_by_hash($contenthash, strlen($content));

        $this->assertSame(OBJECT_LOCATION_DUPLICATED, $location);
        $this->assertSame(substr($content, 0, 100), file_get_contents($localpath));
    }

    /**
     * Copying a file out of the store reports a copy that is not whole.
     */
    public function test_copy_out_of_the_store_reports_a_short_copy(): void {
        $content = str_repeat('copied to a backup ', 50);
        $file = $this->create_remote_file($content);
        $target = make_request_directory() . '/copy';
        $this->assertTrue($this->filesystem->copy_content_from_storedfile($file, $target));
        $this->assertSame($content, file_get_contents($target));

        file_put_contents($this->get_external_path_from_hash($file->get_contenthash()), substr($content, 0, 100));
        $this->assertFalse($this->filesystem->copy_content_from_storedfile($file, $target));
    }

    /**
     * The ways to read a file, each a closure that gives the content.
     *
     * @return array
     */
    public static function reader_provider(): array {
        return [
            'get_content' => [fn($filesystem, $file) => $filesystem->get_content($file)],
            'readfile' => [function ($filesystem, $file) {
                ob_start();
                $filesystem->readfile($file);
                return ob_get_clean();
            }],
            'file handle' => [fn($filesystem, $file) => stream_get_contents($filesystem->get_content_file_handle($file))],
            'local path' => [fn($filesystem, $file) => file_get_contents($filesystem->get_local_path_from_storedfile($file, true))],
            'copy' => [function ($filesystem, $file) {
                $target = make_request_directory() . '/copy';
                $filesystem->copy_content_from_storedfile($file, $target);
                return file_get_contents($target);
            }],
        ];
    }

    /**
     * A file whose deletion was rolled back is read again by every reader, though it was never pushed.
     *
     * @param \Closure $read
     */
    #[DataProvider('reader_provider')]
    public function test_rolled_back_deletion_keeps_the_content(\Closure $read): void {
        $this->preventResetByRollback();
        $file = $this->create_local_file('deleted, and then not');

        $this->delete_and_roll_back($file);
        $this->assertFalse($this->is_locally_readable_by_hash($file->get_contenthash()), 'The deletion must have happened.');

        $this->assertSame('deleted, and then not', $read($this->filesystem, $file));
        $this->assertSame(OBJECT_LOCATION_LOCAL, $this->recorded_location($file));
    }

    /**
     * The check of an object whose content is in the trash finds it, instead of recording it as missing.
     */
    public function test_location_check_finds_the_content_in_the_trash(): void {
        $this->preventResetByRollback();
        $file = $this->create_local_file('checked while in the trash');
        $this->delete_and_roll_back($file);

        $location = $this->filesystem->get_object_location_from_hash($file->get_contenthash());

        $this->assertSame(OBJECT_LOCATION_LOCAL, $location);
        $this->assertSame(OBJECT_LOCATION_LOCAL, $this->recorded_location($file));
    }

    /**
     * Content no file uses is not brought back from the trash.
     */
    public function test_deleted_content_stays_in_the_trash(): void {
        $file = $this->create_local_file('deleted for good');
        $contenthash = $file->get_contenthash();
        $file->delete();

        $this->assertSame(OBJECT_LOCATION_ERROR, $this->filesystem->get_object_location_from_hash($contenthash));
        $this->assertFalse($this->is_locally_readable_by_hash($contenthash));
    }

    /**
     * A damaged file does not take the place of the good one already in the trash.
     */
    public function test_damaged_file_does_not_replace_the_copy_in_the_trash(): void {
        $file = $this->create_local_file('good in the trash');
        $contenthash = $file->get_contenthash();
        $localpath = $this->get_local_path_from_hash($contenthash);
        $this->assertTrue($this->filesystem->delete_local_file_from_hash($contenthash));
        file_put_contents($localpath, 'good');

        $this->assertTrue($this->filesystem->delete_local_file_from_hash($contenthash));

        $this->assertFalse(file_exists($localpath));
        $this->assertSame('good in the trash', $this->filesystem->get_content($file));
    }

    /**
     * Core's daily clean-up empties the trash: the plugin must not replace that method, as it did.
     */
    public function test_core_empties_the_trash(): void {
        $method = new \ReflectionMethod($this->filesystem, 'cron');
        $this->assertSame(\file_system_filedir::class, $method->getDeclaringClass()->getName());
    }

    /**
     * With "Delete completely", a rolled back deletion leaves the object in the store and queues nothing; a committed
     * one (control) deletes it from the task.
     */
    public function test_complete_deletion_waits_for_the_commit(): void {
        global $DB;
        $this->preventResetByRollback();
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $file = $this->create_remote_file('only in the store');
        $contenthash = $file->get_contenthash();

        $this->delete_and_roll_back($file);
        $this->assertTrue($this->is_externally_readable_by_hash($contenthash));
        $this->assertCount(0, \core\task\manager::get_adhoc_tasks(delete_external_object::class));
        $this->assertSame('only in the store', $this->filesystem->get_content($file));

        $transaction = $DB->start_delegated_transaction();
        $file->delete();
        $this->assertTrue($this->is_externally_readable_by_hash($contenthash));
        $transaction->allow_commit();
        $this->assertCount(1, \core\task\manager::get_adhoc_tasks(delete_external_object::class));
        $this->runAdhocTasks(delete_external_object::class);
        $this->assertFalse($this->is_externally_readable_by_hash($contenthash));
    }

    /**
     * The queued deletion spares content that came back into use, and content of a site that switched deletion off.
     */
    public function test_queued_deletion_asks_again(): void {
        global $DB;
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $file = $this->create_remote_file('in use again');
        $contenthash = $file->get_contenthash();
        $task = new delete_external_object();
        $task->set_custom_data(['contenthash' => $contenthash]);

        $this->expectOutputRegex('/in use again and stays.*external deletion is off/s');
        $task->execute();
        $this->assertTrue($this->is_externally_readable_by_hash($contenthash));

        $DB->delete_records('files', ['contenthash' => $contenthash]);
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_TRASH);
        $task->execute();
        $this->assertTrue($this->is_externally_readable_by_hash($contenthash));

        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $task->execute();
        $this->assertFalse($this->is_externally_readable_by_hash($contenthash));
    }

    /**
     * Deleting a file while the store does not answer succeeds for the user, and the object is deleted later.
     */
    public function test_deletion_during_an_outage_is_tried_again(): void {
        $this->preventResetByRollback();
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_FULL);
        $file = $this->create_duplicated_file('deleted during an outage');
        $contenthash = $file->get_contenthash();
        controllable_test_client::$failure = new \Exception('HTTP 503');

        $file->delete();
        $this->assertFalse($this->is_locally_readable_by_hash($contenthash));
        $this->assertTrue($this->is_externally_readable_by_hash($contenthash));
        $tasks = \core\task\manager::get_adhoc_tasks(delete_external_object::class);
        $this->assertCount(1, $tasks);

        try {
            reset($tasks)->execute();
            $this->fail('The task must fail, or core does not run it again.');
        } catch (\moodle_exception $e) {
            $this->assertSame('externaldeletefailed', $e->errorcode);
        }

        controllable_test_client::reset();
        reset($tasks)->execute();
        $this->assertFalse($this->is_externally_readable_by_hash($contenthash));
    }

    /**
     * An outage is an exception and changes no recorded location; an absent object (control) is recorded as missing.
     */
    public function test_outage_is_not_recorded_as_a_missing_object(): void {
        $file = $this->create_remote_file('there, but the store is down');
        $contenthash = $file->get_contenthash();
        controllable_test_client::$failure = new \Exception('HTTP 503');

        try {
            $this->filesystem->get_object_location_from_hash($contenthash);
            $this->fail('An outage must throw.');
        } catch (storage_exception $e) {
            $this->assertStringContainsString('HTTP 503', $e->getMessage());
        }
        $this->assertSame(OBJECT_LOCATION_EXTERNAL, $this->recorded_location($file));

        controllable_test_client::reset();
        unlink($this->get_external_path_from_hash($contenthash));
        $this->assertSame(OBJECT_LOCATION_ERROR, $this->filesystem->get_object_location_from_hash($contenthash));
        $this->assertSame(OBJECT_LOCATION_ERROR, $this->recorded_location($file));
    }

    /**
     * A refusal (HTTP 403) lets a local file be uploaded, but never marks a file without a local copy as missing.
     */
    public function test_refused_question_depends_on_the_local_copy(): void {
        $local = $this->create_local_file('not uploaded yet');
        $remote = $this->create_remote_file('only in the store');
        controllable_test_client::$failure = new access_denied_exception('HTTP 403');

        $location = $this->filesystem->copy_object_from_local_to_external_by_hash($local->get_contenthash());
        $this->assertSame(OBJECT_LOCATION_DUPLICATED, $location);
        $this->assertTrue($this->is_externally_readable_by_hash($local->get_contenthash()));

        try {
            $this->filesystem->get_object_location_from_hash($remote->get_contenthash());
            $this->fail('A refusal must throw when there is no local copy.');
        } catch (access_denied_exception $e) {
            $this->assertSame(OBJECT_LOCATION_EXTERNAL, $this->recorded_location($remote));
        }
    }

    /**
     * Fetching a file during an outage finds no file, as before, but records nothing.
     */
    public function test_fetch_during_an_outage_records_nothing(): void {
        $file = $this->create_remote_file('fetched later');
        controllable_test_client::$failure = new \Exception('HTTP 503');

        $path = $this->filesystem->get_local_path_from_storedfile($file, true);

        $this->assertDebuggingCalled();
        $this->assertFalse(is_readable($path));
        $this->assertSame(OBJECT_LOCATION_EXTERNAL, $this->recorded_location($file));
    }

    /**
     * The ways to read a whole file.
     *
     * @return array
     */
    public static function failed_read_provider(): array {
        return [
            'readfile()' => ['readfile'],
            'readfile() of the S3 file system' => ['s3readfile'],
            'get_content()' => ['get_content'],
            'get_content_file_handle() for gzopen' => ['gzopen'],
        ];
    }

    /**
     * Read a file whose object cannot be opened; what the reader answers is not looked at.
     *
     * @param string $reader One of failed_read_provider().
     * @param \stored_file $file
     * @return void
     */
    private function read_without_success(string $reader, \stored_file $file): void {
        // PHPUnit fails on the warning of a path that cannot be opened.
        set_error_handler(static fn(): bool => true, E_WARNING);
        try {
            switch ($reader) {
                case 'readfile':
                    $this->filesystem->readfile($file);
                    break;
                case 's3readfile':
                    $filesystem = new class extends s3\file_system {
                        /**
                         * Builds the store client.
                         *
                         * @param \stdClass $config
                         * @return controllable_test_client
                         */
                        protected function initialise_external_client($config) {
                            return new controllable_test_client($config);
                        }
                    };
                    try {
                        $filesystem->readfile($file);
                        $this->fail('The S3 file system reports a file it cannot read.');
                    } catch (\file_exception $e) {
                        $this->assertSame('storedfilecannotreadfile', $e->errorcode);
                    }
                    break;
                case 'get_content':
                    $this->assertEmpty($this->filesystem->get_content($file));
                    break;
                case 'gzopen':
                    $this->assertFalse($this->filesystem->get_content_file_handle($file, \stored_file::FILE_HANDLE_GZOPEN));
                    break;
            }
        } finally {
            restore_error_handler();
        }
    }

    /**
     * A file that cannot be read during an outage is not recorded as missing, and the store is asked about it at most
     * once; the same failure with a store that says the object is absent (control) is recorded.
     *
     * @param string $reader One of failed_read_provider().
     */
    #[DataProvider('failed_read_provider')]
    public function test_failed_read_during_an_outage_records_nothing(string $reader): void {
        $file = $this->create_remote_file('read by a user during an outage');
        // The path cannot be opened, as when the store answers 503.
        $externalpath = $this->get_external_path_from_hash($file->get_contenthash());
        $this->assertTrue(rename($externalpath, $externalpath . '.unreachable'));
        controllable_test_client::$failure = new \Exception('HTTP 503');
        controllable_test_client::$asked = 0;

        $this->read_without_success($reader, $file);
        $this->assertSame(OBJECT_LOCATION_EXTERNAL, $this->recorded_location($file));
        $this->assertDebuggingCalled();
        $this->assertSame(1, controllable_test_client::$asked);

        // The next reader does not wait for the question; the fetch before a gzopen asks one of its own.
        if ($reader !== 'gzopen') {
            $this->read_without_success($reader, $file);
            $this->assertDebuggingNotCalled();
            $this->assertSame(1, controllable_test_client::$asked);
            $this->assertSame(OBJECT_LOCATION_EXTERNAL, $this->recorded_location($file));
        }

        controllable_test_client::reset();
        \cache::make('tool_objectfs', 'storedown')->purge();
        $this->read_without_success($reader, $file);
        $this->assertSame(OBJECT_LOCATION_ERROR, $this->recorded_location($file));
    }

    /**
     * "Prefer external objects" reads the local copy while the store does not answer.
     */
    public function test_preferexternal_reads_the_local_copy_during_an_outage(): void {
        set_config('preferexternal', 1, 'tool_objectfs');
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_NO);
        $file = $this->create_duplicated_file('on both sides');
        $this->assertSame(
            $this->get_external_path_from_hash($file->get_contenthash()),
            $this->filesystem->get_remote_path_from_storedfile($file)
        );
        controllable_test_client::$failure = new \Exception('HTTP 503');

        $this->assertSame('on both sides', $this->filesystem->get_content($file));
        $this->assertDebuggingCalled();
    }

    /**
     * After a failure, files with a local copy are served without asking the store again; one without is not affected.
     */
    public function test_store_that_failed_is_not_asked_for_files_on_disk(): void {
        set_config('enablepresignedurls', 1, 'tool_objectfs');
        set_config('presignedminfilesize', 0, 'tool_objectfs');
        set_config('signingwhitelist', '*', 'tool_objectfs');
        $this->use_file_system(TOOL_OBJECTFS_DELETE_EXTERNAL_NO);
        $this->filesystem->externalclient->enablepresignedurls = 1;
        $this->filesystem->externalclient->presignedminfilesize = 0;
        $this->assertTrue($this->filesystem->is_configured());
        $first = $this->create_duplicated_file('first file');
        $second = $this->create_duplicated_file('second file');
        $remote = $this->create_remote_file('not on disk');
        controllable_test_client::$failure = new \Exception('Connection timed out');
        controllable_test_client::$asked = 0;

        $this->assertFalse($this->filesystem->xsendfile($first->get_contenthash()));
        $this->assertDebuggingCalled();
        $this->assertSame(1, controllable_test_client::$asked);

        $this->assertFalse($this->filesystem->xsendfile($second->get_contenthash()));
        $this->assertDebuggingNotCalled();
        $this->assertSame(1, controllable_test_client::$asked);

        $this->assertFalse($this->filesystem->xsendfile($remote->get_contenthash()));
        $this->assertDebuggingCalled();
        $this->assertSame(2, controllable_test_client::$asked);

        // The failure is forgotten after a while.
        \cache::make('tool_objectfs', 'storedown')->set('since', time() - 31);
        $this->filesystem->xsendfile($second->get_contenthash());
        $this->assertDebuggingCalled();
        $this->assertSame(3, controllable_test_client::$asked);
    }

    /**
     * A range request for a file on disk asks the store only when ranges are proxied.
     */
    public function test_range_request_asks_the_store_only_when_ranges_are_proxied(): void {
        $file = $this->create_duplicated_file('a file read by ranges');
        $_SERVER['HTTP_RANGE'] = 'bytes=0-4';
        controllable_test_client::$asked = 0;

        $this->assertFalse($this->filesystem->xsendfile_file($file));
        $this->assertSame(0, controllable_test_client::$asked);

        controllable_test_client::$proxiesranges = true;
        $this->assertFalse($this->filesystem->xsendfile_file($file));
        $this->assertSame(1, controllable_test_client::$asked);
    }
}
