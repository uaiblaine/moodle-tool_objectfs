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

namespace tool_objectfs\tests;

/**
 * Test file system on the controllable test client.
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class controllable_test_file_system extends test_file_system {
    /** @var string[] Content hashes another process holds: core's locks are granted again within one process. */
    public static array $locked = [];

    /**
     * Refuses the lock of an object another process holds.
     *
     * @param string $contenthash
     * @param int $timeout
     * @return \core\lock\lock|bool
     */
    public function acquire_object_lock($contenthash, $timeout = 0) {
        return in_array($contenthash, self::$locked, true) ? false : parent::acquire_object_lock($contenthash, $timeout);
    }

    /**
     * Builds the store client.
     *
     * @param \stdClass $config
     * @return controllable_test_client
     */
    protected function initialise_external_client($config) {
        return new controllable_test_client($config);
    }
}
