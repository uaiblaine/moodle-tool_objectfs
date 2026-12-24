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

/**
 * The plugin's own HTTPS requests verify the server's certificate (FORK.md P12, P28).
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(verified_curl::class)]
final class verified_curl_test extends \advanced_testcase {
    /**
     * The certificate is verified and the request has a time limit; core's own object (control) does not verify.
     */
    public function test_certificate_is_verified(): void {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        $options = new \ReflectionProperty(\curl::class, 'options');

        $default = $options->getValue(new \curl());
        $this->assertEmpty($default['CURLOPT_SSL_VERIFYPEER']);

        $verified = $options->getValue(verified_curl::create());
        $this->assertTrue($verified['CURLOPT_SSL_VERIFYPEER']);
        $this->assertSame(2, $verified['CURLOPT_SSL_VERIFYHOST']);
        $this->assertSame(5, $verified['CURLOPT_CONNECTTIMEOUT']);
        $this->assertSame(15, $verified['CURLOPT_TIMEOUT']);
    }

    /**
     * No other file of the plugin builds a \curl, but the metadata server's client: that server is plain http.
     */
    public function test_no_other_code_builds_a_curl(): void {
        $root = dirname(__DIR__, 3);
        $found = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $path = substr($file->getPathname(), strlen($root) + 1);
            if ($file->getExtension() !== 'php' || str_starts_with($path, 'tests/')) {
                continue;
            }
            $code = file_get_contents($file->getPathname());
            if (preg_match('/\bnew\s+\\\\?curl\b|\bcurl_init\s*\(|CURLOPT_SSL_VERIFY\w+\W+(false|0)\b/i', $code)) {
                $found[] = $path;
            }
        }
        sort($found);
        $this->assertSame([
            'classes/local/store/gcs/auth/metadata_token_provider.php',
            'classes/local/store/verified_curl.php',
        ], $found);
    }
}
