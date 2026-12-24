<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * No text of the settings page prints a placeholder nobody filled.
 *
 * @package    tool_objectfs
 * @copyright  2026 Anderson Blaine
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_objectfs;

use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * Every string with a placeholder that the settings page prints gets a value.
 *
 * Two halves: the page as an administrator reads it, which also finds a value that is null, and the plugin's own calls
 * read from its code, which finds the texts this site's state does not draw.
 *
 * @package    tool_objectfs
 * @copyright  2026 Anderson Blaine
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversNothing]
final class settings_placeholders_test extends \advanced_testcase {
    /** @var string a placeholder of a language string */
    private const PLACEHOLDER = '~\{\$a(->\w+)?\}~';

    /**
     * The settings whose name, description or choices print a placeholder.
     *
     * @return array the texts, keyed by the setting's name
     */
    private function unfilled_settings(): array {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');

        $page = admin_get_root(true, true)->locate('tool_objectfs_settings');
        $this->assertGreaterThan(20, count((array) $page->settings), 'the control: the whole page is read');
        $unfilled = [];
        foreach ($page->settings as $name => $setting) {
            $texts = [$setting->visiblename, $setting->description, ...array_values((array) ($setting->choices ?? []))];
            foreach (array_map('strval', array_filter($texts, fn($text): bool => !is_array($text))) as $text) {
                if (preg_match(self::PLACEHOLDER, $text)) {
                    $unfilled[$name] = $text;
                }
            }
        }

        return $unfilled;
    }

    /**
     * The calls that name a string with a placeholder and hand it no value.
     *
     * @param string $source PHP code
     * @param array $strings the plugin's strings
     * @return string[] the string identifiers
     */
    private static function calls_without_a_value(string $source, array $strings): array {
        $call = '~\b(?:get_string|lang_string)\(\s*\'([^\']+)\'\s*,\s*(?:\'tool_objectfs\'|OBJECTFS_PLUGIN_NAME)\s*,?\s*\)~';
        preg_match_all($call, $source, $found);

        return array_values(array_filter(
            $found[1],
            fn(string $id): bool => (bool) preg_match(self::PLACEHOLDER, $strings[$id] ?? '')
        ));
    }

    /**
     * The page as it is drawn, with and without an environment for the tags.
     *
     * @return void
     */
    public function test_the_settings_page_prints_no_placeholder(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $sources = fn(): string => (string) admin_get_root()->locate('tool_objectfs_settings')
            ->settings->tool_objectfstagsources->description;

        set_config('taggingenvironment', '', 'tool_objectfs');
        $this->assertSame([], $this->unfilled_settings());
        $this->assertStringContainsString(get_string('tagsource:environment:notset', 'tool_objectfs'), $sources());

        // Control: an environment that is set is named.
        set_config('taggingenvironment', 'staging', 'tool_objectfs');
        $this->assertSame([], $this->unfilled_settings());
        $this->assertStringContainsString(get_string('tagsource:environment', 'tool_objectfs', 'staging'), $sources());
    }

    /**
     * No call of the plugin's code leaves out the value of a string that has a placeholder.
     *
     * @return void
     */
    public function test_every_string_with_a_placeholder_is_given_a_value(): void {
        $root = dirname(__DIR__);
        $strings = (static function (string $file): array {
            $string = [];
            require($file);
            return $string;
        })($root . '/lang/en/tool_objectfs.php');

        // The control: the scan reads each shape of a call, and passes one that has a value.
        $fake = "get_string('one', 'tool_objectfs'); new lang_string(\n'two',\n'tool_objectfs'\n); get_string('one', 'tool_objectfs', 5);"
            . " get_string('plain', 'tool_objectfs');";
        $this->assertSame(
            ['one', 'two'],
            self::calls_without_a_value($fake, ['one' => 'At {$a}', 'two' => 'By {$a->who}', 'plain' => 'Text'])
        );

        $unfilled = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $path = substr($file->getPathname(), strlen($root) + 1);
            if ($file->getExtension() !== 'php' || preg_match('~^(tests|lang|vendor|node_modules)/~', $path)) {
                continue;
            }
            foreach (self::calls_without_a_value(file_get_contents($file->getPathname()), $strings) as $id) {
                $unfilled[] = "{$path}: {$id}";
            }
        }
        $this->assertSame([], $unfilled);
    }
}
