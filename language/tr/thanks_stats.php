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
	'ACL_U_VIEWTHANKSSTATS' => 'Teşekkür istatistiklerini görüntüleyebilir',
	'THANKS_STATS_ENABLE' => 'Teşekkür istatistikleri',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Etkinleştirilirse, kayıtlı kullanıcılar ve misafirler herkese açık teşekkür istatistikleri sayfasını açabilir.',
	'THANKS_STATS' => 'Teşekkür istatistikleri',
	'THANKS_STATS_EXPLAIN' => 'Topluluğun nasıl teşekkür ettiğine dair herkese açık bir bakış.',
	'THANKS_STATS_PERIOD' => 'Dönem',
	'THANKS_STATS_PERIOD_7' => '7 gün',
	'THANKS_STATS_PERIOD_30' => '30 gün',
	'THANKS_STATS_PERIOD_90' => '90 gün',
	'THANKS_STATS_PERIOD_365' => 'Yıl',
	'THANKS_STATS_PERIOD_ALL' => 'Tüm zamanlar',
	'THANKS_STATS_BASIC_NOTICE' => 'Tam istatistikleri görmek için giriş yapın.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Tam istatistikler, uygun izne sahip kullanıcılar için kullanılabilir.',
	'THANKS_STATS_TOTAL' => 'Dönemdeki teşekkürler',
	'THANKS_STATS_TOTAL_ALL' => 'Tüm zamanlardaki teşekkürler',
	'THANKS_STATS_GIVERS' => 'Teşekkür eden kullanıcılar',
	'THANKS_STATS_RECEIVERS' => 'Teşekkür alan kullanıcılar',
	'THANKS_STATS_PER_DAY' => 'Günlük ortalama',
	'THANKS_STATS_GROWTH' => 'önceki döneme göre',
	'THANKS_STATS_UNKNOWN_TIME' => 'Tarihi olmayan %d teşekkür zaman çizelgesinde gösterilmez.',
	'THANKS_STATS_RHYTHM' => 'Topluluk ne zaman teşekkür ediyor',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Bu dönemde teşekkür yok.',
	'THANKS_STATS_TOP_RECEIVERS' => 'En çok teşekkür alanlar',
	'THANKS_STATS_TOP_GIVERS' => 'En cömertler',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Benzersiz teşekkür edenler',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Farklı yazarlar',
	'THANKS_STATS_MUTUAL' => 'Karşılıklı teşekkürler',
	'THANKS_STATS_MUTUAL_RATE' => 'Karşılıklı çift oranı',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Karşılıklı ortaklar',
	'THANKS_STATS_RETURNING' => 'Geri dönen okuyucular',
	'THANKS_STATS_RETURNING_COUNT' => 'Geri dönen / toplam',
	'THANKS_STATS_RETURNING_RATE' => 'Oran',
	'THANKS_STATS_RISING' => 'En hızlı büyüyenler',
	'THANKS_STATS_GROWTH_CURRENT' => 'Şimdi',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Önce',
	'THANKS_STATS_GROWTH_DELTA' => 'Değişim',
	'THANKS_STATS_NEWCOMERS' => 'En iyi yeni üyeler',
	'THANKS_STATS_DISTRIBUTION' => 'Alınan teşekkürlerin dağılımı',
	'THANKS_STATS_MEDIAN' => 'Medyan',
	'THANKS_STATS_P90' => '90. yüzdelik',
	'THANKS_STATS_TOP10' => 'En iyi %10\'un payı',
	'THANKS_STATS_AVERAGE' => 'Kullanıcı başına ortalama',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ teşekkür',
	'THANKS_STATS_CLUB_500' => '500+ teşekkür',
	'THANKS_STATS_CLUB_1000' => '1000+ teşekkür',
	'THANKS_STATS_RECORDS' => 'Dönem rekorları',
	'THANKS_STATS_BEST_DAY' => 'En aktif gün',
	'THANKS_STATS_BEST_HOUR' => 'En aktif saat',
	'THANKS_STATS_BEST_POST' => 'Dönemin mesajı',
	'THANKS_STATS_BEST_TOPIC' => 'Dönemin konusu',
	'THANKS_STATS_FIRST_THANKS' => 'İlk teşekkür',
	'THANKS_STATS_LAST_THANKS' => 'Son teşekkür',
	'THANKS_STATS_FORUMS' => 'Foruma göre teşekkürler',
	'THANKS_STATS_FORUM_COUNT' => 'Teşekkürler',
	'THANKS_STATS_GIVERS_SHORT' => 'Teşekkür edenler',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Alanlar',
	'THANKS_STATS_FORUM_SHARE' => 'Pay',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Bilinmeyen forum',
	'THANKS_STATS_PERSONAL' => 'Katkım',
	'THANKS_STATS_MY_PERIOD' => 'Dönemde (alınan / verilen)',
	'THANKS_STATS_MY_TOTAL' => 'Tüm zamanlarda (alınan / verilen)',
	'THANKS_STATS_MY_RANK' => 'Sıram',
	'THANKS_STATS_MY_PERCENTILE' => 'Yüzdelik',
	'THANKS_STATS_MY_MUTUAL' => 'Karşılıklı ortaklar',
	'THANKS_STATS_MY_STREAK' => 'En iyi seri (gün)',
	'THANKS_STATS_MY_TOP_POST' => 'En iyi mesajım',
	'THANKS_STATS_MY_TOP_FORUM' => 'Favori forumum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Bana en çok teşekkür eden',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'En çok teşekkür ettiğim',
	'THANKS_STATS_NO_DATA' => 'Henüz teşekkür yok.',
	'THANKS_STATS_DISABLED' => 'Teşekkür istatistikleri devre dışı.',
]);
