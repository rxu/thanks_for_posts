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
* rudi_br:
* Translated into danish and the "Thanks" term, which is "Tak" in danish, changed into "syntes godt om" / "Like"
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
	'ACP_DELTHANKS'						=> 'Slettede gemte syntes godt om',
	'ACP_POSTS'							=> 'Totale indlæg',
	'ACP_POSTSEND'						=> 'Tilbageværende indlæg med syntes godt om',
	'ACP_POSTSTHANKS'					=> 'Total antal indlæg med syntes godt om',
	'ACP_THANKS'						=> 'Syntes godt om indlæg',
	'ACP_THANKS_TRUNCATE'				=> 'Nulstil listen med syntes godt om',
	'ACP_ALLTHANKS'						=> 'Synten godt om der er taget hensyn til',
	'ACP_THANKSEND'						=> 'Tilbageværende antal syntes godt om der er taget hensyn til',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Rangering Muligheder',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Sæt standard indstillinger for rangering af indlæg, emner og fora, baseret på dette syntes godt om system. <br /> Emne (imdlæg, emne eller forum) med det højeste antal syntes godt om får 100% rangering.',
	'ACP_THANKS_SETTINGS'				=> 'Syntes godty om Indstillinger',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Standard syntes godt om indlægs indstillinger kan ændres her.',
	'ACP_THANKS_REFRESH'				=> 'Opdater tællere',
	'ACP_UPDATETHANKS'					=> 'Opdater gemte syntes godt om',
	'ACP_USERSEND'						=> 'Tilbageværende brugere som syntes godt om',
	'ACP_USERSTHANKS'					=> 'Total antal brugere som syntes godt om',

	'GRAPHIC_OPTIONS'					=> 'Billede Muligheder',


	'LOG_CONFIG_THANKS'					=> 'Opdaterede konfigurationen af syntes godt om udvidelsen',

	'REFRESH'							=> 'Opdater',
	'REMOVE_THANKS'						=> 'Fjern syntes godt om',
	'REMOVE_THANKS_EXPLAIN'				=> 'Brugere kan fjerne syntes godt om hvis denne option er slået til.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Syntes godt om tællere',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Hvis slået til, vil informations blokken for forfatteren vise antal udstedte/modtagne antal syntes godt om.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Vis forum syntes godt om',
	'THANKS_GLOBAL_POST'				=> 'Syntes godt om i Globale Meddelelser',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Hvis slået til, vil syntes godt om være slået til i Globale Meddelelser.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Hvis slået til, så vil forum rangering blive vist i forum listen.',
	'THANKS_INFO_PAGE'					=> 'Informations beskeder',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Hvis slået til, så vil informations beskeder blive vist efter syntes godt om et indlæg er givet eller fjernet.',
	'THANKS_NUMBER'						=> 'Antal syntes godt om fra listen vist i profilen',
	'THANKS_NUMBER_EXPLAIN'				=> 'Maximum antal syntes godt om der vises når man ser en profil. <br /> <strong> Husk at det kan sløve forum ned hvis denne værdi sættes til mere end 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Antal decimaler i rangeringen',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Angiv antal decimaler til rangerings værdien.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Antal rækker i rangering topscope listen',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Angiv antal rækker der skal vises i indlæg, emner og fora rangerings topscore liste.',
	'THANKS_NUMBER_POST'				=> 'Antal syntes godt om der vises i et indlæg',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Maximum antal syntes godt om der vises når man læser et indlæg. <br /> <strong> Husk at det kan sløve forum ned hvis denne værdi sættes til mere end 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Kun for det første indlæg i et emne',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Hvis slået til, så kan brugere kun syntes godt om det første indlæg i et emne.',
	'THANKS_POST_REPUT_VIEW'			=> 'Vis rangering for indlæg',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Hvis slået til, vises indlægs rangering når de vises i et emne.',
	'THANKS_POSTLIST_VIEW'				=> 'Vis syntes godt om i indlæg',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Hvis slået til, vises en liste af brugere der har syntes godt om forfatteren af indlæget. <br/> Bemærk at denne mulighed vil kun gælde hvis administratoren har slået rettigheder til at syntes godt om  for indlæg i det forum.',
	'THANKS_PROFILELIST_VIEW'			=> 'Vis syntes godt om i profiler',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Hvis slået til, så vises en komplet liste af syntes godt om inclusiv antal syntes godt om og hvilke indlæg en bruger har fået syntes godt om fra.',
	'THANKS_REFRESH'					=> 'Opdater syntes godt om tællere',
	'THANKS_REFRESH_EXPLAIN'			=> 'Herkan du opdatere syntes godt om tællere efter en bulk fjernelse af indlæg/emner/brugere, opdeling/sammenlægning af emner, opslag af eller fjernelse af globale meddelelser, slå muligheden til/fra for ’Kun det første indlæg i emnet’, ændre indlæg osv. Dette kan tage noget tid.<br /><strong>Bemærk!<br /> - Opdatering vil slette alle syntes godt om for gæste indlæg!<br /> - Opdatering vil slette alle syntes godt om for globale meddelelser, hvis muligheden ’Syntes godt om i globale meddelelser’ er OFF!<br /> - Opdatering vil slette alle syntes godt om for alle indlæg undtagen det første indlæg i et emne, hvis muligheden ’Kun for det første indlæg i et emne’ er ON!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Dette kan tage et par minutter at fuldføre. Alle inkorrekte poster vil blive slettet! <br /> Handlingen kan ikke fortrydes!',
	'THANKS_REFRESHED_MSG'				=> 'Tøllere opdateret',
	'THANKS_REPUT_GRAPHIC'				=> 'Grafisk visning af rangeringen',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Hvis slået til, så vil rangerings værdien vises grafisk ved anvendelse af billederne nedenfor.',
	'THANKS_REPUT_HEIGHT'				=> 'Grafik højde',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Angiv højden af skyderen til rangeringen i pixels. <br /> <strong> Bemærk! For at kunne vises korrekt, skal du angive højden til det samme som højden af det efterfølgende billede! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Antal billeder i den grafiske skala',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Max antal billeder svarer til 100% af værdien af rangerings skalaen i grafikken.',
	'THANKS_TIME_VIEW'					=> 'Syntes godt om tid',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Hvis slået til, vil indlæg vise tiden for syntes godt om.',
	'THANKS_TOP_NUMBER'					=> 'Antal brugere i top listen',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Angiv antal brugere der skal vises i indexets topliste. 0 - off displaying toplist.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Vis emne rangering',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Hvis slået til, så bliver rangering vist når man kikker i et forum.',
	'TRUNCATE'							=> 'Nulstil',
	'TRUNCATE_THANKS'					=> 'Nulstil syntes godt om listen',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Denne procedure nulstiller alle syntes godt om tællere fuldstændigt (fjerner alle udstedte syntes godt om). <br /> Handlingen kan ikke fortrydes!',
	'TRUNCATE_THANKS_MSG'				=> 'Syntes godt om tællere nulstillet.',
	'REFRESH_THANKS_CONFIRM'			=> 'Vil du virkelig opdatere syntes godt om tællere?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Vil du virkelig nulstille syntes godt om tællere?',
	'TRUNCATE_NO_THANKS'				=> 'Operationen afbrudt',
	'THANKS_ICON'						=> 'Ikon for syntes godt om',
	'THANKS_ICON_EXPLAIN'				=> 'Vælg det Font Awesome-ikon, der bruges til syntes godt om-knappen.',
	'THANKS_ICON_CUSTOM'				=> 'Brugerdefineret ikon',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Valgfrit. Indtast en Font Awesome-klasse, der skal bruges i stedet for det valgte ikon.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'For eksempel: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ikon efter syntes godt om',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Valgfrit. Lad feltet stå tomt for at bruge samme ikon som det primære ikon for syntes godt om.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Brugerdefineret ikon efter syntes godt om',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Valgfrit. Indtast en Font Awesome-klasse, der skal bruges i stedet for det valgte ikon efter syntes godt om.',
	'THANKS_ICON_SAME'					=> 'Samme som det primære ikon',
	'THANKS_ICON_COLOR'					=> 'Ikonfarve',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Ikonfarve i HEX-format. Lad feltet stå tomt for at arve farven fra den aktuelle stil.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Ikonfarve efter syntes godt om',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Valgfrit. Lad feltet stå tomt for at bruge den primære ikonfarve.',
	'THANKS_ICON_COLOR_HEX'				=> 'Kun HEX, f.eks. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Ikonfarven skal angives i HEX-format: #RGB eller #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Ikonklassen skal være en Font Awesome-klasse, for eksempel fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Udseende af ikonet for syntes godt om',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Tommel op (omrids)',
	'THANKS_ICON_THUMBS_UP'				=> 'Tommel op',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Tommel ned (omrids)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Tommel ned',
	'THANKS_ICON_HEART_O'				=> 'Hjerte (omrids)',
	'THANKS_ICON_HEART'					=> 'Hjerte',
	'THANKS_ICON_STAR_O'				=> 'Stjerne (omrids)',
	'THANKS_ICON_STAR'					=> 'Stjerne',
	'THANKS_ICON_CHECK'					=> 'Flueben',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Flueben i en cirkel',
	'THANKS_ICON_PLUS'					=> 'Plus',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Plus i en cirkel',
	'THANKS_ICON_SMILE_O'				=> 'Smil',
	'THANKS_ICON_TROPHY'				=> 'Trofæ',
	'THANKS_ICON_HAND_UP'				=> 'Hånd oppe',
	'THANKS_ICON_GIFT'					=> 'Gave',
	'THANKS_SHOW_COUNT'					=> 'Vis antal syntes godt om',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Vis antallet af syntes godt om ved siden af ikonet for alle, inklusive gæster og indlæggets forfatter.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Visning af indlæg',
	'THANKS_DISPLAY_STYLE'				=> 'Visning af syntes godt om-knap og liste',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Vælg den klassiske knap med en integreret liste over syntes godt om, eller pillen med antallet, der åbner hele listen i et modalt vindue.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pille med antal',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klassisk knap og liste',
	'THANKS_LIST_MODAL'					=> 'Åbn listen over syntes godt om i et modalt vindue',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Hvis aktiveret, kan hele listen over syntes godt om åbnes i et modalt vindue. I klassisk visning forbliver den integrerede liste under indlægget, og teksten »... og N flere« åbner det modale vindue; i pillevisning åbner antallet det modale vindue. Hvis deaktiveret, vises listen under indlægget, og rydningsmuligheden forbliver i listen.',
	'THANKS_MODAL_PER_PAGE'				=> 'Brugere pr. side i det modale vindue for syntes godt om',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Antal brugere, der indlæses ad gangen i det modale vindue og på reservesiden.',
	'THANKS_REPUT_STYLE'				=> 'Rangeringsvisningsstil',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Vælg, hvordan rangeringen vises: en statuslinje eller en række ikoner.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Statuslinje',
	'THANKS_REPUT_STYLE_STARS'			=> 'Stjerner (ikoner)',
	'THANKS_REPUT_ICON'					=> 'Rangeringsikon',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Font Awesome-ikon, der bruges til stjernevisning.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Brugerdefineret rangeringsikon',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Valgfrit. En Font Awesome-klasse, for eksempel fa-heart. Tilsidesætter ikonet valgt ovenfor. Gælder kun for stjernevisning.',
	'THANKS_REPUT_COLOR'				=> 'Fyldfarve for rangering',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Farve på den fyldte del af bjælken eller på de aktive stjerner. Lad feltet stå tomt for at bruge standardfarven.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Baggrundsfarve for rangering',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Farve på den ufyldte del af bjælken eller på de inaktive stjerner. Lad feltet stå tomt for at bruge standardfarven.',
	'THANKS_REPUT_PREVIEW'				=> 'Forhåndsvisning af rangering',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'En live forhåndsvisning af den valgte stil, ikon, størrelse og farver ved 60%.',
	'REFRESH_THANKS'					=> 'Opdater tællere for syntes godt om',
	'THANKS_REQUIRES_PHPBB'			=> 'Tak for indlæg kræver phpBB %1$s eller nyere.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Tak for indlæg er ikke kompatibel med phpBB %1$s eller nyere.',
]);
