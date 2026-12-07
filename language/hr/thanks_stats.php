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
	'ACL_U_VIEWTHANKSSTATS' => 'Može vidjeti statistiku zahvala',
	'THANKS_STATS_ENABLE' => 'Statistika zahvala',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Ako je omogućeno, registrirani korisnici i gosti mogu otvoriti javnu stranicu statistike zahvala.',
	'THANKS_STATS' => 'Statistika zahvala',
	'THANKS_STATS_EXPLAIN' => 'Javni pregled načina na koji zajednica zahvaljuje.',
	'THANKS_STATS_PERIOD' => 'Razdoblje',
	'THANKS_STATS_PERIOD_7' => '7 dana',
	'THANKS_STATS_PERIOD_30' => '30 dana',
	'THANKS_STATS_PERIOD_90' => '90 dana',
	'THANKS_STATS_PERIOD_365' => 'Godina',
	'THANKS_STATS_PERIOD_ALL' => 'Cijelo vrijeme',
	'THANKS_STATS_BASIC_NOTICE' => 'Prijavite se za prikaz potpune statistike.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Potpuna statistika dostupna je korisnicima s odgovarajućim dopuštenjem.',
	'THANKS_STATS_TOTAL' => 'Zahvale u razdoblju',
	'THANKS_STATS_TOTAL_ALL' => 'Zahvale ukupno',
	'THANKS_STATS_GIVERS' => 'Korisnici koji su zahvalili',
	'THANKS_STATS_RECEIVERS' => 'Korisnici koji su primili zahvale',
	'THANKS_STATS_PER_DAY' => 'Prosjek po danu',
	'THANKS_STATS_GROWTH' => 'u odnosu na prethodno razdoblje',
	'THANKS_STATS_UNKNOWN_TIME' => '%d zahvala bez datuma ne prikazuje se na vremenskoj crti.',
	'THANKS_STATS_RHYTHM' => 'Kada zajednica zahvaljuje',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Nema zahvala u ovom razdoblju.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Najviše zahvaljivani',
	'THANKS_STATS_TOP_GIVERS' => 'Najvelikodušniji',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Jedinstveni zahvaljivači',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Različiti autori',
	'THANKS_STATS_MUTUAL' => 'Uzajamne zahvale',
	'THANKS_STATS_MUTUAL_RATE' => 'Udio uzajamnih parova',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Uzajamni partneri',
	'THANKS_STATS_RETURNING' => 'Čitatelji koji se vraćaju',
	'THANKS_STATS_RETURNING_COUNT' => 'Povratnici / ukupno',
	'THANKS_STATS_RETURNING_RATE' => 'Udio',
	'THANKS_STATS_RISING' => 'Najbrže rastući',
	'THANKS_STATS_GROWTH_CURRENT' => 'Sada',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Prije',
	'THANKS_STATS_GROWTH_DELTA' => 'Promjena',
	'THANKS_STATS_NEWCOMERS' => 'Najbolji novaci',
	'THANKS_STATS_DISTRIBUTION' => 'Raspodjela primljenih zahvala',
	'THANKS_STATS_MEDIAN' => 'Medijan',
	'THANKS_STATS_P90' => '90. percentil',
	'THANKS_STATS_TOP10' => 'Udio gornjih 10%',
	'THANKS_STATS_AVERAGE' => 'Prosjek po korisniku',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ zahvala',
	'THANKS_STATS_CLUB_500' => '500+ zahvala',
	'THANKS_STATS_CLUB_1000' => '1000+ zahvala',
	'THANKS_STATS_RECORDS' => 'Rekordi razdoblja',
	'THANKS_STATS_BEST_DAY' => 'Najaktivniji dan',
	'THANKS_STATS_BEST_HOUR' => 'Najaktivniji sat',
	'THANKS_STATS_BEST_POST' => 'Objava razdoblja',
	'THANKS_STATS_BEST_TOPIC' => 'Tema razdoblja',
	'THANKS_STATS_FIRST_THANKS' => 'Prva zahvala',
	'THANKS_STATS_LAST_THANKS' => 'Posljednja zahvala',
	'THANKS_STATS_FORUMS' => 'Zahvale po forumu',
	'THANKS_STATS_FORUM_COUNT' => 'Zahvale',
	'THANKS_STATS_GIVERS_SHORT' => 'Zahvalili',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Primili',
	'THANKS_STATS_FORUM_SHARE' => 'Udio',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Nepoznat forum',
	'THANKS_STATS_PERSONAL' => 'Moj doprinos',
	'THANKS_STATS_MY_PERIOD' => 'U razdoblju (primljeno / dano)',
	'THANKS_STATS_MY_TOTAL' => 'Ukupno (primljeno / dano)',
	'THANKS_STATS_MY_RANK' => 'Moje mjesto',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Uzajamni partneri',
	'THANKS_STATS_MY_STREAK' => 'Najbolji niz (dani)',
	'THANKS_STATS_MY_TOP_POST' => 'Moja najbolja objava',
	'THANKS_STATS_MY_TOP_FORUM' => 'Moj omiljeni forum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Najčešće mi zahvaljuje',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Najčešće zahvaljujem',
	'THANKS_STATS_NO_DATA' => 'Još nema zahvala.',
	'THANKS_STATS_DISABLED' => 'Statistika zahvala je onemogućena.',
]);
