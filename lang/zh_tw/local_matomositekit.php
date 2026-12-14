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
 * Traditional Chinese strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = '帳號事件';
$string['accountevents_desc'] = '登入、登出，以及用戶自行建立帳號：<code>login</code>、<code>logout</code>、<code>sign_up</code>。';
$string['acquisition'] = '客戶開發';
$string['activity'] = '活動';
$string['aichatbot'] = 'AI 聊天機器人';
$string['aichatbots'] = 'AI 聊天機器人';
$string['aichatbots_desc'] = 'ChatGPT、Claude、Perplexity、Gemini 或 Mistral 為其用戶讀取的網頁。它們不會執行 JavaScript，因此由 Moodle 直接通知 Matomo。需要 Matomo 5.7 或更新版本，以及網站 ID。';
$string['annotatecourse'] = '發布課程時在 Matomo 加入註解';
$string['annotation'] = '課程已發布：{$a}';
$string['annotations'] = '註解';
$string['annotations_desc'] = '發布課程時，在 Matomo 圖表中加入一則註解。需要驗證權杖。';
$string['avg_time_dom_completion'] = 'DOM 完成';
$string['avg_time_dom_processing'] = 'DOM 處理';
$string['avg_time_network'] = '網路';
$string['avg_time_on_load'] = 'on load';
$string['avg_time_server'] = '伺服器';
$string['avg_time_transfer'] = '傳輸';
$string['bouncerate'] = '跳出率';
$string['cachedef_failures'] = '失敗的 Matomo 請求';
$string['cachedef_labels'] = '課程的標籤與自訂欄位';
$string['cachedef_reports'] = '從 Matomo 讀取的報表';
$string['change'] = '與前一期間相比 {$a}';
$string['checkdisabled'] = '追蹤已停用。';
$string['checkduplicate'] = 'Web Analytics 外掛也會將訪問傳送至 Matomo。請停用該外掛的 Matomo 追蹤器，否則訪問可能被重複計算。';
$string['checkincomplete'] = '尚未設定追蹤。請輸入 Matomo 的網址，以及所選追蹤方式需要的資料。';
$string['checkok'] = '追蹤已啟用：{$a}。';
$string['cleanevents'] = '刪除未傳送到 Matomo 的舊事件';
$string['connection'] = '連接';
$string['consentmode'] = '同意';
$string['consentmode_desc'] = '訪客表示同意之前，Matomo 的處理方式。混合追蹤需要 Matomo 6.1 或更新版本，或 Matomo Cloud，並在「管理 > 隱私 > 合規」中啟用 CNIL 豁免與混合追蹤。';
$string['consentmode_disablecookies'] = '一律不使用 Cookie';
$string['consentmode_hybrid'] = '統計所有訪客，同意後取得更多資料（混合追蹤）';
$string['consentmode_none'] = '不徵求同意，直接追蹤';
$string['consentmode_requireconsent'] = '等待同意後再追蹤';
$string['consentmode_requirecookieconsent'] = '取得同意前不使用 Cookie 追蹤';
$string['consentpolicy'] = '涵蓋 Matomo 的網站政策';
$string['consentpolicy_desc'] = 'Matomo 會依照每位用戶對此政策的回覆運作。請使用選填的政策，讓用戶可以拒絕。未登入的訪客沒有回覆，因此除非以其他方式取得同意，否則不會被追蹤。使用 Tag Manager 時，會將 <code>cmp_consent_granted</code> 與 <code>cmp_consent_denied</code> 事件傳送至 dataLayer，供標籤的觸發器使用。「網站管理辦法處理器」必須設為「政策」外掛。';
$string['contactlinks'] = '電子郵件與電話連結';
$string['contactlinks_desc'] = '這些連結的點擊，不含實際的地址或號碼：<code>click_email</code>、<code>click_phone</code>。';
$string['containerid'] = '容器 ID';
$string['containerid_desc'] = '在 Matomo 中：Tag Manager > 管理容器。也可以貼上容器的網址。';
$string['course'] = '課程';
$string['coursereport'] = 'Matomo 統計';
$string['datalayer'] = 'dataLayer 的名稱';
$string['datalayer_desc'] = '選擇 <code>dataLayer</code> 即可與 Google Tag Manager 共用資料。';
$string['dimension_activity_name'] = '活動名稱';
$string['dimension_activity_tags'] = '活動標籤';
$string['dimension_activity_type'] = '活動類型';
$string['dimension_course_category'] = '課程類別';
$string['dimension_course_field'] = '課程欄位：{$a}';
$string['dimension_course_name'] = '課程全名';
$string['dimension_course_shortname'] = '課程簡稱';
$string['dimension_course_tags'] = '課程標籤';
$string['dimension_locale'] = '語言';
$string['dimension_page_type'] = '頁面類型';
$string['dimension_section_name'] = '單元名稱';
$string['dimension_tag_name'] = '標籤頁面的標籤';
$string['dimension_user_login_status'] = '登入狀態';
$string['dimension_user_role'] = '角色';
$string['dimensions'] = '自訂維度';
$string['dimensions_add'] = '新增自訂維度';
$string['dimensions_desc'] = '在 Matomo 中建立「活動維度」（管理中心 > 網站 > 自訂維度），再選擇每個維度接收的值。不論採用哪種追蹤方式，各課程的統計與熱門課程清單都需要「課程簡稱」。使用 Tag Manager 時，也請在容器的標籤中，以同名的 dataLayer 變數設定這些維度。';
$string['dimensions_duplicate'] = '每個維度 ID 與每個值只能使用一次。';
$string['dimensions_id'] = '維度 ID';
$string['dimensions_incomplete'] = '請輸入維度的 ID（數字），並選擇對應的值。';
$string['dimensions_value'] = '值';
$string['domains'] = '同一網站的其他網域';
$string['domains_desc'] = '訪問會在這些網域之間延續，例如 <code>www.example.com, moodle.example.com</code>。請以逗號分隔。';
$string['donottrack'] = '遵守「Do Not Track」';
$string['donottrack_desc'] = '不追蹤瀏覽器要求不被追蹤的訪客。';
$string['ecommerce'] = '付費選課';
$string['ecommerce_desc'] = '以「付費報名」方式販售的課程：在報名頁面傳送 <code>view_item</code>，付款後傳送 <code>purchase</code>。請在 Matomo 中為該網站啟用電子商務。';
$string['errorpages'] = '錯誤頁面';
$string['errorpages_desc'] = '不存在的頁面與遭拒的存取，以及連結到它們的頁面：<code>error_404</code>、<code>error_403</code>。';
$string['event'] = '事件';
$string['events'] = '事件';
$string['excludeadmins'] = '排除管理員';
$string['excludeadmins_desc'] = '不追蹤網站管理員。';
$string['excludedpaths'] = '排除的頁面';
$string['excludedpaths_desc'] = '每行一個路徑，<code>&#42;</code> 可代表任何文字。例如：<code>/mod/wiki/&#42;</code>。網站管理、用戶個人資料、訊息、成績與報表頁面一律不追蹤。';
$string['excludedroles'] = '排除的角色';
$string['excludedroles_desc'] = '用戶在具有這些角色的地方不會被追蹤。某門課程的教師，在其他課程中身為學生時仍會被追蹤。';
$string['exitrate'] = '離開率';
$string['heartbeat'] = '心跳計時器';
$string['heartbeat_desc'] = '兩次請求之間的秒數，用來測量訪問中最後一個網頁的停留時間。設為 0 即停用。';
$string['host'] = 'Matomo 網址';
$string['host_desc'] = 'Matomo On-Premise 或 Matomo Cloud 的網址，例如 <code>https://matomo.example.com</code>。變更此網址時，驗證權杖會被刪除。';
$string['lastdays'] = '最近 {$a} 天';
$string['learningevents'] = '學習事件';
$string['learningevents_desc'] = '用戶在課程中的動作：<code>enrol_course</code>、<code>complete_course</code>、<code>complete_activity</code>、<code>earn_badge</code>、<code>submit_assignment</code>、<code>start_quiz</code>、<code>submit_quiz</code>、<code>submit_feedback</code>、<code>create_forum_post</code>、<code>open_resource</code>。絕不傳送成績與作答內容。';
$string['limited'] = '目前只統計課程首頁。若要納入課程中的活動，管理員可以在 Matomo Site Kit 設定中填寫自訂維度「課程簡稱」。';
$string['matomositekit:viewcoursereport'] = '檢視課程的 Matomo 統計';
$string['matomositekit:viewreport'] = '檢視網站的 Matomo 統計';
$string['measurement'] = '測量';
$string['method'] = '追蹤方式';
$string['method_classic'] = 'JavaScript 追蹤程式碼';
$string['method_desc'] = '建議使用 Tag Manager：Moodle 將資料放入 dataLayer，由您的標籤決定要傳送哪些內容至 Matomo。伺服器端追蹤不使用指令碼，也不使用 Cookie，但需要驗證權杖。';
$string['method_disabled'] = '停用';
$string['method_server'] = '伺服器端（PHP）';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = '此期間沒有資料。';
$string['notconnected'] = 'Matomo Site Kit 設定中缺少網站 ID 與驗證權杖。管理員填寫後，報表就會顯示在這裡。';
$string['openmatomo'] = '開啟 Matomo';
$string['optout'] = '訪問統計選項';
$string['optoutlink'] = '拒絕追蹤連結';
$string['optoutlink_desc'] = '在頁尾加入連結，前往訪客可以拒絕統計的頁面。用戶的個人資料中一律會顯示此連結。';
$string['page'] = '網頁';
$string['pageviews'] = '瀏覽數';
$string['performance'] = '網頁效能（秒）';
$string['period'] = '期間';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = '隱私';
$string['privacy:metadata:matomo'] = '為了統計網站的使用情形，造訪的網頁與動作會傳送至網站管理員選擇的 Matomo 執行個體。';
$string['privacy:metadata:matomo:events'] = '登入、選課、完成課程或送出測驗卷等動作，不含成績與作答內容。';
$string['privacy:metadata:matomo:ip'] = 'IP 位址，Matomo 可將其匿名化。';
$string['privacy:metadata:matomo:pages'] = '所造訪網頁的網址與標題，以及所屬的課程與活動。';
$string['privacy:metadata:matomo:payments'] = '課程付款的編號、金額與貨幣。';
$string['privacy:metadata:matomo:referrer'] = '上一頁的網址，或用戶來自的網站網址。';
$string['privacy:metadata:matomo:role'] = '用戶在課程中的角色。';
$string['privacy:metadata:matomo:search'] = '在網站上搜尋的字詞。';
$string['privacy:metadata:matomo:useragent'] = '用戶的瀏覽器與語言。';
$string['privacy:metadata:matomo:userid'] = '用戶 ID 經金鑰雜湊處理後的值，僅在管理員啟用此選項時傳送。';
$string['privacy:metadata:preference'] = '用戶不在線上時記錄的動作，例如由排程任務標示為完成的課程。這些動作會在用戶下次造訪網頁時傳送至 Matomo，隨後刪除。';
$string['requests'] = '請求數';
$string['siteid'] = '網站 ID';
$string['siteid_desc'] = '在 Matomo 中：管理中心 > 網站 > 管理。使用 Tag Manager 時，僅用於報表與 AI 聊天機器人。';
$string['sitereport'] = 'Matomo 統計';
$string['sitesearch'] = '搜尋';
$string['sitesearch_desc'] = '在課程、討論區、標籤與全站搜尋中搜尋的字詞，用於 Matomo 的「站內搜尋」報表。';
$string['test'] = '測試';
$string['testblocked'] = 'Moodle 不被允許連線到 {$a}。請檢查 Moodle 的 HTTP 安全設定。如果您的 Matomo 位於私有網路，外掛的 README 檔案說明了如何允許連線。';
$string['testconnection'] = '測試連接';
$string['testexcluded'] = 'Moodle 已連接，但 Matomo 會從網址中移除「id」參數，因此無法區分不同的課程或活動。請在 Matomo 中前往「管理中心 > 網站 > 設定」，將「id」從排除參數中刪除。';
$string['testnoscript'] = '無法從 Matomo 取得 {$a}。請檢查網址，並確認容器已發布。';
$string['testok'] = 'Moodle 已連接至 Matomo 網站「{$a}」。';
$string['testscript'] = '追蹤指令碼可以使用。填寫網站 ID 與驗證權杖，即可在 Moodle 中查看報表。';
$string['testtoken'] = 'Matomo 拒絕了網站 ID 或驗證權杖。權杖需要對該網站具有「檢視」權限。原因請見 PHP 錯誤日誌。';
$string['timeonpage'] = '網頁平均停留時間';
$string['token'] = '驗證權杖';
$string['token_desc'] = '在 Matomo 中：管理中心 > 個人 > 安全性。報表與註解需要此權杖。伺服器端追蹤需要具有「編輯」權限的權杖。權杖會加密儲存於資料庫。';
$string['topactivities'] = '熱門活動';
$string['topcourses'] = '熱門課程';
$string['topcourses_dimension'] = '若要查看此清單，請在外掛設定中將一個 Matomo 自訂維度對應至「課程簡稱」。';
$string['topevents'] = '熱門事件';
$string['toppages'] = '熱門網頁';
$string['unavailable'] = 'Matomo 沒有回應。原因請見 PHP 錯誤日誌。';
$string['userid'] = '用戶 ID';
$string['userid_desc'] = '以 Moodle ID 經金鑰雜湊處理後的值，在所有裝置上識別已登入的用戶。絕不傳送姓名與電子郵件地址。但這仍屬於個人資料。';
$string['visitduration'] = '平均訪問時間';
$string['visits'] = '訪問數';
$string['visitsoverview'] = '訪問總覽';
