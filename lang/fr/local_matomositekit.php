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
 * French strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Événements de compte';
$string['accountevents_desc'] = 'Connexions, déconnexions et comptes créés par leur titulaire : <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Acquisition';
$string['activity'] = 'Activité';
$string['aichatbot'] = 'Chatbot IA';
$string['aichatbots'] = 'Chatbots IA';
$string['aichatbots_desc'] = 'Pages que ChatGPT, Claude, Perplexity, Gemini ou Mistral lisent pour leurs utilisateurs. Ces chatbots n’exécutent pas JavaScript, c’est donc Moodle qui prévient Matomo. Nécessite Matomo 5.7 ou supérieur et l’ID du site.';
$string['annotatecourse'] = 'Ajouter un cours publié aux annotations Matomo';
$string['annotation'] = 'Cours publié : {$a}';
$string['annotations'] = 'Annotations';
$string['annotations_desc'] = 'Ajoute une note sur les graphiques Matomo à la publication d’un cours. Nécessite le token d’authentification.';
$string['avg_time_dom_completion'] = 'Génération du DOM';
$string['avg_time_dom_processing'] = 'Traitement du DOM';
$string['avg_time_network'] = 'Réseau';
$string['avg_time_on_load'] = 'Onload';
$string['avg_time_server'] = 'Serveur';
$string['avg_time_transfer'] = 'Transfert';
$string['bouncerate'] = 'Taux de rebond';
$string['cachedef_failures'] = 'Requêtes à Matomo en échec';
$string['cachedef_labels'] = 'Tags et champs personnalisés des cours';
$string['cachedef_reports'] = 'Rapports lus dans Matomo';
$string['change'] = '{$a} par rapport à la période précédente';
$string['checkdisabled'] = 'Le suivi est désactivé.';
$string['checkduplicate'] = 'Le plugin Web Analytics envoie aussi les visites à Matomo. Désactivez son suivi Matomo, sinon les visites risquent d’être comptées deux fois.';
$string['checkincomplete'] = 'Le suivi n’est pas encore configuré. Saisissez l’URL de Matomo et les informations demandées par la méthode de suivi.';
$string['checkok'] = 'Le suivi est actif : {$a}.';
$string['cleanevents'] = 'Supprimer les anciens événements non envoyés à Matomo';
$string['connection'] = 'Connexion';
$string['consentmode'] = 'Consentement';
$string['consentmode_desc'] = 'Ce que fait Matomo tant que le visiteur n’a pas donné son consentement. Le tracking hybride demande Matomo 6.1 ou plus, ou Matomo Cloud, avec l’exemption CNIL et le tracking hybride activés dans Administration > Vie privée > Conformité.';
$string['consentmode_disablecookies'] = 'Ne jamais utiliser de cookies';
$string['consentmode_hybrid'] = 'Mesurer tous les visiteurs, plus de données après consentement (tracking hybride)';
$string['consentmode_none'] = 'Suivre sans demander le consentement';
$string['consentmode_requireconsent'] = 'Attendre le consentement pour suivre';
$string['consentmode_requirecookieconsent'] = 'Suivre sans cookies jusqu’au consentement';
$string['consentpolicy'] = 'Politique du site qui couvre Matomo';
$string['consentpolicy_desc'] = 'Matomo respecte la réponse de chaque utilisateur à cette politique. Choisissez une politique optionnelle, pour que les utilisateurs puissent la refuser. Les visiteurs non connectés n’y ont pas répondu, ils ne sont donc pas suivis sans un autre consentement. Avec Tag Manager, les événements <code>cmp_consent_granted</code> et <code>cmp_consent_denied</code> sont envoyés dans le dataLayer, pour les déclencheurs de vos balises. Nécessite le plugin Politiques comme gestionnaire des politiques du site.';
$string['contactlinks'] = 'Liens e-mail et téléphone';
$string['contactlinks_desc'] = 'Clics sur ces liens, sans l’adresse ni le numéro : <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'ID du conteneur';
$string['containerid_desc'] = 'Dans Matomo, Tag Manager > Gérer Conteneurs. Vous pouvez coller l’URL du conteneur.';
$string['course'] = 'Cours';
$string['coursereport'] = 'Statistiques Matomo';
$string['datalayer'] = 'Nom du dataLayer';
$string['datalayer_desc'] = 'Choisissez <code>dataLayer</code> pour partager les données avec Google Tag Manager.';
$string['dimension_activity_name'] = 'Nom de l’activité';
$string['dimension_activity_tags'] = 'Tags de l’activité';
$string['dimension_activity_type'] = 'Type d’activité';
$string['dimension_course_category'] = 'Catégorie de cours';
$string['dimension_course_field'] = 'Champ de cours : {$a}';
$string['dimension_course_name'] = 'Nom complet du cours';
$string['dimension_course_shortname'] = 'Nom abrégé du cours';
$string['dimension_course_tags'] = 'Tags du cours';
$string['dimension_locale'] = 'Langue';
$string['dimension_page_type'] = 'Type de page';
$string['dimension_section_name'] = 'Nom de section';
$string['dimension_tag_name'] = 'Tag d’une page de tag';
$string['dimension_user_login_status'] = 'Statut de connexion';
$string['dimension_user_role'] = 'Rôle';
$string['dimensions'] = 'Dimensions personnalisées';
$string['dimensions_add'] = 'Ajouter une dimension personnalisée';
$string['dimensions_desc'] = 'Créez des dimensions personnalisées de portée « Action » dans Matomo (Administration > Sites web > Dimensions personnalisées), puis choisissez la valeur que chacune reçoit. « Nom abrégé du cours » est nécessaire aux statistiques de chaque cours et à la liste des principaux cours, quelle que soit la méthode de suivi. Avec Tag Manager, renseignez aussi les dimensions dans les balises de votre conteneur, à partir des variables du dataLayer qui portent le même nom.';
$string['dimensions_duplicate'] = 'Utilisez chaque ID de dimension et chaque valeur une seule fois.';
$string['dimensions_id'] = 'ID de la dimension';
$string['dimensions_incomplete'] = 'Saisissez l’ID de la dimension, un nombre, et choisissez sa valeur.';
$string['dimensions_value'] = 'Valeur';
$string['domains'] = 'Autres domaines du même site';
$string['domains_desc'] = 'Les visites continuent d’un domaine à l’autre, par exemple <code>www.example.com, moodle.example.com</code>. Séparez-les par des virgules.';
$string['donottrack'] = 'Respecter « Do Not Track »';
$string['donottrack_desc'] = 'Ne pas suivre les visiteurs dont le navigateur le demande.';
$string['ecommerce'] = 'Inscriptions payantes';
$string['ecommerce_desc'] = 'Cours vendus avec la méthode « Inscription après paiement » : <code>view_item</code> sur la page d’inscription, puis <code>purchase</code>. Activez l’e-commerce pour le site dans Matomo.';
$string['errorpages'] = 'Pages d’erreur';
$string['errorpages_desc'] = 'Pages introuvables et accès refusés, avec la page qui y a mené : <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Événement';
$string['events'] = 'Événements';
$string['excludeadmins'] = 'Exclure les administrateurs';
$string['excludeadmins_desc'] = 'Ne pas suivre les administrateurs du site.';
$string['excludedpaths'] = 'Pages exclues';
$string['excludedpaths_desc'] = 'Un chemin par ligne, <code>&#42;</code> remplace n’importe quel texte. Exemple : <code>/mod/wiki/&#42;</code>. L’administration, les profils des utilisateurs, la messagerie, les notes et les rapports ne sont jamais suivis.';
$string['excludedroles'] = 'Rôles exclus';
$string['excludedroles_desc'] = 'Les utilisateurs ne sont pas suivis là où ils ont l’un de ces rôles. L’enseignant d’un cours reste suivi comme étudiant dans un autre.';
$string['exitrate'] = 'Taux de sortie';
$string['heartbeat'] = 'Minuterie heartbeat';
$string['heartbeat_desc'] = 'Nombre de secondes entre deux requêtes qui mesurent le temps passé sur la dernière page d’une visite. 0 la désactive.';
$string['host'] = 'URL de Matomo';
$string['host_desc'] = 'Matomo On-Premise ou Matomo Cloud, par exemple <code>https://matomo.example.com</code>. Le token d’authentification est supprimé quand cette URL change.';
$string['lastdays'] = '{$a} derniers jours';
$string['learningevents'] = 'Événements d’apprentissage';
$string['learningevents_desc'] = 'Ce que les utilisateurs font dans leurs cours : <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Les notes et les réponses ne sont jamais envoyées.';
$string['limited'] = 'Seule la page principale du cours est comptée. Pour inclure ses activités, un administrateur peut renseigner la dimension personnalisée « Nom abrégé du cours » dans les paramètres de Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Voir les statistiques Matomo d’un cours';
$string['matomositekit:viewreport'] = 'Voir les statistiques Matomo du site';
$string['measurement'] = 'Mesure';
$string['method'] = 'Méthode de suivi';
$string['method_classic'] = 'Code de suivi JavaScript';
$string['method_desc'] = 'Tag Manager est recommandé : vos balises décident de ce qui est envoyé à Matomo, à partir des données que Moodle place dans le dataLayer. Le suivi côté serveur n’utilise ni script ni cookie, et nécessite le token d’authentification.';
$string['method_disabled'] = 'Désactivé';
$string['method_server'] = 'Côté serveur (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Aucune donnée pour cette période.';
$string['notconnected'] = 'L’ID du site et le token d’authentification manquent dans les paramètres de Matomo Site Kit. Les rapports s’afficheront ici dès qu’un administrateur les aura ajoutés.';
$string['openmatomo'] = 'Ouvrir Matomo';
$string['optout'] = 'Choix sur la mesure d’audience';
$string['optoutlink'] = 'Lien d’opt-out';
$string['optoutlink_desc'] = 'Ajoute au pied de page un lien vers la page où les visiteurs peuvent s’opposer à la mesure. Ce lien figure toujours dans le profil de l’utilisateur.';
$string['page'] = 'Page';
$string['pageviews'] = 'Pages vues';
$string['performance'] = 'Performance des pages (secondes)';
$string['period'] = 'Période';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Confidentialité';
$string['privacy:metadata:matomo'] = 'Les pages et les actions sont envoyées à l’instance Matomo choisie par l’administrateur du site, pour en mesurer l’audience.';
$string['privacy:metadata:matomo:events'] = 'Les actions comme une connexion, une inscription, un cours terminé ou un test envoyé, sans les notes ni les réponses.';
$string['privacy:metadata:matomo:ip'] = 'L’adresse IP, que Matomo peut anonymiser.';
$string['privacy:metadata:matomo:pages'] = 'L’adresse et le titre des pages visitées, avec leur cours et leur activité.';
$string['privacy:metadata:matomo:payments'] = 'Le numéro, le montant et la devise des paiements pour un cours.';
$string['privacy:metadata:matomo:referrer'] = 'L’adresse de la page précédente, ou du site d’où vient l’utilisateur.';
$string['privacy:metadata:matomo:role'] = 'Le rôle de l’utilisateur dans le cours.';
$string['privacy:metadata:matomo:search'] = 'Les mots recherchés sur le site.';
$string['privacy:metadata:matomo:useragent'] = 'Le navigateur et la langue de l’utilisateur.';
$string['privacy:metadata:matomo:userid'] = 'Un hachage avec clé de l’ID de l’utilisateur, si l’administrateur a activé cette option.';
$string['privacy:metadata:preference'] = 'Les actions enregistrées en l’absence de l’utilisateur, comme un cours marqué terminé par une tâche programmée. Elles sont envoyées à Matomo avec la prochaine page que l’utilisateur consulte, puis supprimées.';
$string['requests'] = 'Requêtes';
$string['siteid'] = 'ID du site';
$string['siteid_desc'] = 'Dans Matomo, Administration > Sites web > Gérer. Avec Tag Manager, il ne sert qu’aux rapports et aux chatbots IA.';
$string['sitereport'] = 'Statistiques Matomo';
$string['sitesearch'] = 'Recherches';
$string['sitesearch_desc'] = 'Mots recherchés dans les cours, les forums, les tags et la recherche globale, pour les rapports Recherche sur le site de Matomo.';
$string['test'] = 'Tester';
$string['testblocked'] = 'Moodle n’est pas autorisé à appeler {$a}. Vérifiez les réglages de sécurité HTTP de Moodle. Si votre Matomo est sur un réseau privé, le fichier README du plugin explique comment l’autoriser.';
$string['testconnection'] = 'Tester la connexion';
$string['testexcluded'] = 'Moodle est connecté, mais Matomo retire le paramètre « id » des URL et ne peut donc pas distinguer un cours ou une activité d’un autre. Dans Matomo, allez dans Administration > Sites web > Paramètres et retirez « id » des paramètres exclus.';
$string['testnoscript'] = 'Matomo ne fournit pas {$a}. Vérifiez l’URL, et que le conteneur est publié.';
$string['testok'] = 'Moodle est connecté au site Matomo « {$a} ».';
$string['testscript'] = 'Le script de suivi est accessible. Ajoutez l’ID du site et le token d’authentification pour voir les rapports dans Moodle.';
$string['testtoken'] = 'Matomo a refusé l’ID du site ou le token d’authentification. Le token doit avoir la permission « Vue » sur ce site. La raison figure dans le journal d’erreurs PHP.';
$string['timeonpage'] = 'Temps moyen sur la page';
$string['token'] = 'Token d’authentification';
$string['token_desc'] = 'Dans Matomo, Administration > Personnel > Sécurité. Nécessaire aux rapports et aux annotations. Le suivi côté serveur demande un token avec la permission « Écriture ». Il est chiffré dans la base de données.';
$string['topactivities'] = 'Principales activités';
$string['topcourses'] = 'Principaux cours';
$string['topcourses_dimension'] = 'Pour voir cette liste, associez une dimension personnalisée Matomo à « Nom abrégé du cours » dans les paramètres du plugin.';
$string['topevents'] = 'Principaux événements';
$string['toppages'] = 'Principales pages';
$string['unavailable'] = 'Matomo n’a pas répondu. La raison figure dans le journal d’erreurs PHP.';
$string['userid'] = 'Identifiant utilisateur';
$string['userid_desc'] = 'Reconnaît les utilisateurs connectés sur tous leurs appareils, grâce à un hachage avec clé de leur ID Moodle. Leur nom et leur adresse e-mail ne sont jamais envoyés. Cela reste une donnée personnelle.';
$string['visitduration'] = 'Durée moyenne d’une visite';
$string['visits'] = 'Visites';
$string['visitsoverview'] = 'Récapitulatif des visites';
