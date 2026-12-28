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
	'ACP_DELTHANKS'						=> 'Entfernte Danksagungen',
	'ACP_POSTS'							=> 'Beiträge insgesamt',
	'ACP_POSTSEND'						=> 'Verbleibende Beiträge mit Danksagungen',
	'ACP_POSTSTHANKS'					=> 'Beiträge mit Danksagungen',
	'ACP_THANKS'						=> 'Danksagungen für Beiträge',
	'ACP_THANKS_TRUNCATE'				=> 'Die Liste der Danksagungen löschen',
	'ACP_ALLTHANKS'						=> 'Zu löschende Danksagungen',
	'ACP_THANKSEND'						=> 'Verbleibende zu löschende Danksagungen',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Bewertungseinstellungen',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Setzen Sie die Standardeinstellungen für die Bewertung von Beiträgen, Themen und Foren, für die Erweiterung "Danksagungen für Beiträge".<br />Der betreffende Typ (Beitrag, Thema, Forum) mit der höchsten Anzahl an Danksagungen erhält eine 100% Bewertung.',
	'ACP_THANKS_SETTINGS'				=> 'Danksagungseinstellungen',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Die Standardeinstellungen für die Erweiterung "Danksagungen für Beiträge" kann hier geändert werden.',
	'ACP_THANKS_REFRESH'				=> 'Danksagungen aktualisieren',
	'ACP_UPDATETHANKS'					=> 'Danksagungen wurden aktualisiert',
	'ACP_USERSEND'						=> 'Verbleibende Benutzer, die sich bedankten',
	'ACP_USERSTHANKS'					=> 'Benutzer, die sich bedankten',

	'GRAPHIC_OPTIONS'					=> 'Grafikeinstellungen',


	'LOG_CONFIG_THANKS'					=> 'Konfiguration für die Erweiterung "Danksagungen für Beiträge" aktualisiert.',

	'REFRESH'							=> 'Aktualisieren',
	'REMOVE_THANKS'						=> 'Danksagungen entfernen',
	'REMOVE_THANKS_EXPLAIN'				=> 'Falls diese Option aktiviert ist, können Benutzer ihre Danksagungen entfernen.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Danksagungszähler',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Falls aktiviert, wird im Informationsblock des Autors die Anzahl an Danksagungen und erhaltenen Danksagungen angezeigt.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Forenbewertungen anzeigen',
	'THANKS_GLOBAL_POST'				=> 'Danksagungen in globalen Ankündigungen aktivieren',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Falls aktiviert, werden Danksagungen in globalen Akündigungen angezeigt.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Falls aktiviert, wird die Forenbewertung in der Forenliste angezeigt.',
	'THANKS_INFO_PAGE'					=> 'Bestätigungsmeldungen aktivieren',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Falls aktiviert, wird nach dem Bedanken oder nach dem Entfernen einer Danksagung eine Bestätigungsmeldung angezeigt.',
	'THANKS_NUMBER'						=> 'Anzahl an Danksagungen im Profil anzeigen',
	'THANKS_NUMBER_EXPLAIN'				=> 'Maximale Anzahl an Danksagungen, die im Profil angezeigt werden.<br /><strong>Hinweis: Die Leistung kann negativ beeinträchtigt werden, wenn dieser Wert über 250 gesetzt ist.</strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Anzahl an Nachkommastellen bei Bewertungen',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Setzen Sie die Anzahl an Nachkommastellen bei Bewertungen.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Anzahl der Zeilen in der Bewertungstopliste',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Setzen Sie die Anzahl der Zeilen, die in den Beitrags-, Themen- und Forentoplisten angezeigt werden sollen.',
	'THANKS_NUMBER_POST'				=> 'Anzahl an angezeigten Danksagungen in einem Beitrag',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Maximale Anzahl an Danksagungen, die für einen Beitrag angezeigt werden.<br /><strong>Hinweis: Die Leistung kann negativ beeinträchtigt werden, wenn dieser Wert über 250 gesetzt ist.</strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Nur für den ersten Beitrag in einem Thema',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Falls aktiviert, können sich die Benutzer nur für den ersten Beitrag in einem Thema bedanken.',
	'THANKS_POST_REPUT_VIEW'			=> 'Bewertungen für Beiträge anzeigen',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Falls aktiviert, werden die Bewertungen für Beiträge angezeigt.',
	'THANKS_POSTLIST_VIEW'				=> 'Danksagungsliste im Beitrag anzeigen',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Falls aktiviert, wird eine Liste der Benutzer, die sich beim Autor bedankt haben angezeigt.<br/>Beachten Sie, dass diese Option nur wirksam wird, wenn der Administrator die Berechtigung aktiviert hat, sich für einen Beitrag im Forum zu bedanken.',
	'THANKS_PROFILELIST_VIEW'			=> 'Danksagunsliste im Profil anzeigen',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Falls aktiviert, wird eine Liste aller Danksagungen, inklusive der Anzahl der Danksagungen und für welche Beiträge der Benutzer Danksagungen erhalten hat, angezeigt.',
	'THANKS_REFRESH'					=> 'Danksagungszähler aktualisieren',
	'THANKS_REFRESH_EXPLAIN'			=> 'Hier können Sie die Danksagungszähler aktualisieren, falls viele Beiträge, Themen oder Benutzt gelöscht wurden, Themen geteilt oder zusammengeführt wurden, globale Ankündigungen erstellt oder gelöscht wurden, die Einstellung "Nur für den ersten Beitrag in einem Thema" geändert wurde, Autoren von Themen geändert wurden, usw. Dies kann eine Weile dauern.<br /><strong>Achtung:<br /> - Das Aktualisieren wird alle Danksagungen in Gastbeiträgen löschen!<br /> - Das Aktualisieren wird alle Danksagungen in globalen Ankündigungen löschen, falls die Einstellung "Danksagungen in globalen Ankündigungen aktivieren" deaktiviert ist!<br /> - Das Aktualisieren wird alle Danksagungen, außer im ersten Beitrag eines Themas löschen, falls die Einstellung "Nur für den ersten Beitrag in einem Thema" aktiviert ist!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Dies kann einige Minuten dauern. Alle ungültigen Danksagungen werden gelöscht!<br />Diese Aktion ist nicht umkehrbar!',
	'THANKS_REFRESHED_MSG'				=> 'Danksagungszähler aktualisiert.',
	'THANKS_REPUT_GRAPHIC'				=> 'Grafische Darstellung von Bewertungen',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Falls aktiviert, werden Bewertungen grafisch mit den unteren Bildern dargestellt.',
	'THANKS_REPUT_HEIGHT'				=> 'Bildhöhe',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Die Bildhöhe in Pixel.<br /> <strong>Achtung: Zur richtigen Darstellung sollte die Bildhöhe für beide Bilder gleich sein! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Anzahl an Bildern für den Bewertungsbalken',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Die Anzahl an Bildern für den Bewertungsbalken, die einer 100% Bewertung entsprechen.',
	'THANKS_TIME_VIEW'					=> 'Zeit der Danksagung anzeigen',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Falls aktiviert, wird die Zeit der Danksagung angezeigt.',
	'THANKS_TOP_NUMBER'					=> 'Anzahl der Benutzer in der Topliste',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Die Anzahl der Benutzer, die in der Topliste angezeigt werden. Der Wert "0" deaktiviert die Anzeige der Topliste.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Themenbewertung anzeigen',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Falls aktiviert, wird die Themenbewertung in der Forenliste angezeigt.',
	'TRUNCATE'							=> 'Löschen',
	'TRUNCATE_THANKS'					=> 'Die Liste der Danksagungen löschen',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Dieser Prozess löscht alle Danksagungszähler.<br />Diese Aktion ist nicht umkehrbar!',
	'TRUNCATE_THANKS_MSG'				=> 'Danksagungen wurden gelöscht.',
	'REFRESH_THANKS_CONFIRM'			=> 'Möchten Sie wirklich alle Danksagungszähler aktualisieren?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Möchten Sie wirklich alle Danksagungen löschen?',
	'TRUNCATE_NO_THANKS'				=> 'Aktion wurde abgebrochen',
	'THANKS_ICON'						=> 'Danksagungssymbol',
	'THANKS_ICON_EXPLAIN'				=> 'Wählen Sie das Font-Awesome-Symbol für die Danksagungs-Schaltfläche.',
	'THANKS_ICON_CUSTOM'				=> 'Eigenes Symbol',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Optional. Geben Sie eine Font-Awesome-Klasse ein, die anstelle des ausgewählten Symbols verwendet wird.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Zum Beispiel: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Symbol nach der Danksagung',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Optional. Leer lassen, um dasselbe Symbol wie das Haupt-Danksagungssymbol zu verwenden.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Eigenes Symbol nach der Danksagung',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Optional. Geben Sie eine Font-Awesome-Klasse ein, die anstelle des ausgewählten Danksagungssymbols verwendet wird.',
	'THANKS_ICON_SAME'					=> 'Wie das Hauptsymbol',
	'THANKS_ICON_COLOR'					=> 'Symbolfarbe',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Symbolfarbe im HEX-Format. Leer lassen, um die Farbe des aktuellen Styles zu übernehmen.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Symbolfarbe nach der Danksagung',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Optional. Leer lassen, um die Hauptsymbolfarbe zu verwenden.',
	'THANKS_ICON_COLOR_HEX'				=> 'Nur HEX, z. B. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Die Symbolfarbe muss im HEX-Format angegeben werden: #RGB oder #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Die Symbolklasse muss eine Font-Awesome-Klasse sein, zum Beispiel fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Aussehen des Danksagungssymbols',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Daumen hoch (Umriss)',
	'THANKS_ICON_THUMBS_UP'				=> 'Daumen hoch',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Daumen runter (Umriss)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Daumen runter',
	'THANKS_ICON_HEART_O'				=> 'Herz (Umriss)',
	'THANKS_ICON_HEART'					=> 'Herz',
	'THANKS_ICON_STAR_O'				=> 'Stern (Umriss)',
	'THANKS_ICON_STAR'					=> 'Stern',
	'THANKS_ICON_CHECK'					=> 'Häkchen',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Häkchen im Kreis',
	'THANKS_ICON_PLUS'					=> 'Plus',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Plus im Kreis',
	'THANKS_ICON_SMILE_O'				=> 'Lächeln',
	'THANKS_ICON_TROPHY'				=> 'Trophäe',
	'THANKS_ICON_HAND_UP'				=> 'Hand hoch',
	'THANKS_ICON_GIFT'					=> 'Geschenk',
	'THANKS_SHOW_COUNT'					=> 'Anzahl der Danksagungen anzeigen',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Zeigt die Anzahl der Danksagungen neben dem Symbol für alle an, auch für Gäste und den Beitragsautor.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Beitragsdarstellung',
	'THANKS_DISPLAY_STYLE'				=> 'Anzeige von Danksagungs-Schaltfläche und -Liste',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Wählen Sie die klassische Schaltfläche mit einer eingebetteten Danksagungsliste oder die Pille mit der Anzahl, die die vollständige Liste in einem modalen Fenster öffnet.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pille mit Anzahl',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klassische Schaltfläche und Liste',
	'THANKS_LIST_MODAL'					=> 'Danksagungsliste in einem modalen Fenster öffnen',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Falls aktiviert, kann die vollständige Danksagungsliste in einem modalen Fenster geöffnet werden. In der klassischen Anzeige bleibt die eingebettete Liste unter dem Beitrag, und ihr Text „... und N weitere“ öffnet das modale Fenster; in der Pillenanzeige öffnet die Anzahl das modale Fenster. Falls deaktiviert, wird die Liste unter dem Beitrag angezeigt und die Löschoption bleibt in der Liste.',
	'THANKS_MODAL_PER_PAGE'				=> 'Benutzer pro Seite im Danksagungsfenster',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Anzahl der Benutzer, die im modalen Fenster und auf der Ersatzseite auf einmal geladen werden.',
	'THANKS_REPUT_STYLE'				=> 'Anzeigestil der Bewertung',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Wählen Sie, wie die Bewertung angezeigt wird: als Fortschrittsbalken oder als Symbolreihe.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Fortschrittsbalken',
	'THANKS_REPUT_STYLE_STARS'			=> 'Sterne (Symbole)',
	'THANKS_REPUT_ICON'					=> 'Bewertungssymbol',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Font-Awesome-Symbol für die Sterne-Darstellung.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Eigenes Bewertungssymbol',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Optional. Eine Font-Awesome-Klasse, zum Beispiel fa-heart. Überschreibt das oben ausgewählte Symbol. Gilt nur für die Sterne-Darstellung.',
	'THANKS_REPUT_COLOR'				=> 'Füllfarbe der Bewertung',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Farbe des gefüllten Teils des Balkens oder der aktiven Sterne. Leer lassen, um die Standardfarbe zu verwenden.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Hintergrundfarbe der Bewertung',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Farbe des nicht gefüllten Teils des Balkens oder der inaktiven Sterne. Leer lassen, um die Standardfarbe zu verwenden.',
	'THANKS_REPUT_PREVIEW'				=> 'Bewertungsvorschau',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Eine Live-Vorschau des ausgewählten Stils, Symbols, der Größe und Farben bei 60 %.',
	'REFRESH_THANKS'					=> 'Danksagungszähler aktualisieren',
	'THANKS_REQUIRES_PHPBB'			=> 'Danksagungen erfordern phpBB %1$s oder neuer.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Danksagungen ist nicht mit phpBB %1$s oder neuer kompatibel.',
]);
