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
	'ACL_U_VIEWTHANKSSTATS' => 'Kan se takstatistik',
	'THANKS_STATS_ENABLE' => 'Takstatistik',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Hvis aktiveret, kan registrerede brugere og gæster åbne den offentlige side med takstatistik.',
	'THANKS_STATS' => 'Takstatistik',
	'THANKS_STATS_EXPLAIN' => 'Et offentligt kig på, hvordan fællesskabet siger tak.',
	'THANKS_STATS_PERIOD' => 'Periode',
	'THANKS_STATS_PERIOD_7' => '7 dage',
	'THANKS_STATS_PERIOD_30' => '30 dage',
	'THANKS_STATS_PERIOD_90' => '90 dage',
	'THANKS_STATS_PERIOD_365' => 'År',
	'THANKS_STATS_PERIOD_ALL' => 'Al tid',
	'THANKS_STATS_BASIC_NOTICE' => 'Log ind for at se den fulde statistik.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Den fulde statistik er tilgængelig for brugere med den rette tilladelse.',
	'THANKS_STATS_TOTAL' => 'Tak i perioden',
	'THANKS_STATS_TOTAL_ALL' => 'Tak i alt',
	'THANKS_STATS_GIVERS' => 'Brugere, der sagde tak',
	'THANKS_STATS_RECEIVERS' => 'Brugere, der modtog tak',
	'THANKS_STATS_PER_DAY' => 'Gennemsnit pr. dag',
	'THANKS_STATS_GROWTH' => 'i forhold til forrige periode',
	'THANKS_STATS_UNKNOWN_TIME' => '%d tak uden dato vises ikke i tidslinjen.',
	'THANKS_STATS_RHYTHM' => 'Hvornår fællesskabet siger tak',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Der er ingen tak i denne periode.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Mest takkede',
	'THANKS_STATS_TOP_GIVERS' => 'Mest gavmilde',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Unikke takkere',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Forskellige forfattere',
	'THANKS_STATS_MUTUAL' => 'Gensidige tak',
	'THANKS_STATS_MUTUAL_RATE' => 'Andel af gensidige par',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Gensidige partnere',
	'THANKS_STATS_RETURNING' => 'Tilbagevendende læsere',
	'THANKS_STATS_RETURNING_COUNT' => 'Tilbagevendende / i alt',
	'THANKS_STATS_RETURNING_RATE' => 'Andel',
	'THANKS_STATS_RISING' => 'Hurtigst voksende',
	'THANKS_STATS_GROWTH_CURRENT' => 'Nu',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Før',
	'THANKS_STATS_GROWTH_DELTA' => 'Ændring',
	'THANKS_STATS_NEWCOMERS' => 'Bedste nye brugere',
	'THANKS_STATS_DISTRIBUTION' => 'Fordeling af modtagne tak',
	'THANKS_STATS_MEDIAN' => 'Median',
	'THANKS_STATS_P90' => '90. percentil',
	'THANKS_STATS_TOP10' => 'Andel af de øverste 10%',
	'THANKS_STATS_AVERAGE' => 'Gennemsnit pr. bruger',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ tak',
	'THANKS_STATS_CLUB_500' => '500+ tak',
	'THANKS_STATS_CLUB_1000' => '1000+ tak',
	'THANKS_STATS_RECORDS' => 'Periodens rekorder',
	'THANKS_STATS_BEST_DAY' => 'Mest aktive dag',
	'THANKS_STATS_BEST_HOUR' => 'Mest aktive time',
	'THANKS_STATS_BEST_POST' => 'Periodens indlæg',
	'THANKS_STATS_BEST_TOPIC' => 'Periodens emne',
	'THANKS_STATS_FIRST_THANKS' => 'Første tak',
	'THANKS_STATS_LAST_THANKS' => 'Seneste tak',
	'THANKS_STATS_FORUMS' => 'Tak fordelt på forum',
	'THANKS_STATS_FORUM_COUNT' => 'Tak',
	'THANKS_STATS_GIVERS_SHORT' => 'Takke',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Modtagere',
	'THANKS_STATS_FORUM_SHARE' => 'Andel',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Ukendt forum',
	'THANKS_STATS_PERSONAL' => 'Mit bidrag',
	'THANKS_STATS_MY_PERIOD' => 'I perioden (modtaget / givet)',
	'THANKS_STATS_MY_TOTAL' => 'I alt (modtaget / givet)',
	'THANKS_STATS_MY_RANK' => 'Min placering',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Gensidige partnere',
	'THANKS_STATS_MY_STREAK' => 'Bedste stime (dage)',
	'THANKS_STATS_MY_TOP_POST' => 'Mit bedste indlæg',
	'THANKS_STATS_MY_TOP_FORUM' => 'Mit yndlingsforum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Siger oftest tak til mig',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Jeg siger oftest tak til',
	'THANKS_STATS_NO_DATA' => 'Der er endnu ingen tak.',
	'THANKS_STATS_DISABLED' => 'Takstatistik er slået fra.',
]);
