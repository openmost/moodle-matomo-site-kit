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

namespace local_matomositekit\hook;

/**
 * Lets other plugins change the values sent to Matomo with a page.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Allows plugins to change the page values sent to the Matomo dataLayer and custom dimensions.')]
#[\core\attribute\tags('output')]
final class page_context_built {
    /**
     * Constructor.
     *
     * @param \moodle_page $page The current page.
     * @param array $values The values, keyed by name.
     */
    public function __construct(
        /** @var \moodle_page The current page. */
        public readonly \moodle_page $page,
        /** @var array The values, keyed by name. */
        private array $values,
    ) {
    }

    /**
     * Adds or replaces a value. Never add personal data.
     *
     * @param string $name
     * @param string|int|float|null $value Null removes the value.
     */
    public function set_value(string $name, string|int|float|null $value): void {
        if ($value === null) {
            unset($this->values[$name]);
        } else {
            $this->values[$name] = $value;
        }
    }

    /**
     * The values.
     *
     * @return array
     */
    public function get_values(): array {
        return $this->values;
    }
}
