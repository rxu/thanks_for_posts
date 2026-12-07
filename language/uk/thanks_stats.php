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
	'ACL_U_VIEWTHANKSSTATS' => 'Може переглядати статистику подяк',
	'THANKS_STATS_ENABLE' => 'Статистика подяк',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Якщо ввімкнено, зареєстровані користувачі та гості можуть відкривати публічну сторінку статистики подяк.',
	'THANKS_STATS' => 'Статистика подяк',
	'THANKS_STATS_EXPLAIN' => 'Публічний погляд на те, як спільнота дякує.',
	'THANKS_STATS_PERIOD' => 'Період',
	'THANKS_STATS_PERIOD_7' => '7 днів',
	'THANKS_STATS_PERIOD_30' => '30 днів',
	'THANKS_STATS_PERIOD_90' => '90 днів',
	'THANKS_STATS_PERIOD_365' => 'Рік',
	'THANKS_STATS_PERIOD_ALL' => 'Увесь час',
	'THANKS_STATS_BASIC_NOTICE' => 'Увійдіть, щоб побачити повну статистику.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Повна статистика доступна користувачам із відповідним правом.',
	'THANKS_STATS_TOTAL' => 'Подяки за період',
	'THANKS_STATS_TOTAL_ALL' => 'Подяки за весь час',
	'THANKS_STATS_GIVERS' => 'Користувачі, які дякували',
	'THANKS_STATS_RECEIVERS' => 'Користувачі, які отримали подяки',
	'THANKS_STATS_PER_DAY' => 'У середньому за день',
	'THANKS_STATS_GROWTH' => 'порівняно з попереднім періодом',
	'THANKS_STATS_UNKNOWN_TIME' => '%d подяк без дати не показуються на часовій шкалі.',
	'THANKS_STATS_RHYTHM' => 'Коли спільнота дякує',
	'THANKS_STATS_NO_PERIOD_DATA' => 'За цей період подяк немає.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Найбільш подяковані',
	'THANKS_STATS_TOP_GIVERS' => 'Найщедріші',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Унікальні ті, хто дякував',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Різні автори',
	'THANKS_STATS_MUTUAL' => 'Взаємні подяки',
	'THANKS_STATS_MUTUAL_RATE' => 'Частка взаємних пар',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Взаємні партнери',
	'THANKS_STATS_RETURNING' => 'Читачі, які повертаються',
	'THANKS_STATS_RETURNING_COUNT' => 'Ті, хто повертається / усього',
	'THANKS_STATS_RETURNING_RATE' => 'Частка',
	'THANKS_STATS_RISING' => 'Найшвидше зростаючі',
	'THANKS_STATS_GROWTH_CURRENT' => 'Зараз',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Раніше',
	'THANKS_STATS_GROWTH_DELTA' => 'Зміна',
	'THANKS_STATS_NEWCOMERS' => 'Найкращі новачки',
	'THANKS_STATS_DISTRIBUTION' => 'Розподіл отриманих подяк',
	'THANKS_STATS_MEDIAN' => 'Медіана',
	'THANKS_STATS_P90' => '90-й перцентиль',
	'THANKS_STATS_TOP10' => 'Частка топ-10%',
	'THANKS_STATS_AVERAGE' => 'У середньому на користувача',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ подяк',
	'THANKS_STATS_CLUB_500' => '500+ подяк',
	'THANKS_STATS_CLUB_1000' => '1000+ подяк',
	'THANKS_STATS_RECORDS' => 'Рекорди періоду',
	'THANKS_STATS_BEST_DAY' => 'Найактивніший день',
	'THANKS_STATS_BEST_HOUR' => 'Найактивніша година',
	'THANKS_STATS_BEST_POST' => 'Повідомлення періоду',
	'THANKS_STATS_BEST_TOPIC' => 'Тема періоду',
	'THANKS_STATS_FIRST_THANKS' => 'Перша подяка',
	'THANKS_STATS_LAST_THANKS' => 'Остання подяка',
	'THANKS_STATS_FORUMS' => 'Подяки за форумами',
	'THANKS_STATS_FORUM_COUNT' => 'Подяки',
	'THANKS_STATS_GIVERS_SHORT' => 'Дякували',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Отримали',
	'THANKS_STATS_FORUM_SHARE' => 'Частка',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Невідомий форум',
	'THANKS_STATS_PERSONAL' => 'Мій внесок',
	'THANKS_STATS_MY_PERIOD' => 'За період (отримано / надано)',
	'THANKS_STATS_MY_TOTAL' => 'За весь час (отримано / надано)',
	'THANKS_STATS_MY_RANK' => 'Моє місце',
	'THANKS_STATS_MY_PERCENTILE' => 'Перцентиль',
	'THANKS_STATS_MY_MUTUAL' => 'Взаємні партнери',
	'THANKS_STATS_MY_STREAK' => 'Найкраща серія (дні)',
	'THANKS_STATS_MY_TOP_POST' => 'Моє найкраще повідомлення',
	'THANKS_STATS_MY_TOP_FORUM' => 'Мій улюблений форум',
	'THANKS_STATS_MY_TOP_GIVER' => 'Хто найчастіше дякує мені',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Кому я найчастіше дякую',
	'THANKS_STATS_NO_DATA' => 'Подяк поки немає.',
	'THANKS_STATS_DISABLED' => 'Статистику подяк вимкнено.',
]);
