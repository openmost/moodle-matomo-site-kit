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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/adminlib.php');

/**
 * Text setting that cleans what was pasted before it is checked.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_normalised extends \admin_setting_configtext {
    /** @var callable Cleans the value. */
    protected $normaliser;

    /**
     * Constructor.
     *
     * @param string $name
     * @param string $visiblename
     * @param string $description
     * @param string $paramtype Type or regular expression of the clean value.
     * @param callable $normaliser
     */
    public function __construct(
        string $name,
        string $visiblename,
        string $description,
        string $paramtype,
        callable $normaliser
    ) {
        $this->normaliser = $normaliser;
        parent::__construct($name, $visiblename, $description, '', $paramtype, 50);
    }

    #[\Override]
    public function write_setting($data) {
        return parent::write_setting(($this->normaliser)((string) $data));
    }
}
