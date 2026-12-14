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
 * English strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Account events';
$string['accountevents_desc'] = 'Logins, logouts and accounts created by their owner: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Acquisition';
$string['activity'] = 'Activity';
$string['aichatbot'] = 'AI chatbot';
$string['aichatbots'] = 'AI chatbots';
$string['aichatbots_desc'] = 'Pages that ChatGPT, Claude, Perplexity, Gemini or Mistral read for their users. They do not run JavaScript, so Moodle tells Matomo itself. Needs Matomo 5.7 or later and the site ID.';
$string['annotatecourse'] = 'Add a published course to the Matomo annotations';
$string['annotation'] = 'Course published: {$a}';
$string['annotations'] = 'Annotations';
$string['annotations_desc'] = 'Add a note to the Matomo graphs when a course is published. Needs the auth token.';
$string['avg_time_dom_completion'] = 'DOM completion';
$string['avg_time_dom_processing'] = 'DOM processing';
$string['avg_time_network'] = 'Network';
$string['avg_time_on_load'] = 'On load';
$string['avg_time_server'] = 'Server';
$string['avg_time_transfer'] = 'Transfer';
$string['bouncerate'] = 'Bounce rate';
$string['cachedef_failures'] = 'Failed requests to Matomo';
$string['cachedef_labels'] = 'Tags and custom fields of the courses';
$string['cachedef_reports'] = 'Reports read from Matomo';
$string['change'] = '{$a} compared with the previous period';
$string['checkdisabled'] = 'Tracking is disabled.';
$string['checkduplicate'] = 'The Web Analytics plugin also sends visits to Matomo. Disable its Matomo tracker, or visits may be counted twice.';
$string['checkincomplete'] = 'Tracking is not configured yet. Enter the URL of Matomo and what the tracking method needs.';
$string['checkok'] = 'Tracking is on: {$a}.';
$string['cleanevents'] = 'Delete old events that were not sent to Matomo';
$string['connection'] = 'Connection';
$string['consentmode'] = 'Consent';
$string['consentmode_desc'] = 'What Matomo does before the visitor has given consent. Hybrid tracking needs Matomo 6.1 or later, or Matomo Cloud, with the CNIL exemption and hybrid tracking turned on in Administration > Privacy > Compliance.';
$string['consentmode_disablecookies'] = 'Never use cookies';
$string['consentmode_hybrid'] = 'Track every visitor, more data after consent (hybrid tracking)';
$string['consentmode_none'] = 'Track without asking for consent';
$string['consentmode_requireconsent'] = 'Wait for consent before tracking';
$string['consentmode_requirecookieconsent'] = 'Track without cookies until consent is given';
$string['consentpolicy'] = 'Site policy that covers Matomo';
$string['consentpolicy_desc'] = 'Matomo follows the answer of each user to this policy. Use an optional policy, so that users can decline it. Visitors who are not logged in have not answered, so they are not tracked without another consent. With Tag Manager, the events <code>cmp_consent_granted</code> and <code>cmp_consent_denied</code> are sent to the dataLayer, for the triggers of your tags. Needs the Policies plugin as site policy handler.';
$string['contactlinks'] = 'Email and phone links';
$string['contactlinks_desc'] = 'Clicks on these links, without the address or the number: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'Container ID';
$string['containerid_desc'] = 'In Matomo, Tag Manager > Manage containers. You can paste the URL of the container.';
$string['course'] = 'Course';
$string['coursereport'] = 'Matomo statistics';
$string['datalayer'] = 'Name of the dataLayer';
$string['datalayer_desc'] = 'Choose <code>dataLayer</code> to share the data with Google Tag Manager.';
$string['dimension_activity_name'] = 'Activity name';
$string['dimension_activity_tags'] = 'Activity tags';
$string['dimension_activity_type'] = 'Activity type';
$string['dimension_course_category'] = 'Course category';
$string['dimension_course_field'] = 'Course field: {$a}';
$string['dimension_course_name'] = 'Course full name';
$string['dimension_course_shortname'] = 'Course short name';
$string['dimension_course_tags'] = 'Course tags';
$string['dimension_locale'] = 'Language';
$string['dimension_page_type'] = 'Page type';
$string['dimension_section_name'] = 'Section name';
$string['dimension_tag_name'] = 'Tag of a tag page';
$string['dimension_user_login_status'] = 'Login status';
$string['dimension_user_role'] = 'Role';
$string['dimensions'] = 'Custom dimensions';
$string['dimensions_add'] = 'Add a custom dimension';
$string['dimensions_desc'] = 'Create custom dimensions of scope "Action" in Matomo (Administration > Websites > Custom Dimensions), then choose the value that each one receives. "Course short name" is needed by the statistics of each course and by the list of the top courses, with every tracking method. With Tag Manager, also set the dimensions in the tags of your container, from the dataLayer variables of the same name.';
$string['dimensions_duplicate'] = 'Use each dimension ID and each value once.';
$string['dimensions_id'] = 'Dimension ID';
$string['dimensions_incomplete'] = 'Enter the ID of the dimension, a number, and choose its value.';
$string['dimensions_value'] = 'Value';
$string['domains'] = 'Other domains of the same site';
$string['domains_desc'] = 'Visits continue from one domain to the other, such as <code>www.example.com, moodle.example.com</code>. Separate them with commas.';
$string['donottrack'] = 'Respect "Do Not Track"';
$string['donottrack_desc'] = 'Do not track visitors whose browser asks for it.';
$string['ecommerce'] = 'Paid enrolments';
$string['ecommerce_desc'] = 'Courses sold with the "Enrolment on payment" method: <code>view_item</code> on the enrolment page, then <code>purchase</code>. Turn on ecommerce for the site in Matomo.';
$string['errorpages'] = 'Error pages';
$string['errorpages_desc'] = 'Missing pages and refused access, with the page that led to them: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Event';
$string['events'] = 'Events';
$string['excludeadmins'] = 'Exclude administrators';
$string['excludeadmins_desc'] = 'Do not track site administrators.';
$string['excludedpaths'] = 'Excluded pages';
$string['excludedpaths_desc'] = 'One path per line, <code>&#42;</code> replaces any text. Example: <code>/mod/wiki/&#42;</code>. The administration, user profiles, messages, grades and reports are never tracked.';
$string['excludedroles'] = 'Excluded roles';
$string['excludedroles_desc'] = 'Users are not tracked where they have one of these roles. A teacher of one course is still tracked as a student in another.';
$string['exitrate'] = 'Exit rate';
$string['heartbeat'] = 'Heartbeat timer';
$string['heartbeat_desc'] = 'Seconds between two requests that measure the time spent on the last page of a visit. 0 turns it off.';
$string['host'] = 'Matomo URL';
$string['host_desc'] = 'Matomo On-Premise or Matomo Cloud, such as <code>https://matomo.example.com</code>. The auth token is deleted when this URL changes.';
$string['lastdays'] = 'Last {$a} days';
$string['learningevents'] = 'Learning events';
$string['learningevents_desc'] = 'What users do in their courses: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Grades and answers are never sent.';
$string['limited'] = 'Only the main page of the course is counted. To include its activities, an administrator can enter the custom dimension "Course short name" in the Matomo Site Kit settings.';
$string['matomositekit:viewcoursereport'] = 'View the Matomo statistics of a course';
$string['matomositekit:viewreport'] = 'View the Matomo statistics of the site';
$string['measurement'] = 'Measurement';
$string['method'] = 'Tracking method';
$string['method_classic'] = 'JavaScript tracking code';
$string['method_desc'] = 'Tag Manager is recommended: your tags decide what is sent to Matomo, from the data that Moodle puts in the dataLayer. Server-side tracking uses neither script nor cookie, and needs the auth token.';
$string['method_disabled'] = 'Disabled';
$string['method_server'] = 'Server-side (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'No data for this period.';
$string['notconnected'] = 'The site ID and the auth token are missing from the Matomo Site Kit settings. Reports appear here once an administrator has added them.';
$string['openmatomo'] = 'Open Matomo';
$string['optout'] = 'Audience measurement choices';
$string['optoutlink'] = 'Opt-out link';
$string['optoutlink_desc'] = 'Add a link to the footer, to the page where visitors can object to the measurement. The link is always in the profile of the user.';
$string['page'] = 'Page';
$string['pageviews'] = 'Page views';
$string['performance'] = 'Page performance (seconds)';
$string['period'] = 'Period';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Privacy';
$string['privacy:metadata:matomo'] = 'Pages and actions are sent to the Matomo instance chosen by the administrator of the site, to measure its audience.';
$string['privacy:metadata:matomo:events'] = 'Actions such as a login, an enrolment, a completed course or a submitted quiz, without grades nor answers.';
$string['privacy:metadata:matomo:ip'] = 'The IP address, which Matomo can anonymise.';
$string['privacy:metadata:matomo:pages'] = 'The address and the title of the visited pages, with their course and their activity.';
$string['privacy:metadata:matomo:payments'] = 'The number, the amount and the currency of the payments for a course.';
$string['privacy:metadata:matomo:referrer'] = 'The address of the page before, or of the site the user comes from.';
$string['privacy:metadata:matomo:role'] = 'The role of the user in the course.';
$string['privacy:metadata:matomo:search'] = 'The words searched on the site.';
$string['privacy:metadata:matomo:useragent'] = 'The browser and the language of the user.';
$string['privacy:metadata:matomo:userid'] = 'A keyed hash of the user ID, if the administrator has turned on this option.';
$string['privacy:metadata:preference'] = 'Actions recorded while the user was away, such as a course completed by a scheduled task. They are sent to Matomo with the next page the user visits, then deleted.';
$string['requests'] = 'Requests';
$string['siteid'] = 'Site ID';
$string['siteid_desc'] = 'In Matomo, Administration > Websites > Manage. With Tag Manager, it is only used by the reports and the AI chatbots.';
$string['sitereport'] = 'Matomo statistics';
$string['sitesearch'] = 'Searches';
$string['sitesearch_desc'] = 'Words searched in the courses, the forums, the tags and the global search, for the Site Search reports of Matomo.';
$string['test'] = 'Test';
$string['testblocked'] = 'Moodle is not allowed to call {$a}. Check the HTTP security settings of Moodle. If your Matomo is on a private network, the README file of the plugin explains how to allow it.';
$string['testconnection'] = 'Test the connection';
$string['testexcluded'] = 'Moodle is connected, but Matomo removes the "id" parameter from the URLs, so it cannot tell one course or activity from another. In Matomo, go to Administration > Websites > Settings and take "id" out of the excluded parameters.';
$string['testnoscript'] = 'Matomo does not serve {$a}. Check the URL, and that the container is published.';
$string['testok'] = 'Moodle is connected to the Matomo site "{$a}".';
$string['testscript'] = 'The tracking script is available. Add the site ID and the auth token to see the reports in Moodle.';
$string['testtoken'] = 'Matomo refused the site ID or the auth token. The token needs the "view" permission on this site. The reason is in the PHP error log.';
$string['timeonpage'] = 'Average time on page';
$string['token'] = 'Auth token';
$string['token_desc'] = 'In Matomo, Administration > Personal > Security. Needed by the reports and the annotations. Server-side tracking needs a token with the "write" permission. It is encrypted in the database.';
$string['topactivities'] = 'Top activities';
$string['topcourses'] = 'Top courses';
$string['topcourses_dimension'] = 'To see this list, link a Matomo custom dimension to "Course short name" in the settings of the plugin.';
$string['topevents'] = 'Top events';
$string['toppages'] = 'Top pages';
$string['unavailable'] = 'Matomo did not answer. The reason is in the PHP error log.';
$string['userid'] = 'User ID';
$string['userid_desc'] = 'Recognise logged in users on all their devices, with a keyed hash of their Moodle ID. Their name and email address are never sent. This is still personal data.';
$string['visitduration'] = 'Average visit duration';
$string['visits'] = 'Visits';
$string['visitsoverview'] = 'Visits overview';
