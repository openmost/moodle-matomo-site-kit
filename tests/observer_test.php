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
 * Tests of the events.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_matomositekit\observer
 * @covers     \local_matomositekit\event_queue
 * @covers     \local_matomositekit\task\annotate_course
 * @covers     \local_matomositekit\privacy\provider
 */
final class observer_test extends tests\matomo_testcase {
    /**
     * What a student does in a course.
     */
    public function test_learning_events(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['shortname' => 'C1', 'enablecompletion' => 1]);
        $page = $generator->create_module('page', [
            'course' => $course->id,
            'name' => 'Read me',
            'completion' => COMPLETION_TRACKING_MANUAL,
        ]);
        $user = $generator->create_user();
        $this->setUser($user);

        // A teacher or a sync does not count as a choice of the user.
        $this->setAdminUser();
        $generator->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $this->assertSame([], $this->waiting());

        $cm = get_fast_modinfo($course)->get_cm($page->cmid);
        $completion = new \completion_info($course);
        $completion->update_state($cm, COMPLETION_COMPLETE);
        $events = event_queue::pop();
        $this->assertCount(1, $events);
        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', $events[0]['event_id']);
        unset($events[0]['event_id']);
        $this->assertEquals([
            'event' => 'complete_activity',
            'course_id' => $course->id,
            'course_name' => $course->fullname,
            'course_shortname' => 'C1',
            'course_category' => 'Category 1',
            'activity_id' => $page->cmid,
            'activity_type' => 'page',
            'activity_name' => 'Read me',
        ], $events[0]);

