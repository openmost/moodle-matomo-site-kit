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

namespace local_matomositekit\admin;

use local_matomositekit\config;
use local_matomositekit\page_context;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/adminlib.php');

/**
 * Repeatable rows that send a value of Moodle to a custom dimension of Matomo.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_dimensions extends \admin_setting {
    /**
     * Constructor.
     *
     * @param string $name
     * @param string $visiblename
     * @param string $description
     */
    public function __construct(string $name, string $visiblename, string $description) {
        parent::__construct($name, $visiblename, $description, []);
    }

    #[\Override]
    public function get_setting() {
        if ($this->config_read($this->name) === null) {
            return null;
        }
        $rows = [];
        foreach (config::dimensions() as $key => $id) {
            $rows[] = ['id' => (string) $id, 'key' => $key];
        }
        return $rows;
    }

    #[\Override]
    public function write_setting($data) {
        $dimensions = [];
        // A saved field may have been deleted since.
        $options = page_context::dimension_options() + config::dimensions();
        foreach (self::rows($data) as ['id' => $id, 'key' => $key]) {
            if ($id === '' && $key === '') {
                continue;
            }
            if (!preg_match('/^[1-9]\d{0,5}$/', $id) || !isset($options[$key])) {
                return get_string('dimensions_incomplete', 'local_matomositekit');
            }
            if (isset($dimensions[$key]) || in_array((int) $id, $dimensions, true)) {
                return get_string('dimensions_duplicate', 'local_matomositekit');
            }
            $dimensions[$key] = (int) $id;
        }
        return $this->config_write($this->name, json_encode($dimensions, JSON_FORCE_OBJECT))
            ? ''
            : get_string('errorsetting', 'admin');
    }

    #[\Override]
    public function output_html($data, $query = '') {
        global $OUTPUT;

        $rows = self::rows($data) ?: [['id' => '', 'key' => '']];
        $context = [
            'id' => $this->get_id(),
            'name' => $this->get_full_name(),
            'rows' => array_map(self::row(...), array_keys($rows), $rows),
            'blank' => self::row('INDEX', ['id' => '', 'key' => '']),
        ];
        $html = $OUTPUT->render_from_template('local_matomositekit/setting_dimensions', $context);
        return format_admin_setting($this, $this->visiblename, $html, $this->description, false, '', null, $query);
    }

    /**
     * Rows of a submitted or saved value.
     *
     * @param mixed $data
     * @return array[]
     */
    protected static function rows($data): array {
        $rows = [];
        foreach (is_array($data) ? $data : [] as $row) {
            if (is_array($row)) {
                $rows[] = [
                    'id' => trim(clean_param($row['id'] ?? '', PARAM_TEXT)),
                    'key' => clean_param($row['key'] ?? '', PARAM_ALPHANUMEXT),
                ];
            }
        }
        return $rows;
    }

    /**
     * Template context of a row.
     *
     * @param int|string $index
     * @param array $row
     * @return array
     */
    protected static function row(int|string $index, array $row): array {
        global $CFG;

        $options = page_context::dimension_options();
        if ($row['key'] !== '') {
            $options += [$row['key'] => $row['key']];
        }
        return [
            'index' => $index,
            'id' => $row['id'],
            // Moodle 4.5 uses Bootstrap 4.
            'selectclass' => $CFG->branch < 500 ? 'custom-select' : 'form-select',
            'options' => array_map(static fn(string $key, string $label): array => [
                'value' => $key,
                'label' => $label,
                'selected' => $key === $row['key'],
            ], array_keys($options), $options),
        ];
    }
}
