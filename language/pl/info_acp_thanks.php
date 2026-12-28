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
	'ACP_DELTHANKS'						=> 'Usunięte zapisane podziękowania',
	'ACP_POSTS'							=> 'Łączna liczba postów',
	'ACP_POSTSEND'						=> 'Pozostałe posty z podziękowaniami',
	'ACP_POSTSTHANKS'					=> 'Łączna liczba postów z podziękowaniami',
	'ACP_THANKS'						=> 'Podziękowania za posty',
	'ACP_THANKS_TRUNCATE'				=> 'Wyczyść listę podziękowań',
	'ACP_ALLTHANKS'						=> 'Podziękowania uwzględnione',
	'ACP_THANKSEND'						=> 'Pozostałe podziękowania do uwzględnienia',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Opcje oceny',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Ustaw tutaj domyślne opcje oceny postów, tematów i forów, oparte na systemie podziękowań. <br /> Element (post, temat, forum) z największą łączną liczbą podziękowań otrzymuje ocenę 100%.',
	'ACP_THANKS_SETTINGS'				=> 'Ustawienia podziękowań',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Tutaj możesz zmienić domyślne ustawienia dodatku Thanks for posts.',
	'ACP_THANKS_REFRESH'				=> 'Zaktualizuj liczniki',
	'ACP_UPDATETHANKS'					=> 'Zaktualizowane zapisane podziękowania',
	'ACP_USERSEND'						=> 'Pozostali użytkownicy, którzy dziękowali',
	'ACP_USERSTHANKS'					=> 'Łączna liczba użytkowników, którzy dziękowali',

	'GRAPHIC_OPTIONS'					=> 'Opcje grafiki',


	'LOG_CONFIG_THANKS'					=> 'Zaktualizowano konfigurację rozszerzenia Thanks for post',

	'REFRESH'							=> 'Odśwież',
	'REMOVE_THANKS'						=> 'Usuń podziękowania',
	'REMOVE_THANKS_EXPLAIN'				=> 'Użytkownicy mogą usuwać swoje podziękowania, jeśli ta opcja jest włączona.',


	'THANKS_AJAX_ENABLE'				=> 'Włącz Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'Jeśli włączone, dodawanie i usuwanie podziękowań będzie odbywać się bez przeładowania strony.',
	'THANKS_COUNTERS_VIEW'				=> 'Liczniki podziękowań',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Jeśli włączone, blok informacji o autorze pokaże liczbę wysłanych i otrzymanych podziękowań.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Pokaż ocenę forów',
	'THANKS_GLOBAL_POST'				=> 'Podziękowania w ogłoszeniach globalnych',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Jeśli włączone, będzie można dziękować także w ogłoszeniach globalnych.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Jeśli włączone, ocena forów będzie wyświetlana na liście forów.',
	'THANKS_INFO_PAGE'					=> 'Komunikaty informacyjne',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Jeśli włączone, po dodaniu lub usunięciu podziękowania będą wyświetlane komunikaty informacyjne.',
	'THANKS_NUMBER'						=> 'Liczba podziękowań widoczna w profilu',
	'THANKS_NUMBER_EXPLAIN'				=> 'Maksymalna liczba podziękowań wyświetlanych podczas przeglądania profilu. <br /> <strong> Pamiętaj, że przy wartości większej niż 250 może być zauważalne spowolnienie. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Liczba miejsc po przecinku dla oceny',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Określ liczbę miejsc po przecinku dla wartości oceny.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Liczba wierszy w topliscie oceny',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Określ liczbę wierszy wyświetlanych w topliscie oceny postów, tematów i forów.',
	'THANKS_NUMBER_POST'				=> 'Liczba podziękowań wyświetlana w poście',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Maksymalna liczba podziękowań wyświetlanych podczas przeglądania posta. <br /> <strong> Pamiętaj, że przy wartości większej niż 250 może być zauważalne spowolnienie. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Tylko pierwszy post w temacie',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Jeśli włączone, użytkownicy mogą dziękować tylko za pierwszy post w temacie.',
	'THANKS_POST_REPUT_VIEW'			=> 'Pokaż ocenę postów',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Jeśli włączone, ocena postów będzie wyświetlana podczas przeglądania tematu.',
	'THANKS_POSTLIST_VIEW'				=> 'Lista podziękowań w poście',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Jeśli włączone, będzie wyświetlana lista użytkowników, którzy podziękowali autorowi za post. <br/> Pamiętaj, że ta opcja działa tylko wtedy, gdy administrator włączył uprawnienie do dziękowania za post w danym forum.',
	'THANKS_PROFILELIST_VIEW'			=> 'Lista podziękowań w profilu',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Jeśli włączone, podczas przeglądania profilu będzie wyświetlana pełna lista podziękowań, łącznie z liczbą podziękowań i postami, za które użytkownik otrzymał podziękowania.',
	'THANKS_REFRESH'					=> 'Zaktualizuj liczniki podziękowań',
	'THANKS_REFRESH_EXPLAIN'			=> 'Tutaj możesz zaktualizować liczniki podziękowań po masowym usuwaniu postów, tematów lub użytkowników, dzieleniu lub scalaniu tematów, ustawianiu lub usuwaniu Ogłoszenia globalnego, włączaniu lub wyłączaniu opcji „Tylko pierwszy post w temacie”, zmianie właścicieli postów itp. Może to chwilę potrwać.<br /><strong>Uwaga!<br /> - Odświeżanie usunie wszystkie podziękowania za posty gości!<br /> - Odświeżanie usunie wszystkie podziękowania za Ogłoszenia globalne, jeśli opcja „Podziękowania w ogłoszeniach globalnych” jest wyłączona!<br /> - Odświeżanie usunie wszystkie podziękowania za wszystkie posty poza pierwszym postem w temacie, jeśli opcja „Tylko pierwszy post w temacie” jest włączona!</strong>',
	'THANKS_REFRESH_MSG'				=> 'To może potrwać kilka minut. Wszystkie nieprawidłowe wpisy podziękowań zostaną usunięte! <br /> Ta operacja jest nieodwracalna!',
	'THANKS_REFRESHED_MSG'				=> 'Liczniki zaktualizowane',
	'THANKS_REPUT_GRAPHIC'				=> 'Graficzne wyświetlanie oceny',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Jeśli włączone, wartość oceny będzie wyświetlana graficznie za pomocą poniższych obrazów.',
	'THANKS_REPUT_HEIGHT'				=> 'Wysokość grafiki',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Określ wysokość suwaka oceny w pikselach. <br /> <strong> Uwaga! Aby wyświetlanie było poprawne, należy podać wysokość równą wysokości poniższego obrazu! </strong>',
	'THANKS_REPUT_LEVEL'				=> 'Liczba obrazów w skali graficznej',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Maksymalna liczba obrazów odpowiadająca 100% wartości skali oceny w grafice.',
	'THANKS_TIME_VIEW'					=> 'Czas podziękowania',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Jeśli włączone, przy poście będzie wyświetlany czas podziękowania.',
	'THANKS_TOP_NUMBER'					=> 'Liczba użytkowników na liście top',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Określ liczbę użytkowników wyświetlanych na topliscie na stronie głównej. 0 - wyłącza wyświetlanie toplisty.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Pokaż ocenę tematów',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Jeśli włączone, ocena tematów będzie wyświetlana podczas przeglądania forum.',
	'TRUNCATE'							=> 'Wyczyść',
	'TRUNCATE_THANKS'					=> 'Wyczyść listę podziękowań',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Ta procedura całkowicie czyści liczniki podziękowań (usuwa wszystkie wystawione podziękowania). <br /> Ta operacja jest nieodwracalna!',
	'TRUNCATE_THANKS_MSG'				=> 'Liczniki podziękowań zostały wyczyszczone.',
	'REFRESH_THANKS_CONFIRM'			=> 'Czy na pewno chcesz odświeżyć liczniki podziękowań?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Czy na pewno chcesz wyczyścić liczniki podziękowań?',
	'TRUNCATE_NO_THANKS'				=> 'Operacja anulowana',
	'THANKS_ICON'						=> 'Ikona podziękowania',
	'THANKS_ICON_EXPLAIN'				=> 'Wybierz ikonę Font Awesome dla przycisku podziękowania.',
	'THANKS_ICON_CUSTOM'				=> 'Własna ikona',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Opcjonalne. Wprowadź klasę Font Awesome, która zostanie użyta zamiast wybranej ikony.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Na przykład: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Ikona po podziękowaniu',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Opcjonalne. Pozostaw puste, aby użyć tej samej ikony co główna ikona podziękowania.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Własna ikona po podziękowaniu',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Opcjonalne. Wprowadź klasę Font Awesome, która zostanie użyta zamiast wybranej ikony podziękowania.',
	'THANKS_ICON_SAME'					=> 'Taka sama jak ikona główna',
	'THANKS_ICON_COLOR'					=> 'Kolor ikony',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Kolor ikony w formacie HEX. Pozostaw puste, aby odziedziczyć kolor bieżącego stylu.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Kolor ikony po podziękowaniu',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Opcjonalne. Pozostaw puste, aby użyć głównego koloru ikony.',
	'THANKS_ICON_COLOR_HEX'				=> 'Tylko HEX, np. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Kolor ikony musi być podany w formacie HEX: #RGB lub #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Klasa ikony musi być klasą Font Awesome, na przykład fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Wygląd ikony podziękowania',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Kciuk w górę (kontur)',
	'THANKS_ICON_THUMBS_UP'				=> 'Kciuk w górę',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Kciuk w dół (kontur)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Kciuk w dół',
	'THANKS_ICON_HEART_O'				=> 'Serce (kontur)',
	'THANKS_ICON_HEART'					=> 'Serce',
	'THANKS_ICON_STAR_O'				=> 'Gwiazdka (kontur)',
	'THANKS_ICON_STAR'					=> 'Gwiazdka',
	'THANKS_ICON_CHECK'					=> 'Znacznik',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Znacznik w kole',
	'THANKS_ICON_PLUS'					=> 'Plus',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Plus w kole',
	'THANKS_ICON_SMILE_O'				=> 'Uśmiech',
	'THANKS_ICON_TROPHY'				=> 'Puchar',
	'THANKS_ICON_HAND_UP'				=> 'Uniesiona ręka',
	'THANKS_ICON_GIFT'					=> 'Prezent',
	'THANKS_SHOW_COUNT'					=> 'Pokazuj liczbę podziękowań',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Pokazuje liczbę podziękowań obok ikony wszystkim, w tym gościom i autorowi postu.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Wyświetlanie postu',
	'THANKS_DISPLAY_STYLE'				=> 'Wyświetlanie przycisku i listy podziękowań',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Wybierz klasyczny przycisk z listą podziękowań w treści lub pigułkę z licznikiem, która otwiera pełną listę w oknie modalnym.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pigułka z licznikiem',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klasyczny przycisk i lista',
	'THANKS_LIST_MODAL'					=> 'Otwieraj listę podziękowań w oknie modalnym',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Jeśli włączone, pełną listę podziękowań można otworzyć w oknie modalnym. W klasycznym widoku lista w treści pozostaje pod postem, a jej tekst „... i N więcej” otwiera okno modalne; w widoku pigułki okno modalne otwiera licznik. Jeśli wyłączone, lista jest wyświetlana pod postem, a opcja czyszczenia pozostaje na liście.',
	'THANKS_MODAL_PER_PAGE'				=> 'Użytkowników na stronę w oknie modalnym podziękowań',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Liczba użytkowników wczytywanych jednocześnie w oknie modalnym i na stronie zastępczej.',
	'THANKS_REPUT_STYLE'				=> 'Styl wyświetlania oceny',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Wybierz sposób wyświetlania oceny: pasek postępu lub rząd ikon.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Pasek postępu',
	'THANKS_REPUT_STYLE_STARS'			=> 'Gwiazdki (ikony)',
	'THANKS_REPUT_ICON'					=> 'Ikona oceny',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Ikona Font Awesome używana w stylu gwiazdek.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Własna ikona oceny',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Opcjonalne. Klasa Font Awesome, na przykład fa-heart. Zastępuje ikonę wybraną powyżej. Dotyczy tylko stylu gwiazdek.',
	'THANKS_REPUT_COLOR'				=> 'Kolor wypełnienia oceny',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Kolor wypełnionej części paska lub aktywnych gwiazdek. Pozostaw puste, aby użyć domyślnego koloru.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Kolor tła oceny',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Kolor niewypełnionej części paska lub nieaktywnych gwiazdek. Pozostaw puste, aby użyć domyślnego koloru.',
	'THANKS_REPUT_PREVIEW'				=> 'Podgląd oceny',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Podgląd na żywo wybranego stylu, ikony, rozmiaru i kolorów przy 60%.',
	'REFRESH_THANKS'					=> 'Zaktualizuj liczniki podziękowań',
	'THANKS_REQUIRES_PHPBB'			=> 'Podziękowania wymagają phpBB %1$s lub nowszej.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Podziękowania nie są kompatybilne z phpBB %1$s lub nowszym.',
]);
