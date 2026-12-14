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
 * Tests of who and what is tracked.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\tracking_policy
 */
final class tracking_policy_test extends tests\matomo_testcase {
    /**
     * Pages about a person and pages with a secret are never tracked.
     *
     * @dataProvider pages
     * @param bool $expected
     * @param string $path
     * @param string[] $parameters
     * @param string $layout
     */
    public function test_is_page_trackable(
        bool $expected,
        string $path,
        array $parameters = [],
        string $layout = 'standard'
    ): void {
        $this->configure(['excludedpaths' => "/mod/wiki/*\r\n course/info.php "]);
        $this->assertSame($expected, tracking_policy::is_page_trackable($layout, $path, array_fill_keys($parameters, 'x')));
    }

    /**
     * Pages.
     *
     * @return array[]
     */
    public static function pages(): array {
        return [
            'course' => [true, '/course/view.php', ['id']],
            'participants' => [true, '/user/index.php', ['id']],
            'policy' => [true, '/admin/tool/policy/view.php', ['versionid']],
            'excluded with a star' => [false, '/mod/wiki/view.php', ['id']],
            'excluded' => [false, '/course/info.php', ['id']],
            'profile' => [false, '/user/profile.php', ['id']],
            'messages' => [false, '/message/index.php'],
            'grades' => [false, '/grade/report/user/index.php', ['id']],
            'administration' => [false, '/admin/search.php'],
            'statistics' => [false, '/local/matomositekit/course.php', ['id']],
            'opt-out' => [true, '/local/matomositekit/optout.php'],
            'administration layout' => [false, '/course/management.php', [], 'admin'],
            'session key' => [false, '/course/view.php', ['id', 'sesskey']],
            'reset link' => [false, '/login/forgot_password.php', ['token']],
            'confirmation link' => [false, '/login/confirm.php', ['data']],
            'badge link' => [false, '/badges/external.php', ['data']],
            'email change' => [false, '/my/index.php', ['key', 'id']],
            'meeting link' => [false, '/mod/bigbluebuttonbn/guest.php', ['uid']],
            'wiki' => [true, '/mod/wiki2/view.php', ['id', 'uid']],
            'grading a question' => [false, '/mod/quiz/comment.php', ['attempt', 'slot']],
            'quiz results' => [false, '/mod/quiz/report.php', ['id']],
            'quiz' => [true, '/mod/quiz/view.php', ['id']],
            'window' => [false, '/mod/quiz/view.php', ['id'], 'popup'],
            'data elsewhere' => [true, '/course/view.php', ['id', 'data']],
        ];
    }

    /**
     * A teacher looks for students in the page of an assignment.
     */
    public function test_grading(): void {
        $path = '/mod/assign/view.php';
        $this->assertTrue(tracking_policy::is_page_trackable('standard', $path, ['id' => '4', 'action' => 'editsubmission']));
        $this->assertFalse(tracking_policy::is_page_trackable('standard', $path, ['id' => '4', 'action' => 'grading']));
        $this->assertFalse(tracking_policy::is_page_trackable('standard', $path, ['id' => '4', 'action' => 'grader']));
    }

    /**
     * Nobody has accepted a policy that the site no longer shows.
     */
    public function test_missing_policy_handler(): void {
        $this->configure(['consentpolicy' => 5]);
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertNull(tracking_policy::policy_consent());
        $this->assertTrue(tracking_policy::objects_to_server_tracking());
    }

    /**
     * Roles are excluded where they are held.
     */
    public function test_is_user_trackable(): void {
        global $DB;

        $generator = $this->getDataGenerator();
        [$taught, $followed] = [$generator->create_course(), $generator->create_course()];
        $user = $generator->create_and_enrol($taught, 'editingteacher');
        $generator->enrol_user($user->id, $followed->id, 'student');
        $role = $DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
        $this->configure(['excludedroles' => $role, 'excludeadmins' => 1]);

        $system = \context_system::instance();
        $this->assertTrue(tracking_policy::is_user_trackable($system));
        $this->setUser($user);
        $this->assertFalse(tracking_policy::is_user_trackable(\context_course::instance($taught->id)));
        $this->assertTrue(tracking_policy::is_user_trackable(\context_course::instance($followed->id)));
        $this->setAdminUser();
        $this->assertFalse(tracking_policy::is_user_trackable($system));
        $this->configure(['excludeadmins' => 0]);
        $this->assertTrue(tracking_policy::is_user_trackable($system));
    }

    /**
     * The user ID is a keyed hash, and optional.
     */
    public function test_user_id(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $this->assertNull(tracking_policy::user_id());
        $this->configure(['userid' => 1, 'useridkey' => 'key']);
        $this->assertSame(hash_hmac('sha256', (string) $user->id, 'key'), tracking_policy::user_id());
        $this->setGuestUser();
        $this->assertNull(tracking_policy::user_id());
    }

    /**
     * Consent follows the answer to a site policy.
     */
    public function test_policy_consent(): void {
        global $CFG;

        $this->setAdminUser();
        $CFG->sitepolicyhandler = 'tool_policy';
        $data = \tool_policy\api::form_policydoc_data(new \tool_policy\policy_version(0));
        $data->name = 'Audience measurement';
        $data->optional = \tool_policy\policy_version::AGREEMENT_OPTIONAL;
        $version = \tool_policy\api::form_policydoc_add($data);
        \tool_policy\api::make_current($version->get('id'));
        $this->configure(['consentpolicy' => $version->get('policyid')]);

        $user = $this->getDataGenerator()->create_user();
        $this->setUser(null);
        $this->assertNull(tracking_policy::policy_consent());
        $this->assertTrue(tracking_policy::objects_to_server_tracking());

        $this->setUser($user);
        \tool_policy\api::accept_policies([$version->get('id')]);
        $this->assertTrue(tracking_policy::policy_consent());
        $this->assertFalse(tracking_policy::objects_to_server_tracking());
        $this->assertSame(1, server_tracker::visit_requests('T', [], [], null, null, 200)[0]['consent']);

        \tool_policy\api::decline_policies([$version->get('id')]);
        $this->assertFalse(tracking_policy::policy_consent());
        $this->assertTrue(tracking_policy::objects_to_server_tracking());
    }
}
