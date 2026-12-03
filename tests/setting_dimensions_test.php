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
 * Tests of the rows of custom dimensions.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\admin\setting_dimensions
 * @covers     \local_matomositekit\config
 */
final class setting_dimensions_test extends tests\matomo_testcase {
    /**
     * Rows are checked before they are saved.
     */
    public function test_write_setting(): void {
        $setting = new admin\setting_dimensions('local_matomositekit/dimensions', 'Dimensions', '');
        $this->assertSame([], $setting->get_setting());
        $this->assertSame('', $setting->write_setting([
            'none' => '',
            ['id' => ' 4 ', 'key' => 'page_type'],
            ['id' => '', 'key' => ''],
            ['id' => '2', 'key' => 'course_shortname'],
        ]));
        $this->assertSame(['page_type' => 4, 'course_shortname' => 2], config::dimensions());
        $this->assertSame(['id' => '4', 'key' => 'page_type'], $setting->get_setting()[0]);

        $incomplete = get_string('dimensions_incomplete', 'local_matomositekit');
        $duplicate = get_string('dimensions_duplicate', 'local_matomositekit');
        $this->assertSame($incomplete, $setting->write_setting([['id' => '1', 'key' => '']]));
        $this->assertSame($incomplete, $setting->write_setting([['id' => 'x', 'key' => 'page_type']]));
        $this->assertSame($incomplete, $setting->write_setting([['id' => '1', 'key' => 'password']]));
        $this->assertSame($duplicate, $setting->write_setting([
            ['id' => '1', 'key' => 'locale'],
            ['id' => '1', 'key' => 'page_type'],
        ]));
        $this->assertCount(2, config::dimensions());

        $this->assertSame('', $setting->write_setting(['none' => '']));
        $this->assertSame([], config::dimensions());
        $this->assertSame([], $setting->get_setting());
    }

    /**
     * What was typed is shown again after an error, and escaped.
     */
    public function test_output_html(): void {
        $setting = new admin\setting_dimensions('local_matomositekit/dimensions', 'Dimensions', '');
        $html = $setting->output_html([['id' => '"><b>', 'key' => 'page_type']]);
        $this->assertStringNotContainsString('"><b>', $html);
        $this->assertStringContainsString('name="s_local_matomositekit_dimensions[0][key]"', $html);
        $this->assertMatchesRegularExpression('/value="page_type"\s+selected/', $html);
    }
}
