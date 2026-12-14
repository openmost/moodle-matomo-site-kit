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
 * Japanese strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'アカウントイベント';
$string['accountevents_desc'] = 'ログイン、ログアウト、ユーザ自身によるアカウント作成を記録します：<code>login</code>、<code>logout</code>、<code>sign_up</code>。';
$string['acquisition'] = '集客';
$string['activity'] = '活動';
$string['aichatbot'] = 'AIチャットボット';
$string['aichatbots'] = 'AIチャットボット';
$string['aichatbots_desc'] = 'ChatGPT、Claude、Perplexity、Gemini、Mistralがユーザのために読んだページを記録します。これらはJavaScriptを実行しないため、Moodleが直接Matomoに通知します。Matomo 5.7以降とサイトIDが必要です。';
$string['annotatecourse'] = 'コースの公開をMatomoのアノテーションに追加する';
$string['annotation'] = 'コース公開：{$a}';
$string['annotations'] = 'アノテーション';
$string['annotations_desc'] = 'コースが公開されたときに、Matomoのグラフにメモを追加します。認証トークンが必要です。';
$string['avg_time_dom_completion'] = 'DOM完了';
$string['avg_time_dom_processing'] = 'DOM処理';
$string['avg_time_network'] = 'ネットワーク';
$string['avg_time_on_load'] = 'ロード時';
$string['avg_time_server'] = 'サーバ';
$string['avg_time_transfer'] = '転送';
$string['bouncerate'] = '直帰率';
$string['cachedef_failures'] = '失敗したMatomoへのリクエスト';
$string['cachedef_labels'] = 'コースのタグとカスタムフィールド';
$string['cachedef_reports'] = 'Matomoから取得したレポート';
$string['change'] = '前の期間と比べて{$a}';
$string['checkdisabled'] = 'トラッキングは無効です。';
$string['checkduplicate'] = 'Web AnalyticsプラグインもMatomoにビジットを送信しています。二重に集計される可能性があるため、このプラグインのMatomoトラッカーを無効にしてください。';
$string['checkincomplete'] = 'トラッキングはまだ設定されていません。MatomoのURLと、トラッキング方法に必要な項目を入力してください。';
$string['checkok'] = 'トラッキングは有効です：{$a}。';
$string['cleanevents'] = 'Matomoに送信されなかった古いイベントを削除する';
$string['connection'] = '接続';
$string['consentmode'] = '同意';
$string['consentmode_desc'] = 'ビジターが同意する前のMatomoの動作です。ハイブリッドトラッキングには Matomo 6.1 以降または Matomo Cloud が必要で、管理 > プライバシー > コンプライアンスで CNIL 免除とハイブリッドトラッキングを有効にします。';
$string['consentmode_disablecookies'] = 'クッキーを一切使用しない';
$string['consentmode_hybrid'] = 'すべてのビジターを計測し、同意後により多くのデータを取得（ハイブリッドトラッキング）';
$string['consentmode_none'] = '同意を求めずにトラッキングする';
$string['consentmode_requireconsent'] = '同意を得てからトラッキングする';
$string['consentmode_requirecookieconsent'] = '同意を得るまでクッキーなしでトラッキングする';
$string['consentpolicy'] = 'Matomoを対象とするサイトポリシー';
$string['consentpolicy_desc'] = 'Matomoは、このポリシーに対する各ユーザの回答に従います。ユーザが拒否できるように、同意が任意のポリシーを使用してください。ログインしていないビジターは回答していないため、別の方法で同意を得ない限りトラッキングされません。Tag Managerの場合は、タグのトリガーで使えるように、<code>cmp_consent_granted</code>イベントと<code>cmp_consent_denied</code>イベントがdataLayerに送信されます。サイトポリシーハンドラに「ポリシー」プラグインを設定する必要があります。';
$string['contactlinks'] = 'メールと電話のリンク';
$string['contactlinks_desc'] = 'これらのリンクのクリックを記録します。メールアドレスや電話番号は送信されません：<code>click_email</code>、<code>click_phone</code>。';
$string['containerid'] = 'コンテナID';
$string['containerid_desc'] = 'Matomoの「Tag Manager > コンテナの管理」で確認できます。コンテナのURLを貼り付けることもできます。';
$string['course'] = 'コース';
$string['coursereport'] = 'Matomo統計';
$string['datalayer'] = 'dataLayerの名前';
$string['datalayer_desc'] = 'Google Tag Managerとデータを共有するには、<code>dataLayer</code>を選択してください。';
$string['dimension_activity_name'] = '活動名';
$string['dimension_activity_tags'] = '活動のタグ';
$string['dimension_activity_type'] = '活動の種類';
$string['dimension_course_category'] = 'コースカテゴリ';
$string['dimension_course_field'] = 'コースフィールド：{$a}';
$string['dimension_course_name'] = '長いコース名';
$string['dimension_course_shortname'] = 'コース省略名';
$string['dimension_course_tags'] = 'コースのタグ';
$string['dimension_locale'] = '言語';
$string['dimension_page_type'] = 'ページの種類';
$string['dimension_section_name'] = 'セクション名';
$string['dimension_tag_name'] = 'タグページのタグ';
$string['dimension_user_login_status'] = 'ログイン状態';
$string['dimension_user_role'] = 'ロール';
$string['dimensions'] = 'カスタムディメンション';
$string['dimensions_add'] = 'カスタムディメンションを追加する';
$string['dimensions_desc'] = 'Matomoの「管理 > ウェブサイト > カスタムディメンション」でスコープが「アクション」のカスタムディメンションを作成し、それぞれに渡す値を選択してください。「コース省略名」は、どのトラッキング方法でも、各コースの統計と上位のコースの一覧に必要です。Tag Managerの場合は、コンテナのタグでも、同じ名前のdataLayer変数を使ってディメンションを設定してください。';
$string['dimensions_duplicate'] = '同じディメンションIDや値を複数回使用することはできません。';
$string['dimensions_id'] = 'ディメンションID';
$string['dimensions_incomplete'] = 'ディメンションのIDを数字で入力し、値を選択してください。';
$string['dimensions_value'] = '値';
$string['domains'] = '同じサイトの他のドメイン';
$string['domains_desc'] = 'ドメイン間を移動してもビジットが継続します。<code>www.example.com, moodle.example.com</code>のように、カンマで区切って入力してください。';
$string['donottrack'] = '「Do Not Track」を尊重する';
$string['donottrack_desc'] = 'ブラウザでトラッキング拒否を設定しているビジターをトラッキングしません。';
$string['ecommerce'] = '有料のコース登録';
$string['ecommerce_desc'] = '「支払い時登録」で販売するコースを記録します。登録ページで<code>view_item</code>、支払い後に<code>purchase</code>を送信します。Matomoのサイト設定でeコマースを有効にしてください。';
$string['errorpages'] = 'エラーページ';
$string['errorpages_desc'] = '存在しないページとアクセスの拒否を、リンク元のページとともに記録します：<code>error_404</code>、<code>error_403</code>。';
$string['event'] = 'イベント';
$string['events'] = 'イベント';
$string['excludeadmins'] = '管理者を除外する';
$string['excludeadmins_desc'] = 'サイト管理者をトラッキングしません。';
$string['excludedpaths'] = '除外するページ';
$string['excludedpaths_desc'] = '1行に1つのパスを入力します。<code>&#42;</code>は任意の文字列を表します。例：<code>/mod/wiki/&#42;</code>。サイト管理、ユーザプロファイル、メッセージ、評定、レポートは常にトラッキングの対象外です。';
$string['excludedroles'] = '除外するロール';
$string['excludedroles_desc'] = 'ユーザは、これらのロールを持つ場所ではトラッキングされません。あるコースの教師も、学生として参加する別のコースではトラッキングされます。';
$string['exitrate'] = '離脱率';
$string['heartbeat'] = 'ハートビートタイマー';
$string['heartbeat_desc'] = 'ビジットの最後のページでの滞在時間を計測するリクエストの間隔（秒）です。0にすると無効になります。';
$string['host'] = 'MatomoのURL';
$string['host_desc'] = 'Matomo On-PremiseまたはMatomo CloudのURLです。例：<code>https://matomo.example.com</code>。このURLを変更すると、認証トークンは削除されます。';
$string['lastdays'] = '過去{$a}日間';
$string['learningevents'] = '学習イベント';
$string['learningevents_desc'] = 'ユーザがコースで行った操作を記録します：<code>enrol_course</code>、<code>complete_course</code>、<code>complete_activity</code>、<code>earn_badge</code>、<code>submit_assignment</code>、<code>start_quiz</code>、<code>submit_quiz</code>、<code>submit_feedback</code>、<code>create_forum_post</code>、<code>open_resource</code>。評定と解答は決して送信されません。';
$string['limited'] = 'コースのメインページのみが集計されています。活動も含めるには、管理者がMatomo Site Kitの設定でカスタムディメンション「コース省略名」を入力する必要があります。';
$string['matomositekit:viewcoursereport'] = 'コースのMatomo統計を表示する';
$string['matomositekit:viewreport'] = 'サイトのMatomo統計を表示する';
$string['measurement'] = '計測';
$string['method'] = 'トラッキング方法';
$string['method_classic'] = 'JavaScriptトラッキングコード';
$string['method_desc'] = 'Tag Managerを推奨します。MoodleがdataLayerに入れたデータのうち、何をMatomoに送信するかをタグで決められます。サーバサイドトラッキングはスクリプトもクッキーも使用せず、認証トークンが必要です。';
$string['method_disabled'] = '無効';
$string['method_server'] = 'サーバサイド（PHP）';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'この期間のデータはありません。';
$string['notconnected'] = 'Matomo Site Kitの設定にサイトIDと認証トークンがありません。管理者が入力すると、ここにレポートが表示されます。';
$string['openmatomo'] = 'Matomoを開く';
$string['optout'] = 'アクセス計測の設定';
$string['optoutlink'] = 'オプトアウトのリンク';
$string['optoutlink_desc'] = 'ビジターが計測を拒否できるページへのリンクをフッタに追加します。ユーザのプロファイルには常にこのリンクが表示されます。';
$string['page'] = 'ページ';
$string['pageviews'] = 'ページビュー';
$string['performance'] = 'ページのパフォーマンス（秒）';
$string['period'] = '期間';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'プライバシー';
$string['privacy:metadata:matomo'] = 'サイトの利用状況を計測するため、閲覧したページと操作が、サイトの管理者が選択したMatomoインスタンスに送信されます。';
$string['privacy:metadata:matomo:events'] = 'ログイン、コース登録、コースの完了、小テストの送信などの操作です。評定と解答は含まれません。';
$string['privacy:metadata:matomo:ip'] = 'IPアドレスです。Matomoで匿名化できます。';
$string['privacy:metadata:matomo:pages'] = '閲覧したページのアドレスとタイトル、およびそのコースと活動です。';
$string['privacy:metadata:matomo:payments'] = 'コースの支払いの番号、金額、通貨。';
$string['privacy:metadata:matomo:referrer'] = '直前のページ、またはユーザの参照元サイトのアドレス。';
$string['privacy:metadata:matomo:role'] = 'コースでのユーザのロールです。';
$string['privacy:metadata:matomo:search'] = 'サイト内で検索された語句。';
$string['privacy:metadata:matomo:useragent'] = 'ユーザのブラウザと言語です。';
$string['privacy:metadata:matomo:userid'] = 'ユーザIDの鍵付きハッシュです。管理者がこのオプションを有効にした場合に送信されます。';
$string['privacy:metadata:preference'] = 'スケジュールタスクによるコースの完了など、ユーザの不在中に記録された操作です。ユーザが次にページを開いたときにMatomoに送信され、その後削除されます。';
$string['requests'] = 'リクエスト';
$string['siteid'] = 'サイトID';
$string['siteid_desc'] = 'Matomoの「管理 > ウェブサイト > 管理」で確認できます。Tag Managerの場合は、レポートとAIチャットボットにのみ使用されます。';
$string['sitereport'] = 'Matomo統計';
$string['sitesearch'] = '検索';
$string['sitesearch_desc'] = 'コース、フォーラム、タグ、グローバル検索で検索された語句を、Matomoの「サイト検索」レポートに記録します。';
$string['test'] = 'テスト';
$string['testblocked'] = 'Moodleから {$a} への接続が許可されていません。MoodleのHTTPセキュリティ設定を確認してください。Matomoがプライベートネットワークにある場合は、プラグインのREADMEファイルに許可する方法が記載されています。';
$string['testconnection'] = '接続をテストする';
$string['testexcluded'] = 'Moodleは接続されていますが、MatomoがURLから「id」パラメータを取り除いているため、コースや活動を区別できません。Matomoの「管理 > ウェブサイト > 設定」で、除外パラメータから「id」を削除してください。';
$string['testnoscript'] = 'Matomoから{$a}を取得できません。URLが正しいこと、コンテナが公開されていることを確認してください。';
$string['testok'] = 'MoodleはMatomoのサイト「{$a}」に接続されています。';
$string['testscript'] = 'トラッキングスクリプトは利用可能です。Moodleでレポートを表示するには、サイトIDと認証トークンを入力してください。';
$string['testtoken'] = 'サイトIDまたは認証トークンがMatomoに拒否されました。トークンには、このサイトの「ビュー」（閲覧）権限が必要です。原因はPHPのエラーログで確認できます。';
$string['timeonpage'] = '平均ページ滞在時間';
$string['token'] = '認証トークン';
$string['token_desc'] = 'Matomoの「管理 > 個人用 > セキュリティ」で作成します。レポートとアノテーションに必要です。サーバサイドトラッキングには、「記入」（書き込み）権限を持つトークンが必要です。トークンは暗号化してデータベースに保存されます。';
$string['topactivities'] = '上位の活動';
$string['topcourses'] = '上位のコース';
$string['topcourses_dimension'] = 'この一覧を表示するには、プラグインの設定でMatomoのカスタムディメンションに「コース省略名」を割り当ててください。';
$string['topevents'] = '上位のイベント';
$string['toppages'] = '上位のページ';
$string['unavailable'] = 'Matomoから応答がありませんでした。原因はPHPのエラーログで確認できます。';
$string['userid'] = 'ユーザID';
$string['userid_desc'] = 'MoodleのIDの鍵付きハッシュを使って、ログインユーザをすべてのデバイスで識別します。氏名とメールアドレスは決して送信されません。ただし、このハッシュも個人データにあたります。';
$string['visitduration'] = 'ビジットの平均滞在時間';
$string['visits'] = 'ビジット';
$string['visitsoverview'] = 'ビジットの概観';
