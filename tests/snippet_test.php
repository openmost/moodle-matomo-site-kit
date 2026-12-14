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
 * Tests of the tracking code.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\snippet
 * @covers     \local_matomositekit\hook_callbacks
 */
final class snippet_test extends tests\matomo_testcase {
    /**
     * Objects pushed to the dataLayer, in order.
     *
     * @param string $html
     * @param string $name
     * @return array[]
     */
    protected function pushes(string $html, string $name = '_mtm'): array {
        preg_match_all('/window\.' . $name . '\.push\((\{.*?\})\);(?=window\.|var )/', $html, $matches);
        return array_map(static fn(string $json): array => json_decode($json, true), $matches[1]);
    }

    /**
     * The dataLayer is filled before the container starts.
     */
    public function test_tag_manager(): void {
        $course = $this->getDataGenerator()->create_course(['fullname' => '</script><b>x']);
        $html = hook_callbacks::track($this->page('/course/view.php', 'course-view-topics', $course));
        $this->assertSame(1, substr_count($html, '</script>'));
        $pushes = $this->pushes($html);
        $this->assertSame(
            ['host' => 'https://matomo.example.com', 'site_id' => 3, 'container_id' => 'aBcD1234'],
            $pushes[0]['matomo']
        );
        $this->assertSame('course', $pushes[1]['page_type']);
        $this->assertSame($course->shortname, $pushes[1]['course_shortname']);
        $this->assertLessThan(strpos($html, 'mtm.Start'), strpos($html, 'course_shortname'));

        $this->configure(['datalayer' => 'dataLayer']);
        $html = hook_callbacks::track($this->page('/course/view.php', 'course-view-topics', $course));
        $this->assertSame('course', $this->pushes($html, 'dataLayer')[1]['page_type']);
    }

    /**
     * Events come once, on the page after the action.
     */
    public function test_events(): void {
        event_queue::add('login');
        $this->assertStringContainsString('"event":"login"', hook_callbacks::track($this->page('/my/', 'my-index')));
        $this->assertStringNotContainsString('"event":"login"', hook_callbacks::track($this->page('/my/', 'my-index')));

        $this->configure(['method' => 'classic']);
        event_queue::add('login');
        $html = hook_callbacks::track($this->page('/my/', 'my-index'));
        $this->assertStringContainsString('["trackEvent","Auth","Login","login"', $html);
        $this->assertStringContainsString('["setSiteId","3"]', $html);
    }

    /**
     * Custom dimensions and consent, with the classic code.
     */
    public function test_classic(): void {
        $this->configure(['method' => 'classic', 'dimensions' => ['page_type' => 5], 'consentmode' => 'requirecookieconsent']);
        $html = hook_callbacks::track($this->page('/', 'site-index'));
        $this->assertStringContainsString('["setCustomDimension",5,"home"]', $html);
        $this->assertLessThan(strpos($html, 'trackPageView'), strpos($html, 'requireCookieConsent'));
        $this->assertLessThan(strpos($html, 'trackPageView'), strpos($html, 'setCustomDimension'));
    }

    /**
     * Hybrid tracking measures every visitor, and a site policy unlocks the restricted data.
     */
    public function test_classic_hybrid(): void {
        $this->configure(['method' => 'classic', 'consentmode' => 'hybrid']);
        $html = hook_callbacks::track($this->page('/', 'site-index'));
        $this->assertLessThan(strpos($html, 'trackPageView'), strpos($html, 'requireConsentForRestrictedData'));
        $this->assertStringNotContainsString('["requireConsent"]', $html);
        $this->assertStringNotContainsString('setConsentGiven', $html);
    }

    /**
     * Nothing is printed where nothing is tracked.
     */
    public function test_not_tracked(): void {
        $this->assertSame('', hook_callbacks::track($this->page('/user/profile.php', 'user-profile')));
        $this->configure(['method' => 'disabled']);
        $this->assertSame('', hook_callbacks::track($this->page('/', 'site-index')));
    }

    /**
     * Nothing is sent while a teacher builds a course, and their events wait.
     */
    public function test_edit_mode(): void {
        global $USER;

        $this->setAdminUser();
        $this->configure(['excludeadmins' => 0]);
        $course = $this->getDataGenerator()->create_course();
        event_queue::add('login');
        $USER->editing = 1;
        $this->assertSame('', hook_callbacks::track($this->page('/course/view.php', 'course-view-topics', $course)));
        $USER->editing = 0;
        $html = hook_callbacks::track($this->page('/course/view.php', 'course-view-topics', $course));
        $this->assertStringContainsString('"event":"login"', $html);
    }

    /**
     * The choice of the opt-out form is kept, even if the policy has been accepted.
     */
    public function test_opt_out(): void {
        set_config('sitepolicyhandler', 'tool_policy');
        $this->setAdminUser();
        $policy = \tool_policy\api::form_policydoc_add((object) [
            'name' => 'Audience',
            'type' => \tool_policy\policy_version::TYPE_OTHER,
            'audience' => \tool_policy\policy_version::AUDIENCE_ALL,
            'optional' => \tool_policy\policy_version::AGREEMENT_OPTIONAL,
            'agreementstyle' => \tool_policy\policy_version::AGREEMENTSTYLE_CONSENTPAGE,
            'status' => \tool_policy\policy_version::STATUS_ACTIVE,
            'revision' => 'v1',
            'summary_editor' => ['text' => 'S', 'format' => FORMAT_HTML, 'itemid' => 0],
            'content_editor' => ['text' => 'C', 'format' => FORMAT_HTML, 'itemid' => 0],
        ]);
        \tool_policy\api::make_current($policy->get('id'));
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        \tool_policy\api::accept_policies([$policy->get('id')]);
        $this->configure(['method' => 'classic', 'consentpolicy' => $policy->get('policyid')]);

        $this->assertStringContainsString('setConsentGiven', hook_callbacks::track($this->page('/my/', 'my-index')));
        $_COOKIE['mtm_consent_removed'] = '1';
        $html = hook_callbacks::track($this->page('/my/', 'my-index'));
        unset($_COOKIE['mtm_consent_removed']);
        $this->assertStringContainsString('requireConsent', $html);
        $this->assertStringNotContainsString('setConsentGiven', $html);

        // With hybrid tracking, the accepted policy unlocks the restricted data instead of the tracking.
        $this->configure(['method' => 'classic', 'consentmode' => 'hybrid', 'consentpolicy' => $policy->get('policyid')]);
        $html = hook_callbacks::track($this->page('/my/', 'my-index'));
        $this->assertStringContainsString('["requireConsentForRestrictedData"]', $html);
        $this->assertStringContainsString('["setConsentGiven"]', $html);
        $this->assertStringNotContainsString('["requireConsent"]', $html);
    }
}