        $completion->update_state($cm, COMPLETION_INCOMPLETE);
        $this->assertSame([], $this->waiting());
    }

    /**
     * The answers to a feedback, except when they are anonymous.
     */
    public function test_feedback(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/feedback/lib.php');

        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        foreach ([FEEDBACK_ANONYMOUS_YES => [], FEEDBACK_ANONYMOUS_NO => ['submit_feedback']] as $anonymous => $expected) {
            $this->setAdminUser();
            $feedback = $this->getDataGenerator()->create_module('feedback', ['course' => $course->id, 'anonymous' => $anonymous]);
            $this->setUser($user);
            $completed = (object) [
                'id' => 1,
                'feedback' => $feedback->id,
                'userid' => $user->id,
                'timemodified' => time(),
                'random_response' => 0,
                'anonymous_response' => $anonymous,
                'courseid' => 0,
            ];
            $cm = get_coursemodule_from_instance('feedback', $feedback->id);
            \mod_feedback\event\response_submitted::create_from_record($completed, $cm)->trigger();
            $this->assertSame($expected, array_column(event_queue::pop(), 'event'));
        }
    }

    /**
     * The student learns nothing about an activity they cannot see.
     */
    public function test_hidden_activity(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['enablecompletion' => 1]);
        $user = $generator->create_and_enrol($course, 'student');
        $this->setAdminUser();
        foreach ([0 => [], 1 => ['complete_activity']] as $visible => $expected) {
            $options = ['completion' => COMPLETION_TRACKING_MANUAL, 'visible' => $visible];
            $page = $generator->create_module('page', ['course' => $course->id], $options);
            $cm = get_fast_modinfo($course)->get_cm($page->cmid);
            (new \completion_info($course))->update_state($cm, COMPLETION_COMPLETE, $user->id, true);
            $this->setUser($user);
            $this->assertSame($expected, $this->waiting());
            $this->setAdminUser();
        }
    }

    /**
     * Events of the users who never come back are deleted.
     */
    public function test_clean(): void {
        $old = $this->getDataGenerator()->create_user();
        $recent = $this->getDataGenerator()->create_user();
        $event = static fn(int $time): string => json_encode([['event' => 'earn_badge', 'event_id' => 'x', 'time' => $time]]);
        set_user_preference(event_queue::PREFERENCE, $event(time() - 31 * DAYSECS), $old);
        set_user_preference(event_queue::PREFERENCE, $event(time() - DAYSECS), $recent);
        (new task\clean_events())->execute();
        $this->assertNull(get_user_preferences(event_queue::PREFERENCE, null, $old->id));
        $this->assertNotNull(get_user_preferences(event_queue::PREFERENCE, null, $recent->id));
    }

    /**
     * A user enrols in a course.
     */
    public function test_self_enrolment(): void {
        global $DB;

        $course = $this->getDataGenerator()->create_course();
        $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'self'], '*', MUST_EXIST);
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        enrol_get_plugin('self')->enrol_user($instance, $user->id);
        $events = event_queue::pop();
        $this->assertSame(['enrol_course', 'self'], [$events[0]['event'], $events[0]['enrol_method']]);
    }

    /**
     * A payment is confirmed while the user is away.
     */
    public function test_purchase(): void {
        global $DB;

        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['shortname' => 'PAID']);
        $user = $generator->create_user();
        $plugin = enrol_get_plugin('fee');
        $account = $generator->get_plugin_generator('core_payment')->create_payment_account(['gateways' => 'paypal']);
        $id = $plugin->add_instance($course, [
            'cost' => 49.5,
            'currency' => 'EUR',
            'customint1' => $account->get('id'),
            'roleid' => 5,
        ]);
        $payment = $generator->get_plugin_generator('core_payment')->create_payment([
            'accountid' => $account->get('id'),
            'amount' => 49.5,
            'currency' => 'EUR',
            'component' => 'enrol_fee',
            'paymentarea' => 'fee',
            'itemid' => $id,
            'userid' => $user->id,
        ]);
        $this->setUser(null);
        $plugin->enrol_user($DB->get_record('enrol', ['id' => $id]), $user->id);
        $this->assertSame([], $this->waiting());

        $this->setUser($user);
        $events = event_queue::pop();
        $this->assertSame(['enrol_course', 'purchase'], array_column($events, 'event'));
        $order = $events[1]['ecommerce'];
        $this->assertEquals([$payment, 'EUR', 49.5], [$order['transaction_id'], $order['currency'], $order['value']]);
        $this->assertSame('PAID', $order['items'][0]['item_id']);
        $this->assertSame([], $this->waiting());
    }

    /**
     * Events of an absent user are few, recent, and exported on request.
     */
    public function test_absent_user(): void {
        $user = $this->getDataGenerator()->create_user();
        for ($i = 0; $i < 30; $i++) {
            event_queue::add('complete_course', ['course_name' => str_repeat('é', 200)], (int) $user->id);
        }
        $value = get_user_preferences(event_queue::PREFERENCE, null, $user->id);
        $this->assertLessThanOrEqual(1333, \core_text::strlen($value));

        privacy\provider::export_user_preferences((int) $user->id);
        $writer = \core_privacy\local\request\writer::with_context(\context_system::instance());
        $this->assertTrue($writer->has_any_data());

        $this->setUser($user);
        $this->assertContains('complete_course', $this->waiting());
        $old = ['event' => 'complete_course', 'time' => time() - YEARSECS];
        set_user_preference(event_queue::PREFERENCE, json_encode([$old, 'x']));
        $this->assertSame([], $this->waiting());
    }

    /**
     * Each group of events can be turned off.
     */
    public function test_settings(): void {
        event_queue::add('login');
        event_queue::add('complete_course');
        $this->assertSame(['login', 'complete_course'], $this->waiting());
        $this->configure(['accountevents' => 0]);
        event_queue::add('login');
        event_queue::add('complete_course');
        event_queue::add('unknown');
        $this->assertSame(['complete_course'], $this->waiting());
        $this->configure(['method' => 'disabled']);
        event_queue::add('complete_course');
        $this->assertSame([], $this->waiting());
    }

    /**
     * Someone who registers and is logged in at once does one thing.
     */
    public function test_sign_up(): void {
        event_queue::add('sign_up');
        event_queue::add('login');
        $this->assertSame(['sign_up'], $this->waiting());
    }

    /**
     * A course is noted in Matomo when it is published.
     */
    public function test_annotation(): void {
        $this->configure(['annotations' => 1, 'token' => 'secret']);
        $course = $this->getDataGenerator()->create_course(['fullname' => 'R&D', 'visible' => 0]);
        $this->assertCount(0, \core\task\manager::get_adhoc_tasks(task\annotate_course::class));
        update_course((object) ['id' => $course->id, 'visible' => 1]);
        $this->assertCount(1, \core\task\manager::get_adhoc_tasks(task\annotate_course::class));

        $this->matomo_answers(['idNote' => 1]);
        $this->runAdhocTasks(task\annotate_course::class);
        $this->assertSame('Annotations.add', $this->sent()['method']);
        $this->assertSame('Course published: R&D', $this->sent()['note']);
    }
}
