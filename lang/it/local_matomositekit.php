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
 * Italian strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Eventi degli account';
$string['accountevents_desc'] = 'Accessi, disconnessioni e account creati dal titolare: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Acquisizione';
$string['activity'] = 'Attività';
$string['aichatbot'] = 'Chatbot AI';
$string['aichatbots'] = 'Chatbot AI';
$string['aichatbots_desc'] = 'Pagine che ChatGPT, Claude, Perplexity, Gemini o Mistral leggono per i loro utenti. Questi chatbot non eseguono JavaScript, quindi è Moodle ad avvisare Matomo. Richiede Matomo 5.7 o successivo e l\'ID sito.';
$string['annotatecourse'] = 'Aggiungere un corso pubblicato alle annotazioni di Matomo';
$string['annotation'] = 'Corso pubblicato: {$a}';
$string['annotations'] = 'Annotazioni';
$string['annotations_desc'] = 'Aggiunge una nota ai grafici di Matomo quando viene pubblicato un corso. Richiede il token di autenticazione.';
$string['avg_time_dom_completion'] = 'Completamento DOM';
$string['avg_time_dom_processing'] = 'Elaborazione DOM';
$string['avg_time_network'] = 'Rete';
$string['avg_time_on_load'] = 'On load';
$string['avg_time_server'] = 'Server';
$string['avg_time_transfer'] = 'Trasferimento';
$string['bouncerate'] = 'Frequenza di rimbalzo';
$string['cachedef_failures'] = 'Richieste a Matomo non riuscite';
$string['cachedef_labels'] = 'Tag e campi personalizzati dei corsi';
$string['cachedef_reports'] = 'Report letti da Matomo';
$string['change'] = '{$a} rispetto al periodo precedente';
$string['checkdisabled'] = 'Il tracciamento è disattivato.';
$string['checkduplicate'] = 'Anche il plugin Web Analytics invia le visite a Matomo. Disattivare il suo tracciamento Matomo, altrimenti le visite potrebbero essere conteggiate due volte.';
$string['checkincomplete'] = 'Il tracciamento non è ancora configurato. Inserire l\'URL di Matomo e i dati richiesti dal metodo di tracciamento.';
$string['checkok'] = 'Il tracciamento è attivo: {$a}.';
$string['cleanevents'] = 'Elimina i vecchi eventi non inviati a Matomo';
$string['connection'] = 'Connessione';
$string['consentmode'] = 'Consenso';
$string['consentmode_desc'] = 'Cosa fa Matomo prima che il visitatore abbia dato il consenso. Il tracciamento ibrido richiede Matomo 6.1 o successivo, o Matomo Cloud, con l’esenzione CNIL e il tracciamento ibrido attivati in Amministrazione > Privacy > Conformità.';
$string['consentmode_disablecookies'] = 'Non usare mai i cookie';
$string['consentmode_hybrid'] = 'Misurare tutti i visitatori, più dati dopo il consenso (tracciamento ibrido)';
$string['consentmode_none'] = 'Traccia senza chiedere il consenso';
$string['consentmode_requireconsent'] = 'Attendi il consenso per tracciare';
$string['consentmode_requirecookieconsent'] = 'Traccia senza cookie fino al consenso';
$string['consentpolicy'] = 'Politica del sito che riguarda Matomo';
$string['consentpolicy_desc'] = 'Matomo rispetta la risposta di ogni utente a questa politica. Scegliere una politica facoltativa, in modo che gli utenti possano rifiutarla. I visitatori non collegati non hanno risposto, quindi non vengono tracciati senza un altro consenso. Con Tag Manager, gli eventi <code>cmp_consent_granted</code> e <code>cmp_consent_denied</code> vengono inviati al dataLayer, per i trigger dei tag. Richiede il plugin Politiche come gestore delle politiche del sito.';
$string['contactlinks'] = 'Link email e telefono';
$string['contactlinks_desc'] = 'Clic su questi link, senza l\'indirizzo né il numero: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'ID del contenitore';
$string['containerid_desc'] = 'In Matomo, Tag Manager > Gestione Contenitori. È possibile incollare l\'URL del contenitore.';
$string['course'] = 'Corso';
$string['coursereport'] = 'Statistiche Matomo';
$string['datalayer'] = 'Nome del dataLayer';
$string['datalayer_desc'] = 'Scegliere <code>dataLayer</code> per condividere i dati con Google Tag Manager.';
$string['dimension_activity_name'] = 'Nome dell\'attività';
$string['dimension_activity_tags'] = 'Tag dell\'attività';
$string['dimension_activity_type'] = 'Tipo di attività';
$string['dimension_course_category'] = 'Categoria del corso';
$string['dimension_course_field'] = 'Campo del corso: {$a}';
$string['dimension_course_name'] = 'Titolo del corso';
$string['dimension_course_shortname'] = 'Titolo abbreviato del corso';
$string['dimension_course_tags'] = 'Tag del corso';
$string['dimension_locale'] = 'Lingua';
$string['dimension_page_type'] = 'Tipo di pagina';
$string['dimension_section_name'] = 'Nome sezione';
$string['dimension_tag_name'] = 'Tag di una pagina di tag';
$string['dimension_user_login_status'] = 'Stato di login';
$string['dimension_user_role'] = 'Ruolo';
$string['dimensions'] = 'Dimensioni personalizzate';
$string['dimensions_add'] = 'Aggiungi una dimensione personalizzata';
$string['dimensions_desc'] = 'Creare in Matomo dimensioni personalizzate con ambito "Azione" (Amministrazione > Siti web > Dimensioni custom), poi scegliere il valore che ciascuna riceve. "Titolo abbreviato del corso" è necessario per le statistiche di ogni corso e per l\'elenco dei corsi principali, con qualsiasi metodo di tracciamento. Con Tag Manager, impostare le dimensioni anche nei tag del contenitore, a partire dalle variabili del dataLayer con lo stesso nome.';
$string['dimensions_duplicate'] = 'Usare ogni ID di dimensione e ogni valore una sola volta.';
$string['dimensions_id'] = 'ID della dimensione';
$string['dimensions_incomplete'] = 'Inserire l\'ID della dimensione, un numero, e scegliere il suo valore.';
$string['dimensions_value'] = 'Valore';
$string['domains'] = 'Altri domini dello stesso sito';
$string['domains_desc'] = 'Le visite proseguono da un dominio all\'altro, per esempio <code>www.example.com, moodle.example.com</code>. Separarli con virgole.';
$string['donottrack'] = 'Rispetta "Do Not Track"';
$string['donottrack_desc'] = 'Non traccia i visitatori il cui browser lo richiede.';
$string['ecommerce'] = 'Iscrizioni a pagamento';
$string['ecommerce_desc'] = 'Corsi venduti con il metodo "Iscrizione a pagamento": <code>view_item</code> nella pagina di iscrizione, poi <code>purchase</code>. Attivare l\'e-commerce per il sito in Matomo.';
$string['errorpages'] = 'Pagine di errore';
$string['errorpages_desc'] = 'Pagine inesistenti e accessi negati, con la pagina di provenienza: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Evento';
$string['events'] = 'Eventi';
$string['excludeadmins'] = 'Escludi gli amministratori';
$string['excludeadmins_desc'] = 'Non traccia gli amministratori del sito.';
$string['excludedpaths'] = 'Pagine escluse';
$string['excludedpaths_desc'] = 'Un percorso per riga, <code>&#42;</code> sostituisce qualsiasi testo. Esempio: <code>/mod/wiki/&#42;</code>. L\'amministrazione, i profili degli utenti, i messaggi, le valutazioni e i report non vengono mai tracciati.';
$string['excludedroles'] = 'Ruoli esclusi';
$string['excludedroles_desc'] = 'Gli utenti non vengono tracciati dove hanno uno di questi ruoli. Il docente di un corso viene comunque tracciato come studente in un altro.';
$string['exitrate'] = 'Frequenza di uscita';
$string['heartbeat'] = 'Timer heartbeat';
$string['heartbeat_desc'] = 'Secondi tra due richieste che misurano il tempo trascorso sull\'ultima pagina di una visita. 0 lo disattiva.';
$string['host'] = 'URL di Matomo';
$string['host_desc'] = 'Matomo On-Premise o Matomo Cloud, per esempio <code>https://matomo.example.com</code>. Il token di autenticazione viene eliminato quando questo URL cambia.';
$string['lastdays'] = 'Ultimi {$a} giorni';
$string['learningevents'] = 'Eventi di apprendimento';
$string['learningevents_desc'] = 'Cosa fanno gli utenti nei loro corsi: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Le valutazioni e le risposte non vengono mai inviate.';
$string['limited'] = 'Viene conteggiata solo la pagina principale del corso. Per includere le sue attività, un amministratore può inserire la dimensione personalizzata "Titolo abbreviato del corso" nelle impostazioni di Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Visualizzare le statistiche Matomo di un corso';
$string['matomositekit:viewreport'] = 'Visualizzare le statistiche Matomo del sito';
$string['measurement'] = 'Misurazione';
$string['method'] = 'Metodo di tracciamento';
$string['method_classic'] = 'Codice di tracciamento JavaScript';
$string['method_desc'] = 'Tag Manager è il metodo consigliato: sono i tag a decidere cosa viene inviato a Matomo, a partire dai dati che Moodle inserisce nel dataLayer. Il tracciamento server-side non usa né script né cookie, e richiede il token di autenticazione.';
$string['method_disabled'] = 'Disattivato';
$string['method_server'] = 'Server-side (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Nessun dato per questo periodo.';
$string['notconnected'] = 'Nelle impostazioni di Matomo Site Kit mancano l\'ID sito e il token di autenticazione. I report compariranno qui quando un amministratore li avrà aggiunti.';
$string['openmatomo'] = 'Apri Matomo';
$string['optout'] = 'Preferenze sulla misurazione delle visite';
$string['optoutlink'] = 'Link di opt-out';
$string['optoutlink_desc'] = 'Aggiunge a piè di pagina un link alla pagina in cui i visitatori possono opporsi alla misurazione. Il link è sempre presente nel profilo dell\'utente.';
$string['page'] = 'Pagina';
$string['pageviews'] = 'Visualizzazioni di pagina';
$string['performance'] = 'Prestazioni delle pagine (secondi)';
$string['period'] = 'Periodo';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Privacy';
$string['privacy:metadata:matomo'] = 'Le pagine e le azioni vengono inviate all\'istanza Matomo scelta dall\'amministratore del sito, per misurarne le visite.';
$string['privacy:metadata:matomo:events'] = 'Azioni come un accesso, un\'iscrizione, un corso completato o un quiz consegnato, senza valutazioni né risposte.';
$string['privacy:metadata:matomo:ip'] = 'L\'indirizzo IP, che Matomo può anonimizzare.';
$string['privacy:metadata:matomo:pages'] = 'L\'indirizzo e il titolo delle pagine visitate, con il relativo corso e la relativa attività.';
$string['privacy:metadata:matomo:payments'] = 'Il numero, l’importo e la valuta dei pagamenti per un corso.';
$string['privacy:metadata:matomo:referrer'] = 'L’indirizzo della pagina precedente, o del sito da cui arriva l’utente.';
$string['privacy:metadata:matomo:role'] = 'Il ruolo dell\'utente nel corso.';
$string['privacy:metadata:matomo:search'] = 'Le parole cercate nel sito.';
$string['privacy:metadata:matomo:useragent'] = 'Il browser e la lingua dell\'utente.';
$string['privacy:metadata:matomo:userid'] = 'Un hash con chiave dell\'ID dell\'utente, se l\'amministratore ha attivato questa opzione.';
$string['privacy:metadata:preference'] = 'Azioni registrate in assenza dell\'utente, come un corso completato da un\'elaborazione pianificata. Vengono inviate a Matomo con la pagina successiva visitata dall\'utente, poi eliminate.';
$string['requests'] = 'Richieste';
$string['siteid'] = 'ID sito';
$string['siteid_desc'] = 'In Matomo, Amministrazione > Siti web > Amministrazione. Con Tag Manager serve solo per i report e i chatbot AI.';
$string['sitereport'] = 'Statistiche Matomo';
$string['sitesearch'] = 'Ricerche';
$string['sitesearch_desc'] = 'Parole cercate nei corsi, nei forum, nei tag e nella ricerca globale, per i report Ricerca sul sito di Matomo.';
$string['test'] = 'Prova';
$string['testblocked'] = 'Moodle non è autorizzato a chiamare {$a}. Controllare le impostazioni di sicurezza HTTP di Moodle. Se Matomo si trova su una rete privata, il file README del plugin spiega come autorizzarlo.';
$string['testconnection'] = 'Prova la connessione';
$string['testexcluded'] = 'Moodle è collegato, ma Matomo rimuove il parametro "id" dagli URL, quindi non può distinguere un corso o un\'attività dagli altri. In Matomo, andare in Amministrazione > Siti web > Impostazioni e togliere "id" dai parametri esclusi.';
$string['testnoscript'] = 'Matomo non fornisce {$a}. Verificare l\'URL e che il contenitore sia pubblicato.';
$string['testok'] = 'Moodle è collegato al sito Matomo "{$a}".';
$string['testscript'] = 'Lo script di tracciamento è disponibile. Aggiungere l\'ID sito e il token di autenticazione per vedere i report in Moodle.';
$string['testtoken'] = 'Matomo ha rifiutato l\'ID sito o il token di autenticazione. Il token deve avere il permesso "Vista" su questo sito. Il motivo è nel log degli errori PHP.';
$string['timeonpage'] = 'Tempo medio sulla pagina';
$string['token'] = 'Token di autenticazione';
$string['token_desc'] = 'In Matomo, Amministrazione > Personale > Sicurezza. Necessario per i report e le annotazioni. Il tracciamento server-side richiede un token con il permesso "Scrittura". Viene cifrato nel database.';
$string['topactivities'] = 'Attività principali';
$string['topcourses'] = 'Corsi principali';
$string['topcourses_dimension'] = 'Per vedere questo elenco, associare una dimensione personalizzata di Matomo a "Titolo abbreviato del corso" nelle impostazioni del plugin.';
$string['topevents'] = 'Eventi principali';
$string['toppages'] = 'Pagine principali';
$string['unavailable'] = 'Matomo non ha risposto. Il motivo è nel log degli errori PHP.';
$string['userid'] = 'ID utente';
$string['userid_desc'] = 'Riconosce gli utenti collegati su tutti i loro dispositivi, con un hash con chiave del loro ID Moodle. Il nome e l\'indirizzo email non vengono mai inviati. Resta comunque un dato personale.';
$string['visitduration'] = 'Durata media della visita';
$string['visits'] = 'Visite';
$string['visitsoverview'] = 'Riepilogo delle visite';
