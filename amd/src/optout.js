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
 * Opt-out form of Matomo.
 *
 * @module     local_matomositekit/optout
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Loads the script of Matomo, which writes the form in its element.
 *
 * @param {string} url Address of the script
 */
export const init = (url) => {
    const script = document.createElement('script');
    script.src = url;
    document.head.appendChild(script);
};
