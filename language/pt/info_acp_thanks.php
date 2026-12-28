<?php
/**
 *
 * Thanks For Posts.
 * Adds the ability to thank the author and to use per posts/topics/forum rating system based on the count of thanks.
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, [
	'ACP_DELTHANKS'						=> 'Registos de mensagens de agradecimento apagados',
	'ACP_POSTS'							=> 'Total de mensagens',
	'ACP_POSTSEND'						=> 'Restantes mensagens com agradecimentos',
	'ACP_POSTSTHANKS'					=> 'Total de mensagens com agradecimentos',
	'ACP_THANKS'						=> 'Obrigado pela mensagem',
	'ACP_THANKS_TRUNCATE'				=> 'Limpar lista de agradecimentos',
	'ACP_ALLTHANKS'						=> 'Agradecimentos considerados',
	'ACP_THANKSEND'						=> 'Restantes agradecimentos:',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Opções de avaliação',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Aqui pode definir as configurações padrão para a classificação de mensagens, tópicos e fóruns, com base no sistema de agradecimentos. <br /> O máximo de 100% é atribuída à Mensagem, Tópico ou Fórum com o maior número total de agradecimentos.',
	'ACP_THANKS_SETTINGS'				=> 'Configurar agradecimentos',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Aqui pode configurar as funções da Modificação de agradecimento às mensagens.',
	'ACP_THANKS_REFRESH'				=> 'Atualizar contadores',
	'ACP_UPDATETHANKS'					=> 'Atualizar recorde de agradecimentos',
	'ACP_USERSEND'						=> 'Restantes utilizadores com agradecimentos',
	'ACP_USERSTHANKS'					=> 'Total de utilizadores com agradecimentos',

	'GRAPHIC_OPTIONS'					=> 'Graphics Options',


	'LOG_CONFIG_THANKS'					=> 'Modificação Thanks for post atualizada',

	'REFRESH'							=> 'Atualizar',
	'REMOVE_THANKS'						=> 'Eliminar agradecimentos',
	'REMOVE_THANKS_EXPLAIN'				=> 'Permite aos Utilizadores eliminar os agradecimentos que fizeram.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Contadores de Agradecimentos',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Se ativado, o bloco informações sobre o autor vai mostrar o número de agradecimentos dados/recebidos.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Ver avaliação Tópicos',
	'THANKS_GLOBAL_POST'				=> 'Agradecido no Anúncio Global',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Se ativado, permite agradecer nos anúncios globais',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Se ativado, será exibida a avaliação na lista de fóruns',
	'THANKS_INFO_PAGE'					=> 'Mensagem de informação',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Se ativado, aparece uma mensagem de informação após dar/retirar um agradecimento.',
	'THANKS_NUMBER'						=> 'Máximo de agradecimentos na lista',
	'THANKS_NUMBER_EXPLAIN'				=> 'Número máximo de agradecimentos exibidos no perfil de utilizadores. <br /> <strong> Valores superiores a 250 podem tornar o sistema mais lento.</strong>',
	'THANKS_NUMBER_DIGITS'				=> 'O número de casas decimais para a classificação',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Especifique o número de casas decimais a usar na avaliação.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'O número de linhas na toplist de classificação',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Especifique o número de linhas da avaliação a mostrar na toplist de Mensagens, Tópicos e Fóruns.',
	'THANKS_NUMBER_POST'				=> 'Número de agradecimentos na lista das mensagens',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Máximo de agradecimentos a serem exibidos. <br /> <strong> Valores superiores a 250 podem tornar o sistema mais lento.</strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Agradecimentos só na primeira mensagem do tópico.',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Se ativado, apenas pode agradecer a primeira mensagem do tópico.',
	'THANKS_POST_REPUT_VIEW'			=> 'Avaliação das mensagens',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Se ativada, mostra o valor da avaliação das mensagens nos tópicos.',
	'THANKS_POSTLIST_VIEW'				=> 'Lista de agradecimentos na mensagem',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Se ativado, a mensagem exibirá a lista de utilizadores que agradeceram ao autor pela mensagem. <br /> Note que esta opção somente será visível se o utilizador tiver permissões para fazer agradecimentos nesse fórum.',
	'THANKS_PROFILELIST_VIEW'			=> 'Listas de agradecimentos no perfil',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Se ativado, quando visualizar um perfil de utilizador será exibida a lista de agradecimentos dados e recebidos',
	'THANKS_REFRESH'					=> 'Atualizar contadores de agradecimentos',
	'THANKS_REFRESH_EXPLAIN'			=> 'Aqui pode atualizar os contadores de agradecimentos após uma remoção em massa de mensagens/tópicos/utilizadores, divisão/fusão de tópicos, definição/remoção de Anúncios globais, ativação/desativação da opção «Apenas para a primeira mensagem do tópico», alteração dos autores das mensagens, etc. Esta ação pode demorar algum tempo.<br /><strong>Atenção!<br /> - A atualização apagará todos os agradecimentos das mensagens de visitantes!<br /> - A atualização apagará todos os agradecimentos dos Anúncios globais se a opção «Agradecimentos em Anúncios globais» estiver DESATIVADA!<br /> - A atualização apagará todos os agradecimentos de todas as mensagens exceto a primeira mensagem do tópico se a opção «Apenas para a primeira mensagem do tópico» estiver ATIVADA!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Isso pode levar alguns minutos para ser concluído. Todos os registos de agradecimentos incorretos serão eliminados! <br /> A ação não pode ser revertida!',
	'THANKS_REFRESHED_MSG'				=> 'Contadores atualizados',
	'THANKS_REPUT_GRAPHIC'				=> 'Visualização gráfica da avaliação',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Se ativado, o valor da avaliação será exibido como uma barra de progresso ou como estrelas.',
	'THANKS_REPUT_HEIGHT'				=> 'Tamanho do gráfico da avaliação',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Altura da barra de progresso ou tamanho das estrelas em píxeis.',
	'THANKS_REPUT_LEVEL'				=> 'Níveis da escala de avaliação',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Para estrelas: o número de ícones. Para a barra de progresso: a largura da barra é calculada como níveis × tamanho.',
	'THANKS_TIME_VIEW'					=> 'Data do agradecimento',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Se ativado, a mensagem mostrará a data do agradecimento.',
	'THANKS_TOP_NUMBER'					=> 'Número de Utilizadores na toplist',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Especifique o número de Utilizadores a exibir na toplist.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Avaliação dos Tópicos',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Se ativado será exibida a avaliação do Tópico ao ver o Fórum.',
	'TRUNCATE'							=> 'Limpar',
	'TRUNCATE_THANKS'					=> 'Limpar a lista de agradecimentos',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Se avançar com esta ação, os contadores de agradecimentos serão limpos (apaga todos os agradecimentos)',
	'TRUNCATE_THANKS_MSG'				=> 'Contadores de agradecimentos limpos.',
	'REFRESH_THANKS_CONFIRM'			=> 'Tem a certeza que deseja atualizar os contadores de mensagens?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Tem a certeza que deseja limpar os contadores de mensagens?',
	'TRUNCATE_NO_THANKS'				=> 'Operação cancelada',
	'THANKS_ICON'						=> 'Ícone de agradecimento',
	'THANKS_ICON_EXPLAIN'				=> 'Selecione o ícone Font Awesome usado no botão de agradecimento.',
	'THANKS_ICON_CUSTOM'				=> 'Ícone personalizado',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Opcional. Introduza uma classe Font Awesome a usar em vez do ícone selecionado.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Por exemplo: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ícone depois de agradecer',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Opcional. Deixe vazio para usar o mesmo ícone do ícone principal de agradecimento.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Ícone personalizado depois de agradecer',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Opcional. Introduza uma classe Font Awesome a usar em vez do ícone de agradecimento selecionado.',
	'THANKS_ICON_SAME'					=> 'Igual ao ícone principal',
	'THANKS_ICON_COLOR'					=> 'Cor do ícone',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Cor do ícone em formato HEX. Deixe vazio para herdar a cor do estilo atual.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Cor do ícone depois de agradecer',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Opcional. Deixe vazio para usar a cor principal do ícone.',
	'THANKS_ICON_COLOR_HEX'				=> 'Apenas HEX, p. ex. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'A cor do ícone tem de ser indicada em formato HEX: #RGB ou #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'A classe do ícone tem de ser uma classe Font Awesome, por exemplo fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Aspeto do ícone de agradecimento',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Polegar para cima (contorno)',
	'THANKS_ICON_THUMBS_UP'				=> 'Polegar para cima',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Polegar para baixo (contorno)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Polegar para baixo',
	'THANKS_ICON_HEART_O'				=> 'Coração (contorno)',
	'THANKS_ICON_HEART'					=> 'Coração',
	'THANKS_ICON_STAR_O'				=> 'Estrela (contorno)',
	'THANKS_ICON_STAR'					=> 'Estrela',
	'THANKS_ICON_CHECK'					=> 'Marca',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Marca num círculo',
	'THANKS_ICON_PLUS'					=> 'Mais',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Mais num círculo',
	'THANKS_ICON_SMILE_O'				=> 'Sorriso',
	'THANKS_ICON_TROPHY'				=> 'Troféu',
	'THANKS_ICON_HAND_UP'				=> 'Mão levantada',
	'THANKS_ICON_GIFT'					=> 'Prenda',
	'THANKS_SHOW_COUNT'					=> 'Mostrar o número de agradecimentos',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Mostra o número de agradecimentos junto ao ícone para todos, incluindo visitantes e o autor da mensagem.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Apresentação da mensagem',
	'THANKS_DISPLAY_STYLE'				=> 'Apresentação do botão e da lista de agradecimentos',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Escolha o botão clássico com a lista de agradecimentos integrada ou a pílula com o contador que abre a lista completa numa janela modal.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pílula com contador',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Botão e lista clássicos',
	'THANKS_LIST_MODAL'					=> 'Abrir a lista de agradecimentos numa janela modal',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Se ativado, a lista completa de agradecimentos pode ser aberta numa janela modal. Na apresentação clássica, a lista integrada permanece sob a mensagem e o seu texto «... e mais N» abre a janela modal; na apresentação em pílula, o contador abre a janela modal. Se desativado, a lista é apresentada sob a mensagem e a opção de limpar permanece na lista.',
	'THANKS_MODAL_PER_PAGE'				=> 'Utilizadores por página na janela modal de agradecimentos',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Número de utilizadores carregados de cada vez na janela modal e na página de recurso.',
	'THANKS_REPUT_STYLE'				=> 'Estilo de apresentação da classificação',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Escolha como a classificação é apresentada: uma barra de progresso ou uma fila de ícones.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Barra de progresso',
	'THANKS_REPUT_STYLE_STARS'			=> 'Estrelas (ícones)',
	'THANKS_REPUT_ICON'					=> 'Ícone da classificação',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Ícone Font Awesome usado no estilo de estrelas.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Ícone de classificação personalizado',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Opcional. Uma classe Font Awesome, por exemplo fa-heart. Substitui o ícone selecionado acima. Aplica-se apenas ao estilo de estrelas.',
	'THANKS_REPUT_COLOR'				=> 'Cor de preenchimento da classificação',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Cor da parte preenchida da barra ou das estrelas ativas. Deixe vazio para usar a cor predefinida.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Cor de fundo da classificação',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Cor da parte não preenchida da barra ou das estrelas inativas. Deixe vazio para usar a cor predefinida.',
	'THANKS_REPUT_PREVIEW'				=> 'Pré-visualização da classificação',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Pré-visualização em direto do estilo, ícone, tamanho e cores selecionados a 60%.',
	'REFRESH_THANKS'					=> 'Atualizar os contadores de agradecimentos',
	'THANKS_REQUIRES_PHPBB'			=> 'Agradecimentos requerem phpBB %1$s ou superior.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Agradecimentos não é compatível com phpBB %1$s ou superior.',
]);
