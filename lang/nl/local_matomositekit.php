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
 * Dutch strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Accountgebeurtenissen';
$string['accountevents_desc'] = 'Inloggen, uitloggen en accounts die gebruikers zelf aanmaken: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Herkomst';
$string['activity'] = 'Activiteit';
$string['aichatbot'] = 'AI-chatbot';
$string['aichatbots'] = 'AI-chatbots';
$string['aichatbots_desc'] = 'Pagina\'s die ChatGPT, Claude, Perplexity, Gemini of Mistral voor hun gebruikers lezen. Deze chatbots voeren geen JavaScript uit, daarom geeft Moodle dit zelf door aan Matomo. Vereist Matomo 5.7 of hoger en het site-ID.';
$string['annotatecourse'] = 'Gepubliceerde cursus toevoegen aan de Matomo-notities';
$string['annotation'] = 'Cursus gepubliceerd: {$a}';
$string['annotations'] = 'Notities';
$string['annotations_desc'] = 'Een notitie in de Matomo-grafieken plaatsen wanneer een cursus wordt gepubliceerd. Vereist het auth-token.';
$string['avg_time_dom_completion'] = 'DOM-voltooiing';
$string['avg_time_dom_processing'] = 'DOM-verwerking';
$string['avg_time_network'] = 'Netwerk';
$string['avg_time_on_load'] = 'Load-event';
$string['avg_time_server'] = 'Server';
$string['avg_time_transfer'] = 'Overdracht';
$string['bouncerate'] = 'Bounce-ratio';
$string['cachedef_failures'] = 'Mislukte verzoeken aan Matomo';
$string['cachedef_labels'] = 'Tags en aangepaste velden van de cursussen';
$string['cachedef_reports'] = 'Uit Matomo gelezen rapporten';
$string['change'] = '{$a} ten opzichte van de vorige periode';
$string['checkdisabled'] = 'Tracking is uitgeschakeld.';
$string['checkduplicate'] = 'De plugin Web Analytics stuurt ook bezoeken naar Matomo. Schakel de Matomo-tracker daarvan uit, anders worden bezoeken mogelijk dubbel geteld.';
$string['checkincomplete'] = 'Tracking is nog niet geconfigureerd. Vul de URL van Matomo in en de gegevens die de trackingmethode nodig heeft.';
$string['checkok'] = 'Tracking staat aan: {$a}.';
$string['cleanevents'] = 'Oude gebeurtenissen verwijderen die niet naar Matomo zijn gestuurd';
$string['connection'] = 'Verbinding';
$string['consentmode'] = 'Toestemming';
$string['consentmode_desc'] = 'Wat Matomo doet voordat de bezoeker toestemming heeft gegeven. Hybride tracking vereist Matomo 6.1 of nieuwer, of Matomo Cloud, met de CNIL-vrijstelling en hybride tracking ingeschakeld in Beheer > Privacy > Compliance.';
$string['consentmode_disablecookies'] = 'Nooit cookies gebruiken';
$string['consentmode_hybrid'] = 'Alle bezoekers meten, meer gegevens na toestemming (hybride tracking)';
$string['consentmode_none'] = 'Meten zonder toestemming te vragen';
$string['consentmode_requireconsent'] = 'Wachten op toestemming om te meten';
$string['consentmode_requirecookieconsent'] = 'Meten zonder cookies tot er toestemming is';
$string['consentpolicy'] = 'Sitebeleid dat Matomo dekt';
$string['consentpolicy_desc'] = 'Matomo volgt het antwoord van elke gebruiker op dit beleid. Gebruik een optioneel beleid, zodat gebruikers het kunnen afwijzen. Bezoekers die niet zijn ingelogd, hebben geen antwoord gegeven en worden dus niet gemeten, tenzij ze op een andere manier toestemming geven. Met Tag Manager worden de gebeurtenissen <code>cmp_consent_granted</code> en <code>cmp_consent_denied</code> naar de dataLayer gestuurd, voor de triggers van je tags. Hiervoor moet de plugin "Beleid" gekozen zijn bij de instelling "Beheerder sitereglement".';
$string['contactlinks'] = 'E-mail- en telefoonlinks';
$string['contactlinks_desc'] = 'Klikken op deze links, zonder het adres of het nummer: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'Container-ID';
$string['containerid_desc'] = 'In Matomo: Tag Manager > Containers beheren. Je kunt ook de URL van de container plakken.';
$string['course'] = 'Cursus';
$string['coursereport'] = 'Matomo-statistieken';
$string['datalayer'] = 'Naam van de dataLayer';
$string['datalayer_desc'] = 'Kies <code>dataLayer</code> om de gegevens te delen met Google Tag Manager.';
$string['dimension_activity_name'] = 'Naam van de activiteit';
$string['dimension_activity_tags'] = 'Tags van de activiteit';
$string['dimension_activity_type'] = 'Type activiteit';
$string['dimension_course_category'] = 'Cursuscategorie';
$string['dimension_course_field'] = 'Cursusveld: {$a}';
$string['dimension_course_name'] = 'Volledige naam van de cursus';
$string['dimension_course_shortname'] = 'Korte naam van de cursus';
$string['dimension_course_tags'] = 'Tags van de cursus';
$string['dimension_locale'] = 'Taal';
$string['dimension_page_type'] = 'Paginatype';
$string['dimension_section_name'] = 'Sectienaam';
$string['dimension_tag_name'] = 'Tag van een tagpagina';
$string['dimension_user_login_status'] = 'Inlogstatus';
$string['dimension_user_role'] = 'Rol';
$string['dimensions'] = 'Aangepaste dimensies';
$string['dimensions_add'] = 'Aangepaste dimensie toevoegen';
$string['dimensions_desc'] = 'Maak in Matomo aangepaste dimensies aan in het bereik "Actie" (Administratie > Websites > Aangepaste dimensies) en kies daarna welke waarde elke dimensie krijgt. "Korte naam van de cursus" is bij elke trackingmethode nodig voor de statistieken per cursus en voor de lijst met meest bezochte cursussen. Stel de dimensies met Tag Manager ook in bij de tags van je container, met de dataLayer-variabelen van dezelfde naam.';
$string['dimensions_duplicate'] = 'Gebruik elk dimensie-ID en elke waarde maar één keer.';
$string['dimensions_id'] = 'Dimensie-ID';
$string['dimensions_incomplete'] = 'Vul het ID van de dimensie in, een getal, en kies de waarde.';
$string['dimensions_value'] = 'Waarde';
$string['domains'] = 'Andere domeinen van dezelfde site';
$string['domains_desc'] = 'Bezoeken lopen door van het ene domein naar het andere, bijvoorbeeld <code>www.example.com, moodle.example.com</code>. Scheid de domeinen met komma\'s.';
$string['donottrack'] = '"Do Not Track" respecteren';
$string['donottrack_desc'] = 'Bezoekers niet meten als hun browser daarom vraagt.';
$string['ecommerce'] = 'Betaalde aanmeldingen';
$string['ecommerce_desc'] = 'Cursussen die worden verkocht met de methode "Aanmelding na betaling": <code>view_item</code> op de aanmeldingspagina, daarna <code>purchase</code>. Schakel in Matomo e-commerce in voor de site.';
$string['errorpages'] = 'Foutpagina\'s';
$string['errorpages_desc'] = 'Ontbrekende pagina\'s en geweigerde toegang, met de pagina die ernaartoe leidde: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Gebeurtenis';
$string['events'] = 'Gebeurtenissen';
$string['excludeadmins'] = 'Beheerders uitsluiten';
$string['excludeadmins_desc'] = 'Sitebeheerders niet meten.';
$string['excludedpaths'] = 'Uitgesloten pagina\'s';
$string['excludedpaths_desc'] = 'Eén pad per regel, <code>&#42;</code> staat voor willekeurige tekst. Voorbeeld: <code>/mod/wiki/&#42;</code>. Het sitebeheer, gebruikersprofielen, berichten, cijfers en rapporten worden nooit gemeten.';
$string['excludedroles'] = 'Uitgesloten rollen';
$string['excludedroles_desc'] = 'Gebruikers worden niet gemeten op plaatsen waar ze een van deze rollen hebben. Een leraar van de ene cursus wordt als leerling in een andere cursus wel gemeten.';
$string['exitrate'] = 'Vertrek-ratio';
$string['heartbeat'] = 'Heartbeat-timer';
$string['heartbeat_desc'] = 'Aantal seconden tussen twee verzoeken die de tijd op de laatste pagina van een bezoek meten. Met 0 schakel je dit uit.';
$string['host'] = 'Matomo-URL';
$string['host_desc'] = 'Matomo On-Premise of Matomo Cloud, bijvoorbeeld <code>https://matomo.example.com</code>. Het auth-token wordt verwijderd als deze URL verandert.';
$string['lastdays'] = 'Laatste {$a} dagen';
$string['learningevents'] = 'Leergebeurtenissen';
$string['learningevents_desc'] = 'Wat gebruikers in hun cursussen doen: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Cijfers en antwoorden worden nooit verstuurd.';
$string['limited'] = 'Alleen de hoofdpagina van de cursus wordt geteld. Om ook de activiteiten mee te tellen, kan een beheerder de aangepaste dimensie "Korte naam van de cursus" invullen bij de instellingen van Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Matomo-statistieken van een cursus bekijken';
$string['matomositekit:viewreport'] = 'Matomo-statistieken van de site bekijken';
$string['measurement'] = 'Meting';
$string['method'] = 'Trackingmethode';
$string['method_classic'] = 'JavaScript-trackingcode';
$string['method_desc'] = 'Tag Manager is aanbevolen: je tags bepalen wat er naar Matomo gaat, op basis van de gegevens die Moodle in de dataLayer zet. Server-side tracking werkt zonder script en zonder cookie, en vereist het auth-token.';
$string['method_disabled'] = 'Uitgeschakeld';
$string['method_server'] = 'Server-side (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Geen gegevens voor deze periode.';
$string['notconnected'] = 'Het site-ID en het auth-token ontbreken in de instellingen van Matomo Site Kit. De rapporten verschijnen hier zodra een beheerder ze heeft ingevuld.';
$string['openmatomo'] = 'Matomo openen';
$string['optout'] = 'Voorkeuren voor bezoekersmeting';
$string['optoutlink'] = 'Opt-outlink';
$string['optoutlink_desc'] = 'In de voettekst een link tonen naar de pagina waar bezoekers bezwaar kunnen maken tegen de meting. In het gebruikersprofiel staat de link altijd.';
$string['page'] = 'Pagina';
$string['pageviews'] = 'Paginaweergaven';
$string['performance'] = 'Paginaprestaties (seconden)';
$string['period'] = 'Periode';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Privacy';
$string['privacy:metadata:matomo'] = 'Bezochte pagina\'s en acties worden naar de Matomo-omgeving gestuurd die de sitebeheerder heeft gekozen, om het gebruik van de site te meten.';
$string['privacy:metadata:matomo:events'] = 'Acties zoals inloggen, een aanmelding, een voltooide cursus of een ingestuurde test, zonder cijfers of antwoorden.';
$string['privacy:metadata:matomo:ip'] = 'Het IP-adres, dat Matomo kan anonimiseren.';
$string['privacy:metadata:matomo:pages'] = 'Het adres en de titel van de bezochte pagina\'s, met de bijbehorende cursus en activiteit.';
$string['privacy:metadata:matomo:payments'] = 'Het nummer, het bedrag en de valuta van de betalingen voor een cursus.';
$string['privacy:metadata:matomo:referrer'] = 'Het adres van de vorige pagina, of van de site waar de gebruiker vandaan komt.';
$string['privacy:metadata:matomo:role'] = 'De rol van de gebruiker in de cursus.';
$string['privacy:metadata:matomo:search'] = 'De woorden waarnaar op de site is gezocht.';
$string['privacy:metadata:matomo:useragent'] = 'De browser en de taal van de gebruiker.';
$string['privacy:metadata:matomo:userid'] = 'Een hash van het gebruikers-ID, gemaakt met een geheime sleutel, als de beheerder deze optie heeft ingeschakeld.';
$string['privacy:metadata:preference'] = 'Acties die zijn geregistreerd terwijl de gebruiker afwezig was, zoals een cursus die door een geplande taak als voltooid is gemarkeerd. Ze worden naar Matomo gestuurd bij de volgende pagina die de gebruiker bezoekt, en daarna verwijderd.';
$string['requests'] = 'Verzoeken';
$string['siteid'] = 'Site-ID';
$string['siteid_desc'] = 'In Matomo: Administratie > Websites > Beheren. Met Tag Manager wordt het alleen gebruikt voor de rapporten en de AI-chatbots.';
$string['sitereport'] = 'Matomo-statistieken';
$string['sitesearch'] = 'Zoekopdrachten';
$string['sitesearch_desc'] = 'Zoekwoorden uit de cursussen, de forums, de tags en het globaal zoeken, voor de Matomo-rapporten over lokale zoekopdrachten.';
$string['test'] = 'Testen';
$string['testblocked'] = 'Moodle mag {$a} niet aanroepen. Controleer de HTTP-beveiligingsinstellingen van Moodle. Staat je Matomo op een privénetwerk, dan legt het README-bestand van de plugin uit hoe je dit toestaat.';
$string['testconnection'] = 'Verbinding testen';
$string['testexcluded'] = 'Moodle is verbonden, maar Matomo verwijdert de parameter "id" uit de URL\'s en kan cursussen en activiteiten daardoor niet uit elkaar houden. Ga in Matomo naar Administratie > Websites > Instellingen en haal "id" uit de uitgesloten parameters.';
$string['testnoscript'] = 'Matomo levert {$a} niet. Controleer de URL en of de container is gepubliceerd.';
$string['testok'] = 'Moodle is verbonden met de Matomo-site "{$a}".';
$string['testscript'] = 'Het trackingscript is bereikbaar. Vul het site-ID en het auth-token in om de rapporten in Moodle te zien.';
$string['testtoken'] = 'Matomo heeft het site-ID of het auth-token geweigerd. Het token heeft het recht "Bekijken" voor deze site nodig. De reden staat in het PHP-foutenlogboek.';
$string['timeonpage'] = 'Gemiddelde tijd op pagina';
$string['token'] = 'Auth-token';
$string['token_desc'] = 'In Matomo: Administratie > Persoonlijk > Beveiliging. Nodig voor de rapporten en de notities. Voor server-side tracking is een token met het recht "Schrijven" nodig. Het wordt versleuteld opgeslagen in de databank.';
$string['topactivities'] = 'Meest bezochte activiteiten';
$string['topcourses'] = 'Meest bezochte cursussen';
$string['topcourses_dimension'] = 'Koppel in de instellingen van de plugin een aangepaste dimensie van Matomo aan "Korte naam van de cursus" om deze lijst te zien.';
$string['topevents'] = 'Meest voorkomende gebeurtenissen';
$string['toppages'] = 'Meest bezochte pagina\'s';
$string['unavailable'] = 'Matomo heeft niet geantwoord. De reden staat in het PHP-foutenlogboek.';
$string['userid'] = 'Gebruikers-ID';
$string['userid_desc'] = 'Ingelogde gebruikers op al hun apparaten herkennen aan een hash van hun Moodle-ID, gemaakt met een geheime sleutel. Hun naam en e-mailadres worden nooit verstuurd. Het blijven wel persoonsgegevens.';
$string['visitduration'] = 'Gemiddelde bezoekduur';
$string['visits'] = 'Bezoeken';
$string['visitsoverview'] = 'Overzicht bezoeken';
