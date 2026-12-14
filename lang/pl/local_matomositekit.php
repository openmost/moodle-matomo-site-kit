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
 * Polish strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Zdarzenia konta';
$string['accountevents_desc'] = 'Logowania, wylogowania i konta założone samodzielnie przez użytkowników: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Pozyskiwanie';
$string['activity'] = 'Aktywność';
$string['aichatbot'] = 'Chatbot AI';
$string['aichatbots'] = 'Chatboty AI';
$string['aichatbots_desc'] = 'Strony, które ChatGPT, Claude, Perplexity, Gemini lub Mistral czytają dla swoich użytkowników. Chatboty nie uruchamiają kodu JavaScript, dlatego Moodle sam przekazuje te dane do Matomo. Wymaga Matomo 5.7 lub nowszego oraz ID witryny.';
$string['annotatecourse'] = 'Dodanie opublikowanego kursu do adnotacji Matomo';
$string['annotation'] = 'Opublikowano kurs: {$a}';
$string['annotations'] = 'Adnotacje';
$string['annotations_desc'] = 'Dodaj adnotację do wykresów Matomo po opublikowaniu kursu. Wymaga tokenu uwierzytelniającego.';
$string['avg_time_dom_completion'] = 'Ukończenie DOM';
$string['avg_time_dom_processing'] = 'Przetwarzanie DOM';
$string['avg_time_network'] = 'Sieć';
$string['avg_time_on_load'] = 'onLoad';
$string['avg_time_server'] = 'Serwer';
$string['avg_time_transfer'] = 'Przesyłanie';
$string['bouncerate'] = 'Współczynnik rezygnacji';
$string['cachedef_failures'] = 'Nieudane żądania do Matomo';
$string['cachedef_labels'] = 'Tagi i niestandardowe pola kursów';
$string['cachedef_reports'] = 'Raporty pobrane z Matomo';
$string['change'] = '{$a} w porównaniu z poprzednim okresem';
$string['checkdisabled'] = 'Pomiar jest wyłączony.';
$string['checkduplicate'] = 'Wtyczka Web Analytics również wysyła odwiedziny do Matomo. Wyłącz w niej tracker Matomo, w przeciwnym razie odwiedziny mogą być liczone podwójnie.';
$string['checkincomplete'] = 'Pomiar nie jest jeszcze skonfigurowany. Podaj adres URL Matomo i dane wymagane przez metodę pomiaru.';
$string['checkok'] = 'Pomiar jest włączony: {$a}.';
$string['cleanevents'] = 'Usuwanie starych zdarzeń niewysłanych do Matomo';
$string['connection'] = 'Połączenie';
$string['consentmode'] = 'Zgoda';
$string['consentmode_desc'] = 'Co robi Matomo, zanim odwiedzający wyrazi zgodę. Śledzenie hybrydowe wymaga Matomo 6.1 lub nowszego albo Matomo Cloud, z włączonym wyjątkiem CNIL i śledzeniem hybrydowym w Administracja > Prywatność > Zgodność.';
$string['consentmode_disablecookies'] = 'Nigdy nie używaj plików cookie';
$string['consentmode_hybrid'] = 'Mierz wszystkich odwiedzających, więcej danych po wyrażeniu zgody (śledzenie hybrydowe)';
$string['consentmode_none'] = 'Pomiar bez pytania o zgodę';
$string['consentmode_requireconsent'] = 'Pomiar dopiero po zgodzie';
$string['consentmode_requirecookieconsent'] = 'Pomiar od razu, pliki cookie dopiero po zgodzie';
$string['consentpolicy'] = 'Polityka witryny obejmująca Matomo';
$string['consentpolicy_desc'] = 'Matomo stosuje się do odpowiedzi każdego użytkownika na tę politykę. Wybierz politykę opcjonalną, aby użytkownicy mogli ją odrzucić. Niezalogowani odwiedzający nie udzielili odpowiedzi, więc bez zgody wyrażonej w inny sposób nie są mierzeni. Z Tag Managerem zdarzenia <code>cmp_consent_granted</code> i <code>cmp_consent_denied</code> trafiają do dataLayer, na potrzeby wyzwalaczy Twoich tagów. Wymaga wybrania wtyczki „Polityki” w ustawieniu „Przewodnik po polityce / zasadach strony”.';
$string['contactlinks'] = 'Linki e-mail i telefoniczne';
$string['contactlinks_desc'] = 'Kliknięcia tych linków, bez adresu i numeru: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'ID kontenera';
$string['containerid_desc'] = 'W Matomo: Tag Manager > Zarządzaj kontenerami. Możesz też wkleić adres URL kontenera.';
$string['course'] = 'Kurs';
$string['coursereport'] = 'Statystyki Matomo';
$string['datalayer'] = 'Nazwa dataLayer';
$string['datalayer_desc'] = 'Wybierz <code>dataLayer</code>, aby współdzielić dane z Google Tag Managerem.';
$string['dimension_activity_name'] = 'Nazwa aktywności';
$string['dimension_activity_tags'] = 'Tagi aktywności';
$string['dimension_activity_type'] = 'Typ aktywności';
$string['dimension_course_category'] = 'Kategoria kursu';
$string['dimension_course_field'] = 'Pole kursu: {$a}';
$string['dimension_course_name'] = 'Pełna nazwa kursu';
$string['dimension_course_shortname'] = 'Krótka nazwa kursu';
$string['dimension_course_tags'] = 'Tagi kursu';
$string['dimension_locale'] = 'Język';
$string['dimension_page_type'] = 'Typ strony';
$string['dimension_section_name'] = 'Nazwa sekcji';
$string['dimension_tag_name'] = 'Tag strony tagu';
$string['dimension_user_login_status'] = 'Status zalogowania';
$string['dimension_user_role'] = 'Rola';
$string['dimensions'] = 'Wymiary niestandardowe';
$string['dimensions_add'] = 'Dodaj wymiar niestandardowy';
$string['dimensions_desc'] = 'Utwórz w Matomo wymiary niestandardowe o zasięgu „Akcja” (Ustawienia > Serwisy internetowe > Wymiary niestandardowe), a następnie wybierz wartość, którą otrzyma każdy z nich. „Krótka nazwa kursu” jest potrzebna do statystyk poszczególnych kursów i listy najpopularniejszych kursów, niezależnie od metody pomiaru. Z Tag Managerem ustaw wymiary także w tagach kontenera, korzystając ze zmiennych dataLayer o tych samych nazwach.';
$string['dimensions_duplicate'] = 'Każdego ID wymiaru i każdej wartości użyj tylko raz.';
$string['dimensions_id'] = 'ID wymiaru';
$string['dimensions_incomplete'] = 'Podaj ID wymiaru (liczbę) i wybierz jego wartość.';
$string['dimensions_value'] = 'Wartość';
$string['domains'] = 'Inne domeny tej samej witryny';
$string['domains_desc'] = 'Odwiedziny są kontynuowane między domenami, np. <code>www.example.com, moodle.example.com</code>. Oddziel domeny przecinkami.';
$string['donottrack'] = 'Respektuj „Do Not Track”';
$string['donottrack_desc'] = 'Nie mierz odwiedzających, których przeglądarka o to prosi.';
$string['ecommerce'] = 'Płatne zapisy';
$string['ecommerce_desc'] = 'Kursy sprzedawane metodą „Rejestracja na podstawie płatności”: <code>view_item</code> na stronie zapisu, a potem <code>purchase</code>. Włącz e-commerce dla witryny w Matomo.';
$string['errorpages'] = 'Strony błędów';
$string['errorpages_desc'] = 'Brakujące strony i odmowy dostępu wraz ze stroną, która do nich prowadziła: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Zdarzenie';
$string['events'] = 'Zdarzenia';
$string['excludeadmins'] = 'Wyklucz administratorów';
$string['excludeadmins_desc'] = 'Nie mierz administratorów witryny.';
$string['excludedpaths'] = 'Wykluczone strony';
$string['excludedpaths_desc'] = 'Jedna ścieżka w wierszu, <code>&#42;</code> zastępuje dowolny tekst. Przykład: <code>/mod/wiki/&#42;</code>. Administracja, profile użytkowników, wiadomości, oceny i raporty nigdy nie są mierzone.';
$string['excludedroles'] = 'Wykluczone role';
$string['excludedroles_desc'] = 'Użytkownicy nie są mierzeni tam, gdzie mają jedną z tych ról. Nauczyciel jednego kursu jest nadal mierzony jako student w innym.';
$string['exitrate'] = 'Współczynnik wyjść';
$string['heartbeat'] = 'Licznik heartbeat';
$string['heartbeat_desc'] = 'Liczba sekund między dwoma żądaniami, które mierzą czas spędzony na ostatniej stronie odwiedzin. 0 wyłącza licznik.';
$string['host'] = 'Adres URL Matomo';
$string['host_desc'] = 'Matomo On-Premise lub Matomo Cloud, np. <code>https://matomo.example.com</code>. Zmiana tego adresu usuwa token uwierzytelniający.';
$string['lastdays'] = 'Ostatnie {$a} dni';
$string['learningevents'] = 'Zdarzenia związane z nauką';
$string['learningevents_desc'] = 'Co użytkownicy robią w swoich kursach: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Oceny i odpowiedzi nigdy nie są wysyłane.';
$string['limited'] = 'Liczona jest tylko strona główna kursu. Aby uwzględnić także aktywności, administrator może dodać wymiar niestandardowy „Krótka nazwa kursu” w ustawieniach Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Przeglądanie statystyk Matomo kursu';
$string['matomositekit:viewreport'] = 'Przeglądanie statystyk Matomo całej witryny';
$string['measurement'] = 'Pomiar';
$string['method'] = 'Metoda pomiaru';
$string['method_classic'] = 'Kod śledzący JavaScript';
$string['method_desc'] = 'Zalecany jest Tag Manager: to Twoje tagi decydują, co trafia do Matomo, na podstawie danych, które Moodle umieszcza w dataLayer. Pomiar po stronie serwera nie używa skryptu ani plików cookie i wymaga tokenu uwierzytelniającego.';
$string['method_disabled'] = 'Wyłączony';
$string['method_server'] = 'Po stronie serwera (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Brak danych dla tego okresu.';
$string['notconnected'] = 'W ustawieniach Matomo Site Kit brakuje ID witryny i tokenu uwierzytelniającego. Raporty pojawią się tutaj, gdy administrator je doda.';
$string['openmatomo'] = 'Otwórz Matomo';
$string['optout'] = 'Ustawienia pomiaru odwiedzin';
$string['optoutlink'] = 'Link do sprzeciwu (opt-out)';
$string['optoutlink_desc'] = 'Dodaj w stopce link do strony, na której odwiedzający mogą sprzeciwić się pomiarowi. W profilu użytkownika link jest zawsze dostępny.';
$string['page'] = 'Strona';
$string['pageviews'] = 'Odsłony';
$string['performance'] = 'Wydajność stron (w sekundach)';
$string['period'] = 'Okres';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Prywatność';
$string['privacy:metadata:matomo'] = 'Odwiedzane strony i działania są wysyłane do instancji Matomo wybranej przez administratora witryny, aby mierzyć korzystanie z niej.';
$string['privacy:metadata:matomo:events'] = 'Działania takie jak logowanie, zapis na kurs, ukończenie kursu lub przesłanie testu, bez ocen i odpowiedzi.';
$string['privacy:metadata:matomo:ip'] = 'Adres IP, który Matomo może zanonimizować.';
$string['privacy:metadata:matomo:pages'] = 'Adres i tytuł odwiedzanych stron wraz z kursem i aktywnością.';
$string['privacy:metadata:matomo:payments'] = 'Numer, kwota i waluta płatności za kurs.';
$string['privacy:metadata:matomo:referrer'] = 'Adres poprzedniej strony lub witryny, z której przychodzi użytkownik.';
$string['privacy:metadata:matomo:role'] = 'Rola użytkownika w kursie.';
$string['privacy:metadata:matomo:search'] = 'Słowa wyszukiwane w witrynie.';
$string['privacy:metadata:matomo:useragent'] = 'Przeglądarka i język użytkownika.';
$string['privacy:metadata:matomo:userid'] = 'Skrót ID użytkownika utworzony z użyciem tajnego klucza, jeśli administrator włączył tę opcję.';
$string['privacy:metadata:preference'] = 'Działania zarejestrowane pod nieobecność użytkownika, np. ukończenie kursu zapisane przez zaplanowane zadanie. Są wysyłane do Matomo przy następnej stronie odwiedzonej przez użytkownika, a potem usuwane.';
$string['requests'] = 'Żądania';
$string['siteid'] = 'ID witryny';
$string['siteid_desc'] = 'W Matomo: Ustawienia > Serwisy internetowe > Zarządzaj. Z Tag Managerem służy tylko do raportów i pomiaru chatbotów AI.';
$string['sitereport'] = 'Statystyki Matomo';
$string['sitesearch'] = 'Wyszukiwania';
$string['sitesearch_desc'] = 'Słowa wyszukiwane w kursach, na forach, w tagach i w globalnym wyszukiwaniu, na potrzeby raportów „Wyszukiwarka” w Matomo.';
$string['test'] = 'Testuj';
$string['testblocked'] = 'Moodle nie może połączyć się z {$a}. Sprawdź ustawienia bezpieczeństwa HTTP w Moodle. Jeśli Matomo działa w sieci prywatnej, plik README wtyczki wyjaśnia, jak na to zezwolić.';
$string['testconnection'] = 'Przetestuj połączenie';
$string['testexcluded'] = 'Moodle jest połączony, ale Matomo usuwa parametr „id” z adresów URL, więc nie odróżnia od siebie kursów ani aktywności. W Matomo przejdź do Ustawienia > Serwisy internetowe > Konfiguracja i usuń „id” z wykluczonych parametrów.';
$string['testnoscript'] = 'Matomo nie udostępnia {$a}. Sprawdź adres URL oraz to, czy kontener jest opublikowany.';
$string['testok'] = 'Moodle jest połączony z witryną Matomo „{$a}”.';
$string['testscript'] = 'Skrypt śledzący jest dostępny. Dodaj ID witryny i token uwierzytelniający, aby zobaczyć raporty w Moodle.';
$string['testtoken'] = 'Matomo odrzuciło ID witryny lub token uwierzytelniający. Token musi mieć uprawnienie „Widok” do tej witryny. Przyczynę podaje dziennik błędów PHP.';
$string['timeonpage'] = 'Średni czas na stronie';
$string['token'] = 'Token uwierzytelniający';
$string['token_desc'] = 'W Matomo: Ustawienia > Osobiste > Bezpieczeństwo. Potrzebny do raportów i adnotacji. Pomiar po stronie serwera wymaga tokenu z uprawnieniem do zapisu („Napisz”). Token jest przechowywany w bazie danych w postaci zaszyfrowanej.';
$string['topactivities'] = 'Najpopularniejsze aktywności';
$string['topcourses'] = 'Najpopularniejsze kursy';
$string['topcourses_dimension'] = 'Aby zobaczyć tę listę, powiąż w ustawieniach wtyczki wymiar niestandardowy Matomo z wartością „Krótka nazwa kursu”.';
$string['topevents'] = 'Najczęstsze zdarzenia';
$string['toppages'] = 'Najpopularniejsze strony';
$string['unavailable'] = 'Matomo nie odpowiada. Przyczynę podaje dziennik błędów PHP.';
$string['userid'] = 'ID użytkownika';
$string['userid_desc'] = 'Rozpoznawaj zalogowanych użytkowników na wszystkich ich urządzeniach za pomocą skrótu ich ID w Moodle, utworzonego z użyciem tajnego klucza. Imię, nazwisko i adres e-mail nigdy nie są wysyłane. To nadal dane osobowe.';
$string['visitduration'] = 'Średni czas trwania odwiedzin';
$string['visits'] = 'Odwiedziny';
$string['visitsoverview'] = 'Przegląd odwiedzin';
