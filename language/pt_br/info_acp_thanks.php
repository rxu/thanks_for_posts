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
	'ACP_DELTHANKS'						=> 'Agradecimentos registrados excluídos',
	'ACP_POSTS'							=> 'Total de posts',
	'ACP_POSTSEND'						=> 'Posts com agradecimentos restantes',
	'ACP_POSTSTHANKS'					=> 'Total de posts com agradecimentos',
	'ACP_THANKS'						=> 'Agradecimentos por posts',
	'ACP_THANKS_TRUNCATE'				=> 'Limpar a lista de agradecimentos',
	'ACP_ALLTHANKS'						=> 'Agradecimentos considerados',
	'ACP_THANKSEND'						=> 'Agradecimentos restantes a considerar',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Opções de avaliação',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Defina aqui as configurações padrão para a avaliação de posts, tópicos e fóruns, com base no sistema de agradecimentos. <br /> O item (post, tópico ou fórum) com o maior número total de agradecimentos recebe 100% de avaliação.',
	'ACP_THANKS_SETTINGS'				=> 'Configurações dos agradecimentos',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'As configurações padrão dos agradecimentos por posts podem ser alteradas aqui.',
	'ACP_THANKS_REFRESH'				=> 'Atualizar contadores',
	'ACP_UPDATETHANKS'					=> 'Agradecimentos registrados atualizados',
	'ACP_USERSEND'						=> 'Usuários que agradeceram restantes',
	'ACP_USERSTHANKS'					=> 'Total de usuários que agradeceram',

	'GRAPHIC_OPTIONS'					=> 'Opções gráficas',


	'LOG_CONFIG_THANKS'					=> 'Configuração da extensão Agradecimentos por posts atualizada',

	'REFRESH'							=> 'Atualizar',
	'REMOVE_THANKS'						=> 'Remover agradecimentos',
	'REMOVE_THANKS_EXPLAIN'				=> 'Os usuários podem remover agradecimentos se esta opção estiver ativada.',


	'THANKS_AJAX_ENABLE'				=> 'Ativar Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'Se ativado, agradecer e remover agradecimentos serão feitos sem recarregar a página.',
	'THANKS_COUNTERS_VIEW'				=> 'Contadores de agradecimentos',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Se ativado, o bloco de informações sobre o autor mostrará o número de agradecimentos enviados/recebidos.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Exibir avaliação dos fóruns',
	'THANKS_GLOBAL_POST'				=> 'Agradecimentos em anúncios globais',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Se ativado, os agradecimentos em anúncios globais serão permitidos.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Se ativado, a avaliação dos fóruns será exibida na lista de fóruns.',
	'THANKS_INFO_PAGE'					=> 'Mensagens informativas',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Se ativado, mensagens informativas serão exibidas após agradecer/remover o agradecimento do post.',
	'THANKS_NUMBER'						=> 'Número de agradecimentos da lista exibida no perfil',
	'THANKS_NUMBER_EXPLAIN'				=> 'Número máximo de agradecimentos exibidos ao visualizar um perfil. <br /> <strong> Lembre-se de que haverá lentidão se este valor for definido acima de 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Número de casas decimais da avaliação',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Especifique o número de casas decimais do valor da avaliação.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Número de linhas na toplista de avaliação',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Especifique o número de linhas a exibir na toplista de avaliação de posts, tópicos e fóruns.',
	'THANKS_NUMBER_POST'				=> 'Número de agradecimentos listados em um post',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Número máximo de agradecimentos exibidos ao visualizar um post. <br /> <strong> Lembre-se de que haverá lentidão se este valor for definido acima de 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Somente para o primeiro post do tópico',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Se ativado, os usuários só poderão agradecer pelo primeiro post do tópico.',
	'THANKS_POST_REPUT_VIEW'			=> 'Exibir avaliação dos posts',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Se ativado, a avaliação dos posts será exibida ao visualizar um tópico.',
	'THANKS_POSTLIST_VIEW'				=> 'Listar agradecimentos no post',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Se ativado, será exibida uma lista dos usuários que agradeceram ao autor pelo post. <br/> Observe que esta opção só terá efeito se o administrador tiver habilitado a permissão para agradecer pelos posts naquele fórum.',
	'THANKS_PROFILELIST_VIEW'			=> 'Listar agradecimentos no perfil',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Se ativado, será exibida uma lista completa de agradecimentos, incluindo o número de agradecimentos e por quais posts o usuário foi agradecido.',
	'THANKS_REFRESH'					=> 'Atualizar contadores de agradecimentos',
	'THANKS_REFRESH_EXPLAIN'			=> 'Aqui você pode atualizar os contadores de agradecimentos após uma remoção em massa de posts/tópicos/usuários, divisão/junção de tópicos, definição/remoção de anúncio global, ativação/desativação da opção ’Somente para o primeiro post do tópico’, alteração dos autores dos posts etc. Isso pode demorar algum tempo.<br /><strong>Atenção!<br /> - A atualização apagará todos os agradecimentos dos posts de visitantes!<br /> - A atualização apagará todos os agradecimentos dos anúncios globais, se a opção ’Agradecimentos em anúncios globais’ estiver DESATIVADA!<br /> - A atualização apagará todos os agradecimentos de todos os posts, exceto o primeiro post do tópico, se a opção ’Somente para o primeiro post do tópico’ estiver ATIVADA!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Isso pode levar alguns minutos para ser concluído. Todos os registros de agradecimentos incorretos serão excluídos! <br /> A ação não pode ser desfeita!',
	'THANKS_REFRESHED_MSG'				=> 'Contadores atualizados',
	'THANKS_REPUT_GRAPHIC'				=> 'Exibição gráfica da avaliação',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Se ativado, o valor da avaliação será exibido graficamente, usando as imagens abaixo.',
	'THANKS_REPUT_HEIGHT'				=> 'Altura do gráfico',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Especifique a altura do controle da avaliação em pixels. <br /> <strong> Atenção! Para exibir corretamente, informe uma altura igual à altura da imagem abaixo! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Número de imagens na escala gráfica',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'O número máximo de imagens corresponde a 100% do valor da escala de avaliação no gráfico.',
	'THANKS_TIME_VIEW'					=> 'Hora do agradecimento',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Se ativado, o post exibirá a hora do agradecimento.',
	'THANKS_TOP_NUMBER'					=> 'Número de usuários na toplista',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Especifique o número de usuários a exibir na toplista do índice. 0 - desativa a exibição da toplista.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Exibir avaliação do tópico',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Se ativado, a avaliação do tópico será exibida ao visualizar um fórum.',
	'TRUNCATE'							=> 'Limpar',
	'TRUNCATE_THANKS'					=> 'Limpar a lista de agradecimentos',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Este procedimento limpa completamente todos os contadores de agradecimentos (remove todos os agradecimentos emitidos). <br /> A ação não pode ser desfeita!',
	'TRUNCATE_THANKS_MSG'				=> 'Contadores de agradecimentos limpos.',
	'REFRESH_THANKS_CONFIRM'			=> 'Deseja realmente atualizar os contadores de agradecimentos?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Deseja realmente limpar os contadores de agradecimentos?',
	'TRUNCATE_NO_THANKS'				=> 'Operação cancelada',
	'THANKS_ICON'						=> 'Ícone de agradecimento',
	'THANKS_ICON_EXPLAIN'				=> 'Selecione o ícone do Font Awesome usado no botão de agradecimento.',
	'THANKS_ICON_CUSTOM'				=> 'Ícone personalizado',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Opcional. Informe uma classe do Font Awesome a usar em vez do ícone selecionado.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Por exemplo: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ícone após agradecer',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Opcional. Deixe vazio para usar o mesmo ícone do ícone principal de agradecimento.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Ícone personalizado após agradecer',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Opcional. Informe uma classe do Font Awesome a usar em vez do ícone de agradecimento selecionado.',
	'THANKS_ICON_SAME'					=> 'Igual ao ícone principal',
	'THANKS_ICON_COLOR'					=> 'Cor do ícone',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Cor do ícone em formato HEX. Deixe vazio para herdar a cor do estilo atual.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Cor do ícone após agradecer',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Opcional. Deixe vazio para usar a cor principal do ícone.',
	'THANKS_ICON_COLOR_HEX'				=> 'Apenas HEX, p. ex. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'A cor do ícone deve ser especificada em formato HEX: #RGB ou #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'A classe do ícone deve ser uma classe do Font Awesome, por exemplo fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Aparência do ícone de agradecimento',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Polegar para cima (contorno)',
	'THANKS_ICON_THUMBS_UP'				=> 'Polegar para cima',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Polegar para baixo (contorno)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Polegar para baixo',
	'THANKS_ICON_HEART_O'				=> 'Coração (contorno)',
	'THANKS_ICON_HEART'					=> 'Coração',
	'THANKS_ICON_STAR_O'				=> 'Estrela (contorno)',
	'THANKS_ICON_STAR'					=> 'Estrela',
	'THANKS_ICON_CHECK'					=> 'Marca',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Marca em um círculo',
	'THANKS_ICON_PLUS'					=> 'Mais',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Mais em um círculo',
	'THANKS_ICON_SMILE_O'				=> 'Sorriso',
	'THANKS_ICON_TROPHY'				=> 'Troféu',
	'THANKS_ICON_HAND_UP'				=> 'Mão levantada',
	'THANKS_ICON_GIFT'					=> 'Presente',
	'THANKS_SHOW_COUNT'					=> 'Exibir contagem de agradecimentos',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Exibe o número de agradecimentos ao lado do ícone para todos, incluindo visitantes e o autor do post.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Exibição do post',
	'THANKS_DISPLAY_STYLE'				=> 'Exibição do botão e da lista de agradecimentos',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Escolha o botão clássico com a lista de agradecimentos embutida ou a pílula com a contagem que abre a lista completa em uma janela modal.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pílula com contagem',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Botão e lista clássicos',
	'THANKS_LIST_MODAL'					=> 'Abrir a lista de agradecimentos em uma janela modal',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Se ativado, a lista completa de agradecimentos pode ser aberta em uma janela modal. Na exibição clássica, a lista embutida permanece sob o post e seu texto “... e mais N” abre a janela modal; na exibição em pílula, a contagem abre a janela modal. Se desativado, a lista é exibida sob o post e a opção de limpar permanece na lista.',
	'THANKS_MODAL_PER_PAGE'				=> 'Usuários por página na janela modal de agradecimentos',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Número de usuários carregados por vez na janela modal e na página alternativa.',
	'THANKS_REPUT_STYLE'				=> 'Estilo de exibição da avaliação',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Escolha como a avaliação é exibida: uma barra de progresso ou uma fileira de ícones.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Barra de progresso',
	'THANKS_REPUT_STYLE_STARS'			=> 'Estrelas (ícones)',
	'THANKS_REPUT_ICON'					=> 'Ícone da avaliação',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Ícone do Font Awesome usado no estilo de exibição em estrelas.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Ícone de avaliação personalizado',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Opcional. Uma classe do Font Awesome, por exemplo fa-heart. Substitui o ícone selecionado acima. Aplica-se apenas ao estilo de exibição em estrelas.',
	'THANKS_REPUT_COLOR'				=> 'Cor de preenchimento da avaliação',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Cor da parte preenchida da barra ou das estrelas ativas. Deixe vazio para usar a cor padrão.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Cor de fundo da avaliação',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Cor da parte não preenchida da barra ou das estrelas inativas. Deixe vazio para usar a cor padrão.',
	'THANKS_REPUT_PREVIEW'				=> 'Pré-visualização da avaliação',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Uma pré-visualização em tempo real do estilo, ícone, tamanho e cores selecionados a 60%.',
	'REFRESH_THANKS'					=> 'Atualizar contadores de agradecimentos',
	'THANKS_REQUIRES_PHPBB'			=> 'Agradecimentos requerem phpBB %1$s ou superior.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Agradecimentos não é compatível com phpBB %1$s ou superior.',
]);
