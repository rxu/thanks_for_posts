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
	'ACP_DELTHANKS'						=> 'Obrisanih zapisa zahvala',
	'ACP_POSTS'							=> 'Ukupno postova',
	'ACP_POSTSEND'						=> 'Preostalo postova sa zahvalama',
	'ACP_POSTSTHANKS'					=> 'Ukupno postova sa zahvalama',
	'ACP_THANKS'						=> 'Zahvale na postovima',
	'ACP_THANKS_TRUNCATE'				=> 'Brisanje liste zahvala',
	'ACP_ALLTHANKS'						=> 'Prihvaćenih zahvala na račun korisnika',
	'ACP_THANKSEND'						=> 'Preostale zahvale koje treba prihvatiti na račun',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Opcije ocjena',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Podesi zadana podešenja za ocjene postova, tema i foruma baziranih na ovom sustavu zahvala. <br /> Predmet (post, tema ili forum) koja ima najveći ukupni broj zahvala dobiva ocjenu 100%.',
	'ACP_THANKS_SETTINGS'				=> 'Podešenja Zahvala',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Zadana podešenja Zahvala na postovima mogu se ovdje izmijeniti.',
	'ACP_THANKS_REFRESH'				=> 'Ažuriraj brojače',
	'ACP_UPDATETHANKS'					=> 'Ažurirani zapisi zahvala',
	'ACP_USERSEND'						=> 'Preostali korisnici koji su zahvalili',
	'ACP_USERSTHANKS'					=> 'Ukupni korisnici koji su zahvalili',

	'GRAPHIC_OPTIONS'					=> 'Opcije grafike',


	'LOG_CONFIG_THANKS'					=> 'Ažurirana je konfiguracija ekstenzije Zahvale na postovima',

	'REFRESH'							=> 'Osvježi',
	'REMOVE_THANKS'						=> 'Ukloni zahvale',
	'REMOVE_THANKS_EXPLAIN'				=> 'Korisnici mogu uklanjati zahvale ako je ova opcija omogućena.',

	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Brojači zahvala',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Ako je omogućeno, biti će prikazan blok s informacijama o autoru koji je izdao/primio zahvale.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Prikaži ocjene foruma',
	'THANKS_GLOBAL_POST'				=> 'Zahvale u globalnim obavijestima',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Ako je omogućena, biti će moguće zahvaliti u globalnim obavijestima.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Ako je omogućena, ocjene foruma biti će prikazane u listi foruma.',
	'THANKS_INFO_PAGE'					=> 'Informativne poruke',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Ako je omogućeno, biti će prikazane informativne poruke nakon zahvale/uklanjanja zahvale na post.',
	'THANKS_NUMBER'						=> 'Broj zahvala iz liste prikazanih u profilu.',
	'THANKS_NUMBER_EXPLAIN'				=> 'Maksimalni broj zahvala prikazanih pri pregledu profila. <br /> <strong> Biti će primjetnog usporavanja pregleda ako je ova vrijednost podešena na preko 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Broj decimalnih mjesta u ocjenama.',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Odredi broj decimalnih mjesta pri prikazu vrijednosti ocjena.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Broj redaka u toplisti ocjena',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Određuje broj redaka pri prikazu u topliste ocjena postova, tema i foruma.',
	'THANKS_NUMBER_POST'				=> 'Broj zahvala prikazanih u postu',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Maksimalni broj zahvala prikazanih kod pregleda posta. <br /> <strong> Biti će primjetnog usporavanja pregleda ako je ova vrijednost podešena na preko 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Samo na prvom postu u temi',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Ako je omogućeno, korisnik može zahvaliti samo prvom postu u temi.',
	'THANKS_POST_REPUT_VIEW'			=> 'Prikaži ocjene postova',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Ako je omogućeno, ocjene postova biti će prikazane pri pregledu teme.',
	'THANKS_POSTLIST_VIEW'				=> 'Lista zahvala u postu',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Ako je omogućeno, biti će prikazana lista korisnika koji su zahvalili autoru posta. <br/> Ova opcija će biti u funkciji samo ako je administrator omogućio ovlasti za davanje zahvala u tom forumu.',
	'THANKS_PROFILELIST_VIEW'			=> 'Lista zahvala u profilu',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Ako je omogućeno, biti će prikazana potpuna lista zahvala uključujući broj zahvala i koji su postovi i korisnici bili pohvaljeni.',
	'THANKS_REFRESH'					=> 'Ažuriraj brojače zahvala',
	'THANKS_REFRESH_EXPLAIN'			=> 'Ovdje možeš ažurirati brojače zahvala nakon masovnog uklanjanja postova/tema/korisnika, razdvajanja/spajanja tema, postavljanja/uklanjanja globalnih obavijesti, omogućavanja/onemogućavanja opcije "Samo na prvom postu u temi", promjene autora postova itd. Izvršavanje ovoga može potrajati neko vrijeme.<br /><strong>Pažnja!<br /> - Ažuriranje će obrisati sve zahvale na postovima gostiju!<br /> - Ažuriranje će obrisati sve zahvale na globalnim obavijestima ako je opcija `Zahvale u globalnim obavijestima` postavljena na OFF!<br /> - Ažuriranje će obrisati sve zahvale na svim pozicijama osim u prvom postu teme ako je opcija `Samo u prvom postu u temi` podešena na ON!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Izvršavanje će potrajati nekoliko minuta. Sve neispravne zahvale biti će obrisane! <br /> Ova akcija se ne može poništiti!',
	'THANKS_REFRESHED_MSG'				=> 'Brojači su ažurirani',
	'THANKS_REPUT_GRAPHIC'				=> 'Grafički prikaz ocjena',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Ako je omogućeno, vrijednost ocjene biti će prikazana grafički, koristeći slike ispod.',
	'THANKS_REPUT_HEIGHT'				=> 'Visina grafike',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Određuje visinu klizača za ocjenjivanje u pixelima. <br /> <strong> Pažnja! Kako bi se ispravno prikazivalo, trebali bi postaviti visinu jednaku visini pripadajuće slike! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Broj slika u grafičkoj skali',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Maksimalni broj slika koji odgovara 100%-noj vrijednosti ocjene u grafici.',
	'THANKS_TIME_VIEW'					=> 'Vrijeme zahvale',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Ako je omogućeno, u postu će biti prikazano vrijeme zahvale.',
	'THANKS_TOP_NUMBER'					=> 'Broj korisnika u toplisti',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Određuje broj korisnika prikazanih u toplisti na indexnoj stranici. 0 - ne prikazuje toplistu.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Prikaz ocjene teme',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Ako je omogućeno, ocjena teme biti će prikazana pri pregledu foruma.',
	'TRUNCATE'							=> 'Obriši',
	'TRUNCATE_THANKS'					=> 'Obriši listu zahvala',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Procedura potpuno briše sve brojače zahvala (uklanja sve dane zahvale). <br /> Ova akcija se ne može poništiti!',
	'TRUNCATE_THANKS_MSG'				=> 'Brojači zahvala su obrisani.',
	'REFRESH_THANKS_CONFIRM'			=> 'Da li zaista želiš ažurirati brojače zahvala?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Da li zaista želiš obrisati brojače zahvala?',
	'TRUNCATE_NO_THANKS'				=> 'Operacija poništena',
	'THANKS_ICON'						=> 'Ikona zahvale',
	'THANKS_ICON_EXPLAIN'				=> 'Odaberite Font Awesome ikonu za gumb zahvale.',
	'THANKS_ICON_CUSTOM'				=> 'Prilagođena ikona',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Neobavezno. Unesite klasu Font Awesome koja će se koristiti umjesto odabrane ikone.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Na primjer: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ikona nakon zahvale',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Neobavezno. Ostavite prazno za korištenje iste ikone kao glavne ikone zahvale.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Prilagođena ikona nakon zahvale',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Neobavezno. Unesite klasu Font Awesome koja će se koristiti umjesto odabrane ikone zahvale.',
	'THANKS_ICON_SAME'					=> 'Isto kao glavna ikona',
	'THANKS_ICON_COLOR'					=> 'Boja ikone',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Boja ikone u HEX formatu. Ostavite prazno za nasljeđivanje boje trenutnog stila.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Boja ikone nakon zahvale',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Neobavezno. Ostavite prazno za korištenje glavne boje ikone.',
	'THANKS_ICON_COLOR_HEX'				=> 'Samo HEX, npr. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Boja ikone mora biti navedena u HEX formatu: #RGB ili #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Klasa ikone mora biti klasa Font Awesome, npr. fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Izgled ikone zahvale',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Palac gore (obrub)',
	'THANKS_ICON_THUMBS_UP'				=> 'Palac gore',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Palac dolje (obrub)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Palac dolje',
	'THANKS_ICON_HEART_O'				=> 'Srce (obrub)',
	'THANKS_ICON_HEART'					=> 'Srce',
	'THANKS_ICON_STAR_O'				=> 'Zvijezda (obrub)',
	'THANKS_ICON_STAR'					=> 'Zvijezda',
	'THANKS_ICON_CHECK'					=> 'Kvačica',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Kvačica u krugu',
	'THANKS_ICON_PLUS'					=> 'Plus',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Plus u krugu',
	'THANKS_ICON_SMILE_O'				=> 'Osmijeh',
	'THANKS_ICON_TROPHY'				=> 'Trofej',
	'THANKS_ICON_HAND_UP'				=> 'Ruka gore',
	'THANKS_ICON_GIFT'					=> 'Dar',
	'THANKS_SHOW_COUNT'					=> 'Prikaži broj zahvala',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Prikazuje broj zahvala pokraj ikone svima, uključujući goste i autora posta.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Prikaz posta',
	'THANKS_DISPLAY_STYLE'				=> 'Prikaz gumba i liste zahvala',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Odaberite klasični gumb s ugrađenom listom zahvala ili pilulu s brojem koja otvara cijelu listu u modalnom prozoru.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pilula s brojem',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klasični gumb i lista',
	'THANKS_LIST_MODAL'					=> 'Otvori listu zahvala u modalnom prozoru',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Ako je omogućeno, cijela lista zahvala može se otvoriti u modalnom prozoru. U klasičnom prikazu ugrađena lista ostaje ispod posta i njezin tekst „... i još N“ otvara modalni prozor; u prikazu pilule broj otvara modalni prozor. Ako je onemogućeno, lista se prikazuje ispod posta, a mogućnost brisanja ostaje u listi.',
	'THANKS_MODAL_PER_PAGE'				=> 'Korisnika po stranici u modalnom prozoru zahvala',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Broj korisnika koji se učitavaju odjednom u modalnom prozoru i na zamjenskoj stranici.',
	'THANKS_REPUT_STYLE'				=> 'Stil prikaza ocjene',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Odaberite kako se prikazuje ocjena: traka napretka ili niz ikona.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Traka napretka',
	'THANKS_REPUT_STYLE_STARS'			=> 'Zvjezdice (ikone)',
	'THANKS_REPUT_ICON'					=> 'Ikona ocjene',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Font Awesome ikona koja se koristi za prikaz zvjezdicama.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Prilagođena ikona ocjene',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Neobavezno. Klasa Font Awesome, npr. fa-heart. Zamjenjuje gore odabranu ikonu. Primjenjuje se samo na prikaz zvjezdicama.',
	'THANKS_REPUT_COLOR'				=> 'Boja ispune ocjene',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Boja ispunjenog dijela trake ili aktivnih zvjezdica. Ostavite prazno za korištenje zadane boje.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Boja pozadine ocjene',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Boja neispunjenog dijela trake ili neaktivnih zvjezdica. Ostavite prazno za korištenje zadane boje.',
	'THANKS_REPUT_PREVIEW'				=> 'Pretpregled ocjene',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Pretpregled odabranog stila, ikone, veličine i boja uživo pri 60 %.',
	'REFRESH_THANKS'					=> 'Ažuriraj brojače zahvala',
	'THANKS_REQUIRES_PHPBB'			=> 'Zahvale zahtijevaju phpBB %1$s ili noviji.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Zahvale nije kompatibilan s phpBB %1$s ili novijim.',
]);
