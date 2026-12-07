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
	'ACL_U_VIEWTHANKSSTATS' => 'Pot veure les estadístiques d\'agraïments',
	'THANKS_STATS_ENABLE' => 'Estadístiques d\'agraïments',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Si està activat, els usuaris registrats i els convidats poden obrir la pàgina pública d\'estadístiques d\'agraïments.',
	'THANKS_STATS' => 'Estadístiques d\'agraïments',
	'THANKS_STATS_EXPLAIN' => 'Una mirada pública a com la comunitat dóna les gràcies.',
	'THANKS_STATS_PERIOD' => 'Període',
	'THANKS_STATS_PERIOD_7' => '7 dies',
	'THANKS_STATS_PERIOD_30' => '30 dies',
	'THANKS_STATS_PERIOD_90' => '90 dies',
	'THANKS_STATS_PERIOD_365' => 'Any',
	'THANKS_STATS_PERIOD_ALL' => 'Tot el temps',
	'THANKS_STATS_BASIC_NOTICE' => 'Inicieu la sessió per veure les estadístiques completes.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Les estadístiques completes estan disponibles per als usuaris amb el permís adequat.',
	'THANKS_STATS_TOTAL' => 'Agraïments del període',
	'THANKS_STATS_TOTAL_ALL' => 'Agraïments de tot el temps',
	'THANKS_STATS_GIVERS' => 'Usuaris que han donat les gràcies',
	'THANKS_STATS_RECEIVERS' => 'Usuaris que han rebut agraïments',
	'THANKS_STATS_PER_DAY' => 'Mitjana per dia',
	'THANKS_STATS_GROWTH' => 'respecte al període anterior',
	'THANKS_STATS_UNKNOWN_TIME' => '%d agraïments sense data no es mostren a la línia temporal.',
	'THANKS_STATS_RHYTHM' => 'Quan la comunitat dóna les gràcies',
	'THANKS_STATS_NO_PERIOD_DATA' => 'No hi ha agraïments en aquest període.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Més agraïts',
	'THANKS_STATS_TOP_GIVERS' => 'Més generosos',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Persones que han donat les gràcies',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Autors diferents',
	'THANKS_STATS_MUTUAL' => 'Agraïments mutus',
	'THANKS_STATS_MUTUAL_RATE' => 'Proporció de parelles mútues',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Parelles mútues',
	'THANKS_STATS_RETURNING' => 'Lectors que tornen',
	'THANKS_STATS_RETURNING_COUNT' => 'Que tornen / total',
	'THANKS_STATS_RETURNING_RATE' => 'Proporció',
	'THANKS_STATS_RISING' => 'Creixement més ràpid',
	'THANKS_STATS_GROWTH_CURRENT' => 'Ara',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Abans',
	'THANKS_STATS_GROWTH_DELTA' => 'Canvi',
	'THANKS_STATS_NEWCOMERS' => 'Millors novells',
	'THANKS_STATS_DISTRIBUTION' => 'Distribució dels agraïments rebuts',
	'THANKS_STATS_MEDIAN' => 'Mediana',
	'THANKS_STATS_P90' => 'Percentil 90',
	'THANKS_STATS_TOP10' => 'Proporció del 10% superior',
	'THANKS_STATS_AVERAGE' => 'Mitjana per usuari',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ agraïments',
	'THANKS_STATS_CLUB_500' => '500+ agraïments',
	'THANKS_STATS_CLUB_1000' => '1000+ agraïments',
	'THANKS_STATS_RECORDS' => 'Rècords del període',
	'THANKS_STATS_BEST_DAY' => 'Dia més actiu',
	'THANKS_STATS_BEST_HOUR' => 'Hora més activa',
	'THANKS_STATS_BEST_POST' => 'Missatge del període',
	'THANKS_STATS_BEST_TOPIC' => 'Tema del període',
	'THANKS_STATS_FIRST_THANKS' => 'Primer agraïment',
	'THANKS_STATS_LAST_THANKS' => 'Últim agraïment',
	'THANKS_STATS_FORUMS' => 'Agraïments per fòrum',
	'THANKS_STATS_FORUM_COUNT' => 'Agraïments',
	'THANKS_STATS_GIVERS_SHORT' => 'Han donat',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Han rebut',
	'THANKS_STATS_FORUM_SHARE' => 'Proporció',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Fòrum desconegut',
	'THANKS_STATS_PERSONAL' => 'La meva contribució',
	'THANKS_STATS_MY_PERIOD' => 'Del període (rebuts / donats)',
	'THANKS_STATS_MY_TOTAL' => 'De tot el temps (rebuts / donats)',
	'THANKS_STATS_MY_RANK' => 'La meva posició',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Parelles mútues',
	'THANKS_STATS_MY_STREAK' => 'Millor ratxa (dies)',
	'THANKS_STATS_MY_TOP_POST' => 'El meu millor missatge',
	'THANKS_STATS_MY_TOP_FORUM' => 'El meu fòrum preferit',
	'THANKS_STATS_MY_TOP_GIVER' => 'Qui més em dóna les gràcies',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'A qui més dono les gràcies',
	'THANKS_STATS_NO_DATA' => 'Encara no hi ha agraïments.',
	'THANKS_STATS_DISABLED' => 'Les estadístiques d\'agraïments estan desactivades.',
]);
