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
 * Tests of the settings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\config
 * @covers     \local_matomositekit\legacy_importer
 */
final class config_test extends tests\matomo_testcase {
    /**
     * Any part of the tracking code can be pasted as the address.
     *
     * @dataProvider hosts
     * @param string $pasted
     * @param string $expected
     */
    public function test_normalise_host(string $pasted, string $expected): void {
        $this->assertSame($expected, config::normalise_host($pasted));
    }

    /**
     * Addresses.
     *
     * @return array[]
     */
    public static function hosts(): array {
        return [
            'empty' => ['', ''],
            'no scheme' => ['matomo.example.com/', 'https://matomo.example.com'],
            'local' => ['http://localhost/matomo/', 'http://localhost/matomo'],
            'report' => ['https://example.com/stats/index.php?module=CoreHome#x', 'https://example.com/stats'],
            'container' => ['https://example.com/js/container_aBcD1234.js', 'https://example.com'],
            'cloud' => ['https://cdn.matomo.cloud/example.matomo.cloud/container_aBcD1234.js', 'https://example.matomo.cloud'],
            'cloud http' => ['http://example.matomo.cloud/', 'https://example.matomo.cloud'],
            'cloud no scheme' => ['example.matomo.cloud', 'https://example.matomo.cloud'],
            'cloud report' => ['http://example.matomo.cloud/index.php?module=CoreHome', 'https://example.matomo.cloud'],
            'older cloud' => ['http://example.innocraft.cloud', 'https://example.innocraft.cloud'],
            'older cloud script' => ['//cdn.innocraft.cloud/example.innocraft.cloud/matomo.js', 'https://example.innocraft.cloud'],
            'older cloud, new network' => ['https://cdn.matomo.cloud/a.innocraft.cloud/matomo.js', 'https://a.innocraft.cloud'],
            'custom domain' => ['https://cdn.matomo.cloud/stats.example.com/container_aBcD1234.js', 'https://stats.example.com'],
            'custom domain, older network' => ['//cdn.innocraft.cloud/stats.example.com/matomo.js', 'https://stats.example.com'],
            'not cloud' => ['http://example.matomo.cloud.example.com', 'http://example.matomo.cloud.example.com'],
        ];
    }

    /**
     * The script comes from Matomo, or from the network of Matomo Cloud.
     */
    public function test_script_url(): void {
        $this->assertSame('https://matomo.example.com/js/container_aBcD1234.js', config::script_url());
        $this->configure(['method' => 'classic']);
        $this->assertSame('https://matomo.example.com/matomo.js', config::script_url());
        $this->configure(['host' => 'https://example.matomo.cloud']);
        $this->assertSame('https://cdn.matomo.cloud/example.matomo.cloud/matomo.js', config::script_url());
        $this->configure(['method' => 'tagmanager']);
        $this->assertSame('https://cdn.matomo.cloud/example.matomo.cloud/container_aBcD1234.js', config::script_url());
        // An address saved before it was cleaned.
        $this->configure(['host' => 'http://example.matomo.cloud']);
        $this->assertSame('https://cdn.matomo.cloud/example.matomo.cloud/container_aBcD1234.js', config::script_url());
        $this->assertSame('https://example.matomo.cloud/matomo.php', config::tracker_url());
        $this->configure(['host' => 'http://example.innocraft.cloud']);
        $this->assertSame('https://cdn.matomo.cloud/example.innocraft.cloud/container_aBcD1234.js', config::script_url());
        $this->assertSame('https://example.innocraft.cloud/matomo.php', config::tracker_url());
    }

    /**
     * The environment is local on a development address, and set by the administrator elsewhere.
     */
    public function test_environment(): void {
        global $CFG;

        $hosts = [
            'http://localhost/moodle' => 'local',
            'http://127.0.0.1:8000' => 'local',
            'http://moodle.test' => 'local',
            'https://academy.ddev.site' => 'local',
            'https://test.example.com' => 'production',
            'https://mytest' => 'production',
            'https://moodle.example.com' => 'production',
        ];
        foreach ($hosts as $wwwroot => $expected) {
            $CFG->wwwroot = $wwwroot;
            $this->assertSame($expected, config::environment(), $wwwroot);
        }
        $this->configure(['environment' => 'staging']);
        $this->assertSame('staging', config::environment());
    }

    /**
     * Each method needs its own settings.
     */
    public function test_is_active(): void {
        $this->assertTrue(config::is_active());
        $this->configure(['containerid' => '']);
        $this->assertFalse(config::is_active());
        $this->configure(['method' => 'classic']);
        $this->assertTrue(config::is_active());
        $this->configure(['method' => 'server']);
        $this->assertFalse(config::is_active());
        $this->configure(['token' => 'secret']);
        $this->assertTrue(config::is_active());
        $this->configure(['method' => 'disabled']);
        $this->assertFalse(config::is_active());
    }

    /**
     * The settings of the Web Analytics plugin are copied once.
     */
    public function test_legacy_import(): void {
        $record = (object) ['type' => 'matomo', 'enabled' => 1, 'settings' => ['siteurl' => 'old.example.com', 'siteid' => '7']];
        set_config('tool_webanalytics_records', serialize([$record]));
        legacy_importer::import();
        $this->assertSame('https://matomo.example.com', config::host());

        $this->configure(['host' => '', 'siteid' => '']);
        legacy_importer::import();
        $this->assertSame('https://old.example.com', config::host());
        $this->assertSame(7, config::site_id());
    }
}
