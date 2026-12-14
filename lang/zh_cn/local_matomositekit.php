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
 * Simplified Chinese strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = '帐户事件';
$string['accountevents_desc'] = '登录、退出登录以及用户自行注册帐户：<code>login</code>、<code>logout</code>、<code>sign_up</code>。';
$string['acquisition'] = '获客分析';
$string['activity'] = '活动';
$string['aichatbot'] = 'AI 聊天机器人';
$string['aichatbots'] = 'AI 聊天机器人';
$string['aichatbots_desc'] = 'ChatGPT、Claude、Perplexity、Gemini 或 Mistral 为其用户读取的页面。它们不运行 JavaScript，因此由 Moodle 直接通知 Matomo。需要 Matomo 5.7 或更高版本以及网站 ID。';
$string['annotatecourse'] = '发布课程时在 Matomo 中添加备注';
$string['annotation'] = '课程已发布：{$a}';
$string['annotations'] = '备注';
$string['annotations_desc'] = '发布课程时，在 Matomo 图表中添加一条备注。需要验证令牌。';
$string['avg_time_dom_completion'] = 'DOM 完成';
$string['avg_time_dom_processing'] = 'DOM 处理';
$string['avg_time_network'] = '网络';
$string['avg_time_on_load'] = '加载';
$string['avg_time_server'] = '服务器';
$string['avg_time_transfer'] = '传输';
$string['bouncerate'] = '跳出率';
$string['cachedef_failures'] = '失败的 Matomo 请求';
$string['cachedef_labels'] = '课程的标签和自定义字段';
$string['cachedef_reports'] = '从 Matomo 读取的报表';
$string['change'] = '与上一时间段相比 {$a}';
$string['checkdisabled'] = '跟踪已停用。';
$string['checkduplicate'] = 'Web Analytics 插件也在向 Matomo 发送访问数据。请停用该插件的 Matomo 跟踪器，否则访问可能被重复计算。';
$string['checkincomplete'] = '尚未配置跟踪。请输入 Matomo 的 URL 以及所选跟踪方式需要的信息。';
$string['checkok'] = '跟踪已启用：{$a}。';
$string['cleanevents'] = '删除未发送到 Matomo 的旧事件';
$string['connection'] = '连接';
$string['consentmode'] = '同意';
$string['consentmode_desc'] = '访客表示同意之前，Matomo 如何处理。混合跟踪需要 Matomo 6.1 或更高版本，或 Matomo Cloud，并在“管理 > 隐私 > 合规”中启用 CNIL 豁免和混合跟踪。';
$string['consentmode_disablecookies'] = '从不使用 Cookie';
$string['consentmode_hybrid'] = '统计所有访客，同意后获得更多数据（混合跟踪）';
$string['consentmode_none'] = '不征求同意，直接跟踪';
$string['consentmode_requireconsent'] = '等待同意后再跟踪';
$string['consentmode_requirecookieconsent'] = '获得同意前不使用 Cookie 跟踪';
$string['consentpolicy'] = '涵盖 Matomo 的网站政策';
$string['consentpolicy_desc'] = 'Matomo 遵循每位用户对此政策的答复。请使用可选的政策，以便用户可以拒绝。未登录的访客没有作出答复，因此除非通过其他方式获得同意，否则不会被跟踪。使用 Tag Manager 时，会向 dataLayer 发送 <code>cmp_consent_granted</code> 和 <code>cmp_consent_denied</code> 事件，供标签的触发器使用。需要将“政策”插件设为网站政策处理器。';
$string['contactlinks'] = '电子邮件和电话链接';
$string['contactlinks_desc'] = '对这些链接的点击，不包含具体的地址或号码：<code>click_email</code>、<code>click_phone</code>。';
$string['containerid'] = '容器 ID';
$string['containerid_desc'] = '在 Matomo 中：Tag Manager > 管理容器。也可以粘贴容器的 URL。';
$string['course'] = '课程';
$string['coursereport'] = 'Matomo 统计';
$string['datalayer'] = 'dataLayer 的名称';
$string['datalayer_desc'] = '选择 <code>dataLayer</code> 可与 Google Tag Manager 共用数据。';
$string['dimension_activity_name'] = '活动名称';
$string['dimension_activity_tags'] = '活动标签';
$string['dimension_activity_type'] = '活动类型';
$string['dimension_course_category'] = '课程类别';
$string['dimension_course_field'] = '课程字段：{$a}';
$string['dimension_course_name'] = '课程全称';
$string['dimension_course_shortname'] = '课程简称';
$string['dimension_course_tags'] = '课程标签';
$string['dimension_locale'] = '语言';
$string['dimension_page_type'] = '页面类型';
$string['dimension_section_name'] = '小节名';
$string['dimension_tag_name'] = '标签页面的标签';
$string['dimension_user_login_status'] = '登录状态';
$string['dimension_user_role'] = '角色';
$string['dimensions'] = '自定义维度';
$string['dimensions_add'] = '添加自定义维度';
$string['dimensions_desc'] = '在 Matomo 中创建“动作维度”（管理 > 网站 > 自定义维度），然后选择每个维度接收的值。无论使用哪种跟踪方式，各课程的统计和热门课程列表都需要“课程简称”。使用 Tag Manager 时，还需在容器的标签中用同名的 dataLayer 变量设置这些维度。';
$string['dimensions_duplicate'] = '每个维度 ID 和每个值只能使用一次。';
$string['dimensions_id'] = '维度 ID';
$string['dimensions_incomplete'] = '请输入维度的 ID（数字），并选择对应的值。';
$string['dimensions_value'] = '值';
$string['domains'] = '同一网站的其他域名';
$string['domains_desc'] = '访问会在这些域名之间延续，例如 <code>www.example.com, moodle.example.com</code>。请用逗号分隔。';
$string['donottrack'] = '遵守“Do Not Track”';
$string['donottrack_desc'] = '不跟踪浏览器要求不被跟踪的访客。';
$string['ecommerce'] = '付费选课';
$string['ecommerce_desc'] = '通过“付费报名”方式出售的课程：在报名页面发送 <code>view_item</code>，付款后发送 <code>purchase</code>。请在 Matomo 中为该网站启用电子商务。';
$string['errorpages'] = '错误页面';
$string['errorpages_desc'] = '不存在的页面和被拒绝的访问，以及链接到它们的页面：<code>error_404</code>、<code>error_403</code>。';
$string['event'] = '事件';
$string['events'] = '事件';
$string['excludeadmins'] = '排除管理员';
$string['excludeadmins_desc'] = '不跟踪网站管理员。';
$string['excludedpaths'] = '排除的页面';
$string['excludedpaths_desc'] = '每行一个路径，<code>&#42;</code> 可代替任意文本。例如：<code>/mod/wiki/&#42;</code>。网站管理、用户个人档案、消息、成绩和报表页面从不跟踪。';
$string['excludedroles'] = '排除的角色';
$string['excludedroles_desc'] = '用户在拥有这些角色的地方不会被跟踪。某门课程的教师在其他课程中作为学生时，仍会被跟踪。';
$string['exitrate'] = '退出率';
$string['heartbeat'] = '心跳计时器';
$string['heartbeat_desc'] = '两次请求之间的秒数，用于测量访问中最后一个页面的停留时间。设为 0 则停用。';
$string['host'] = 'Matomo URL';
$string['host_desc'] = 'Matomo On-Premise 或 Matomo Cloud 的地址，例如 <code>https://matomo.example.com</code>。更改此 URL 时，验证令牌会被删除。';
$string['lastdays'] = '最近 {$a} 天';
$string['learningevents'] = '学习事件';
$string['learningevents_desc'] = '用户在课程中的操作：<code>enrol_course</code>、<code>complete_course</code>、<code>complete_activity</code>、<code>earn_badge</code>、<code>submit_assignment</code>、<code>start_quiz</code>、<code>submit_quiz</code>、<code>submit_feedback</code>、<code>create_forum_post</code>、<code>open_resource</code>。绝不发送成绩和答案。';
$string['limited'] = '目前只统计课程主页。如需包含课程中的活动，管理员可以在 Matomo Site Kit 设置中填写自定义维度“课程简称”。';
$string['matomositekit:viewcoursereport'] = '查看课程的 Matomo 统计';
$string['matomositekit:viewreport'] = '查看网站的 Matomo 统计';
$string['measurement'] = '测量';
$string['method'] = '跟踪方式';
$string['method_classic'] = 'JavaScript 跟踪代码';
$string['method_desc'] = '推荐使用 Tag Manager：Moodle 将数据放入 dataLayer，由您的标签决定向 Matomo 发送哪些内容。服务端跟踪既不使用脚本也不使用 Cookie，但需要验证令牌。';
$string['method_disabled'] = '停用';
$string['method_server'] = '服务端（PHP）';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = '此时间段没有数据。';
$string['notconnected'] = 'Matomo Site Kit 设置中缺少网站 ID 和验证令牌。管理员填写后，报表将显示在此处。';
$string['openmatomo'] = '打开 Matomo';
$string['optout'] = '访问统计选项';
$string['optoutlink'] = '退出跟踪链接';
$string['optoutlink_desc'] = '在页脚添加一个链接，指向访客可以拒绝统计的页面。用户的个人档案中始终显示此链接。';
$string['page'] = '页面';
$string['pageviews'] = '页面浏览量';
$string['performance'] = '页面性能（秒）';
$string['period'] = '时间段';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = '隐私';
$string['privacy:metadata:matomo'] = '为统计网站的访问情况，访问的页面和操作会发送到网站管理员选择的 Matomo 实例。';
$string['privacy:metadata:matomo:events'] = '登录、选课、完成课程或提交测验等操作，不包含成绩和答案。';
$string['privacy:metadata:matomo:ip'] = 'IP 地址，Matomo 可以对其进行匿名处理。';
$string['privacy:metadata:matomo:pages'] = '所访问页面的地址和标题，以及所属的课程和活动。';
$string['privacy:metadata:matomo:payments'] = '课程付款的编号、金额和货币。';
$string['privacy:metadata:matomo:referrer'] = '上一个页面的地址，或用户来自的网站的地址。';
$string['privacy:metadata:matomo:role'] = '用户在课程中的角色。';
$string['privacy:metadata:matomo:search'] = '在网站上搜索的词语。';
$string['privacy:metadata:matomo:useragent'] = '用户的浏览器和语言。';
$string['privacy:metadata:matomo:userid'] = '使用密钥计算的用户 ID 哈希值，仅在管理员启用此选项时发送。';
$string['privacy:metadata:preference'] = '用户不在线时记录的操作，例如由计划任务标记为完成的课程。这些操作会在用户下次访问页面时发送到 Matomo，然后删除。';
$string['requests'] = '请求';
$string['siteid'] = '网站 ID';
$string['siteid_desc'] = '在 Matomo 中：管理 > 网站 > 管理。使用 Tag Manager 时，仅用于报表和 AI 聊天机器人。';
$string['sitereport'] = 'Matomo 统计';
$string['sitesearch'] = '搜索';
$string['sitesearch_desc'] = '在课程、讨论区、标签和全站搜索中搜索的词语，用于 Matomo 的“站内搜索”报表。';
$string['test'] = '测试';
$string['testblocked'] = 'Moodle 不被允许访问 {$a}。请检查 Moodle 的 HTTP 安全设置。如果您的 Matomo 位于专用网络中，插件的 README 文件说明了如何允许访问。';
$string['testconnection'] = '测试连接';
$string['testexcluded'] = 'Moodle 已连接，但 Matomo 会从 URL 中移除“id”参数，因此无法区分不同的课程或活动。请在 Matomo 中前往“管理 > 网站 > 设置”，将“id”从排除参数中删除。';
$string['testnoscript'] = '无法从 Matomo 获取 {$a}。请检查 URL，并确认容器已发布。';
$string['testok'] = 'Moodle 已连接到 Matomo 网站“{$a}”。';
$string['testscript'] = '跟踪脚本可用。填写网站 ID 和验证令牌，即可在 Moodle 中查看报表。';
$string['testtoken'] = 'Matomo 拒绝了网站 ID 或验证令牌。令牌需要对该网站具有“查看”权限。原因见 PHP 错误日志。';
$string['timeonpage'] = '页面平均停留时间';
$string['token'] = '验证令牌';
$string['token_desc'] = '在 Matomo 中：管理 > 个人 > 安全。报表和备注需要此令牌。服务端跟踪需要具有“编辑”权限的令牌。令牌在数据库中加密保存。';
$string['topactivities'] = '热门活动';
$string['topcourses'] = '热门课程';
$string['topcourses_dimension'] = '如需查看此列表，请在插件设置中将一个 Matomo 自定义维度关联到“课程简称”。';
$string['topevents'] = '热门事件';
$string['toppages'] = '热门页面';
$string['unavailable'] = 'Matomo 没有响应。原因见 PHP 错误日志。';
$string['userid'] = '用户 ID';
$string['userid_desc'] = '通过使用密钥计算的 Moodle ID 哈希值，在所有设备上识别已登录用户。绝不发送姓名和电子邮件地址。但这仍属于个人数据。';
$string['visitduration'] = '平均访问时长';
$string['visits'] = '访问';
$string['visitsoverview'] = '访客概览';
