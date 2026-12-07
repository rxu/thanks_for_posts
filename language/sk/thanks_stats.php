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
	'ACL_U_VIEWTHANKSSTATS' => 'Môže zobraziť štatistiky poďakovaní',
	'THANKS_STATS_ENABLE' => 'Štatistiky poďakovaní',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Ak je povolené, registrovaní používatelia a hostia môžu otvoriť verejnú stránku štatistík poďakovaní.',
	'THANKS_STATS' => 'Štatistiky poďakovaní',
	'THANKS_STATS_EXPLAIN' => 'Verejný pohľad na to, ako komunita ďakuje.',
	'THANKS_STATS_PERIOD' => 'Obdobie',
	'THANKS_STATS_PERIOD_7' => '7 dní',
	'THANKS_STATS_PERIOD_30' => '30 dní',
	'THANKS_STATS_PERIOD_90' => '90 dní',
	'THANKS_STATS_PERIOD_365' => 'Rok',
	'THANKS_STATS_PERIOD_ALL' => 'Celý čas',
	'THANKS_STATS_BASIC_NOTICE' => 'Prihláste sa, aby ste videli úplné štatistiky.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Úplné štatistiky sú dostupné používateľom s príslušným oprávnením.',
	'THANKS_STATS_TOTAL' => 'Poďakovania za obdobie',
	'THANKS_STATS_TOTAL_ALL' => 'Poďakovania za celý čas',
	'THANKS_STATS_GIVERS' => 'Používatelia, ktorí ďakovali',
	'THANKS_STATS_RECEIVERS' => 'Používatelia, ktorí dostali poďakovanie',
	'THANKS_STATS_PER_DAY' => 'Priemer za deň',
	'THANKS_STATS_GROWTH' => 'oproti predchádzajúcemu obdobiu',
	'THANKS_STATS_UNKNOWN_TIME' => '%d poďakovaní bez dátumu sa v časovej osi nezobrazuje.',
	'THANKS_STATS_RHYTHM' => 'Kedy komunita ďakuje',
	'THANKS_STATS_NO_PERIOD_DATA' => 'V tomto období nie sú žiadne poďakovania.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Najčastejšie ďakovaní',
	'THANKS_STATS_TOP_GIVERS' => 'Najštedrejší',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Jedineční ďakujúci',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Rôzni autori',
	'THANKS_STATS_MUTUAL' => 'Vzájomné poďakovania',
	'THANKS_STATS_MUTUAL_RATE' => 'Podiel vzájomných párov',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Vzájomní partneri',
	'THANKS_STATS_RETURNING' => 'Vracajúci sa čitatelia',
	'THANKS_STATS_RETURNING_COUNT' => 'Vracajúci sa / spolu',
	'THANKS_STATS_RETURNING_RATE' => 'Podiel',
	'THANKS_STATS_RISING' => 'Najrýchlejšie rastúci',
	'THANKS_STATS_GROWTH_CURRENT' => 'Teraz',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Predtým',
	'THANKS_STATS_GROWTH_DELTA' => 'Zmena',
	'THANKS_STATS_NEWCOMERS' => 'Najlepší nováčikovia',
	'THANKS_STATS_DISTRIBUTION' => 'Rozdelenie prijatých poďakovaní',
	'THANKS_STATS_MEDIAN' => 'Medián',
	'THANKS_STATS_P90' => '90. percentil',
	'THANKS_STATS_TOP10' => 'Podiel najlepších 10%',
	'THANKS_STATS_AVERAGE' => 'Priemer na používateľa',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ poďakovaní',
	'THANKS_STATS_CLUB_500' => '500+ poďakovaní',
	'THANKS_STATS_CLUB_1000' => '1000+ poďakovaní',
	'THANKS_STATS_RECORDS' => 'Rekordy obdobia',
	'THANKS_STATS_BEST_DAY' => 'Najaktívnejší deň',
	'THANKS_STATS_BEST_HOUR' => 'Najaktívnejšia hodina',
	'THANKS_STATS_BEST_POST' => 'Príspevok obdobia',
	'THANKS_STATS_BEST_TOPIC' => 'Téma obdobia',
	'THANKS_STATS_FIRST_THANKS' => 'Prvé poďakovanie',
	'THANKS_STATS_LAST_THANKS' => 'Posledné poďakovanie',
	'THANKS_STATS_FORUMS' => 'Poďakovania podľa fóra',
	'THANKS_STATS_FORUM_COUNT' => 'Poďakovania',
	'THANKS_STATS_GIVERS_SHORT' => 'Ďakovali',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Dostali',
	'THANKS_STATS_FORUM_SHARE' => 'Podiel',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Neznáme fórum',
	'THANKS_STATS_PERSONAL' => 'Môj prínos',
	'THANKS_STATS_MY_PERIOD' => 'Za obdobie (prijaté / dané)',
	'THANKS_STATS_MY_TOTAL' => 'Za celý čas (prijaté / dané)',
	'THANKS_STATS_MY_RANK' => 'Moje miesto',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Vzájomní partneri',
	'THANKS_STATS_MY_STREAK' => 'Najlepšia séria (dni)',
	'THANKS_STATS_MY_TOP_POST' => 'Môj najlepší príspevok',
	'THANKS_STATS_MY_TOP_FORUM' => 'Moje obľúbené fórum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Najčastejšie mi ďakuje',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Najčastejšie ďakujem',
	'THANKS_STATS_NO_DATA' => 'Zatiaľ žiadne poďakovania.',
	'THANKS_STATS_DISABLED' => 'Štatistiky poďakovaní sú vypnuté.',
]);
