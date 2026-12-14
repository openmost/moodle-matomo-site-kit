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
 * Arabic strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'أحداث الحساب';
$string['accountevents_desc'] = 'تسجيل الدخول والخروج والحسابات التي ينشئها أصحابها: <code>login</code>، <code>logout</code>، <code>sign_up</code>.';
$string['acquisition'] = 'الاستحواذ';
$string['activity'] = 'النشاط';
$string['aichatbot'] = 'روبوت الدردشة';
$string['aichatbots'] = 'روبوتات الدردشة بالذكاء الاصطناعي';
$string['aichatbots_desc'] = 'الصفحات التي يقرؤها ChatGPT أو Claude أو Perplexity أو Gemini أو Mistral لصالح مستخدميها. لا تشغّل هذه الروبوتات JavaScript، لذا يتولى Moodle بنفسه إبلاغ Matomo. يتطلب Matomo 5.7 أو أحدث ومعرّف الموقع.';
$string['annotatecourse'] = 'إضافة نشر المقرر إلى توضيحات Matomo';
$string['annotation'] = 'نُشر المقرر: {$a}';
$string['annotations'] = 'التوضيحات';
$string['annotations_desc'] = 'إضافة ملاحظة إلى الرسوم البيانية في Matomo عند نشر مقرر. يتطلب رمز المصادقة.';
$string['avg_time_dom_completion'] = 'اكتمال DOM';
$string['avg_time_dom_processing'] = 'معالجة DOM';
$string['avg_time_network'] = 'الشبكة';
$string['avg_time_on_load'] = 'عند التحميل';
$string['avg_time_server'] = 'الخادم';
$string['avg_time_transfer'] = 'النقل';
$string['bouncerate'] = 'معدل الارتداد';
$string['cachedef_failures'] = 'الطلبات الفاشلة إلى Matomo';
$string['cachedef_labels'] = 'وسوم المقررات وحقولها المخصصة';
$string['cachedef_reports'] = 'التقارير المقروءة من Matomo';
$string['change'] = '{$a} مقارنةً بالفترة السابقة';
$string['checkdisabled'] = 'التتبع معطل.';
$string['checkduplicate'] = 'ترسل إضافة Web Analytics الزيارات إلى Matomo أيضًا. عطّل تتبع Matomo فيها، وإلا فقد تُحتسب الزيارات مرتين.';
$string['checkincomplete'] = 'لم تتم تهيئة التتبع بعد. أدخل رابط Matomo والبيانات التي تتطلبها طريقة التتبع.';
$string['checkok'] = 'التتبع مفعّل: {$a}.';
$string['cleanevents'] = 'حذف الأحداث القديمة التي لم تُرسل إلى Matomo';
$string['connection'] = 'الاتصال';
$string['consentmode'] = 'الموافقة';
$string['consentmode_desc'] = 'ما يفعله Matomo قبل أن يعطي الزائر موافقته. يتطلب التتبع الهجين Matomo 6.1 أو أحدث، أو Matomo Cloud، مع تفعيل إعفاء CNIL والتتبع الهجين في الإدارة > الخصوصية > الامتثال.';
$string['consentmode_disablecookies'] = 'عدم استعمال ملفات تعريف الارتباط إطلاقًا';
$string['consentmode_hybrid'] = 'قياس جميع الزوار، مع بيانات أكثر بعد الموافقة (التتبع الهجين)';
$string['consentmode_none'] = 'التتبع دون طلب الموافقة';
$string['consentmode_requireconsent'] = 'انتظار الموافقة قبل التتبع';
$string['consentmode_requirecookieconsent'] = 'التتبع دون ملفات تعريف الارتباط حتى الحصول على الموافقة';
$string['consentpolicy'] = 'سياسة الموقع التي تشمل Matomo';
$string['consentpolicy_desc'] = 'يلتزم Matomo برد كل مستخدم على هذه السياسة. استعمل سياسة اختيارية ليتمكن المستخدمون من رفضها. الزوار الذين لم يسجلوا دخولهم لم يردوا عليها، لذا لا يتم تتبعهم دون موافقة أخرى. مع Tag Manager، يُرسَل الحدثان <code>cmp_consent_granted</code> و<code>cmp_consent_denied</code> إلى dataLayer لتستعملهما مشغّلات وسومك. يتطلب اختيار إضافة «السياسات» معالجًا لسياسة الموقع.';
$string['contactlinks'] = 'روابط البريد الإلكتروني والهاتف';
$string['contactlinks_desc'] = 'النقرات على هذه الروابط، دون العنوان أو الرقم: <code>click_email</code>، <code>click_phone</code>.';
$string['containerid'] = 'معرّف الحاوية';
$string['containerid_desc'] = 'في Matomo: Tag Manager > إدارة الحاويات (Manage containers). يمكنك لصق رابط الحاوية.';
$string['course'] = 'المقرر';
$string['coursereport'] = 'إحصائيات Matomo';
$string['datalayer'] = 'اسم dataLayer';
$string['datalayer_desc'] = 'اختر <code>dataLayer</code> لمشاركة البيانات مع Google Tag Manager.';
$string['dimension_activity_name'] = 'اسم النشاط';
$string['dimension_activity_tags'] = 'وسوم النشاط';
$string['dimension_activity_type'] = 'نوع النشاط';
$string['dimension_course_category'] = 'تصنيف المقرر';
$string['dimension_course_field'] = 'حقل المقرر: {$a}';
$string['dimension_course_name'] = 'الاسم الكامل للمقرر';
$string['dimension_course_shortname'] = 'الاسم المختصر للمقرر';
$string['dimension_course_tags'] = 'وسوم المقرر';
$string['dimension_locale'] = 'اللغة';
$string['dimension_page_type'] = 'نوع الصفحة';
$string['dimension_section_name'] = 'اسم القسم';
$string['dimension_tag_name'] = 'وسم صفحة الوسم';
$string['dimension_user_login_status'] = 'حالة تسجيل الدخول';
$string['dimension_user_role'] = 'الدور';
$string['dimensions'] = 'الأبعاد المخصصة';
$string['dimensions_add'] = 'إضافة بُعد مخصص';
$string['dimensions_desc'] = 'أنشئ في Matomo أبعادًا مخصصة بنطاق الإجراء (Action) من: الإدارة > المواقع > الأبعاد المخصصة (Custom Dimensions)، ثم اختر القيمة التي يستقبلها كل منها. «الاسم المختصر للمقرر» ضروري لإحصائيات كل مقرر ولقائمة أهم المقررات، مع جميع طرق التتبع. مع Tag Manager، حدّد الأبعاد أيضًا في وسوم حاويتك، من متغيرات dataLayer التي تحمل الاسم نفسه.';
$string['dimensions_duplicate'] = 'استعمل كل معرّف بُعد وكل قيمة مرة واحدة فقط.';
$string['dimensions_id'] = 'معرّف البُعد';
$string['dimensions_incomplete'] = 'أدخل معرّف البُعد، وهو رقم، واختر قيمته.';
$string['dimensions_value'] = 'القيمة';
$string['domains'] = 'النطاقات الأخرى للموقع نفسه';
$string['domains_desc'] = 'تستمر الزيارات من نطاق إلى آخر، مثل <code>www.example.com, moodle.example.com</code>. افصل بينها بفواصل إنجليزية (,).';
$string['donottrack'] = 'احترام "Do Not Track"';
$string['donottrack_desc'] = 'عدم تتبع الزوار الذين يطلب متصفحهم ذلك.';
$string['ecommerce'] = 'الانضمام المدفوع';
$string['ecommerce_desc'] = 'المقررات المبيعة بطريقة «الانضمام عند الدفع المالي»: <code>view_item</code> في صفحة الانضمام، ثم <code>purchase</code>. فعّل التجارة الإلكترونية للموقع في Matomo.';
$string['errorpages'] = 'صفحات الخطأ';
$string['errorpages_desc'] = 'الصفحات غير الموجودة ومحاولات الوصول المرفوضة، مع الصفحة التي أدت إليها: <code>error_404</code>، <code>error_403</code>.';
$string['event'] = 'الحدث';
$string['events'] = 'الأحداث';
$string['excludeadmins'] = 'استثناء المشرفين';
$string['excludeadmins_desc'] = 'عدم تتبع مشرفي الموقع.';
$string['excludedpaths'] = 'الصفحات المستثناة';
$string['excludedpaths_desc'] = 'مسار واحد في كل سطر، والرمز <code>&#42;</code> يحل محل أي نص. مثال: <code>/mod/wiki/&#42;</code>. لا يتم أبدًا تتبع صفحات الإدارة والملفات الشخصية للمستخدمين والرسائل والتقديرات والتقارير.';
$string['excludedroles'] = 'الأدوار المستثناة';
$string['excludedroles_desc'] = 'لا يتم تتبع المستخدمين حيث يكون لهم أحد هذه الأدوار. فمن كان معلمًا في مقرر يستمر تتبعه في مقرر آخر هو طالب فيه.';
$string['exitrate'] = 'معدل الخروج';
$string['heartbeat'] = 'مؤقت heartbeat';
$string['heartbeat_desc'] = 'عدد الثواني بين كل طلبين يقيسان الوقت المستغرق في الصفحة الأخيرة من الزيارة. القيمة 0 تعطّله.';
$string['host'] = 'رابط Matomo';
$string['host_desc'] = 'Matomo On-Premise أو Matomo Cloud، مثل <code>https://matomo.example.com</code>. يُحذف رمز المصادقة عند تغيير هذا الرابط.';
$string['lastdays'] = 'الأيام الـ{$a} الأخيرة';
$string['learningevents'] = 'أحداث التعلم';
$string['learningevents_desc'] = 'ما يفعله المستخدمون في مقرراتهم: <code>enrol_course</code>، <code>complete_course</code>، <code>complete_activity</code>، <code>earn_badge</code>، <code>submit_assignment</code>، <code>start_quiz</code>، <code>submit_quiz</code>، <code>submit_feedback</code>، <code>create_forum_post</code>، <code>open_resource</code>. لا تُرسَل التقديرات ولا الإجابات أبدًا.';
$string['limited'] = 'لا تُحتسب سوى الصفحة الرئيسية للمقرر. لإضافة نشاطاته، يمكن لأحد المشرفين إدخال البُعد المخصص «الاسم المختصر للمقرر» في إعدادات Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'معاينة إحصائيات Matomo الخاصة بمقرر';
$string['matomositekit:viewreport'] = 'معاينة إحصائيات Matomo الخاصة بالموقع';
$string['measurement'] = 'القياس';
$string['method'] = 'طريقة التتبع';
$string['method_classic'] = 'كود تتبع JavaScript';
$string['method_desc'] = 'نوصي باستعمال Tag Manager: وسومك هي التي تحدد ما يُرسَل إلى Matomo، انطلاقًا من البيانات التي يضعها Moodle في dataLayer. أما التتبع من جهة الخادم فلا يستعمل أي سكربت أو ملف تعريف ارتباط، ويتطلب رمز المصادقة.';
$string['method_disabled'] = 'معطل';
$string['method_server'] = 'من جهة الخادم (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'لا توجد بيانات لهذه الفترة.';
$string['notconnected'] = 'معرّف الموقع ورمز المصادقة غير موجودين في إعدادات Matomo Site Kit. ستظهر التقارير هنا بعد أن يضيفهما أحد المشرفين.';
$string['openmatomo'] = 'فتح Matomo';
$string['optout'] = 'خيارات قياس الزيارات';
$string['optoutlink'] = 'رابط رفض التتبع';
$string['optoutlink_desc'] = 'إضافة رابط في تذييل الصفحة إلى الصفحة التي يمكن للزوار فيها الاعتراض على القياس. ويبقى الرابط متاحًا دائمًا في الملف الشخصي للمستخدم.';
$string['page'] = 'الصفحة';
$string['pageviews'] = 'مشاهدات الصفحات';
$string['performance'] = 'أداء الصفحات (بالثواني)';
$string['period'] = 'الفترة';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'الخصوصية';
$string['privacy:metadata:matomo'] = 'تُرسَل الصفحات والإجراءات إلى نسخة Matomo التي اختارها مشرف الموقع، لقياس زيارات الموقع.';
$string['privacy:metadata:matomo:events'] = 'إجراءات مثل تسجيل الدخول أو الانضمام إلى مقرر أو إكماله أو تسليم اختبار، دون التقديرات أو الإجابات.';
$string['privacy:metadata:matomo:ip'] = 'عنوان IP، ويمكن أن يُخفي Matomo هويته.';
$string['privacy:metadata:matomo:pages'] = 'روابط الصفحات التي تمت زيارتها وعناوينها، مع المقرر والنشاط التابعة لهما.';
$string['privacy:metadata:matomo:payments'] = 'رقم المدفوعات الخاصة بمقرر ومبلغها وعملتها.';
$string['privacy:metadata:matomo:referrer'] = 'عنوان الصفحة السابقة، أو الموقع الذي جاء منه المستخدم.';
$string['privacy:metadata:matomo:role'] = 'دور المستخدم في المقرر.';
$string['privacy:metadata:matomo:search'] = 'الكلمات التي جرى البحث عنها في الموقع.';
$string['privacy:metadata:matomo:useragent'] = 'متصفح المستخدم ولغته.';
$string['privacy:metadata:matomo:userid'] = 'بصمة (hash) لمعرّف المستخدم محسوبة بمفتاح سري، إذا فعّل المشرف هذا الخيار.';
$string['privacy:metadata:preference'] = 'الإجراءات المسجلة في غياب المستخدم، مثل مقرر سجّلت مهمة مجدولة إكماله. تُرسَل إلى Matomo مع الصفحة التالية التي يزورها المستخدم، ثم تُحذف.';
$string['requests'] = 'الطلبات';
$string['siteid'] = 'معرّف الموقع';
$string['siteid_desc'] = 'في Matomo: الإدارة > المواقع > إدارة (Manage). مع Tag Manager، لا يُستعمل إلا للتقارير وروبوتات الدردشة بالذكاء الاصطناعي.';
$string['sitereport'] = 'إحصائيات Matomo';
$string['sitesearch'] = 'عمليات البحث';
$string['sitesearch_desc'] = 'الكلمات التي يُبحث عنها في المقررات والمنتديات والوسوم والبحث العمومي، لتقارير «بحث الموقع» في Matomo.';
$string['test'] = 'اختبار';
$string['testblocked'] = 'لا يُسمح لـ Moodle بالاتصال بـ {$a}. تحقق من إعدادات أمان HTTP في Moodle. إذا كان Matomo على شبكة خاصة، فإن ملف README الخاص بالإضافة يشرح كيفية السماح بذلك.';
$string['testconnection'] = 'اختبار الاتصال';
$string['testexcluded'] = 'تم ربط Moodle، لكن Matomo يحذف المعلمة "id" من الروابط، فلا يستطيع التمييز بين مقرر وآخر أو بين نشاط وآخر. في Matomo، انتقل إلى الإدارة > المواقع > الإعدادات وأزل "id" من المعلمات المستثناة.';
$string['testnoscript'] = 'لا يوفر Matomo الملف {$a}. تحقق من الرابط ومن أن الحاوية منشورة.';
$string['testok'] = 'تم ربط Moodle بالموقع «{$a}» في Matomo.';
$string['testscript'] = 'سكربت التتبع متاح. أضف معرّف الموقع ورمز المصادقة لعرض التقارير في Moodle.';
$string['testtoken'] = 'رفض Matomo معرّف الموقع أو رمز المصادقة. يحتاج الرمز إلى صلاحية «مشاهدة» على هذا الموقع. تجد السبب في سجل أخطاء PHP.';
$string['timeonpage'] = 'متوسط الزمن على الصفحة';
$string['token'] = 'رمز المصادقة';
$string['token_desc'] = 'في Matomo: الإدارة > شخصي (Personal) > الأمن. مطلوب للتقارير والتوضيحات. ويتطلب التتبع من جهة الخادم رمزًا له صلاحية الكتابة (Write). يُحفظ الرمز مشفرًا في قاعدة البيانات.';
$string['topactivities'] = 'أهم النشاطات';
$string['topcourses'] = 'أهم المقررات';
$string['topcourses_dimension'] = 'لعرض هذه القائمة، اربط بُعدًا مخصصًا في Matomo بالقيمة «الاسم المختصر للمقرر» في إعدادات الإضافة.';
$string['topevents'] = 'أهم الأحداث';
$string['toppages'] = 'أهم الصفحات';
$string['unavailable'] = 'لم يستجب Matomo. تجد السبب في سجل أخطاء PHP.';
$string['userid'] = 'معرّف المستخدم';
$string['userid_desc'] = 'التعرف على المستخدمين المسجلين دخولهم على جميع أجهزتهم، ببصمة (hash) لمعرّفهم في Moodle محسوبة بمفتاح سري. لا يُرسَل أبدًا اسمهم ولا عنوان بريدهم الإلكتروني. ومع ذلك تبقى هذه بيانات شخصية.';
$string['visitduration'] = 'متوسط زمن الزيارة';
$string['visits'] = 'الزيارات';
$string['visitsoverview'] = 'نظرة عامة على الزيارات';
