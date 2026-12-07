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
	'ACL_U_VIEWTHANKSSTATS' => 'Puede ver las estadísticas de agradecimientos',
	'THANKS_STATS_ENABLE' => 'Estadísticas de agradecimientos',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Si está activado, los usuarios registrados y los invitados pueden abrir la página pública de estadísticas de agradecimientos.',
	'THANKS_STATS' => 'Estadísticas de agradecimientos',
	'THANKS_STATS_EXPLAIN' => 'Una mirada pública a cómo la comunidad da las gracias.',
	'THANKS_STATS_PERIOD' => 'Período',
	'THANKS_STATS_PERIOD_7' => '7 días',
	'THANKS_STATS_PERIOD_30' => '30 días',
	'THANKS_STATS_PERIOD_90' => '90 días',
	'THANKS_STATS_PERIOD_365' => 'Año',
	'THANKS_STATS_PERIOD_ALL' => 'Todo el tiempo',
	'THANKS_STATS_BASIC_NOTICE' => 'Inicia sesión para ver las estadísticas completas.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Las estadísticas completas están disponibles para los usuarios con el permiso adecuado.',
	'THANKS_STATS_TOTAL' => 'Agradecimientos del período',
	'THANKS_STATS_TOTAL_ALL' => 'Agradecimientos de todo el tiempo',
	'THANKS_STATS_GIVERS' => 'Usuarios que dieron las gracias',
	'THANKS_STATS_RECEIVERS' => 'Usuarios que recibieron agradecimientos',
	'THANKS_STATS_PER_DAY' => 'Promedio por día',
	'THANKS_STATS_GROWTH' => 'respecto al período anterior',
	'THANKS_STATS_UNKNOWN_TIME' => '%d agradecimientos sin fecha no se muestran en la línea temporal.',
	'THANKS_STATS_RHYTHM' => 'Cuándo da las gracias la comunidad',
	'THANKS_STATS_NO_PERIOD_DATA' => 'No hay agradecimientos en este período.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Más agradecidos',
	'THANKS_STATS_TOP_GIVERS' => 'Más generosos',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Personas que dieron las gracias',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Autores diferentes',
	'THANKS_STATS_MUTUAL' => 'Agradecimientos mutuos',
	'THANKS_STATS_MUTUAL_RATE' => 'Proporción de parejas mutuas',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Parejas mutuas',
	'THANKS_STATS_RETURNING' => 'Lectores que regresan',
	'THANKS_STATS_RETURNING_COUNT' => 'Que regresan / total',
	'THANKS_STATS_RETURNING_RATE' => 'Proporción',
	'THANKS_STATS_RISING' => 'De crecimiento más rápido',
	'THANKS_STATS_GROWTH_CURRENT' => 'Ahora',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Antes',
	'THANKS_STATS_GROWTH_DELTA' => 'Cambio',
	'THANKS_STATS_NEWCOMERS' => 'Mejores novatos',
	'THANKS_STATS_DISTRIBUTION' => 'Distribución de los agradecimientos recibidos',
	'THANKS_STATS_MEDIAN' => 'Mediana',
	'THANKS_STATS_P90' => 'Percentil 90',
	'THANKS_STATS_TOP10' => 'Proporción del 10% superior',
	'THANKS_STATS_AVERAGE' => 'Promedio por usuario',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ agradecimientos',
	'THANKS_STATS_CLUB_500' => '500+ agradecimientos',
	'THANKS_STATS_CLUB_1000' => '1000+ agradecimientos',
	'THANKS_STATS_RECORDS' => 'Récords del período',
	'THANKS_STATS_BEST_DAY' => 'Día más activo',
	'THANKS_STATS_BEST_HOUR' => 'Hora más activa',
	'THANKS_STATS_BEST_POST' => 'Mensaje del período',
	'THANKS_STATS_BEST_TOPIC' => 'Tema del período',
	'THANKS_STATS_FIRST_THANKS' => 'Primer agradecimiento',
	'THANKS_STATS_LAST_THANKS' => 'Último agradecimiento',
	'THANKS_STATS_FORUMS' => 'Agradecimientos por foro',
	'THANKS_STATS_FORUM_COUNT' => 'Agradecimientos',
	'THANKS_STATS_GIVERS_SHORT' => 'Dieron',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Recibieron',
	'THANKS_STATS_FORUM_SHARE' => 'Proporción',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Foro desconocido',
	'THANKS_STATS_PERSONAL' => 'Mi contribución',
	'THANKS_STATS_MY_PERIOD' => 'Del período (recibidos / dados)',
	'THANKS_STATS_MY_TOTAL' => 'De todo el tiempo (recibidos / dados)',
	'THANKS_STATS_MY_RANK' => 'Mi posición',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Parejas mutuas',
	'THANKS_STATS_MY_STREAK' => 'Mejor racha (días)',
	'THANKS_STATS_MY_TOP_POST' => 'Mi mejor mensaje',
	'THANKS_STATS_MY_TOP_FORUM' => 'Mi foro favorito',
	'THANKS_STATS_MY_TOP_GIVER' => 'Quien más me da las gracias',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'A quién más doy las gracias',
	'THANKS_STATS_NO_DATA' => 'Todavía no hay agradecimientos.',
	'THANKS_STATS_DISABLED' => 'Las estadísticas de agradecimientos están desactivadas.',
]);
