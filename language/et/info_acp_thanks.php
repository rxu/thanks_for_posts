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
	'ACP_DELTHANKS'						=> 'Kustutatud tänukirjed',
	'ACP_POSTS'							=> 'Postitusi kokku',
	'ACP_POSTSEND'						=> 'Järelejäänud tänudega postitused',
	'ACP_POSTSTHANKS'					=> 'Tänudega postitusi kokku',
	'ACP_THANKS'						=> 'Tänud postituste eest',
	'ACP_THANKS_MOD_VER'				=> 'Laienduse versioon: ',
	'ACP_THANKS_TRUNCATE'				=> 'Tühjenda tänude nimekiri',
	'ACP_ALLTHANKS'						=> 'Arvesse võetud tänud',
	'ACP_THANKSEND'						=> 'Arvesse võtmata jäänud tänud',
	'ACP_THANKS_REPUT'					=> 'Reitingu seaded',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Reitingu seaded',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Määra siin tänusüsteemi põhjal postituste, teemade ja foorumite reitingu vaikeseaded. <br /> Objektile (postitus, teema või foorum), millel on suurim tänude koguarv, antakse 100% reiting.',
	'ACP_THANKS_SETTINGS'				=> 'Tänude seaded',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Siin saab muuta tänude vaikeseadeid.',
	'ACP_THANKS_REFRESH'				=> 'Uuenda loendureid',
	'ACP_UPDATETHANKS'					=> 'Uuendatud tänukirjed',
	'ACP_USERSEND'						=> 'Järelejäänud tänanud kasutajad',
	'ACP_USERSTHANKS'					=> 'Tänanud kasutajaid kokku',

	'GRAPHIC_BLOCK_BACK'				=> 'ext/gfksx/thanksforposts/images/rating/reput_block_back.gif',
	'GRAPHIC_BLOCK_RED'					=> 'ext/gfksx/thanksforposts/images/rating/reput_block_red.gif',
	'GRAPHIC_DEFAULT'					=> 'Pildid',
	'GRAPHIC_OPTIONS'					=> 'Graafika seaded',
	'GRAPHIC_STAR_BACK'					=> 'ext/gfksx/thanksforposts/images/rating/reput_star_back.gif',
	'GRAPHIC_STAR_BLUE'					=> 'ext/gfksx/thanksforposts/images/rating/reput_star_blue.gif',
	'GRAPHIC_STAR_GOLD'					=> 'ext/gfksx/thanksforposts/images/rating/reput_star_gold.gif',

	'IMG_THANKPOSTS'					=> 'Postituse eest tänamiseks',
	'IMG_REMOVETHANKS'					=> 'Tänu tühistamine',

	'LOG_CONFIG_THANKS'					=> 'Tänude laienduse seadistust uuendati',

	'REFRESH'							=> 'Värskenda',
	'REMOVE_THANKS'						=> 'Eemalda tänu',
	'REMOVE_THANKS_EXPLAIN'				=> 'Kasutajad saavad tänu tagasi võtta, kui see valik on lubatud.',

	'STEPR'								=> ' - teostatud, samm %s',

	'THANKS_AJAX_ENABLE'				=> 'Luba Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'Kui lubatud, teostatakse tänamine ja tänu tagasivõtmine ilma lehekülge uuesti laadimata.',
	'THANKS_COUNTERS_VIEW'				=> 'Tänude loendurid',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Kui lubatud, kuvatakse autori andmete plokis antud/saadud tänude arv.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Kuva foorumite reiting',
	'THANKS_GLOBAL_POST'				=> 'Tänud globaalsetes teadaannetes',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Kui lubatud, on tänamine globaalsetes teadaannetes võimalik.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Kui lubatud, kuvatakse foorumite loendis foorumi reiting.',
	'THANKS_INFO_PAGE'					=> 'Teavitussõnumid',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Kui lubatud, kuvatakse pärast postituse eest tänamist või tänu tagasivõtmist teavitussõnum.',
	'THANKS_NOTICE_ON'					=> 'Teavitused on saadaval',
	'THANKS_NOTICE_ON_EXPLAIN'			=> 'Kui lubatud, on teavitused saadaval ja kasutaja saab neid oma profiilis seadistada.',
	'THANKS_NUMBER'						=> 'Profiilis kuvatavate tänude arv',
	'THANKS_NUMBER_EXPLAIN'				=> 'Profiili vaatamisel kuvatavate tänude enimm arv. <br /> <strong>Pea meeles, et kui väärtus on suurem kui 250, märkad aeglustust.</strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Reitingu kümnendkohtade arv',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Määra reitingu väärtuse kümnendkohtade arv.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Reitingu edetabeli ridade arv',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Määra postituste, teemade ja foorumite reitingu edetabelis kuvatavate ridade arv.',
	'THANKS_NUMBER_POST'				=> 'Postituses loetletavate tänude arv',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Postituse vaatamisel kuvatavate tänude enimm arv. <br /> <strong>Pea meeles, et kui väärtus on suurem kui 250, märkad aeglustust.</strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Ainult teema esimene postitus',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Kui lubatud, saavad kasutajad tänada ainult teema esimest postitust.',
	'THANKS_POST_REPUT_VIEW'			=> 'Kuva postituste reiting',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Kui lubatud, kuvatakse teemat vaadates postituste reiting.',
	'THANKS_POSTLIST_VIEW'				=> 'Kuva tänud postituses',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Kui lubatud, kuvatakse postituse jaluses nimekiri kasutajatest, kes postituse autorit tänasid. <br/> See valik mõjub ainult siis, kui administraator on vastavas foorumis andnud õiguse postituse eest tänada.',
	'THANKS_PROFILELIST_VIEW'			=> 'Kuva tänud profiilis',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Kui lubatud, kuvatakse täielik tänude nimekiri, sealhulgas tänude arv ja postitused, mille eest kasutajat on tänatud.',
	'THANKS_REFRESH'					=> 'Uuenda tänude loendureid',
	'THANKS_REFRESH_EXPLAIN'			=> 'Siin saad tänude loendureid uuendada pärast postituste/teemade/kasutajate hulgi eemaldamist, teemade tükeldamist/ühendamist, globaalse teadaande määramist/eemaldamist, valiku „Ainult teema esimene postitus” lubamist/keelamist, postituste autorite muutmist jne. See võib võtta veidi aega.<br /><strong>Tähtis: loendurite värskendamiseks on vaja MySQL versiooni 4.1 või uuemat!<br />Tähelepanu!<br /> - Värskendamine kustutab kõik külaliste postituste tänud!<br /> - Värskendamine kustutab kõik globaalsete teadaannete tänud, kui valik „Tänud globaalsetes teadaannetes” on välja lülitatud!<br /> - Värskendamine kustutab kõik tänud kõikidele postitustele peale teema esimese postituse, kui valik „Ainult teema esimene postitus” on sisse lülitatud!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Selle toimingu lõpuleviimine võib võtta mitu minutit. Kõik vigased tänukirjed kustutatakse! <br /> Toimingut ei saa tagasi võtta!',
	'THANKS_REFRESHED_MSG'				=> 'Loendurid uuendatud',
	'THANKS_REPUT_GRAPHIC'				=> 'Reitingu graafiline kuvamine',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Kui lubatud, kuvatakse reitingu väärtust graafiliselt allpool olevate piltide abil.',
	'THANKS_REPUT_HEIGHT'				=> 'Graafika kõrgus',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Määra reitingu liuguri kõrgus pikslites. <br /> <strong>Tähelepanu! Korrektseks kuvamiseks määra kõrgus, mis on võrdne järgmise pildi kõrgusega!</strong>',
	'THANKS_REPUT_IMAGE'				=> 'Liuguri põhipilt',
	'THANKS_REPUT_IMAGE_DEFAULT'		=> '<strong>Graafika eelvaade</strong>',
	'THANKS_REPUT_IMAGE_DEFAULT_EXPLAIN' => 'Siin on näha pilt ise ja tee pildini. Pildi suurus on 15x15 pikslit. <br /> Taustapildi ja esiplaanipildi võid ise joonistada. <strong>Graafilise skaala korrektseks joonistamiseks peavad pildi kõrgus ja laius olema samad.</strong>',
	'THANKS_REPUT_IMAGE_EXPLAIN'		=> 'Graafilise skaala pildi tee – phpBB juurkausta suhtes.',
	'THANKS_REPUT_IMAGE_NOEXIST'		=> 'Graafilise skaala põhipilti ei leitud.',
	'THANKS_REPUT_IMAGE_BACK'			=> 'Liuguri taustapilt',
	'THANKS_REPUT_IMAGE_BACK_EXPLAIN'	=> 'Graafilise skaala taustapildi tee – phpBB paigalduse juurkausta suhtes.',
	'THANKS_REPUT_IMAGE_BACK_NOEXIST'	=> 'Graafilise skaala taustapilti ei leitud.',
	'THANKS_REPUT_LEVEL'				=> 'Piltide arv graafilisel skaalal',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Graafikul 100% reitinguskaala väärtusele vastav piltide enimm arv.',
	'THANKS_TIME_VIEW'					=> 'Tänamise aeg',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Kui lubatud, kuvatakse postituses tänamise aeg.',
	'THANKS_TOP_NUMBER'					=> 'Kasutajate arv edetabelis',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Määra avalehel edetabelis kuvatavate kasutajate arv. 0 – edetabeli kuvamine välja lülitatud.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Kuva teemade reiting',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Kui lubatud, kuvatakse foorumit vaadates teemade reiting.',
	'TRUNCATE'							=> 'Tühjenda',
	'TRUNCATE_THANKS'					=> 'Tühjenda tänude nimekiri',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'See toiming tühjendab täielikult kõik tänude loendurid (eemaldab kõik antud tänud). <br /> Toimingut ei saa tagasi võtta!',
	'TRUNCATE_THANKS_MSG'				=> 'Tänude loendurid tühjendatud.',
	'REFRESH_THANKS_CONFIRM'			=> 'Kas oled kindel, et soovid tänude loendureid värskendada?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Kas oled kindel, et soovid tänude loendurid tühjendada?',
	'TRUNCATE_NO_THANKS'				=> 'Toiming tühistatud',
	'ALLOW_THANKS_PM_ON'				=> 'Teavita mind privaatsõnumiga, kui keegi tänab minu postitust',
	'ALLOW_THANKS_EMAIL_ON'				=> 'Teavita mind e-kirjaga, kui keegi tänab minu postitust',
]);
