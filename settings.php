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
 * Settings of the plugin.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$ADMIN->add('reports', new admin_externalpage(
    'local_matomositekit_report',
    new lang_string('sitereport', 'local_matomositekit'),
    new moodle_url('/local/matomositekit/index.php'),
    'local/matomositekit:viewreport'
));

if ($hassiteconfig) {
    $settings = new theme_boost_admin_settingspage_tabs(
        'local_matomositekit',
        new lang_string('pluginname', 'local_matomositekit')
    );
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $string = static fn(string $name): lang_string => new lang_string($name, 'local_matomositekit');
        $checkbox = static fn(string $name, int $default): admin_setting_configcheckbox => new admin_setting_configcheckbox(
            "local_matomositekit/$name",
            $string($name),
            $string($name . '_desc'),
            $default
        );

        // Connection.
        $page = new admin_settingpage('local_matomositekit_connection', $string('connection'));

        $host = new \local_matomositekit\admin\setting_normalised(
            'local_matomositekit/host',
            $string('host'),
            $string('host_desc'),
            PARAM_URL,
            [\local_matomositekit\config::class, 'normalise_host']
        );
        // The token must not be sent to another address than the one it was given for.
        $host->set_updatedcallback(static function (): void {
            unset_config('token', 'local_matomositekit');
        });
        $page->add($host);

        $methods = [];
        foreach (['disabled', 'classic', 'tagmanager', 'server'] as $method) {
            $methods[$method] = $string("method_$method");
        }
        $page->add(new admin_setting_configselect(
            'local_matomositekit/method',
            $string('method'),
            $string('method_desc'),
            'tagmanager',
            $methods
        ));
        $page->add(new \local_matomositekit\admin\setting_normalised(
            'local_matomositekit/containerid',
            $string('containerid'),
            $string('containerid_desc'),
            '/^[A-Za-z0-9_]*$/',
            [\local_matomositekit\config::class, 'normalise_container_id']
        ));
        $page->add(new admin_setting_configtext(
            'local_matomositekit/siteid',
            $string('siteid'),
            $string('siteid_desc'),
            '',
            '/^\d*$/',
            6
        ));
        $page->add(new admin_setting_encryptedpassword(
            'local_matomositekit/token',
            get_string('token', 'local_matomositekit'),
            get_string('token_desc', 'local_matomositekit')
        ));
        $page->add(new \local_matomositekit\admin\setting_test('local_matomositekit/test', $string('test'), ''));
        $settings->add_tab($page);

        // Measurement.
        $page = new admin_settingpage('local_matomositekit_measurement', $string('measurement'));
        $page->add(new admin_setting_configselect(
            'local_matomositekit/datalayer',
            $string('datalayer'),
            $string('datalayer_desc'),
            '_mtm',
            ['_mtm' => '_mtm (Matomo)', 'dataLayer' => 'dataLayer (Google Tag Manager)']
        ));
        $page->add($checkbox('learningevents', 1));
        $page->add($checkbox('accountevents', 1));
        $page->add($checkbox('ecommerce', 1));
        $page->add($checkbox('sitesearch', 1));
        $page->add($checkbox('contactlinks', 1));
        $page->add($checkbox('errorpages', 1));
        $page->add($checkbox('aichatbots', 1));
        $page->add($checkbox('userid', 0));
        $page->add(new admin_setting_configtext(
            'local_matomositekit/heartbeat',
            $string('heartbeat'),
            $string('heartbeat_desc'),
            15,
            PARAM_INT,
            4
        ));
        $page->add(new admin_setting_configtext(
            'local_matomositekit/domains',
            $string('domains'),
            $string('domains_desc'),
            '',
            PARAM_TEXT,
            50
        ));
        $page->add($checkbox('annotations', 0));
        $settings->add_tab($page);

        // Custom dimensions.
        $page = new admin_settingpage('local_matomositekit_dimensions', $string('dimensions'));
        $page->add(new \local_matomositekit\admin\setting_dimensions(
            'local_matomositekit/dimensions',
            $string('dimensions'),
            $string('dimensions_desc')
        ));
        $settings->add_tab($page);

        // Privacy.
        $page = new admin_settingpage('local_matomositekit_privacy', $string('privacy'));
        $page->add(new admin_setting_configselect(
            'local_matomositekit/consentmode',
            $string('consentmode'),
            $string('consentmode_desc'),
            'none',
            [
                'none' => $string('consentmode_none'),
                'requireconsent' => $string('consentmode_requireconsent'),
                'requirecookieconsent' => $string('consentmode_requirecookieconsent'),
                'disablecookies' => $string('consentmode_disablecookies'),
                'hybrid' => $string('consentmode_hybrid'),
            ]
        ));
        $policies = [0 => get_string('none')];
        if (($CFG->sitepolicyhandler ?? '') === 'tool_policy') {
            foreach (\tool_policy\api::list_current_versions() as $version) {
                $policies[$version->policyid] = format_string($version->name);
            }
        }
        $page->add(new admin_setting_configselect(
            'local_matomositekit/consentpolicy',
            $string('consentpolicy'),
            $string('consentpolicy_desc'),
            0,
            $policies
        ));
        $page->add($checkbox('donottrack', 0));
        $page->add($checkbox('optoutlink', 1));
        $page->add($checkbox('excludeadmins', 1));
        $page->add(new admin_setting_pickroles(
            'local_matomositekit/excludedroles',
            $string('excludedroles'),
            $string('excludedroles_desc'),
            []
        ));
        $page->add(new admin_setting_configtextarea(
            'local_matomositekit/excludedpaths',
            $string('excludedpaths'),
            $string('excludedpaths_desc'),
            '',
            PARAM_TEXT,
            50,
            4
        ));
        $settings->add_tab($page);

        // Only the options of the chosen method are shown.
        foreach (['containerid', 'datalayer'] as $name) {
            $settings->hide_if("local_matomositekit/$name", 'local_matomositekit/method', 'neq', 'tagmanager');
        }
        foreach (['heartbeat', 'domains', 'consentmode'] as $name) {
            $settings->hide_if("local_matomositekit/$name", 'local_matomositekit/method', 'neq', 'classic');
        }
        $settings->hide_if('local_matomositekit/donottrack', 'local_matomositekit/method', 'eq', 'tagmanager');
    }
    // The page is already in the tree.
    $settings = null;
}
