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
 * Brazilian Portuguese strings.
 *
 * @package    local_matomositekit
 * @copyright  2026 Openmost <https://openmost.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accountevents'] = 'Eventos da conta';
$string['accountevents_desc'] = 'Logins, logouts e contas criadas pelo próprio usuário: <code>login</code>, <code>logout</code>, <code>sign_up</code>.';
$string['acquisition'] = 'Aquisição';
$string['activity'] = 'Atividade';
$string['aichatbot'] = 'Chatbot de IA';
$string['aichatbots'] = 'Chatbots de IA';
$string['aichatbots_desc'] = 'Páginas que ChatGPT, Claude, Perplexity, Gemini ou Mistral leem para seus usuários. Eles não executam JavaScript, então o próprio Moodle avisa o Matomo. Exige o Matomo 5.7 ou superior e o ID do site.';
$string['annotatecourse'] = 'Adicionar a publicação de um curso às anotações do Matomo';
$string['annotation'] = 'Curso publicado: {$a}';
$string['annotations'] = 'Anotações';
$string['annotations_desc'] = 'Adiciona uma nota aos gráficos do Matomo quando um curso é publicado. Exige o token de autenticação.';
$string['avg_time_dom_completion'] = 'Conclusão do DOM';
$string['avg_time_dom_processing'] = 'Processamento do DOM';
$string['avg_time_network'] = 'Rede';
$string['avg_time_on_load'] = 'On load';
$string['avg_time_server'] = 'Servidor';
$string['avg_time_transfer'] = 'Transferência';
$string['bouncerate'] = 'Taxa de rejeição';
$string['cachedef_failures'] = 'Requisições ao Matomo que falharam';
$string['cachedef_labels'] = 'Tags e campos personalizados dos cursos';
$string['cachedef_reports'] = 'Relatórios lidos no Matomo';
$string['change'] = '{$a} em relação ao período anterior';
$string['checkdisabled'] = 'O rastreamento está desabilitado.';
$string['checkduplicate'] = 'O plugin Web Analytics também envia visitas ao Matomo. Desabilite o rastreador do Matomo nesse plugin, ou as visitas poderão ser contadas duas vezes.';
$string['checkincomplete'] = 'O rastreamento ainda não está configurado. Informe a URL do Matomo e o que o método de rastreamento exige.';
$string['checkok'] = 'O rastreamento está ativo: {$a}.';
$string['cleanevents'] = 'Excluir eventos antigos não enviados ao Matomo';
$string['connection'] = 'Conexão';
$string['consentmode'] = 'Consentimento';
$string['consentmode_desc'] = 'O que o Matomo faz antes de o visitante dar o consentimento. O rastreamento híbrido requer o Matomo 6.1 ou posterior, ou o Matomo Cloud, com a isenção da CNIL e o rastreamento híbrido ativados em Administração > Privacidade > Conformidade.';
$string['consentmode_disablecookies'] = 'Nunca usar cookies';
$string['consentmode_hybrid'] = 'Medir todos os visitantes, mais dados após o consentimento (rastreamento híbrido)';
$string['consentmode_none'] = 'Rastrear sem pedir consentimento';
$string['consentmode_requireconsent'] = 'Esperar o consentimento para rastrear';
$string['consentmode_requirecookieconsent'] = 'Rastrear sem cookies até haver consentimento';
$string['consentpolicy'] = 'Política do site que abrange o Matomo';
$string['consentpolicy_desc'] = 'O Matomo segue a resposta de cada usuário a esta política. Use uma política opcional, para que os usuários possam recusá-la. Os visitantes não autenticados não responderam, portanto não são rastreados sem outro consentimento. Com o Tag Manager, os eventos <code>cmp_consent_granted</code> e <code>cmp_consent_denied</code> são enviados ao dataLayer, para os gatilhos das suas tags. Exige o plugin Políticas como manipulador de política do site.';
$string['contactlinks'] = 'Links de e-mail e telefone';
$string['contactlinks_desc'] = 'Cliques nesses links, sem o endereço nem o número: <code>click_email</code>, <code>click_phone</code>.';
$string['containerid'] = 'ID do contêiner';
$string['containerid_desc'] = 'No Matomo, Tag Manager > Gerenciar contêineres. Você pode colar a URL do contêiner.';
$string['course'] = 'Curso';
$string['coursereport'] = 'Estatísticas do Matomo';
$string['datalayer'] = 'Nome do dataLayer';
$string['datalayer_desc'] = 'Escolha <code>dataLayer</code> para compartilhar os dados com o Google Tag Manager.';
$string['dimension_activity_name'] = 'Nome da atividade';
$string['dimension_activity_tags'] = 'Tags da atividade';
$string['dimension_activity_type'] = 'Tipo de atividade';
$string['dimension_course_category'] = 'Categoria do curso';
$string['dimension_course_field'] = 'Campo do curso: {$a}';
$string['dimension_course_name'] = 'Nome completo do curso';
$string['dimension_course_shortname'] = 'Nome breve do curso';
$string['dimension_course_tags'] = 'Tags do curso';
$string['dimension_locale'] = 'Idioma';
$string['dimension_page_type'] = 'Tipo de página';
$string['dimension_section_name'] = 'Nome da seção';
$string['dimension_tag_name'] = 'Tag de uma página de tag';
$string['dimension_user_login_status'] = 'Status de login';
$string['dimension_user_role'] = 'Papel';
$string['dimensions'] = 'Dimensões personalizadas';
$string['dimensions_add'] = 'Adicionar uma dimensão personalizada';
$string['dimensions_desc'] = 'Crie no Matomo dimensões personalizadas com escopo "Ação" (Administração > Sites > Dimensões personalizadas) e depois escolha o valor que cada uma recebe. O "Nome breve do curso" é necessário para as estatísticas de cada curso e para a lista dos cursos mais vistos, com qualquer método de rastreamento. Com o Tag Manager, defina também as dimensões nas tags do seu contêiner, a partir das variáveis do dataLayer de mesmo nome.';
$string['dimensions_duplicate'] = 'Use cada ID de dimensão e cada valor uma única vez.';
$string['dimensions_id'] = 'ID da dimensão';
$string['dimensions_incomplete'] = 'Informe o ID da dimensão, que é um número, e escolha o valor dela.';
$string['dimensions_value'] = 'Valor';
$string['domains'] = 'Outros domínios do mesmo site';
$string['domains_desc'] = 'As visitas continuam de um domínio para o outro, como <code>www.example.com, moodle.example.com</code>. Separe-os por vírgulas.';
$string['donottrack'] = 'Respeitar o "Do Not Track"';
$string['donottrack_desc'] = 'Não rastrear os visitantes cujo navegador pede isso.';
$string['ecommerce'] = 'Inscrições pagas';
$string['ecommerce_desc'] = 'Cursos vendidos com o método "Inscrição mediante pagamento": <code>view_item</code> na página de inscrição e depois <code>purchase</code>. Ative o e-commerce para o site no Matomo.';
$string['errorpages'] = 'Páginas de erro';
$string['errorpages_desc'] = 'Páginas inexistentes e acessos negados, com a página que levou a eles: <code>error_404</code>, <code>error_403</code>.';
$string['event'] = 'Evento';
$string['events'] = 'Eventos';
$string['excludeadmins'] = 'Excluir administradores';
$string['excludeadmins_desc'] = 'Não rastrear os administradores do site.';
$string['excludedpaths'] = 'Páginas excluídas';
$string['excludedpaths_desc'] = 'Um caminho por linha, <code>&#42;</code> substitui qualquer texto. Exemplo: <code>/mod/wiki/&#42;</code>. A administração, os perfis de usuário, as mensagens, as notas e os relatórios nunca são rastreados.';
$string['excludedroles'] = 'Papéis excluídos';
$string['excludedroles_desc'] = 'Os usuários não são rastreados onde têm um destes papéis. Um professor de um curso continua sendo rastreado como estudante em outro.';
$string['exitrate'] = 'Taxa de saída';
$string['heartbeat'] = 'Temporizador heartbeat';
$string['heartbeat_desc'] = 'Segundos entre duas requisições que medem o tempo passado na última página de uma visita. 0 desabilita o temporizador.';
$string['host'] = 'URL do Matomo';
$string['host_desc'] = 'Matomo On-Premise ou Matomo Cloud, como <code>https://matomo.example.com</code>. O token de autenticação é excluído quando esta URL muda.';
$string['lastdays'] = 'Últimos {$a} dias';
$string['learningevents'] = 'Eventos de aprendizagem';
$string['learningevents_desc'] = 'O que os usuários fazem nos cursos: <code>enrol_course</code>, <code>complete_course</code>, <code>complete_activity</code>, <code>earn_badge</code>, <code>submit_assignment</code>, <code>start_quiz</code>, <code>submit_quiz</code>, <code>submit_feedback</code>, <code>create_forum_post</code>, <code>open_resource</code>. As notas e as respostas nunca são enviadas.';
$string['limited'] = 'Só a página principal do curso é contada. Para incluir as atividades, um administrador pode informar a dimensão personalizada "Nome breve do curso" nas configurações do Matomo Site Kit.';
$string['matomositekit:viewcoursereport'] = 'Ver as estatísticas do Matomo de um curso';
$string['matomositekit:viewreport'] = 'Ver as estatísticas do Matomo do site';
$string['measurement'] = 'Medição';
$string['method'] = 'Método de rastreamento';
$string['method_classic'] = 'Código de rastreamento JavaScript';
$string['method_desc'] = 'O Tag Manager é recomendado: suas tags decidem o que é enviado ao Matomo, a partir dos dados que o Moodle coloca no dataLayer. O rastreamento pelo servidor não usa script nem cookie e exige o token de autenticação.';
$string['method_disabled'] = 'Desabilitado';
$string['method_server'] = 'Pelo servidor (PHP)';
$string['method_tagmanager'] = 'Matomo Tag Manager';
$string['nodata'] = 'Nenhum dado para este período.';
$string['notconnected'] = 'Faltam o ID do site e o token de autenticação nas configurações do Matomo Site Kit. Os relatórios aparecerão aqui assim que um administrador os adicionar.';
$string['openmatomo'] = 'Abrir o Matomo';
$string['optout'] = 'Opções de medição de audiência';
$string['optoutlink'] = 'Link de opt-out';
$string['optoutlink_desc'] = 'Adiciona ao rodapé um link para a página em que os visitantes podem recusar a medição. O link está sempre disponível no perfil do usuário.';
$string['page'] = 'Página';
$string['pageviews'] = 'Exibições de página';
$string['performance'] = 'Desempenho da página (segundos)';
$string['period'] = 'Período';
$string['pluginname'] = 'Matomo Site Kit';
$string['privacy'] = 'Privacidade';
$string['privacy:metadata:matomo'] = 'As páginas e as ações são enviadas à instância do Matomo escolhida pelo administrador do site, para medir a audiência.';
$string['privacy:metadata:matomo:events'] = 'Ações como um login, uma inscrição, um curso concluído ou um questionário enviado, sem notas nem respostas.';
$string['privacy:metadata:matomo:ip'] = 'O endereço IP, que o Matomo pode anonimizar.';
$string['privacy:metadata:matomo:pages'] = 'O endereço e o título das páginas visitadas, com o curso e a atividade correspondentes.';
$string['privacy:metadata:matomo:payments'] = 'O número, o valor e a moeda dos pagamentos de um curso.';
$string['privacy:metadata:matomo:referrer'] = 'O endereço da página anterior, ou do site de onde vem o usuário.';
$string['privacy:metadata:matomo:role'] = 'O papel do usuário no curso.';
$string['privacy:metadata:matomo:search'] = 'As palavras pesquisadas no site.';
$string['privacy:metadata:matomo:useragent'] = 'O navegador e o idioma do usuário.';
$string['privacy:metadata:matomo:userid'] = 'Um hash com chave do ID do usuário, se o administrador tiver habilitado esta opção.';
$string['privacy:metadata:preference'] = 'Ações registradas enquanto o usuário estava ausente, como um curso marcado como concluído por uma tarefa agendada. Elas são enviadas ao Matomo com a próxima página que o usuário visitar e depois excluídas.';
$string['requests'] = 'Requisições';
$string['siteid'] = 'ID do site';
$string['siteid_desc'] = 'No Matomo, Administração > Sites > Gerenciar. Com o Tag Manager, ele só é usado pelos relatórios e pelos chatbots de IA.';
$string['sitereport'] = 'Estatísticas do Matomo';
$string['sitesearch'] = 'Buscas';
$string['sitesearch_desc'] = 'Palavras buscadas nos cursos, nos fóruns, nas tags e na busca global, para os relatórios "Busca no Site" do Matomo.';
$string['test'] = 'Teste';
$string['testblocked'] = 'O Moodle não tem permissão para acessar {$a}. Verifique as configurações de segurança HTTP do Moodle. Se o seu Matomo estiver em uma rede privada, o arquivo README do plugin explica como permitir o acesso.';
$string['testconnection'] = 'Testar a conexão';
$string['testexcluded'] = 'O Moodle está conectado, mas o Matomo remove o parâmetro "id" das URLs e, por isso, não consegue diferenciar os cursos nem as atividades. No Matomo, acesse Administração > Sites > Configurações e retire "id" dos parâmetros excluídos.';
$string['testnoscript'] = 'O Matomo não fornece {$a}. Verifique a URL e se o contêiner está publicado.';
$string['testok'] = 'O Moodle está conectado ao site "{$a}" do Matomo.';
$string['testscript'] = 'O script de rastreamento está disponível. Adicione o ID do site e o token de autenticação para ver os relatórios no Moodle.';
$string['testtoken'] = 'O Matomo recusou o ID do site ou o token de autenticação. O token precisa da permissão "Visualização" neste site. O motivo está no log de erros do PHP.';
$string['timeonpage'] = 'Tempo médio na página';
$string['token'] = 'Token de autenticação';
$string['token_desc'] = 'No Matomo, Administração > Pessoal > Segurança. Necessário para os relatórios e as anotações. O rastreamento pelo servidor exige um token com a permissão "Escrever". Ele é criptografado no banco de dados.';
$string['topactivities'] = 'Atividades mais vistas';
$string['topcourses'] = 'Cursos mais vistos';
$string['topcourses_dimension'] = 'Para ver esta lista, associe uma dimensão personalizada do Matomo a "Nome breve do curso" nas configurações do plugin.';
$string['topevents'] = 'Principais eventos';
$string['toppages'] = 'Páginas mais vistas';
$string['unavailable'] = 'O Matomo não respondeu. O motivo está no log de erros do PHP.';
$string['userid'] = 'ID do usuário';
$string['userid_desc'] = 'Reconhece os usuários autenticados em todos os seus dispositivos, com um hash com chave do ID deles no Moodle. O nome e o endereço de e-mail nunca são enviados. Ainda assim, é um dado pessoal.';
$string['visitduration'] = 'Duração média da visita';
$string['visits'] = 'Visitas';
$string['visitsoverview'] = 'Visão geral das visitas';
