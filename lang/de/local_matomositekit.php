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
 * German strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Ereignisse zum Nutzerkonto';
$string['accountevents_desc'] = 'Anmeldungen, Abmeldungen und selbst angelegte Nutzerkonten: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Akquisition';
$string['activity'] = 'Aktivität';
$string['aichatbot'] = 'KI-Chatbot';
$string['aichatbots'] = 'KI-Chatbots';
$string['aichatbots_desc'] = 'Seiten, die ChatGPT, Claude, Perplexity, Gemini oder Mistral für ihre Nutzer/innen lesen. Diese Chatbots führen kein JavaScript aus, daher meldet Moodle die Aufrufe selbst an Matomo. Erfordert Matomo 5.7 oder neuer und die Website-ID.';
$string['annotatecourse'] = 'Veröffentlichten Kurs in den Matomo-Anmerkungen vermerken';
$string['annotation'] = 'Kurs veröffentlicht: {$a}';
$string['annotations'] = 'Anmerkungen';
$string['annotations_desc'] = 'Die Matomo-Diagramme mit einer Anmerkung versehen, wenn ein Kurs veröffentlicht wird. Erfordert das Auth-Token.';
$string['avg_time_dom_completion'] = 'DOM-Vervollständigung';
$string['avg_time_dom_processing'] = 'DOM-Verarbeitung';
$string['avg_time_network'] = 'Netzwerk';
$string['avg_time_on_load'] = 'Load-Event';
$string['avg_time_server'] = 'Server';
$string['avg_time_transfer'] = 'Übertragung';
$string['bouncerate'] = 'Absprungrate';
$string['cachedef_failures'] = 'Fehlgeschlagene Anfragen an Matomo';
$string['cachedef_labels'] = 'Tags und nutzerdefinierte Felder der Kurse';
$string['cachedef_reports'] = 'Aus Matomo gelesene Berichte';
$string['change'] = '{$a} gegenüber dem vorherigen Zeitraum';
$string['checkdisabled'] = 'Das Tracking ist deaktiviert.';
$string['checkduplicate'] = 'Das Plugin „Web Analytics“ sendet ebenfalls Besuche an Matomo. Deaktivieren Sie dort den Matomo-Tracker, sonst werden Besuche möglicherweise doppelt gezählt.';
$string['checkincomplete'] = 'Das Tracking ist noch nicht konfiguriert. Geben Sie die Matomo-URL und die Angaben für die gewählte Tracking-Methode ein.';
$string['checkok'] = 'Das Tracking ist aktiv: {$a}.';
$string['cleanevents'] = 'Alte, nicht an Matomo gesendete Ereignisse löschen';
$string['connection'] = 'Verbindung';
$string['consentmode'] = 'Einwilligung';
$string['consentmode_desc'] = 'Was Matomo tut, bevor eine Einwilligung vorliegt. Hybrides Tracking erfordert Matomo 6.1 oder neuer oder Matomo Cloud, mit aktivierter CNIL-Ausnahme und aktiviertem hybriden Tracking unter Administration > Datenschutz > Compliance.';
$string['consentmode_disablecookies'] = 'Nie Cookies verwenden';
$string['consentmode_hybrid'] = 'Alle Besucher erfassen, mehr Daten nach Einwilligung (hybrides Tracking)';
$string['consentmode_none'] = 'Ohne Einwilligung tracken';
$string['consentmode_requireconsent'] = 'Erst nach Einwilligung tracken';
$string['consentmode_requirecookieconsent'] = 'Bis zur Einwilligung ohne Cookies tracken';
$string['consentpolicy'] = 'Richtlinie, die Matomo abdeckt';
$string['consentpolicy_desc'] = 'Matomo richtet sich danach, wie die einzelnen Nutzer/innen auf diese Richtlinie geantwortet haben. Verwenden Sie eine optionale Richtlinie, damit sie abgelehnt werden kann. Wer nicht angemeldet ist, hat nicht geantwortet und wird daher ohne eine anderweitige Einwilligung nicht getrackt. Mit Tag Manager werden die Ereignisse <code>cmp_consent_granted</code> und <code>cmp_consent_denied</code> für die Trigger Ihrer Tags an den dataLayer gesendet. Dafür muss in der Einstellung „Datenschutz der Website“ das Plugin „Richtlinien“ ausgewählt sein.';
$string['contactlinks'] = 'E-Mail- und Telefonlinks';
$string['contactlinks_desc'] = 'Klicks auf diese Links, ohne die Adresse oder die Nummer: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'Container-ID';
$string['containerid_desc'] = 'In Matomo unter Tag Manager > Container verwalten. Sie können auch die URL des Containers einfügen.';
$string['course'] = 'Kurs';
$string['coursereport'] = 'Matomo-Statistiken';
$string['datalayer'] = 'Name des dataLayer';
$string['datalayer_desc'] = 'Wählen Sie <code>dataLayer</code>, um die Daten gemeinsam mit Google Tag Manager zu nutzen.';
$string['dimension_activity_name'] = 'Name der Aktivität';
$string['dimension_activity_tags'] = 'Tags der Aktivität';
$string['dimension_activity_type'] = 'Typ der Aktivität';
$string['dimension_course_category'] = 'Kursbereich';
$string['dimension_course_field'] = 'Kursfeld: {$a}';
$string['dimension_course_name'] = 'Vollständiger Kursname';
$string['dimension_course_shortname'] = 'Kurzer Kursname';
$string['dimension_course_tags'] = 'Tags des Kurses';
$string['dimension_locale'] = 'Sprache';
$string['dimension_page_type'] = 'Seitentyp';
$string['dimension_section_name'] = 'Name des Abschnitts';
$string['dimension_tag_name'] = 'Tag einer Tag-Seite';
$string['dimension_user_login_status'] = 'Anmeldestatus';
$string['dimension_user_role'] = 'Rolle';
$string['dimensions'] = 'Benutzerdefinierte Dimensionen';
$string['dimensions_add'] = 'Benutzerdefinierte Dimension hinzufügen';
$string['dimensions_desc'] = 'Legen Sie in Matomo benutzerdefinierte Dimensionen im Bereich „Aktion“ an (Administration > Webseiten > Benutzerdefinierte Dimensionen) und wählen Sie dann hier, welchen Wert jede Dimension erhält. „Kurzer Kursname“ wird bei jeder Tracking-Methode für die Statistiken der einzelnen Kurse und für die Liste der meistbesuchten Kurse benötigt. Mit Tag Manager müssen Sie die Dimensionen außerdem in den Tags Ihres Containers eintragen, mit den gleichnamigen Variablen aus dem dataLayer.';
$string['dimensions_duplicate'] = 'Verwenden Sie jede Dimensions-ID und jeden Wert nur einmal.';
$string['dimensions_id'] = 'Dimensions-ID';
$string['dimensions_incomplete'] = 'Geben Sie die ID der Dimension als Zahl ein und wählen Sie ihren Wert.';
$string['dimensions_value'] = 'Wert';
$string['domains'] = 'Weitere Domains derselben Website';
$string['domains_desc'] = 'Besuche laufen von einer Domain zur anderen weiter, zum Beispiel <code>www.example.com, moodle.example.com</code>. Trennen Sie die Domains durch Kommas.';
$string['donottrack'] = '„Do Not Track“ respektieren';
$string['donottrack_desc'] = 'Besuche nicht tracken, wenn der Browser darum bittet.';
$string['ecommerce'] = 'Kostenpflichtige Einschreibungen';
$string['ecommerce_desc'] = 'Kurse, die über die Methode „Einschreibung bei Zahlung“ verkauft werden: <code>view_item</code> auf der Einschreibeseite, danach <code>purchase</code>. Aktivieren Sie in Matomo E-Commerce für die Website.';
$string['errorpages'] = 'Fehlerseiten';
$string['errorpages_desc'] = 'Fehlende Seiten und verweigerte Zugriffe, jeweils mit der Seite, die dorthin geführt hat: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Ereignis';
$string['events'] = 'Ereignisse';
$string['excludeadmins'] = 'Administrator/innen ausschließen';
$string['excludeadmins_desc'] = 'Administrator/innen der Website nicht tracken.';
$string['excludedpaths'] = 'Ausgeschlossene Seiten';
$string['excludedpaths_desc'] = 'Ein Pfad pro Zeile, <code>&#42;</code> steht für beliebigen Text. Beispiel: <code>/mod/wiki/&#42;</code>. Administration, Nutzerprofile, Mitteilungen, Bewertungen und Berichte werden nie getrackt.';
$string['excludedroles'] = 'Ausgeschlossene Rollen';
$string['excludedroles_desc'] = 'Nutzer/innen werden dort nicht getrackt, wo sie eine dieser Rollen haben. Wer in einem Kurs unterrichtet, wird in einem anderen Kurs als Teilnehmer/in weiterhin getrackt.';
$string['exitrate'] = 'Ausstiegsrate';
$string['heartbeat'] = 'Heartbeat-Timer';
$string['heartbeat_desc'] = 'Sekunden zwischen zwei Anfragen, mit denen die Verweildauer auf der letzten Seite eines Besuchs gemessen wird. 0 schaltet die Messung aus.';
$string['host'] = 'Matomo-URL';
$string['host_desc'] = 'Matomo On-Premise oder Matomo Cloud, zum Beispiel <code>https://matomo.example.com</code>. Wenn Sie diese URL ändern, wird das Auth-Token gelöscht.';
$string['lastdays'] = 'Letzte {$a} Tage';
$string['learningevents'] = 'Lernereignisse';
$string['learningevents_desc'] = 'Was Nutzer/innen in ihren Kursen tun: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Bewertungen und Antworten werden nie gesendet.';
$string['limited'] = 'Gezählt wird nur die Hauptseite des Kurses. Damit auch die Aktivitäten enthalten sind, kann die Administration in den Einstellungen von Matomo Site Kit die benutzerdefinierte Dimension „Kurzer Kursname“ eintragen.';
$string['matomositekit:viewcoursereport'] = 'Matomo-Statistiken eines Kurses ansehen';
$string['matomositekit:viewreport'] = 'Matomo-Statistiken der Website ansehen';
$string['measurement'] = 'Messung';
$string['method'] = 'Tracking-Methode';
$string['method_classic'] = 'JavaScript-Tracking-Code';
$string['method_desc'] = 'Tag Manager wird empfohlen: Ihre Tags bestimmen, was an Matomo gesendet wird, anhand der Daten, die Moodle in den dataLayer schreibt. Das serverseitige Tracking kommt ohne Skript und ohne Cookie aus und benötigt das Auth-Token.';
$string['method_disabled'] = 'Deaktiviert';
$string['method_server'] = 'Serverseitig (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Keine Daten für diesen Zeitraum.';
$string['notconnected'] = 'In den Einstellungen von Matomo Site Kit fehlen die Website-ID und das Auth-Token. Sobald die Administration sie eingetragen hat, erscheinen die Berichte hier.';
$string['openmatomo'] = 'Matomo öffnen';
$string['optout'] = 'Einstellungen zur Reichweitenmessung';
$string['optoutlink'] = 'Opt-out-Link';
$string['optoutlink_desc'] = 'In der Fußzeile einen Link zu der Seite anzeigen, auf der man der Messung widersprechen kann. Im Nutzerprofil ist der Link immer vorhanden.';
$string['page'] = 'Seite';
$string['pageviews'] = 'Seitenansichten';
$string['performance'] = 'Seitenleistung (Sekunden)';
$string['period'] = 'Zeitraum';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Datenschutz';
$string['privacy:metadata:matomo'] = 'Seitenaufrufe und Aktionen werden an die von der Administration gewählte Matomo-Instanz gesendet, um die Nutzung der Website zu messen.';
$string['privacy:metadata:matomo:events'] = 'Aktionen wie eine Anmeldung, eine Einschreibung, ein abgeschlossener Kurs oder ein abgegebener Test, ohne Bewertungen und Antworten.';
$string['privacy:metadata:matomo:ip'] = 'Die IP-Adresse, die Matomo anonymisieren kann.';
$string['privacy:metadata:matomo:pages'] = 'Adresse und Titel der besuchten Seiten, mit dem zugehörigen Kurs und der Aktivität.';
$string['privacy:metadata:matomo:payments'] = 'Nummer, Betrag und Währung der Zahlungen für einen Kurs.';
$string['privacy:metadata:matomo:referrer'] = 'Die Adresse der vorherigen Seite oder der Website, von der die Person kommt.';
$string['privacy:metadata:matomo:role'] = 'Die Rolle der Person im Kurs.';
$string['privacy:metadata:matomo:search'] = 'Die auf der Website gesuchten Wörter.';
$string['privacy:metadata:matomo:useragent'] = 'Browser und Sprache der Person.';
$string['privacy:metadata:matomo:userid'] = 'Ein mit einem Schlüssel erzeugter Hash der Nutzer-ID, wenn die Administration diese Option aktiviert hat.';
$string['privacy:metadata:preference'] = 'Aktionen, die in Abwesenheit der Person erfasst wurden, zum Beispiel ein Kursabschluss durch einen geplanten Vorgang. Sie werden beim nächsten Seitenaufruf der Person an Matomo gesendet und dann gelöscht.';
$string['requests'] = 'Anfragen';
$string['siteid'] = 'Website-ID';
$string['siteid_desc'] = 'In Matomo unter Administration > Webseiten > Verwalten. Mit Tag Manager wird sie nur für die Berichte und die KI-Chatbots verwendet.';
$string['sitereport'] = 'Matomo-Statistiken';
$string['sitesearch'] = 'Suchanfragen';
$string['sitesearch_desc'] = 'Suchbegriffe aus den Kursen, den Foren, den Tags und der globalen Suche, für die Matomo-Berichte zur internen Suche.';
$string['test'] = 'Testen';
$string['testblocked'] = 'Moodle darf {$a} nicht aufrufen. Prüfen Sie die HTTP-Sicherheitseinstellungen von Moodle. Wenn Ihr Matomo in einem privaten Netzwerk läuft, erklärt die README-Datei des Plugins, wie Sie es erlauben.';
$string['testconnection'] = 'Verbindung testen';
$string['testexcluded'] = 'Moodle ist verbunden, aber Matomo entfernt den Parameter „id“ aus den URLs und kann daher Kurse und Aktivitäten nicht voneinander unterscheiden. Öffnen Sie in Matomo Administration > Webseiten > Einstellungen und nehmen Sie „id“ aus den ausgeschlossenen Parametern heraus.';
$string['testnoscript'] = 'Matomo liefert {$a} nicht aus. Prüfen Sie die URL und ob der Container veröffentlicht ist.';
$string['testok'] = 'Moodle ist mit der Matomo-Website „{$a}“ verbunden.';
$string['testscript'] = 'Das Tracking-Skript ist erreichbar. Tragen Sie die Website-ID und das Auth-Token ein, um die Berichte in Moodle zu sehen.';
$string['testtoken'] = 'Matomo hat die Website-ID oder das Auth-Token abgelehnt. Das Token benötigt für diese Website die Berechtigung „Ansicht“. Der Grund steht im PHP-Fehlerprotokoll.';
$string['timeonpage'] = 'Durchschnittliche Zeit auf der Seite';
$string['token'] = 'Auth-Token';
$string['token_desc'] = 'In Matomo unter Administration > Persönlich > Sicherheit. Wird für die Berichte und die Anmerkungen benötigt. Das serverseitige Tracking erfordert ein Token mit der Berechtigung „Schreiben“. Es wird verschlüsselt in der Datenbank gespeichert.';
$string['topactivities'] = 'Meistbesuchte Aktivitäten';
$string['topcourses'] = 'Meistbesuchte Kurse';
$string['topcourses_dimension'] = 'Um diese Liste zu sehen, verknüpfen Sie in den Einstellungen des Plugins eine benutzerdefinierte Dimension von Matomo mit „Kurzer Kursname“.';
$string['topevents'] = 'Häufigste Ereignisse';
$string['toppages'] = 'Meistbesuchte Seiten';
$string['unavailable'] = 'Matomo hat nicht geantwortet. Der Grund steht im PHP-Fehlerprotokoll.';
$string['userid'] = 'Nutzer-ID';
$string['userid_desc'] = 'Angemeldete Nutzer/innen auf allen ihren Geräten wiedererkennen, anhand eines mit einem Schlüssel erzeugten Hashs ihrer Moodle-ID. Name und E-Mail-Adresse werden nie gesendet. Es handelt sich trotzdem um personenbezogene Daten.';
$string['visitduration'] = 'Durchschnittliche Besuchsdauer';
$string['visits'] = 'Besuche';
$string['visitsoverview'] = 'Besuchsübersicht';
