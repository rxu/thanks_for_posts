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
	'ACP_DELTHANKS'						=> 'Vymazaná zaznamemaná poděkování',
	'ACP_POSTS'							=> 'Celkem příspěvků',
	'ACP_POSTSEND'						=> 'Zbývající příspěvky s poděkováními',
	'ACP_POSTSTHANKS'					=> 'Celkem příspěvků s poděkováními',
	'ACP_THANKS'						=> 'Poděkování za příspěvky',
	'ACP_THANKS_TRUNCATE'				=> 'Vymazat seznam poděkování',
	'ACP_ALLTHANKS'						=> 'Poděkování vzatá v úvahu',
	'ACP_THANKSEND'						=> 'Poděkování, která zbývá vzít v úvahu',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Volby hodnocení',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Zde můžete nastavit výchozí nastavení pro hodnocení příspěvků, témat a fór na základě systému poděkování.<br /> Předmět (příspěvek, téma nebo fórum) s největším počtem poděkování bude mít 100 % hodnocení.',
	'ACP_THANKS_SETTINGS'				=> 'Nastavení poděkování',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Výchozí nastavení poděkování za příspěvky mohou být změněna zde.',
	'ACP_THANKS_REFRESH'				=> 'Aktualizovat počítadla',
	'ACP_UPDATETHANKS'					=> 'Aktualizována zaznamemaná poděkování',
	'ACP_USERSEND'						=> 'Zbývající uživatelé, kteří poděkovali',
	'ACP_USERSTHANKS'					=> 'Celkem uživatelů, kteří poděkovai',

	'GRAPHIC_OPTIONS'					=> 'Volby grafiky',


	'LOG_CONFIG_THANKS'					=> 'Aktualizována konfigurace rozšíření Thanks for post',

	'REFRESH'							=> 'Obnovit',
	'REMOVE_THANKS'						=> 'Odebrat poděkování',
	'REMOVE_THANKS_EXPLAIN'				=> 'Pokud je tato možnost povolena, uživatelé mohou odebrat poděkování.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Počítadla poděkování',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Pokud je povoleno, bude ze u autora zobrazovat blok informací s udělenými a obdrženými poděkováními.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Zobrazit hodnocení fór',
	'THANKS_GLOBAL_POST'				=> 'Poděkování v globálních oznámeních',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Povolí poděkování v globálních oznámeních.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Pokud je povoleno, v seznamu fór se bude zobrazovat hodnocení fór.',
	'THANKS_INFO_PAGE'					=> 'Informativní zprávy',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Pokud je povoleno, po udělení/odebrání poděkování se zobrazí informativní zpráva.',
	'THANKS_NUMBER'						=> 'Počet poděkování ze seznamu zobrazených v profilu',
	'THANKS_NUMBER_EXPLAIN'				=> 'Maximální počet poděkovaní zobrazený při prohlížení profilu. <br /> <strong> Pamatujte, že nastavení hodnoty přes 250 bude znamenat zpomalení. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Počet desetinných míst pro hodnocení',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Uveďte počet desetinných míst pro hodnotu hodnocení.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Počet řádků hodnocení v toplistu',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Uveďte počet řádku ke zobrazení v toplistu příspěvků, témat a fór.',
	'THANKS_NUMBER_POST'				=> 'Počet poděkování zobrazený v příspěvku',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Maximální počet poděkování zobrazených při prohlížení příspěvku. <br /> <strong> Pamatujte, že nastavení hodnoty přes 250 bude znamenat zpomalení. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Děkovat pouze za první příspěvek v tématu',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Pokud je povoleno, uživatelé mohou děkovat pouze za první příspěvek v tématu.',
	'THANKS_POST_REPUT_VIEW'			=> 'Ukazovat hodnocení příspěvků',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Pokud je povoleno, při zobrazování tématu bude zobrazeno hodnocení příspěvků.',
	'THANKS_POSTLIST_VIEW'				=> 'Vypsat poděkování v příspěvku',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Pokud je povoleno, bude zobrazen seznam uživatelů, kteří poděkovali autorovi za zobrazený příspěvek. <br/>Tato volba bude mít vliv jen pokud administrátor povolil oprávnění k udělení poděkování za příspěvku v daném fóru.',
	'THANKS_PROFILELIST_VIEW'			=> 'Zobrazit poděkování v profilu',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Pokud je povoleno, bude zobrazen úplný seznam poděkování včetně počtu poděkování a za které příspěvky bylo uživateli poděkováno.',
	'THANKS_REFRESH'					=> 'Obnovit počítadla poděkování',
	'THANKS_REFRESH_EXPLAIN'			=> 'Tady můžete aktualizovat počítadla poděkování po hromadném odstranění příspěvků/témat/uživatelů, rozdělení/spojení témat, nastavení/odstranění globálního oznámení, povolení/zakázání volby "Pouze první příspěvek v tématu", změně vlastníků příspěvků atd. Toto může nějaký čas trvat.<br /><strong>Upozornění!<br /> - Obnovení vymaže všechna poděkování příspěvkům od hostů!<br /> - Obnovení vymaže všechna poděkování v globálních oznámeních pokud je volba `Poděkování v globálních oznámeních` vypnuta!<br /> - Obnovení odstraní všechna poděkování s výjimou poděkování za první příspěvek pokud je zapnuta volba `Děkovat pouze za první příspěvek v tématu`!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Toto může trvat několik minut. Všechna nesprávná poděkování budou vymazána! <br /> Akce je nevratná!',
	'THANKS_REFRESHED_MSG'				=> 'Počítadla aktualizována',
	'THANKS_REPUT_GRAPHIC'				=> 'Grafické zobrazení hodnocení',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Pokud je povoleno, hodnocení bude zobrazeno graficky s použitím obrázků níže.',
	'THANKS_REPUT_HEIGHT'				=> 'Výška stupnice',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Uveďte výšku stupnici v pixelech.<br /><strong>Pozor! Aby se stupnice zobrazovala správně, měli byste uvést výšku shodnou s výškou následujícího obrázku! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Počet obrázků v grafické stupnici',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Nejvyšší počet obrázků, který odpovídá 100 % hodnocení na grafické stupnici.',
	'THANKS_TIME_VIEW'					=> 'Čas poděkování',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Pokud je povoleno, bude se u poděkování zobrazovat čas.',
	'THANKS_TOP_NUMBER'					=> 'Počet uživatelů v toplistu',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Uveďte počet uživatelů, kteří mají zobrazit v toplistu. 0 - vypnout zobrazení toplistu.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Zobrazit hodnocení témat',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Pokud je povoleno, bude při zobrazení fóra zobrazeno hodnocení témat.',
	'TRUNCATE'							=> 'Vymazat',
	'TRUNCATE_THANKS'					=> 'Vymazat seznam poděkování',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Tato procedura úplně vymaže všechna počítadla poděkování (odstraní všechna udělená poděkování). <br /> Akce je nevratná!',
	'TRUNCATE_THANKS_MSG'				=> 'Počítadla poděkování vymazána.',
	'REFRESH_THANKS_CONFIRM'			=> 'Opravdu chcete obnovit počítadla poděkování?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Opravdu chcete vymazat počítadla poděkování?',
	'TRUNCATE_NO_THANKS'				=> 'Operace zrušena',
	'THANKS_ICON'						=> 'Ikona poděkování',
	'THANKS_ICON_EXPLAIN'				=> 'Vyberte ikonu Font Awesome pro tlačítko poděkování.',
	'THANKS_ICON_CUSTOM'				=> 'Vlastní ikona',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Volitelné. Zadejte třídu Font Awesome, která se použije místo vybrané ikony.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Například: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ikona po poděkování',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Volitelné. Ponechte prázdné pro použití stejné ikony jako hlavní ikona poděkování.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Vlastní ikona po poděkování',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Volitelné. Zadejte třídu Font Awesome, která se použije místo vybrané ikony poděkování.',
	'THANKS_ICON_SAME'					=> 'Stejné jako hlavní ikona',
	'THANKS_ICON_COLOR'					=> 'Barva ikony',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Barva ikony ve formátu HEX. Ponechte prázdné pro zdědění barvy aktuálního stylu.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Barva ikony po poděkování',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Volitelné. Ponechte prázdné pro použití hlavní barvy ikony.',
	'THANKS_ICON_COLOR_HEX'				=> 'Pouze HEX, např. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Barva ikony musí být zadána ve formátu HEX: #RGB nebo #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Třída ikony musí být třídou Font Awesome, například fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Vzhled ikony poděkování',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Palec nahoru (obrys)',
	'THANKS_ICON_THUMBS_UP'				=> 'Palec nahoru',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Palec dolů (obrys)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Palec dolů',
	'THANKS_ICON_HEART_O'				=> 'Srdce (obrys)',
	'THANKS_ICON_HEART'					=> 'Srdce',
	'THANKS_ICON_STAR_O'				=> 'Hvězda (obrys)',
	'THANKS_ICON_STAR'					=> 'Hvězda',
	'THANKS_ICON_CHECK'					=> 'Zaškrtnutí',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Zaškrtnutí v kruhu',
	'THANKS_ICON_PLUS'					=> 'Plus',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Plus v kruhu',
	'THANKS_ICON_SMILE_O'				=> 'Úsměv',
	'THANKS_ICON_TROPHY'				=> 'Trofej',
	'THANKS_ICON_HAND_UP'				=> 'Zvednutá ruka',
	'THANKS_ICON_GIFT'					=> 'Dárek',
	'THANKS_SHOW_COUNT'					=> 'Zobrazovat počet poděkování',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Zobrazovat počet poděkování vedle ikony všem, včetně hostů a autora příspěvku.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Zobrazení příspěvku',
	'THANKS_DISPLAY_STYLE'				=> 'Zobrazení tlačítka a seznamu poděkování',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Zvolte klasické tlačítko s vloženým seznamem poděkování, nebo pilulku s počtem, která otevírá celý seznam v modálním okně.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pilulka s počtem',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klasické tlačítko a seznam',
	'THANKS_LIST_MODAL'					=> 'Otevírat seznam poděkování v modálním okně',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Pokud je povoleno, celý seznam poděkování lze otevřít v modálním okně. V klasickém zobrazení zůstává vložený seznam pod příspěvkem a jeho text „... a další N“ otevírá modální okno; v zobrazení pilulky otevírá modální okno počet. Pokud je zakázáno, seznam se zobrazuje pod příspěvkem a možnost vymazání zůstává v seznamu.',
	'THANKS_MODAL_PER_PAGE'				=> 'Uživatelů na stránku v modálním okně poděkování',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Počet uživatelů načtených najednou v modálním okně a na náhradní stránce.',
	'THANKS_REPUT_STYLE'				=> 'Styl zobrazení hodnocení',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Zvolte, jak se má hodnocení zobrazovat: ukazatel průběhu nebo řada ikon.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Ukazatel průběhu',
	'THANKS_REPUT_STYLE_STARS'			=> 'Hvězdičky (ikony)',
	'THANKS_REPUT_ICON'					=> 'Ikona hodnocení',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Ikona Font Awesome použitá pro zobrazení hvězdičkami.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Vlastní ikona hodnocení',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Volitelné. Třída Font Awesome, například fa-heart. Přepíše výše vybranou ikonu. Platí pouze pro zobrazení hvězdičkami.',
	'THANKS_REPUT_COLOR'				=> 'Barva výplně hodnocení',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Barva vyplněné části pruhu nebo aktivních hvězdiček. Ponechte prázdné pro použití výchozí barvy.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Barva pozadí hodnocení',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Barva nevyplněné části pruhu nebo neaktivních hvězdiček. Ponechte prázdné pro použití výchozí barvy.',
	'THANKS_REPUT_PREVIEW'				=> 'Náhled hodnocení',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Živý náhled vybraného stylu, ikony, velikosti a barev při 60 %.',
	'REFRESH_THANKS'					=> 'Aktualizovat počítadla poděkování',
	'THANKS_REQUIRES_PHPBB'			=> 'Poděkování vyžaduje phpBB %1$s nebo novější.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Poděkování není kompatibilní s phpBB %1$s nebo novějším.',
]);
