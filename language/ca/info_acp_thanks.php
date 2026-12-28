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
	'ACP_DELTHANKS'						=> 'Gràcies esborrades',
	'ACP_POSTS'							=> 'Tots els missatges',
	'ACP_POSTSEND'						=> 'Missatges agraïts',
	'ACP_POSTSTHANKS'					=> 'Tots els missatges amb gràcies',
	'ACP_THANKS'						=> 'Thanks for posts',
	'ACP_THANKS_TRUNCATE'				=> 'Esborra la llista de gràcies',
	'ACP_ALLTHANKS'						=> 'Gràcies tingudes en compte',
	'ACP_THANKSEND'						=> 'Gràcies per tenir en compte',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Opcions de valoració',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Aquí pot establir la configuració per defecte per a la valoració de missatges, temes i fòrums, basada en el sistema de gràcies. <br /> L\'objecte (missatge, tema o fòrum) que tingui un major nombre de gràcies comptarà com el 100%.',
	'ACP_THANKS_SETTINGS'				=> 'Configuració de gràcies',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Aquí pot establir la configuració per defecte per a Thanks for posts.',
	'ACP_THANKS_REFRESH'				=> 'Actualitza comptadors',
	'ACP_UPDATETHANKS'					=> 'Agraïments enregistrats actualitzats',
	'ACP_USERSEND'						=> 'Usuaris que han agraït',
	'ACP_USERSTHANKS'					=> 'Tots els usuaris que han agraït',

	'GRAPHIC_OPTIONS'					=> 'Opcions de gràfics',


	'LOG_CONFIG_THANKS'					=> 'Configuració de Thanks for posts actualitzada',

	'REFRESH'							=> 'Actualitza',
	'REMOVE_THANKS'						=> 'Eliminar l\'agraïement',
	'REMOVE_THANKS_EXPLAIN'				=> 'Els usuaris poden retirar l\'agraïment si s\'activa aquesta opció.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Comptadors de gràcies',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Si s\'activa, el bloc d\'informació sobre l\'autor mostrarà el nombre de gràcies donades i rebudes.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Mostra la qualificació en els fòrums',
	'THANKS_GLOBAL_POST'				=> 'Gràcies en Anuncis Globals',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Si s\'activa, es podran agrair els Anuncis Globals.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Si s\'activa, es mostrarà la qualificació a la llista de fòrums..',
	'THANKS_INFO_PAGE'					=> 'Missatges informatius',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Si s\'activa, es mostraran missatges informatius després de donar i cancel·lar agraïments.',
	'THANKS_NUMBER'						=> 'Nombre d\'agraïments a la llista del perfil',
	'THANKS_NUMBER_EXPLAIN'				=> 'Nombre màxim d\'agraïments a mostrar en un perfil. <br /> <strong>Recorda que es notarà una relentització en valors superiors a 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Nombre de xifres decimals en les qualificacions',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Especifica el nombre de xifres decimals per a les qualificacions.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Nombre d\'entrades a la llista de qualificació',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Especifica el nombre de files a mostrar en les llistes de missatges, temes i fòrums amb més agraïments.',
	'THANKS_NUMBER_POST'				=> 'Nombre d\'agraïments a mostrar en un missatge',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Nombre màxim d\'agraiments que es mostraran en veure un missatge. <br /> <strong>Recorda que es notarà una relentització en valors superiors a 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Només per al primer missatge en un tema',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Si s\'activa, els usuaris només podran agrair el primer missatge en un tema..',
	'THANKS_POST_REPUT_VIEW'			=> 'Mostra la qualificació als missatges',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Si s\'activa, es mostrarà la qualificació del missatge en veure un tema..',
	'THANKS_POSTLIST_VIEW'				=> 'Mostra els agraïments en el missatge',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Si s\'activa, es mostrarà una llista dels usuaris que han agraït el missatge. <br/> Això només serà efectiu si s\'ha activat el permís per agrair el missatge en aquest fòrum.',
	'THANKS_PROFILELIST_VIEW'			=> 'Mostra els agraïments en el perfil',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Si s\'activa, es mostrarà una llista completa dels agraïments, incloent el nombre de gràcies i en quins missatges un usuari ha rebut gràcies.',
	'THANKS_REFRESH'					=> 'Actualitza comptadors d\'agraïments',
	'THANKS_REFRESH_EXPLAIN'			=> 'Aquí pots actualitzar els comptadors d\'agraïments després d\'esborrar molts de missatges, temes o usuaris, separar o juntar temes, establir o llevar Anuncis Globals, (des)activar l\'opció "Només per al primer missatge en un tema", canviar l\'autor de missatges, etc. Això pot portar algun temps.<br /><strong>Atenció!<br /> - L\'actualització esborrarà tots els agraïments pels missatges de convidats!<br /> - L\'actualització esborrarà els agraïments dels Anuncis Globals, si l\'opció "Gràcies en Anuncis Globals" està desactivada!<br /> - L\'actualitzció esborrarà tots els agraïments per a totes les posicions excepte la primera en el tema si l\'opció "Només per al primer missatge en un tema" està activada!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Això pot trigar uns minuts a completar-se. Tots els agraïments incorrectes s\'esborraran! <br /> Això és irreversible!',
	'THANKS_REFRESHED_MSG'				=> 'Comptadors actualitzats',
	'THANKS_REPUT_GRAPHIC'				=> 'Mostra la qualificació gràficament',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Si s\'activa, el valor de la qualificació es mostrarà gràficament, utilitzant les imatges a continuació.',
	'THANKS_REPUT_HEIGHT'				=> 'Alçada del gràfic',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Especifica l\'alçada de l\'escala gràfica per a la qualificació en píxels. <br /> <strong> Atenció! Perquè es mostri correctament, hauries d\'indicar la mateixa alçada que la de la següent imatge! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Nombre d\'imatges a l\'escala gràfica',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'El nombre màxim d\'imatges correspon al 100% del valor de la qualificació en el gràfic.',
	'THANKS_TIME_VIEW'					=> 'Temps de l\'agraïment',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Si s\'activa, es mostrarà quan un usuari va agrair un missatge.',
	'THANKS_TOP_NUMBER'					=> 'Nombre d\'usuaris a la llista de més agraïts',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Especifica el nombre d\'usuaris que es mostraran a la llista d\'usuaris més agraïts a la pàgina principal. 0 - no es mostra la llista.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Mostra la qualificació del tema',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Si s\'activa, la qualificació del tema es mostrarà a la llista de temes.',
	'TRUNCATE'							=> 'Esborrar',
	'TRUNCATE_THANKS'					=> 'Esborrar els agraïments',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Aquest procés esborra completament tots els agraïments realitzats. <br /> Això no és reversible!',
	'TRUNCATE_THANKS_MSG'				=> 'Agraïments esborrats.',
	'REFRESH_THANKS_CONFIRM'			=> 'Realment vols actualitzar els agraïments?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Realment vols esborrar els agraïments?',
	'TRUNCATE_NO_THANKS'				=> 'Operació cancel·lada',
	'THANKS_ICON'						=> 'Icona d\'agraïment',
	'THANKS_ICON_EXPLAIN'				=> 'Seleccioneu la icona de Font Awesome per al botó d\'agraïment.',
	'THANKS_ICON_CUSTOM'				=> 'Icona personalitzada',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Opcional. Introduïu una classe de Font Awesome per utilitzar-la en lloc de la icona seleccionada.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Per exemple: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Icona després d\'agrair',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Opcional. Deixeu-ho buit per utilitzar la mateixa icona que la principal d\'agraïment.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Icona personalitzada després d\'agrair',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Opcional. Introduïu una classe de Font Awesome per utilitzar-la en lloc de la icona de gràcies seleccionada.',
	'THANKS_ICON_SAME'					=> 'Igual que la icona principal',
	'THANKS_ICON_COLOR'					=> 'Color de la icona',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Color de la icona en format HEX. Deixeu-ho buit per heretar el color de l\'estil actual.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Color de la icona després d\'agrair',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Opcional. Deixeu-ho buit per utilitzar el color principal de la icona.',
	'THANKS_ICON_COLOR_HEX'				=> 'Només HEX, p. ex. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'El color de la icona s\'ha d\'especificar en format HEX: #RGB o #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'La classe de la icona ha de ser una classe de Font Awesome, per exemple fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Aparença de la icona d\'agraïment',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Polze amunt (contorn)',
	'THANKS_ICON_THUMBS_UP'				=> 'Polze amunt',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Polze avall (contorn)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Polze avall',
	'THANKS_ICON_HEART_O'				=> 'Cor (contorn)',
	'THANKS_ICON_HEART'					=> 'Cor',
	'THANKS_ICON_STAR_O'				=> 'Estrella (contorn)',
	'THANKS_ICON_STAR'					=> 'Estrella',
	'THANKS_ICON_CHECK'					=> 'Marca',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Marca en un cercle',
	'THANKS_ICON_PLUS'					=> 'Més',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Més en un cercle',
	'THANKS_ICON_SMILE_O'				=> 'Somriure',
	'THANKS_ICON_TROPHY'				=> 'Trofeu',
	'THANKS_ICON_HAND_UP'				=> 'Mà aixecada',
	'THANKS_ICON_GIFT'					=> 'Regal',
	'THANKS_SHOW_COUNT'					=> 'Mostra el comptador d\'agraïments',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Mostra el nombre d\'agraïments al costat de la icona per a tothom, inclosos els visitants i l\'autor del missatge.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Visualització del missatge',
	'THANKS_DISPLAY_STYLE'				=> 'Visualització del botó i la llista d\'agraïments',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Trieu el botó clàssic amb la llista d\'agraïments en línia o la píndola amb el comptador que obre la llista completa en una finestra modal.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Píndola amb comptador',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Botó i llista clàssics',
	'THANKS_LIST_MODAL'					=> 'Obre la llista d\'agraïments en una finestra modal',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Si s\'activa, la llista completa d\'agraïments es pot obrir en una finestra modal. En la visualització clàssica, la llista en línia es manté sota el missatge i el text «... i N més» obre la finestra modal; en la visualització de píndola, el comptador obre la finestra modal. Si es desactiva, la llista es mostra sota el missatge i l\'opció de netejar roman a la llista.',
	'THANKS_MODAL_PER_PAGE'				=> 'Usuaris per pàgina a la finestra modal d\'agraïments',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Nombre d\'usuaris carregats alhora a la finestra modal i a la pàgina alternativa.',
	'THANKS_REPUT_STYLE'				=> 'Estil de visualització de la valoració',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Trieu com es mostra la valoració: una barra de progrés o una fila d\'icones.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Barra de progrés',
	'THANKS_REPUT_STYLE_STARS'			=> 'Estrelles (icones)',
	'THANKS_REPUT_ICON'					=> 'Icona de valoració',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Icona de Font Awesome utilitzada per a l\'estil d\'estrelles.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Icona de valoració personalitzada',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Opcional. Una classe de Font Awesome, per exemple fa-heart. Substitueix la icona seleccionada més amunt. Només s\'aplica a l\'estil d\'estrelles.',
	'THANKS_REPUT_COLOR'				=> 'Color d\'ompliment de la valoració',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Color de la part omplerta de la barra o de les estrelles actives. Deixeu-ho buit per utilitzar el color predeterminat.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Color de fons de la valoració',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Color de la part no omplerta de la barra o de les estrelles inactives. Deixeu-ho buit per utilitzar el color predeterminat.',
	'THANKS_REPUT_PREVIEW'				=> 'Previsualització de la valoració',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Una previsualització en directe de l\'estil, la icona, la mida i els colors seleccionats al 60%.',
	'REFRESH_THANKS'					=> 'Actualitza els comptadors d\'agraïments',
	'THANKS_REQUIRES_PHPBB'			=> 'Agraïments requereixen phpBB %1$s o superior.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Agraïments no és compatible amb phpBB %1$s o versions posteriors.',
]);
