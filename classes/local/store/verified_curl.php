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
 * Builds the curl object of the plugin's own HTTPS requests.
 *
 * @package   tool_objectfs
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_objectfs\local\store;

/**
 * Core's \curl with the server's certificate verified and a total time limit.
 *
 * Core's \curl leaves CURLOPT_SSL_VERIFYPEER at 0 unless it is asked, and these requests carry credentials or file
 * content. Every \curl of the plugin comes from here, except the metadata server's, which is plain http by design.
 */
class verified_curl {
    /** @var int Seconds to wait for a connection. */
    const CONNECT_TIMEOUT = 5;

    /** @var int Seconds a whole request may take, unless the caller sets its own limit. */
    const TIMEOUT = 15;

    /**
     * A new \curl.
     *
     * @return \curl
     */
    public static function create(): \curl {
        global $CFG;
        // Cron tasks reach the store clients without get_file_storage(), so filelib is not loaded.
        require_once($CFG->libdir . '/filelib.php');

        $curl = new \curl();
        $curl->setopt([
            'CURLOPT_SSL_VERIFYPEER' => true,
            'CURLOPT_SSL_VERIFYHOST' => 2,
            'CURLOPT_CONNECTTIMEOUT' => self::CONNECT_TIMEOUT,
            'CURLOPT_TIMEOUT' => self::TIMEOUT,
        ]);
        return $curl;
    }
}
