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
	'ACP_DELTHANKS'						=> 'Kayıtlı teşekkürler silindi',
	'ACP_POSTS'							=> 'Toplam mesaj',
	'ACP_POSTSEND'						=> 'Remaining posts with thanks',
	'ACP_POSTSTHANKS'					=> 'Teşekkür alan toplam mesajlar',
	'ACP_THANKS'						=> 'Mesajlar için teşekkür',
	'ACP_THANKS_TRUNCATE'				=> 'Teşekkür listesini temizle',
	'ACP_ALLTHANKS'						=> 'Teşekkürler dikkate alındı',
	'ACP_THANKSEND'						=> 'Dikkate almak için kalan teşekkürler',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Değerlendirme Seçenekleri',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Buradaki teşekkür sistemine dayanarak gönderilerin, konuların ve forumların derecelendirmesine ilişkin varsayılan ayarları yapın. <br /> Toplam teşekkür sayısına en çok sahip olan konu (gönderim, konu veya forum) %100 puan alır.',
	'ACP_THANKS_SETTINGS'				=> 'Teşekkür ayarları',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Varsayılan Mesajlar için teşekkürler ayarları buradan değiştirebilirsiniz.',
	'ACP_THANKS_REFRESH'				=> 'Sayaçları güncelle',
	'ACP_UPDATETHANKS'					=> 'Kayıtlı teşekkürler güncellendi',
	'ACP_USERSEND'						=> 'Teşekkür eden diğer kullanıcılar',
	'ACP_USERSTHANKS'					=> 'Teşekkür edern toplam kullanıcılar',

	'GRAPHIC_OPTIONS'					=> 'Grafik Seçenekleri',


	'LOG_CONFIG_THANKS'					=> 'Eklenti sonrası için teşekkür yapılandırması güncellendi',

	'REFRESH'							=> 'Yenile',
	'REMOVE_THANKS'						=> 'Teşekkürleri kaldır',
	'REMOVE_THANKS_EXPLAIN'				=> 'Bu seçenek etkinse, kullanıcılar teşekkürlerini kaldırabilir.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Teşekkür sayacı',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Etkinleştirilirse, yazar hakkındaki blok bilgileri, verilen/ alınan teşekkür sayısını gösterir.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Forum derecelendirmesini göster',
	'THANKS_GLOBAL_POST'				=> 'Genel duyurulara teşekkürü aç',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Etkinleştirilirse, Ggenel duyurularda teşekkür verme etkin olur.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Etkinleştirilirse, forum listesinde forum derecelendirmeleri görüntülenir.',
	'THANKS_INFO_PAGE'					=> 'Bilgilendirici mesajlar',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Etkinleştirilirse, mesaj için teşekkür ettikten/ çıkardıktan sonra bilgilendirici mesajlar görüntülenir.',
	'THANKS_NUMBER'						=> 'Profilde gösterilen teşekkürlerin sayısı',
	'THANKS_NUMBER_EXPLAIN'				=> 'Bir profili görüntülerken görüntülenen maksimum teşekkür sayısı. <br /> <strong>Bu değer 250\'nin üzerine ayarlanırsa yavaşlama olabileceğini unutmayın.</strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Derecelendirme için ondalık basamak sayısı',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Derecelendirme değeri için ondalık basamak sayısını belirtin.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Değerlendirme için üst listedeki satır sayısı',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Mesajlarda, konularda ve forumlarda en çok oy alan forumlarda gösterilecek satır sayısını belirtin.',
	'THANKS_NUMBER_POST'				=> 'Bir mesajda listelenen teşekkürlerin sayısı',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Bir mesajı görüntülerken görüntülenen maksimum teşekkür sayısı. <br /> <strong>Bu değer 250\'nin üzerine ayarlanırsa yavaşlama olabileceğini unutmayın.</strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Sadece konudaki ilk gönderi için',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Etkinleştirilirse, kullanıcılar yalnızca konudaki ilk gönderim için teşekkür edebilir.',
	'THANKS_POST_REPUT_VIEW'			=> 'Gönderiler için derecelendirmeyi göster',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Etkinleştirilirse, bir konuyu görüntülerken gönderiler derecelendirme görüntülenir.',
	'THANKS_POSTLIST_VIEW'				=> 'Mesajlarda teşekkür listesi',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Etkinleştirildiğinde, gönderim için yazara teşekkür eden kullanıcıların listesi görüntülenir. <br/> Bu seçeneğin yalnızca yönetici bu forumdaki yayın için teşekkür izni verme izni verdiğinde etkili olacağını unutmayın.',
	'THANKS_PROFILELIST_VIEW'			=> 'Profilde teşekkür listesi',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Etkinleştirilirse, teşekkür sayısı ve bir kullanıcının teşekkür ettiği mesajları içeren eksiksiz bir teşekkür listesi görüntülenir.',
	'THANKS_REFRESH'					=> 'Teşekkür sayaçlarını güncelle',
	'THANKS_REFRESH_EXPLAIN'			=> 'Burada, gönderilerin/ konuların/ kullanıcıların toplu olarak kaldırılması, konuların bölünmesi/ birleştirilmesi, Global Duyurunun ayarlanması/ kaldırılması, "Yalnızca bu konudaki ilk yazı için" seçeneğinin etkinleştirilmesi/ devre dışı bırakılması, yayın sahiplerinin değiştirilmesi vb. işlemlerden sonra teşekkür sayaçlarını güncelleyebilirsiniz. Bu biraz zaman alabilir.<br /><strong>Dikkat!<br /> - Yenileme, konuk gönderileriniz için tüm teşekkürleri silecek!<br /> - Global Duyurularda Teşekkürler seçeneği KAPALI ise, yenileme Genel Duyurular için tüm teşekkürleri siler!<br /> - Yalnızca konudaki ilk yazı için seçeneği AÇIK ise, yenileme, konudaki ilk hariç tüm konumlar için tüm teşekkürleri siler!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Bu işlemin tamamlanması birkaç dakika sürebilir. Tüm yanlış teşekkürler girişleri silinecek!<br />İşlem iptal edildi!',
	'THANKS_REFRESHED_MSG'				=> 'Sayaçlar güncellendi',
	'THANKS_REPUT_GRAPHIC'				=> 'Derecelendirmenin grafik görüntüsü',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Etkinleştirilirse, derecelendirme değeri aşağıdaki resimler kullanılarak grafik olarak gösterilir.',
	'THANKS_REPUT_HEIGHT'				=> 'Grafik yüksekliği',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Sıralamanın kaydırıcısının yüksekliğini piksel cinsinden belirtin.<br /><strong>Dikkat! Doğru görüntülemek için, aşağıdaki görüntünün yüksekliğine eşit bir yükseklik belirtmelisiniz!</strong>',
	'THANKS_REPUT_LEVEL'				=> 'Grafik ölçeğinde görüntü sayısı',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Grafikteki derecelendirme ölçeğinin değerinin% 100\'üne karşılık gelen maksimum görüntü sayısı.',
	'THANKS_TIME_VIEW'					=> 'Teşekkür zamanı',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Etkinleştirildiğinde, mesajda teşekkür süresini gösterir.',
	'THANKS_TOP_NUMBER'					=> 'toplistteki kullanıcı sayısı',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Dizin listesindeki toplistte gösterilecek kullanıcı sayısını belirtin. 0 (sıfır) toplisti kapatır.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Konu derecelendirmesini göster',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Etkinleştirilirse, bir forumu görüntülerken konu değerlendirmesi görüntülenecektir.',
	'TRUNCATE'							=> 'Temizle',
	'TRUNCATE_THANKS'					=> 'Teşekkür elistesini temizle',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Bu prosedür tüm teşekkür sayaçlarını tamamen siler (verilen tüm teşekkürleri siler).<br />Bu eylem geri alınamaz!',
	'TRUNCATE_THANKS_MSG'				=> 'Teşekkür sayaçları temizlendi.',
	'REFRESH_THANKS_CONFIRM'			=> 'Teşekkür sayaçlarını gerçekten yenilemek istiyor musunuz?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Teşekkür sayaçlarını gerçekten temizlemek istiyor musunuz?',
	'TRUNCATE_NO_THANKS'				=> 'İşlem iptal edildi',
	'THANKS_ICON'						=> 'Teşekkür simgesi',
	'THANKS_ICON_EXPLAIN'				=> 'Teşekkür düğmesinde kullanılacak Font Awesome simgesini seçin.',
	'THANKS_ICON_CUSTOM'				=> 'Özel simge',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'İsteğe bağlı. Seçili simge yerine kullanılacak bir Font Awesome sınıfı girin.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Örneğin: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Teşekkür ettikten sonraki simge',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'İsteğe bağlı. Ana teşekkür simgesiyle aynı simgeyi kullanmak için boş bırakın.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Teşekkür ettikten sonraki özel simge',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'İsteğe bağlı. Seçili teşekkür simgesi yerine kullanılacak bir Font Awesome sınıfı girin.',
	'THANKS_ICON_SAME'					=> 'Ana simgeyle aynı',
	'THANKS_ICON_COLOR'					=> 'Simge rengi',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Simge rengi HEX biçiminde. Geçerli stilin rengini devralmak için boş bırakın.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Teşekkür ettikten sonraki simge rengi',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'İsteğe bağlı. Ana simge rengini kullanmak için boş bırakın.',
	'THANKS_ICON_COLOR_HEX'				=> 'Yalnızca HEX, örn. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Simge rengi HEX biçiminde belirtilmelidir: #RGB veya #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Simge sınıfı bir Font Awesome sınıfı olmalıdır, örneğin fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Teşekkür simgesi görünümü',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Başparmak yukarı (ana hat)',
	'THANKS_ICON_THUMBS_UP'				=> 'Başparmak yukarı',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Başparmak aşağı (ana hat)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Başparmak aşağı',
	'THANKS_ICON_HEART_O'				=> 'Kalp (ana hat)',
	'THANKS_ICON_HEART'					=> 'Kalp',
	'THANKS_ICON_STAR_O'				=> 'Yıldız (ana hat)',
	'THANKS_ICON_STAR'					=> 'Yıldız',
	'THANKS_ICON_CHECK'					=> 'Onay',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Daire içinde onay',
	'THANKS_ICON_PLUS'					=> 'Artı',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Daire içinde artı',
	'THANKS_ICON_SMILE_O'				=> 'Gülümseme',
	'THANKS_ICON_TROPHY'				=> 'Kupa',
	'THANKS_ICON_HAND_UP'				=> 'El kaldırma',
	'THANKS_ICON_GIFT'					=> 'Hediye',
	'THANKS_SHOW_COUNT'					=> 'Teşekkür sayısını göster',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Teşekkür sayısını konuklar ve mesaj yazarı da dahil herkes için simgenin yanında göster.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Mesaj görünümü',
	'THANKS_DISPLAY_STYLE'				=> 'Teşekkür düğmesi ve liste görünümü',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Satır içi teşekkür listesi olan klasik düğmeyi veya tam listeyi modal pencerede açan sayılı hap düğmeyi seçin.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Sayılı hap düğme',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Klasik düğme ve liste',
	'THANKS_LIST_MODAL'					=> 'Teşekkür listesini modal pencerede aç',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Etkinleştirilirse, tam teşekkür listesi modal pencerede açılabilir. Klasik görünümde satır içi liste mesajın altında kalır ve “... ve N kişi daha” metni modal pencereyi açar; hap görünümünde sayı modal pencereyi açar. Devre dışı bırakılırsa liste mesajın altında gösterilir ve temizleme seçeneği listede kalır.',
	'THANKS_MODAL_PER_PAGE'				=> 'Teşekkür modalinde sayfa başına kullanıcı',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Modal pencerede ve yedek sayfada aynı anda yüklenen kullanıcı sayısı.',
	'THANKS_REPUT_STYLE'				=> 'Değerlendirme görünüm stili',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Değerlendirmenin nasıl gösterileceğini seçin: ilerleme çubuğu veya simge satırı.',
	'THANKS_REPUT_STYLE_BAR'			=> 'İlerleme çubuğu',
	'THANKS_REPUT_STYLE_STARS'			=> 'Yıldızlar (simgeler)',
	'THANKS_REPUT_ICON'					=> 'Değerlendirme simgesi',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Yıldız görünümünde kullanılan Font Awesome simgesi.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Özel değerlendirme simgesi',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'İsteğe bağlı. Bir Font Awesome sınıfı, örneğin fa-heart. Yukarıda seçilen simgenin yerine geçer. Yalnızca yıldız görünümü için geçerlidir.',
	'THANKS_REPUT_COLOR'				=> 'Değerlendirme dolgu rengi',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Çubuğun doldurulmuş kısmının veya etkin yıldızların rengi. Varsayılan rengi kullanmak için boş bırakın.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Değerlendirme arka plan rengi',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Çubuğun doldurulmamış kısmının veya etkin olmayan yıldızların rengi. Varsayılan rengi kullanmak için boş bırakın.',
	'THANKS_REPUT_PREVIEW'				=> 'Değerlendirme önizlemesi',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Seçili stilin, simgenin, boyutun ve renklerin %60\'ta canlı önizlemesi.',
	'REFRESH_THANKS'					=> 'Teşekkür sayaçlarını güncelle',
	'THANKS_REQUIRES_PHPBB'			=> 'Teşekkürler phpBB %1$s veya daha yeni bir sürüm gerektirir.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'Teşekkürler phpBB %1$s veya daha yeni sürümlerle uyumlu değildir.',
]);
