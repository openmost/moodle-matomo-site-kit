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
 * European Portuguese strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Eventos da conta';
$string['accountevents_desc'] = 'Inícios de sessão, saídas e contas criadas pelo próprio utilizador: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Aquisição';
$string['activity'] = 'Atividade';
$string['aichatbot'] = 'Chatbot de IA';
$string['aichatbots'] = 'Chatbots de IA';
$string['aichatbots_desc'] = 'Páginas que o ChatGPT, Claude, Perplexity, Gemini ou Mistral leem para os seus utilizadores. Estes chatbots não executam JavaScript, por isso é o próprio Moodle que informa o Matomo. Requer o Matomo 5.7 ou superior e o ID do site.';
$string['annotatecourse'] = 'Adicionar a publicação de uma disciplina às anotações do Matomo';
$string['annotation'] = 'Disciplina publicada: {$a}';
$string['annotations'] = 'Anotações';
$string['annotations_desc'] = 'Adiciona uma nota aos gráficos do Matomo quando uma disciplina é publicada. Requer o token de autenticação.';
$string['avg_time_dom_completion'] = 'Conclusão do DOM';
$string['avg_time_dom_processing'] = 'Processamento do DOM';
$string['avg_time_network'] = 'Rede';
$string['avg_time_on_load'] = 'On load';
$string['avg_time_server'] = 'Servidor';
$string['avg_time_transfer'] = 'Transferência';
$string['bouncerate'] = 'Taxa de ressalto';
$string['cachedef_failures'] = 'Pedidos ao Matomo que falharam';
$string['cachedef_labels'] = 'Palavras-chave e campos personalizados das disciplinas';
$string['cachedef_reports'] = 'Relatórios lidos no Matomo';
$string['change'] = '{$a} em relação ao período anterior';
$string['checkdisabled'] = 'A monitorização está desativada.';
$string['checkduplicate'] = 'O módulo Web Analytics também envia visitas para o Matomo. Desative a monitorização do Matomo nesse módulo, ou as visitas poderão ser contadas duas vezes.';
$string['checkincomplete'] = 'A monitorização ainda não está configurada. Introduza o URL do Matomo e os dados necessários para o método de monitorização.';
$string['checkok'] = 'A monitorização está ativa: {$a}.';
$string['cleanevents'] = 'Eliminar eventos antigos não enviados para o Matomo';
$string['connection'] = 'Ligação';
$string['consentmode'] = 'Consentimento';
$string['consentmode_desc'] = 'O que o Matomo faz antes de o visitante dar o seu consentimento. O rastreamento híbrido requer o Matomo 6.1 ou posterior, ou o Matomo Cloud, com a isenção da CNIL e o rastreamento híbrido ativados em Administração > Privacidade > Conformidade.';
$string['consentmode_disablecookies'] = 'Nunca utilizar cookies';
$string['consentmode_hybrid'] = 'Medir todos os visitantes, mais dados após o consentimento (rastreamento híbrido)';
$string['consentmode_none'] = 'Monitorizar sem pedir consentimento';
$string['consentmode_requireconsent'] = 'Aguardar o consentimento antes de monitorizar';
$string['consentmode_requirecookieconsent'] = 'Monitorizar sem cookies até haver consentimento';
$string['consentpolicy'] = 'Política do site que abrange o Matomo';
$string['consentpolicy_desc'] = 'O Matomo respeita a resposta de cada utilizador a esta política. Utilize uma política opcional, para que os utilizadores a possam recusar. Os visitantes não autenticados não responderam, pelo que não são monitorizados sem outro consentimento. Com o Tag Manager, os eventos <code>cmp_consent_granted</code> e <code>cmp_consent_denied</code> são enviados para o dataLayer, para os acionadores das suas tags. Requer o módulo Políticas como controlador de políticas do site.';
$string['contactlinks'] = 'Hiperligações de e-mail e telefone';
$string['contactlinks_desc'] = 'Cliques nestas hiperligações, sem o endereço nem o número: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'ID do contentor';
$string['containerid_desc'] = 'No Matomo, Tag Manager > Gerir contentores. Pode colar o URL do contentor.';
$string['course'] = 'Disciplina';
$string['coursereport'] = 'Estatísticas do Matomo';
$string['datalayer'] = 'Nome do dataLayer';
$string['datalayer_desc'] = 'Escolha <code>dataLayer</code> para partilhar os dados com o Google Tag Manager.';
$string['dimension_activity_name'] = 'Nome da atividade';
$string['dimension_activity_tags'] = 'Palavras-chave da atividade';
$string['dimension_activity_type'] = 'Tipo de atividade';
$string['dimension_course_category'] = 'Categoria da disciplina';
$string['dimension_course_field'] = 'Campo da disciplina: {$a}';
$string['dimension_course_name'] = 'Nome completo da disciplina';
$string['dimension_course_shortname'] = 'Nome curto da disciplina';
$string['dimension_course_tags'] = 'Palavras-chave da disciplina';
$string['dimension_locale'] = 'Idioma';
$string['dimension_page_type'] = 'Tipo de página';
$string['dimension_section_name'] = 'Nome da secção';
$string['dimension_tag_name'] = 'Palavra-chave de uma página de palavra-chave';
$string['dimension_user_login_status'] = 'Estado da sessão';
$string['dimension_user_role'] = 'Papel';
$string['dimensions'] = 'Dimensões personalizadas';
$string['dimensions_add'] = 'Adicionar uma dimensão personalizada';
$string['dimensions_desc'] = 'Crie no Matomo dimensões personalizadas no âmbito "Ação" (Administração > Sites > Dimensões personalizadas) e escolha depois o valor que cada uma recebe. O "Nome curto da disciplina" é necessário para as estatísticas de cada disciplina e para a lista das disciplinas mais vistas, com qualquer método de monitorização. Com o Tag Manager, defina também as dimensões nas tags do seu contentor, a partir das variáveis do dataLayer com o mesmo nome.';
$string['dimensions_duplicate'] = 'Utilize cada ID de dimensão e cada valor uma só vez.';
$string['dimensions_id'] = 'ID da dimensão';
$string['dimensions_incomplete'] = 'Introduza o ID da dimensão, que é um número, e escolha o respetivo valor.';
$string['dimensions_value'] = 'Valor';
$string['domains'] = 'Outros domínios do mesmo site';
$string['domains_desc'] = 'As visitas continuam de um domínio para o outro, por exemplo <code>www.example.com, moodle.example.com</code>. Separe-os por vírgulas.';
$string['donottrack'] = 'Respeitar o "Do Not Track"';
$string['donottrack_desc'] = 'Não monitorizar os visitantes cujo navegador o solicite.';
$string['ecommerce'] = 'Inscrições pagas';
$string['ecommerce_desc'] = 'Disciplinas vendidas com o método "Inscrição após pagamento": <code>view_item</code> na página de inscrição e depois <code>purchase</code>. Ative o comércio eletrónico para o site no Matomo.';
$string['errorpages'] = 'Páginas de erro';
$string['errorpages_desc'] = 'Páginas inexistentes e acessos recusados, com a página de origem: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Evento';
$string['events'] = 'Eventos';
$string['excludeadmins'] = 'Excluir administradores';
$string['excludeadmins_desc'] = 'Não monitorizar os administradores do site.';
$string['excludedpaths'] = 'Páginas excluídas';
$string['excludedpaths_desc'] = 'Um caminho por linha, <code>&#42;</code> substitui qualquer texto. Exemplo: <code>/mod/wiki/&#42;</code>. A administração, os perfis dos utilizadores, as mensagens, as pautas e os relatórios nunca são monitorizados.';
$string['excludedroles'] = 'Papéis excluídos';
$string['excludedroles_desc'] = 'Os utilizadores não são monitorizados nos locais onde têm um destes papéis. Um professor de uma disciplina continua a ser monitorizado como aluno noutra.';
$string['exitrate'] = 'Taxa de saída';
$string['heartbeat'] = 'Temporizador heartbeat';
$string['heartbeat_desc'] = 'Segundos entre dois pedidos que medem o tempo passado na última página de uma visita. 0 desativa-o.';
$string['host'] = 'URL do Matomo';
$string['host_desc'] = 'Matomo On-Premise ou Matomo Cloud, por exemplo <code>https://matomo.example.com</code>. O token de autenticação é apagado quando este URL é alterado.';
$string['lastdays'] = 'Últimos {$a} dias';
$string['learningevents'] = 'Eventos de aprendizagem';
$string['learningevents_desc'] = 'O que os utilizadores fazem nas suas disciplinas: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. As notas e as respostas nunca são enviadas.';
$string['limited'] = 'Só é contabilizada a página principal da disciplina. Para incluir as atividades, um administrador pode indicar a dimensão personalizada "Nome curto da disciplina" nas configurações do Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Ver as estatísticas do Matomo de uma disciplina';
$string['matomositekit:viewreport'] = 'Ver as estatísticas do Matomo do site';
$string['measurement'] = 'Medição';
$string['method'] = 'Método de monitorização';
$string['method_classic'] = 'Código de monitorização JavaScript';
$string['method_desc'] = 'Recomendamos o Tag Manager: são as suas tags que decidem o que é enviado para o Matomo, a partir dos dados que o Moodle coloca no dataLayer. A monitorização do lado do servidor não utiliza scripts nem cookies e requer o token de autenticação.';
$string['method_disabled'] = 'Desativado';
$string['method_server'] = 'Do lado do servidor (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Sem dados para este período.';
$string['notconnected'] = 'Faltam o ID do site e o token de autenticação nas configurações do Matomo Site Kit. Os relatórios aparecerão aqui assim que um administrador os adicionar.';
$string['openmatomo'] = 'Abrir o Matomo';
$string['optout'] = 'Opções de medição de audiência';
$string['optoutlink'] = 'Hiperligação de exclusão';
$string['optoutlink_desc'] = 'Adiciona ao rodapé uma hiperligação para a página onde os visitantes se podem opor à medição. A hiperligação está sempre disponível no perfil do utilizador.';
$string['page'] = 'Página';
$string['pageviews'] = 'Visualizações de páginas';
$string['performance'] = 'Desempenho das páginas (segundos)';
$string['period'] = 'Período';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Privacidade';
$string['privacy:metadata:matomo'] = 'As páginas e as ações são enviadas para a instância do Matomo escolhida pelo administrador do site, para medir a sua audiência.';
$string['privacy:metadata:matomo:events'] = 'Ações como um início de sessão, uma inscrição, uma disciplina concluída ou um teste submetido, sem notas nem respostas.';
$string['privacy:metadata:matomo:ip'] = 'O endereço IP, que o Matomo pode anonimizar.';
$string['privacy:metadata:matomo:pages'] = 'O endereço e o título das páginas visitadas, com a respetiva disciplina e atividade.';
$string['privacy:metadata:matomo:payments'] = 'O número, o valor e a moeda dos pagamentos de uma disciplina.';
$string['privacy:metadata:matomo:referrer'] = 'O endereço da página anterior, ou do site de onde vem o utilizador.';
$string['privacy:metadata:matomo:role'] = 'O papel do utilizador na disciplina.';
$string['privacy:metadata:matomo:search'] = 'As palavras pesquisadas no site.';
$string['privacy:metadata:matomo:useragent'] = 'O navegador e o idioma do utilizador.';
$string['privacy:metadata:matomo:userid'] = 'Um hash com chave do ID do utilizador, se o administrador tiver ativado esta opção.';
$string['privacy:metadata:preference'] = 'Ações registadas na ausência do utilizador, como uma disciplina dada como concluída por uma tarefa agendada. São enviadas para o Matomo com a página seguinte que o utilizador visitar e depois apagadas.';
$string['requests'] = 'Pedidos';
$string['siteid'] = 'ID do site';
$string['siteid_desc'] = 'No Matomo, Administração > Sites > Gerir. Com o Tag Manager, só é utilizado pelos relatórios e pelos chatbots de IA.';
$string['sitereport'] = 'Estatísticas do Matomo';
$string['sitesearch'] = 'Pesquisas';
$string['sitesearch_desc'] = 'Palavras pesquisadas nas disciplinas, nos fóruns, nas palavras-chave e na pesquisa global, para os relatórios "Pesquisa do Site" do Matomo.';
$string['test'] = 'Teste';
$string['testblocked'] = 'O Moodle não tem autorização para contactar {$a}. Verifique as configurações de segurança HTTP do Moodle. Se o seu Matomo estiver numa rede privada, o ficheiro README do módulo explica como o permitir.';
$string['testconnection'] = 'Testar a ligação';
$string['testexcluded'] = 'O Moodle está ligado, mas o Matomo remove o parâmetro "id" dos URL e, por isso, não consegue distinguir as disciplinas nem as atividades. No Matomo, vá a Administração > Sites > Definições e retire "id" dos parâmetros excluídos.';
$string['testnoscript'] = 'O Matomo não disponibiliza {$a}. Verifique o URL e se o contentor está publicado.';
$string['testok'] = 'O Moodle está ligado ao site "{$a}" do Matomo.';
$string['testscript'] = 'O script de monitorização está disponível. Adicione o ID do site e o token de autenticação para ver os relatórios no Moodle.';
$string['testtoken'] = 'O Matomo recusou o ID do site ou o token de autenticação. O token precisa da permissão "Visualização" neste site. O motivo está no registo de erros do PHP.';
$string['timeonpage'] = 'Tempo médio na página';
$string['token'] = 'Token de autenticação';
$string['token_desc'] = 'No Matomo, Administração > Pessoal > Segurança. Necessário para os relatórios e as anotações. A monitorização do lado do servidor requer um token com a permissão "Escrita". É guardado encriptado na base de dados.';
$string['topactivities'] = 'Atividades mais vistas';
$string['topcourses'] = 'Disciplinas mais vistas';
$string['topcourses_dimension'] = 'Para ver esta lista, associe uma dimensão personalizada do Matomo a "Nome curto da disciplina" nas configurações do módulo.';
$string['topevents'] = 'Principais eventos';
$string['toppages'] = 'Páginas mais vistas';
$string['unavailable'] = 'O Matomo não respondeu. O motivo está no registo de erros do PHP.';
$string['userid'] = 'ID do utilizador';
$string['userid_desc'] = 'Reconhece os utilizadores autenticados em todos os seus dispositivos, com um hash com chave do respetivo ID do Moodle. O nome e o endereço de e-mail nunca são enviados. Continua a ser um dado pessoal.';
$string['visitduration'] = 'Duração média da visita';
$string['visits'] = 'Visitas';
$string['visitsoverview'] = 'Visão geral das visitas';
