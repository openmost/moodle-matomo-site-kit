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
 * Spanish strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Eventos de cuenta';
$string['accountevents_desc'] = 'Inicios de sesión, cierres de sesión y cuentas creadas por su titular: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Adquisición';
$string['activity'] = 'Actividad';
$string['aichatbot'] = 'Chatbot de IA';
$string['aichatbots'] = 'Chatbots de IA';
$string['aichatbots_desc'] = 'Páginas que ChatGPT, Claude, Perplexity, Gemini o Mistral leen para sus usuarios. Estos chatbots no ejecutan JavaScript, por lo que es Moodle quien avisa a Matomo. Requiere Matomo 5.7 o posterior y el ID del sitio.';
$string['annotatecourse'] = 'Añadir un curso publicado a las anotaciones de Matomo';
$string['annotation'] = 'Curso publicado: {$a}';
$string['annotations'] = 'Anotaciones';
$string['annotations_desc'] = 'Añade una nota a los gráficos de Matomo cuando se publica un curso. Requiere el token de autenticación.';
$string['avg_time_dom_completion'] = 'Finalización del DOM';
$string['avg_time_dom_processing'] = 'Procesamiento del DOM';
$string['avg_time_network'] = 'Red';
$string['avg_time_on_load'] = 'On load';
$string['avg_time_server'] = 'Servidor';
$string['avg_time_transfer'] = 'Transferencia';
$string['bouncerate'] = 'Porcentaje de rebote';
$string['cachedef_failures'] = 'Solicitudes a Matomo fallidas';
$string['cachedef_labels'] = 'Marcas y campos personalizados de los cursos';
$string['cachedef_reports'] = 'Informes leídos en Matomo';
$string['change'] = '{$a} respecto al período anterior';
$string['checkdisabled'] = 'El seguimiento está desactivado.';
$string['checkduplicate'] = 'La extensión Web Analytics también envía visitas a Matomo. Desactive su seguimiento de Matomo o es posible que las visitas se cuenten dos veces.';
$string['checkincomplete'] = 'El seguimiento aún no está configurado. Introduzca la URL de Matomo y los datos que requiere el método de seguimiento.';
$string['checkok'] = 'El seguimiento está activo: {$a}.';
$string['cleanevents'] = 'Eliminar los eventos antiguos no enviados a Matomo';
$string['connection'] = 'Conexión';
$string['consentmode'] = 'Consentimiento';
$string['consentmode_desc'] = 'Lo que hace Matomo antes de que el visitante dé su consentimiento. El seguimiento híbrido requiere Matomo 6.1 o posterior, o Matomo Cloud, con la exención de la CNIL y el seguimiento híbrido activados en Administración > Privacidad > Cumplimiento.';
$string['consentmode_disablecookies'] = 'No usar nunca cookies';
$string['consentmode_hybrid'] = 'Medir a todos los visitantes, más datos tras el consentimiento (seguimiento híbrido)';
$string['consentmode_none'] = 'Medir sin pedir el consentimiento';
$string['consentmode_requireconsent'] = 'Esperar el consentimiento para medir';
$string['consentmode_requirecookieconsent'] = 'Medir sin cookies hasta obtener el consentimiento';
$string['consentpolicy'] = 'Política del sitio que cubre Matomo';
$string['consentpolicy_desc'] = 'Matomo respeta la respuesta de cada usuario a esta política. Elija una política opcional, para que los usuarios puedan rechazarla. Los visitantes que no han iniciado sesión no han respondido, así que no se les mide sin otro consentimiento. Con Tag Manager, los eventos <code>cmp_consent_granted</code> y <code>cmp_consent_denied</code> se envían al dataLayer, para los activadores de sus etiquetas. Requiere la extensión Políticas como manejador de políticas del sitio.';
$string['contactlinks'] = 'Enlaces de correo electrónico y teléfono';
$string['contactlinks_desc'] = 'Clics en estos enlaces, sin la dirección ni el número: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'ID del contenedor';
$string['containerid_desc'] = 'En Matomo, Tag Manager > Administrar Contenedores. Puede pegar la URL del contenedor.';
$string['course'] = 'Curso';
$string['coursereport'] = 'Estadísticas de Matomo';
$string['datalayer'] = 'Nombre del dataLayer';
$string['datalayer_desc'] = 'Elija <code>dataLayer</code> para compartir los datos con Google Tag Manager.';
$string['dimension_activity_name'] = 'Nombre de la actividad';
$string['dimension_activity_tags'] = 'Marcas de la actividad';
$string['dimension_activity_type'] = 'Tipo de actividad';
$string['dimension_course_category'] = 'Categoría del curso';
$string['dimension_course_field'] = 'Campo del curso: {$a}';
$string['dimension_course_name'] = 'Nombre completo del curso';
$string['dimension_course_shortname'] = 'Nombre corto del curso';
$string['dimension_course_tags'] = 'Marcas del curso';
$string['dimension_locale'] = 'Idioma';
$string['dimension_page_type'] = 'Tipo de página';
$string['dimension_section_name'] = 'Nombre de sección';
$string['dimension_tag_name'] = 'Marca de una página de marca';
$string['dimension_user_login_status'] = 'Estado de inicio de sesión';
$string['dimension_user_role'] = 'Rol';
$string['dimensions'] = 'Dimensiones personalizadas';
$string['dimensions_add'] = 'Añadir una dimensión personalizada';
$string['dimensions_desc'] = 'Cree dimensiones personalizadas de ámbito "Acción" en Matomo (Administración > Sitios de internet > Dimensiones personalizadas) y, después, elija el valor que recibe cada una. "Nombre corto del curso" es necesario para las estadísticas de cada curso y para la lista de cursos principales, con cualquier método de seguimiento. Con Tag Manager, indique también las dimensiones en las etiquetas de su contenedor, a partir de las variables del dataLayer que tienen el mismo nombre.';
$string['dimensions_duplicate'] = 'Use cada ID de dimensión y cada valor una sola vez.';
$string['dimensions_id'] = 'ID de la dimensión';
$string['dimensions_incomplete'] = 'Introduzca el ID de la dimensión, un número, y elija su valor.';
$string['dimensions_value'] = 'Valor';
$string['domains'] = 'Otros dominios del mismo sitio';
$string['domains_desc'] = 'Las visitas continúan de un dominio a otro, por ejemplo <code>www.example.com, moodle.example.com</code>. Sepárelos con comas.';
$string['donottrack'] = 'Respetar "Do Not Track"';
$string['donottrack_desc'] = 'No medir a los visitantes cuyo navegador lo pida.';
$string['ecommerce'] = 'Matriculaciones de pago';
$string['ecommerce_desc'] = 'Cursos vendidos con el método "Inscripción en pago": <code>view_item</code> en la página de matriculación y, después, <code>purchase</code>. Active el comercio electrónico del sitio en Matomo.';
$string['errorpages'] = 'Páginas de error';
$string['errorpages_desc'] = 'Páginas que no existen y accesos denegados, con la página que llevó a ellos: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Evento';
$string['events'] = 'Eventos';
$string['excludeadmins'] = 'Excluir a los administradores';
$string['excludeadmins_desc'] = 'No medir a los administradores del sitio.';
$string['excludedpaths'] = 'Páginas excluidas';
$string['excludedpaths_desc'] = 'Una ruta por línea, <code>&#42;</code> sustituye cualquier texto. Ejemplo: <code>/mod/wiki/&#42;</code>. La administración, los perfiles de usuario, los mensajes, las calificaciones y los informes nunca se miden.';
$string['excludedroles'] = 'Roles excluidos';
$string['excludedroles_desc'] = 'No se mide a los usuarios allí donde tienen uno de estos roles. Al profesor de un curso se le sigue midiendo como estudiante en otro.';
$string['exitrate'] = 'Porcentaje de salida';
$string['heartbeat'] = 'Temporizador heartbeat';
$string['heartbeat_desc'] = 'Segundos entre dos solicitudes que miden el tiempo pasado en la última página de una visita. Con 0 se desactiva.';
$string['host'] = 'URL de Matomo';
$string['host_desc'] = 'Matomo On-Premise o Matomo Cloud, por ejemplo <code>https://matomo.example.com</code>. El token de autenticación se elimina cuando cambia esta URL.';
$string['lastdays'] = 'Últimos {$a} días';
$string['learningevents'] = 'Eventos de aprendizaje';
$string['learningevents_desc'] = 'Lo que hacen los usuarios en sus cursos: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. Las calificaciones y las respuestas nunca se envían.';
$string['limited'] = 'Solo se cuenta la página principal del curso. Para incluir sus actividades, un administrador puede indicar la dimensión personalizada "Nombre corto del curso" en la configuración de Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Ver las estadísticas de Matomo de un curso';
$string['matomositekit:viewreport'] = 'Ver las estadísticas de Matomo del sitio';
$string['measurement'] = 'Medición';
$string['method'] = 'Método de seguimiento';
$string['method_classic'] = 'Código de seguimiento JavaScript';
$string['method_desc'] = 'Se recomienda Tag Manager: sus etiquetas deciden qué se envía a Matomo, a partir de los datos que Moodle pone en el dataLayer. El seguimiento del lado del servidor no usa scripts ni cookies, y requiere el token de autenticación.';
$string['method_disabled'] = 'Desactivado';
$string['method_server'] = 'Del lado del servidor (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'No hay datos para este período.';
$string['notconnected'] = 'Faltan el ID del sitio y el token de autenticación en la configuración de Matomo Site Kit. Los informes aparecerán aquí cuando un administrador los haya añadido.';
$string['openmatomo'] = 'Abrir Matomo';
$string['optout'] = 'Opciones de medición de audiencia';
$string['optoutlink'] = 'Enlace de exclusión voluntaria';
$string['optoutlink_desc'] = 'Añade al pie de página un enlace a la página donde los visitantes pueden oponerse a la medición. El enlace siempre está en el perfil del usuario.';
$string['page'] = 'Página';
$string['pageviews'] = 'Páginas vistas';
$string['performance'] = 'Rendimiento de las páginas (segundos)';
$string['period'] = 'Período';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Privacidad';
$string['privacy:metadata:matomo'] = 'Las páginas y las acciones se envían a la instancia de Matomo elegida por el administrador del sitio, para medir su audiencia.';
$string['privacy:metadata:matomo:events'] = 'Acciones como un inicio de sesión, una matriculación, un curso finalizado o un cuestionario enviado, sin calificaciones ni respuestas.';
$string['privacy:metadata:matomo:ip'] = 'La dirección IP, que Matomo puede anonimizar.';
$string['privacy:metadata:matomo:pages'] = 'La dirección y el título de las páginas visitadas, con su curso y su actividad.';
$string['privacy:metadata:matomo:payments'] = 'El número, el importe y la moneda de los pagos de un curso.';
$string['privacy:metadata:matomo:referrer'] = 'La dirección de la página anterior, o del sitio del que viene el usuario.';
$string['privacy:metadata:matomo:role'] = 'El rol del usuario en el curso.';
$string['privacy:metadata:matomo:search'] = 'Las palabras buscadas en el sitio.';
$string['privacy:metadata:matomo:useragent'] = 'El navegador y el idioma del usuario.';
$string['privacy:metadata:matomo:userid'] = 'Un hash con clave del ID del usuario, si el administrador ha activado esta opción.';
$string['privacy:metadata:preference'] = 'Acciones registradas en ausencia del usuario, como un curso que una tarea programada marca como finalizado. Se envían a Matomo con la siguiente página que visita el usuario y, después, se eliminan.';
$string['requests'] = 'Solicitudes';
$string['siteid'] = 'ID del sitio';
$string['siteid_desc'] = 'En Matomo, Administración > Sitios de internet > Administrar. Con Tag Manager, solo se usa para los informes y los chatbots de IA.';
$string['sitereport'] = 'Estadísticas de Matomo';
$string['sitesearch'] = 'Búsquedas';
$string['sitesearch_desc'] = 'Palabras buscadas en los cursos, los foros, las marcas y la búsqueda global, para los informes de Búsqueda interna de Matomo.';
$string['test'] = 'Probar';
$string['testblocked'] = 'Moodle no tiene permiso para llamar a {$a}. Compruebe los ajustes de seguridad HTTP de Moodle. Si su Matomo está en una red privada, el archivo README del plugin explica cómo permitirlo.';
$string['testconnection'] = 'Probar la conexión';
$string['testexcluded'] = 'Moodle está conectado, pero Matomo elimina el parámetro "id" de las URL, por lo que no puede distinguir un curso o una actividad de otros. En Matomo, vaya a Administración > Sitios de internet > Configuración y quite "id" de los parámetros excluidos.';
$string['testnoscript'] = 'Matomo no sirve {$a}. Compruebe la URL y que el contenedor esté publicado.';
$string['testok'] = 'Moodle está conectado al sitio de Matomo "{$a}".';
$string['testscript'] = 'El script de seguimiento está disponible. Añada el ID del sitio y el token de autenticación para ver los informes en Moodle.';
$string['testtoken'] = 'Matomo ha rechazado el ID del sitio o el token de autenticación. El token necesita el permiso "Ver" en este sitio. El motivo está en el registro de errores de PHP.';
$string['timeonpage'] = 'Tiempo medio en la página';
$string['token'] = 'Token de autenticación';
$string['token_desc'] = 'En Matomo, Administración > Personal > Seguridad. Es necesario para los informes y las anotaciones. El seguimiento del lado del servidor requiere un token con el permiso "Escritura". Se guarda cifrado en la base de datos.';
$string['topactivities'] = 'Actividades principales';
$string['topcourses'] = 'Cursos principales';
$string['topcourses_dimension'] = 'Para ver esta lista, asocie una dimensión personalizada de Matomo a "Nombre corto del curso" en la configuración de la extensión.';
$string['topevents'] = 'Eventos principales';
$string['toppages'] = 'Páginas principales';
$string['unavailable'] = 'Matomo no ha respondido. El motivo está en el registro de errores de PHP.';
$string['userid'] = 'ID de usuario';
$string['userid_desc'] = 'Reconoce a los usuarios que han iniciado sesión en todos sus dispositivos, con un hash con clave de su ID de Moodle. Su nombre y su dirección de correo electrónico nunca se envían. Sigue siendo un dato personal.';
$string['visitduration'] = 'Duración media de la visita';
$string['visits'] = 'Visitas';
$string['visitsoverview'] = 'Visión general de visitas';
