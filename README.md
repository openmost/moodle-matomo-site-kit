# Matomo Site Kit

Matomo Site Kit connects Moodle to Matomo On-Premise or Matomo Cloud. Enter the
URL of your instance, choose a tracking method, and the site is measured: courses,
activities, enrolments, completions, payments, searches and AI chatbots.

![Matomo statistics in the Moodle administration](docs/images/site-report.webp)

## Table of contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [What each method sends](#what-each-method-sends)
- [Reports in Moodle](#reports-in-moodle)
- [dataLayer](#datalayer)
- [Events](#events)
- [Paid enrolments](#paid-enrolments)
- [Privacy](#privacy)
- [Performance](#performance)
- [Extending the plugin](#extending-the-plugin)
- [Troubleshooting](#troubleshooting)
- [Development](#development)

## Features

**Tracking**

- **Three methods**: a Matomo Tag Manager container, the JavaScript tracking
  code, or PHP, without any script or cookie.
- **A dataLayer filled by Moodle**, with its own words: course, category, tags,
  custom fields, section, activity and role. It can be shared with Google Tag
  Manager.
- **Custom dimensions**: link the ID of a dimension to a value of Moodle, in a list.
- **User ID**: follow logged in users on all their devices, with a keyed hash.

**Events, without any code**

- **Learning**: enrolments, completed activities and courses, badges, assignments,
  quizzes, feedback, forum posts, opened files and links.
- **Accounts**: logins, logouts and new accounts.
- **Paid enrolments**: the course offered and the payment, as ecommerce.
- **Site search**: courses, forums, tags and global search.
- **Email and phone links**, 403 and 404 pages.
- **AI chatbots**: the pages that ChatGPT, Claude, Perplexity, Gemini or Mistral
  read for their users, which no JavaScript can see.

**Reports and administration**

- **A report for the site**: visits, acquisition, top courses, pages, events, AI
  chatbots and page performance.
- **A report in each course** for its teachers, with the top activities.
- **Annotations** on the Matomo graphs when a course is published.
- **A connection test** that says what is wrong.

**Privacy**

- Consent modes, hybrid tracking included, link with the site policies of
  Moodle, opt-out page, Do Not Track, excluded roles and pages.
- Grades, answers, messages and names are never sent with an event.
- Grading pages, profiles, reports, the administration and edit mode are never
  tracked.

**Languages**: English, Arabic, Brazilian Portuguese, Chinese (simplified and
traditional), Dutch, French, German, Italian, Japanese, Polish, Portuguese and
Spanish. The package of Moodle Marketplace only holds English, as its rules ask, the
one of the GitHub releases holds them all.

## Requirements

- Moodle 4.5 to 5.3
- Matomo 5 or later. AI chatbot tracking needs Matomo 5.7 or later.

## Installation

1. Download `local_matomositekit.zip` from the
   [last release](https://github.com/openmost/moodle-matomo-site-kit/releases/latest)
   and upload it in Site administration > Plugins > Install plugins. You can also copy
   the code to `local/matomositekit` (`public/local/matomositekit` from Moodle 5.1).
2. Open Site administration > Notifications to finish the installation.

If the Web Analytics plugin (`tool_webanalytics`) has a Matomo tracker, its URL
and its site ID are copied. Disable this tracker before you choose a tracking
method, or visits are counted twice.

## Configuration

### 1. Connect Matomo

Go to Site administration > Plugins > Local plugins > Matomo Site Kit, fill in the
**Connection** tab, save, then click **Test the connection**.

![Connection settings](docs/images/connection.webp)

| Setting | Needed by |
|---|---|
| Matomo URL | Everything |
| Container ID | Tag Manager |
| Site ID | JavaScript, server-side, reports, AI chatbots |
| Auth token | Server-side ("write" permission), reports, annotations |

The auth token is encrypted in the database and is never sent to the browser.

### 2. Keep the `id` parameter in Matomo

Moodle tells its pages apart with the `id` parameter: `/course/view.php?id=12`.
If your Matomo excludes `id` from the URLs, all the courses are one page. The
connection test warns you. Remove `id` in Matomo, in Administration > Websites >
Settings > Excluded parameters.

### 3. Choose what is measured

![Measurement settings](docs/images/measurement.webp)

### 4. Link your custom dimensions

Create custom dimensions of scope "Action" in Matomo, then choose the value that
each one receives. **Course short name** is needed by the list of the top courses,
and recommended for the report of each course.

![Custom dimensions](docs/images/dimensions.webp)

With Tag Manager, also set the dimensions in the tags of your container, from
dataLayer variables.

### 5. Set the privacy options

![Privacy settings](docs/images/privacy.webp)

## What each method sends

The options of the **Measurement** tab work with the three methods. Only the way
changes.

| | Tag Manager | JavaScript | Server-side |
|---|---|---|---|
| Page views | By your tags | Yes | Yes |
| Downloads and outlinks | By your tags | Yes | No |
| dataLayer | Yes | No | No |
| Custom dimensions | In the container | Yes | Yes |
| Site search, User ID, AI chatbots | Yes | Yes | Yes |
| Learning, accounts, errors | dataLayer events | Matomo events | Matomo events |
| Paid enrolments | dataLayer events | Matomo ecommerce | Matomo ecommerce |
| Email and phone links | dataLayer events | Matomo events | No |
| Heartbeat timer, several domains | In the container | Yes | No |
| Consent mode | In the container | Yes | No cookie is set |

## Reports in Moodle

Administrators find the report of the site in Site administration > Reports >
Matomo statistics. Teachers find the report of their course in **More > Matomo
statistics**. The other courses are not in it.

![Matomo statistics of a course](docs/images/course-report.webp)

Two capabilities decide who can open them: `local/matomositekit:viewreport` and
`local/matomositekit:viewcoursereport`.

## dataLayer

With Tag Manager, Moodle fills the dataLayer before the container starts. Its name
is `_mtm`, or `dataLayer` to share it with Google Tag Manager.

A student opens a quiz:

```js
_mtm.push({
  matomo: {
    host: "https://matomo.example.com",
    site_id: 3,
    container_id: "aBcD1234"
  },
  moodle: {
    environment: "production"
  }
});

_mtm.push({
  page_type: "activity",
  locale: "en",
  user_login_status: "logged_in",
  user_role: "student",
  course_id: 10,
  course_name: "Web analytics with Matomo",
  course_shortname: "MATOMO-101",
  course_category: "Digital marketing",
  course_tags: "Matomo, Analytics, GDPR",
  course_field_level: "Beginner",
  course_field_duration: "12",
  course_field_certified: "Yes",
  section_name: "Assess",
  activity_id: 96,
  activity_type: "quiz",
  activity_name: "Final quiz",
  activity_tags: "Assessment",
  user_id: "49bb860b1660c752d704a086…"
});
```

A visitor opens a course category:

```js
_mtm.push({
  page_type: "course_category",
  locale: "en",
  user_login_status: "logged_out",
  course_category: "Digital marketing"
});
```

| Key | Value | Pages |
|---|---|---|
| `page_type` | See below | All |
| `locale` | `en`, `pt-br` | All |
| `user_login_status` | `logged_in`, `logged_out` | All |
| `user_role` | Short name of the role on the page, such as `student` | Logged in users |
| `course_id`, `course_name`, `course_shortname` | `12`, `Biology`, `BIO101` | Course |
| `course_category` | `Science` | Course, category |
| `course_tags` | `Lab, Maths` | Course |
| `course_field_<short name>` | One key for each custom field that everyone can see | Course |
| `section_name` | `Week 1` | Section, activity |
| `activity_id`, `activity_type`, `activity_name` | `81`, `quiz`, `Final quiz` | Activity |
| `activity_tags` | `Assessment` | Activity |
| `tag_name` | `Maths` | Tag |
| `user_id` | Keyed hash | Logged in users, if the option is on |

The most common values of `page_type` are `home`, `dashboard`, `my_courses`,
`course_list`, `course_category`, `course_info`, `course_enrolment`, `course`,
`course_section`, `activity`, `search`, `tag`, `login`, `sign_up`, `legal`,
`error_403` and `error_404`. The other pages have the type that Moodle gives them,
such as `mod_quiz_attempt`.

### Environment

`moodle.environment` is `local` on addresses such as `localhost` or `moodle.test`,
and `production` elsewhere, because Moodle does not know it. On a staging site, add
this to `config.php`:

```php
$CFG->forced_plugin_settings['local_matomositekit']['environment'] = 'staging';
```

## Events

A student hands in an assignment:

```js
_mtm.push({
  event: "submit_assignment",
  event_id: "01M8XZQ3V6B8N4D2K7T5R9WYHC",
  course_id: 10,
  course_name: "Web analytics with Matomo",
  course_shortname: "MATOMO-101",
  course_category: "Digital marketing",
  activity_id: 87,
  activity_type: "assign",
  activity_name: "Write a tagging plan"
});
```

A student enrols:

```js
_mtm.push({
  event: "enrol_course",
  event_id: "01M8XZWRY7H88Q5N0MSGCEQN5Y",
  course_id: 10,
  course_name: "Web analytics with Matomo",
  course_shortname: "MATOMO-101",
  course_category: "Digital marketing",
  enrol_method: "self"
});
```

| Event | When |
|---|---|
| `login`, `logout`, `sign_up` | Account |
| `enrol_course` | A user enrols, or pays to enrol. Adds `enrol_method` |
| `complete_activity`, `complete_course` | Completion |
| `earn_badge` | Adds `badge_id` and `badge_name` |
| `submit_assignment`, `start_quiz`, `submit_quiz` | Assessment |
| `submit_feedback` | Feedback activity, except the anonymous ones |
| `create_forum_post` | A discussion or a reply |
| `open_resource` | A file or a link, which often leaves Moodle |
| `view_item`, `purchase` | [Paid enrolments](#paid-enrolments) |
| `error_403`, `error_404` | Error pages of Moodle |
| `cmp_consent_granted`, `cmp_consent_denied` | Answer to the site policy that covers Matomo |
| `click_email`, `click_phone` | Links, without the address or the number |

- Each event that Moodle creates has an `event_id`, a ULID, so that a tool which
  receives it twice can ignore the second one. `click_email` and `click_phone` come
  from the browser and have none.
- An action that happens while the user is away, such as a course completed by
  cron, is sent with their next page.
- With the other two methods, the same events go to the Events report of Matomo,
  and searches and payments to their own reports.

### Use them in Matomo Tag Manager

1. Create a **Data-Layer** variable for each key that you need, such as
   `course_shortname`.
2. Create a **Custom Event** trigger with the name of the event, such as
   `complete_course`.
3. Create a **Matomo Analytics** tag of type "Event" with this trigger, and set its
   custom dimensions from the variables.

## Paid enrolments

Courses sold with the "Enrolment on payment" method are measured with the
`ecommerce` object of Google Analytics 4. The enrolment page sends `view_item`, and
the payment sends `purchase`:

```js
_mtm.push({
  event: "purchase",
  event_id: "01M8XZWRYNW2W4XKVJJTGJHK9A",
  ecommerce: {
    transaction_id: "1",
    currency: "EUR",
    value: 49,
    payment_type: "paypal",
    items: [
      {
        item_id: "ESP-A1",
        item_name: "Spanish A1",
        item_category: "Spanish",
        price: 49,
        quantity: 1
      }
    ]
  }
});
```

With JavaScript and server-side tracking, they are sent as Matomo ecommerce. Turn
on ecommerce for the site in Matomo.

## Privacy

- The administration, profiles, messages, grading pages and reports are never
  tracked, because their title often holds the name of a person. Links with a
  session key, a token or a user are not tracked either.
- The title of the other pages is sent, such as the subject of a forum
  discussion. Exclude `/mod/forum/discuss.php` if your users write names there.
- Hidden custom fields, categories, sections and activities are not sent to
  those who cannot see them.
- A session opened with "Log in as" is not tracked, nor are pages in edit mode.
- If a site policy covers Matomo, the answer of each user is applied. The choice
  made on the opt-out page always wins.
- Hybrid tracking measures every visitor under the CNIL exemption, and consent
  unlocks the restricted data: campaigns, full referrers, User ID and more. It
  needs Matomo 6.1 or later, or Matomo Cloud, with the CNIL exemption and hybrid
  tracking turned on in Administration > Privacy > Compliance, and cookieless
  tracking not forced. With a site policy, users who accept it are sent with
  `setConsentGiven`, the others are still measured. With the server method, the
  requests of users who accept the policy carry `consent=1`.
- The choice of the consent mode belongs to the site. With Tag Manager, consent is
  set in the container.
- The plugin implements the Privacy API of Moodle.

## Performance

- One inline script of about 1 kB is added to the pages. Tags and custom fields are
  read from the Moodle cache.
- Reports are kept for 10 minutes, and the rest of Moodle does not wait for them.
- Server-side requests leave once the page is sent, in one call of 2 seconds at
  most, and stop for a minute when Matomo does not answer. Use PHP-FPM for this
  method: with `mod_php`, the browser waits for the end of the call.

## Extending the plugin

Another plugin can add or remove values with a hook. In its `db/hooks.php`:

```php
$callbacks = [
    [
        'hook' => \local_matomositekit\hook\page_context_built::class,
        'callback' => [\local_example\hook_callbacks::class, 'page_context_built'],
    ],
];
```

```php
public static function page_context_built(\local_matomositekit\hook\page_context_built $hook): void {
    $hook->set_value('campus', 'Paris');
}
```

## Troubleshooting

**Nothing is tracked.** Administrators are excluded by default, and so is edit
mode. Test as a student, or in a private window.

**All the courses are one page in Matomo.** Matomo excludes the `id` parameter. See
[Keep the `id` parameter](#2-keep-the-id-parameter-in-matomo).

**Top courses is empty.** Link a custom dimension to **Course short name**. With
Tag Manager, also set it in the tags of the container.

**Moodle is not allowed to call Matomo.** Moodle refuses private addresses. The
tracking code does not need them, but the reports, the server-side method and the
AI chatbots do. If your Matomo is on a private network, add this to `config.php`:

```php
$CFG->forced_plugin_settings['local_matomositekit']['allowprivatehost'] = 1;
```

**Missing pages are not counted.** The web server must send them to the error page
of Moodle. With Apache: `ErrorDocument 404 /error/index.php`.

**AI chatbots that did not come are counted.** They are recognised by the name they
give, which anyone can take.

## Development

```bash
vendor/bin/phpunit --testsuite local_matomositekit_testsuite
```

## License

GNU GPL v3 or later. Made by [Openmost](https://openmost.com). Matomo Site Kit is
not affiliated with Matomo or Moodle.
