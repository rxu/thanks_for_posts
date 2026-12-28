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
	'ACP_THANKS_TRUNCATE'				=> 'Tühjenda tänude nimekiri',
	'ACP_ALLTHANKS'						=> 'Arvesse võetud tänud',
	'ACP_THANKSEND'						=> 'Arvesse võtmata jäänud tänud',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Reitingu seaded',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Määra siin tänusüsteemi põhjal postituste, teemade ja foorumite reitingu vaikeseaded. <br /> Objektile (postitus, teema või foorum), millel on suurim tänude koguarv, antakse 100% reiting.',
	'ACP_THANKS_SETTINGS'				=> 'Tänude seaded',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Siin saab muuta tänude vaikeseadeid.',
	'ACP_THANKS_REFRESH'				=> 'Uuenda loendureid',
	'ACP_UPDATETHANKS'					=> 'Uuendatud tänukirjed',
	'ACP_USERSEND'						=> 'Järelejäänud tänanud kasutajad',
	'ACP_USERSTHANKS'					=> 'Tänanud kasutajaid kokku',

	'GRAPHIC_OPTIONS'					=> 'Graafika seaded',

	'THANKS_ICON'						=> 'Tänuikoon',
	'THANKS_ICON_EXPLAIN'				=> 'Vali Font Awesome ikoon, mida tänunupul kasutatakse.',
	'THANKS_ICON_CUSTOM'				=> 'Kohandatud ikoon',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Valikuline. Sisesta Font Awesome klass, mida kasutada valitud ikooni asemel.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Näiteks: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ikoon pärast tänamist',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Valikuline. Jäta tühjaks, et kasutada sama ikooni nagu peamise tänuikooni puhul.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Kohandatud ikoon pärast tänamist',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Valikuline. Sisesta Font Awesome klass, mida kasutada valitud tänatud oleku ikooni asemel.',
	'THANKS_ICON_SAME'					=> 'Sama mis peamine ikoon',
	'THANKS_ICON_COLOR'					=> 'Ikooni värv',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Ikooni värv HEX-vormingus. Jäta tühjaks, et pärida praeguse stiili värvi.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Ikooni värv pärast tänamist',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Valikuline. Jäta tühjaks, et kasutada peamise ikooni värvi.',
	'THANKS_ICON_COLOR_HEX'				=> 'Ainult HEX, nt #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Ikooni värv tuleb määrata HEX-vormingus: #RGB või #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Ikooni klass peab olema Font Awesome klass, näiteks fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Tänuikooni välimus',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Pöial üles (kontuur)',
	'THANKS_ICON_THUMBS_UP'				=> 'Pöial üles',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Pöial alla (kontuur)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Pöial alla',
	'THANKS_ICON_HEART_O'				=> 'Süda (kontuur)',
	'THANKS_ICON_HEART'					=> 'Süda',
	'THANKS_ICON_STAR_O'				=> 'Täht (kontuur)',
	'THANKS_ICON_STAR'					=> 'Täht',
	'THANKS_ICON_CHECK'					=> 'Linnuke',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Linnuke ringis',
	'THANKS_ICON_PLUS'					=> 'Pluss',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Pluss ringis',
	'THANKS_ICON_SMILE_O'				=> 'Naeratus',
	'THANKS_ICON_TROPHY'				=> 'Auhinnakarikas',
	'THANKS_ICON_HAND_UP'				=> 'Ülestõstetud käsi',
	'THANKS_ICON_GIFT'					=> 'Kingitus',
	'THANKS_SHOW_COUNT'					=> 'Kuva tänude arv',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Kuva tänude arv ikooni kõrval kõigile, sealhulgas külalistele ja postituse autorile.',

	'LOG_CONFIG_THANKS'					=> 'Tänude laienduse seadistust uuendati',

	'REFRESH'							=> 'Värskenda',
	'REMOVE_THANKS'						=> 'Eemalda tänu',
	'REMOVE_THANKS_EXPLAIN'				=> 'Kasutajad saavad tänu tagasi võtta, kui see valik on lubatud.',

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
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Postituse kuvamine',
	'THANKS_DISPLAY_STYLE'				=> 'Tänunupu ja nimekirja kuvamine',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Vali klassikaline nupp koos tänude nimekirjaga postituse all või loenduriga nupp, mis avab täieliku nimekirja modaalaknas.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Loenduriga nupp',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klassikaline nupp ja nimekiri',
	'THANKS_LIST_MODAL'					=> 'Ava tänude nimekiri modaalaknas',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Kui lubatud, saab täieliku tänude nimekirja avada modaalaknas. Klassikalise kuvamise puhul jääb nimekiri postituse alla ja tekst „... ja veel N” avab modaalakna; loenduriga nupu puhul avab modaalakna loendur. Kui keelatud, kuvatakse nimekiri postituse all ja tühjendamise valik jääb nimekirja.',
	'THANKS_MODAL_PER_PAGE'				=> 'Kasutajaid leheküljel tänude modaalaknas',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Korraga laaditavate kasutajate arv modaalaknas ja varuleheküljel.',
	'THANKS_PROFILELIST_VIEW'			=> 'Kuva tänud profiilis',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Kui lubatud, kuvatakse täielik tänude nimekiri, sealhulgas tänude arv ja postitused, mille eest kasutajat on tänatud.',
	'THANKS_REFRESH'					=> 'Uuenda tänude loendureid',
	'THANKS_REFRESH_EXPLAIN'			=> 'Siin saad tänude loendureid uuendada pärast postituste/teemade/kasutajate hulgi eemaldamist, teemade tükeldamist/ühendamist, globaalse teadaande määramist/eemaldamist, valiku „Ainult teema esimene postitus” lubamist/keelamist, postituste autorite muutmist jne. See võib võtta veidi aega.<br /><strong>Tähelepanu!<br /> - Värskendamine kustutab kõik külaliste postituste tänud!<br /> - Värskendamine kustutab kõik globaalsete teadaannete tänud, kui valik „Tänud globaalsetes teadaannetes” on välja lülitatud!<br /> - Värskendamine kustutab kõik tänud kõikidele postitustele peale teema esimese postituse, kui valik „Ainult teema esimene postitus” on sisse lülitatud!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Selle toimingu lõpuleviimine võib võtta mitu minutit. Kõik vigased tänukirjed kustutatakse! <br /> Toimingut ei saa tagasi võtta!',
	'THANKS_REFRESHED_MSG'				=> 'Loendurid uuendatud',
	'THANKS_REPUT_GRAPHIC'				=> 'Reitingu graafiline kuvamine',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Kui lubatud, kuvatakse reitingu väärtust edenemisribana või tähtedena.',
	'THANKS_REPUT_STYLE'				=> 'Reitingu kuvamisstiil',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Vali, kuidas reitingut kuvatakse: edenemisribana või ikoonide reana.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Edenemisriba',
	'THANKS_REPUT_STYLE_STARS'			=> 'Tähed (ikoonid)',
	'THANKS_REPUT_ICON'					=> 'Reitingu ikoon',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Font Awesome ikoon, mida kasutatakse tähtede kuvamisstiilis.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Kohandatud reitingu ikoon',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Valikuline. Font Awesome klass, näiteks fa-heart. Kirjutab üle ülal valitud ikooni. Kehtib ainult tähtedega kuvamisstiili puhul.',
	'THANKS_REPUT_HEIGHT'				=> 'Reitingu graafika suurus',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Edenemisriba kõrgus või tähtede suurus pikslites.',
	'THANKS_REPUT_LEVEL'				=> 'Reitinguskaala tasemed',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Tähtede puhul ikoonide arv. Edenemisriba puhul arvutatakse riba laius kui tasemed × suurus.',
	'THANKS_REPUT_COLOR'				=> 'Reitingu täitevärv',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Riba täidetud osa või aktiivsete tähtede värv. Jäta tühjaks, et kasutada vaikevärvi.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Reitingu taustavärv',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Riba täitmata osa või mitteaktiivsete tähtede värv. Jäta tühjaks, et kasutada vaikevärvi.',
	'THANKS_REPUT_PREVIEW'				=> 'Reitingu eelvaade',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Valitud stiili, ikooni, suuruse ja värvide reaalajas eelvaade 60% juures.',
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
	'REFRESH_THANKS'					=> 'Uuenda tänude loendureid',
	'REFRESH_THANKS_CONFIRM'			=> 'Kas oled kindel, et soovid tänude loendureid värskendada?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Kas oled kindel, et soovid tänude loendurid tühjendada?',
	'TRUNCATE_NO_THANKS'				=> 'Toiming tühistatud',
	'THANKS_REQUIRES_PHPBB'			=> 'Tänud vajavad phpBB %1$s või uuemat.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Tänud ei ühildu phpBB %1$s või uuemaga.',
]);
