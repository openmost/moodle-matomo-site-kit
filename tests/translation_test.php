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

namespace local_matomositekit;

/**
 * Tests of the translations.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class translation_test extends \basic_testcase {
    /**
     * Languages of the plugin.
     *
     * @return array
     */
    public static function languages(): array {
        $languages = ['ar', 'de', 'es', 'fr', 'it', 'ja', 'nl', 'pl', 'pt', 'pt_br', 'zh_cn', 'zh_tw'];
        return array_combine($languages, array_map(static fn(string $language): array => [$language], $languages));
    }

    /**
     * A translation has the strings of the English file, with their placeholders and their tags.
     *
     * @dataProvider languages
     * @param string $language
     */
    public function test_translation(string $language): void {
        $english = $this->strings('en');
        $strings = $this->strings($language);
        $this->assertSame(array_keys($english), array_keys($strings));
        foreach ($strings as $key => $text) {
            $this->assertNotSame('', trim($text), $key);
            $this->assertSame($this->markup($english[$key]), $this->markup($text), $key);
        }
    }

    /**
     * Strings of a language file.
     *
     * @param string $language
     * @return string[]
     */
    protected function strings(string $language): array {
        $string = [];
        require(__DIR__ . "/../lang/$language/local_matomositekit.php");
        return $string;
    }

    /**
     * What a translation must not change.
     *
     * @param string $text
     * @return string[]
     */
    protected function markup(string $text): array {
        preg_match_all('#\{\$a\}|<code>.*?</code>|</?[a-z]+>#', $text, $matches);
        sort($matches[0]);
        return $matches[0];
    }
}
