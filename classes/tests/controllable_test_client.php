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
 * Test store client that can be told to fail, to refuse deletions and to be asked again.
 *
 * The switches are static, because tasks build a file system, and so a client, of their own. Call reset() first.
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class controllable_test_client extends test_client {
    /** @var \Exception|null Thrown by every question about an object. */
    public static ?\Exception $failure = null;

    /** @var string[] Content hashes whose deletion fails; ['*'] for all. */
    public static array $undeletable = [];

    /** @var \Closure|null Runs after each deletion, with the path. */
    public static ?\Closure $afterdelete = null;

    /** @var bool Whether range requests are proxied. */
    public static bool $proxiesranges = false;

    /** @var int Questions about an object so far. */
    public static int $asked = 0;

    /** @var int Clients built so far. */
    public static int $built = 0;

    /**
     * Counts itself.
     *
     * @param \stdClass $config
     */
    public function __construct($config) {
        parent::__construct($config);
        self::$built++;
    }

    /**
     * Back to a store that works.
     *
     * @return void
     */
    public static function reset(): void {
        self::$failure = null;
        self::$undeletable = [];
        self::$afterdelete = null;
        self::$proxiesranges = false;
        self::$asked = 0;
        self::$built = 0;
        controllable_test_file_system::$locked = [];
    }

    /**
     * Whether the object is in the mock bucket, or the failure.
     *
     * @param string $contenthash
     * @return bool|null
     */
    public function object_exists(string $contenthash): ?bool {
        self::$asked++;
        if (self::$failure !== null) {
            throw self::$failure;
        }
        clearstatcache();
        return is_readable($this->get_fullpath_from_hash($contenthash));
    }

    /**
     * Deletes the object, or reports a failure as a stream wrapper does.
     *
     * @param string $fullpath
     * @return bool
     */
    public function delete_file($fullpath) {
        $refused = self::$undeletable === ['*'] || in_array(basename($fullpath), self::$undeletable, true);
        if (self::$failure !== null || $refused || !is_readable($fullpath)) {
            return false;
        }
        $deleted = parent::delete_file($fullpath);
        if (self::$afterdelete !== null) {
            (self::$afterdelete)($fullpath);
        }
        return $deleted;
    }

    /**
     * Pre-signed URLs are supported, so that the redirect path is entered.
     *
     * @return bool
     */
    public function support_presigned_urls() {
        return true;
    }

    /**
     * Whether range requests are proxied.
     *
     * @param int $filesize
     * @return bool
     */
    public function proxies_range_requests(int $filesize): bool {
        return self::$proxiesranges;
    }

    /**
     * No object tagging.
     *
     * @return bool
     */
    public function supports_object_tagging(): bool {
        return false;
    }
}
