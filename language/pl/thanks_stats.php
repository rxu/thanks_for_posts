<?php
/**
 *
 * Thanks For Posts.
 * Adds the ability to thank the author and to use per posts/topics/forum rating system based on the count of thanks.
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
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

$lang = array_merge($lang, [
	'ACL_U_VIEWTHANKSSTATS' => 'Może przeglądać statystyki podziękowań',
	'THANKS_STATS_ENABLE' => 'Statystyki podziękowań',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Jeśli włączone, zarejestrowani użytkownicy i goście mogą otworzyć publiczną stronę statystyk podziękowań.',
	'THANKS_STATS' => 'Statystyki podziękowań',
	'THANKS_STATS_EXPLAIN' => 'Publiczne spojrzenie na to, jak społeczność dziękuje.',
	'THANKS_STATS_PERIOD' => 'Okres',
	'THANKS_STATS_PERIOD_7' => '7 dni',
	'THANKS_STATS_PERIOD_30' => '30 dni',
	'THANKS_STATS_PERIOD_90' => '90 dni',
	'THANKS_STATS_PERIOD_365' => 'Rok',
	'THANKS_STATS_PERIOD_ALL' => 'Cały czas',
	'THANKS_STATS_BASIC_NOTICE' => 'Zaloguj się, aby zobaczyć pełne statystyki.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Pełne statystyki są dostępne dla użytkowników z odpowiednim uprawnieniem.',
	'THANKS_STATS_TOTAL' => 'Podziękowania w okresie',
	'THANKS_STATS_TOTAL_ALL' => 'Podziękowania ogółem',
	'THANKS_STATS_GIVERS' => 'Użytkownicy, którzy dziękowali',
	'THANKS_STATS_RECEIVERS' => 'Użytkownicy, którzy otrzymali podziękowania',
	'THANKS_STATS_PER_DAY' => 'Średnio na dzień',
	'THANKS_STATS_GROWTH' => 'w porównaniu z poprzednim okresem',
	'THANKS_STATS_UNKNOWN_TIME' => '%d podziękowań bez daty nie jest wyświetlanych na osi czasu.',
	'THANKS_STATS_RHYTHM' => 'Kiedy społeczność dziękuje',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Brak podziękowań w tym okresie.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Najczęściej otrzymujący podziękowania',
	'THANKS_STATS_TOP_GIVERS' => 'Najhojniejsi',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Unikalni dziękujący',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Różni autorzy',
	'THANKS_STATS_MUTUAL' => 'Wzajemne podziękowania',
	'THANKS_STATS_MUTUAL_RATE' => 'Udział wzajemnych par',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Wzajemni partnerzy',
	'THANKS_STATS_RETURNING' => 'Powracający czytelnicy',
	'THANKS_STATS_RETURNING_COUNT' => 'Powracający / ogółem',
	'THANKS_STATS_RETURNING_RATE' => 'Udział',
	'THANKS_STATS_RISING' => 'Najszybciej rosnący',
	'THANKS_STATS_GROWTH_CURRENT' => 'Teraz',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Wcześniej',
	'THANKS_STATS_GROWTH_DELTA' => 'Zmiana',
	'THANKS_STATS_NEWCOMERS' => 'Najlepsi nowicjusze',
	'THANKS_STATS_DISTRIBUTION' => 'Rozkład otrzymanych podziękowań',
	'THANKS_STATS_MEDIAN' => 'Mediana',
	'THANKS_STATS_P90' => '90. percentyl',
	'THANKS_STATS_TOP10' => 'Udział górnych 10%',
	'THANKS_STATS_AVERAGE' => 'Średnio na użytkownika',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ podziękowań',
	'THANKS_STATS_CLUB_500' => '500+ podziękowań',
	'THANKS_STATS_CLUB_1000' => '1000+ podziękowań',
	'THANKS_STATS_RECORDS' => 'Rekordy okresu',
	'THANKS_STATS_BEST_DAY' => 'Najaktywniejszy dzień',
	'THANKS_STATS_BEST_HOUR' => 'Najaktywniejsza godzina',
	'THANKS_STATS_BEST_POST' => 'Post okresu',
	'THANKS_STATS_BEST_TOPIC' => 'Temat okresu',
	'THANKS_STATS_FIRST_THANKS' => 'Pierwsze podziękowanie',
	'THANKS_STATS_LAST_THANKS' => 'Ostatnie podziękowanie',
	'THANKS_STATS_FORUMS' => 'Podziękowania według forów',
	'THANKS_STATS_FORUM_COUNT' => 'Podziękowania',
	'THANKS_STATS_GIVERS_SHORT' => 'Dziękowali',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Otrzymali',
	'THANKS_STATS_FORUM_SHARE' => 'Udział',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Nieznane forum',
	'THANKS_STATS_PERSONAL' => 'Mój wkład',
	'THANKS_STATS_MY_PERIOD' => 'W okresie (otrzymane / wysłane)',
	'THANKS_STATS_MY_TOTAL' => 'Ogółem (otrzymane / wysłane)',
	'THANKS_STATS_MY_RANK' => 'Moje miejsce',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentyl',
	'THANKS_STATS_MY_MUTUAL' => 'Wzajemni partnerzy',
	'THANKS_STATS_MY_STREAK' => 'Najlepsza seria (dni)',
	'THANKS_STATS_MY_TOP_POST' => 'Mój najlepszy post',
	'THANKS_STATS_MY_TOP_FORUM' => 'Moje ulubione forum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Najczęściej dziękuje mi',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Najczęściej dziękuję',
	'THANKS_STATS_NO_DATA' => 'Nie ma jeszcze podziękowań.',
	'THANKS_STATS_DISABLED' => 'Statystyki podziękowań są wyłączone.',
]);
