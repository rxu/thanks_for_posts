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

namespace gfksx\thanksforposts\tests\functional;

require_once __DIR__ . '/base.php';

/**
 * @group functional
 */
class controller_test extends thanksforposts_functional_test_case
{
	public function test_thanklist()
	{
		$this->create_user('user1');
		$this->add_user_group('ADMINISTRATORS', ['user1']);

		$this->create_user('user2');
		$this->remove_user_group('NEWLY_REGISTERED', ['user2']);

		$this->login('user1');

		// Create 2 posts for user1
		$topic = $this->create_topic(2, 'Test Topic 1', 'This is a first test topic posted by user1.');
		$post = $this->create_post(2, $topic['topic_id'], 'Re: Test Topic 1', 'This is a first reply to the topic posted by user1.');

		// Create a thank by user1 for admin's post
		$crawler = self::request('GET', "viewtopic.php?f=2&t=1&sid={$this->sid}");
		$thanks_link = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post1')->attr('href')));
		self::request('GET', $thanks_link);

		// Logout user1
		$this->logout();

		// Login as user2
		$this->login('user2');

		// Create thanks for every user1's post from user2
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$thanks_link1 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . ((int) $post['post_id'] - 1))->attr('href')));
		$thanks_link2 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . $post['post_id'])->attr('href')));
		self::request('GET', $thanks_link1);
		self::request('GET', $thanks_link2);

		// Logout user2
		$this->logout();

		// Login as admin
		$this->login();

		// Create thanks for every user1's post from admin
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$thanks_link1 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . ((int) $post['post_id'] - 1))->attr('href')));
		$thanks_link2 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . $post['post_id'])->attr('href')));
		self::request('GET', $thanks_link1);
		self::request('GET', $thanks_link2);

		// At this point:
		// admin has: received thanks - 1 (user1), given thanks - 2 (user1)
		// user1 has: received thanks - 4 (admin - 2, user2 - 2), given thanks - 1 (admin)
		// user2 has: received thanks - 0, given thanks - 2 (user1)
		$crawler = self::request('GET', 'app.php/thankslist');
		$this->assertContainsLang('THANKS_USER', $crawler->filter('h2')->text());

		// Default sorting is "received thanks" desc
		$this->assertStringContainsString('3 users', $crawler->filter('div.pagination')->text());
		$this->assertStringContainsString('user1', $crawler->filter('tbody')->filter('tr')->eq(0)->filter('td > a')->text());
		$this->assertStringContainsString('admin', $crawler->filter('tbody')->filter('tr')->eq(1)->filter('td > a')->text());
		$this->assertStringContainsString('user2', $crawler->filter('tbody')->filter('tr')->eq(2)->filter('td > a')->text());
	}

	public function test_thanklist_sorting()
	{
		$this->login();

		// Default sorting: "received thanks" desc, thus only 2 users are listed as user2 didn't receive thanks
		$crawler = self::request('GET', 'app.php/thankslist');
		$this->assertStringContainsString('user1', $crawler->filter('tbody')->filter('tr')->eq(0)->filter('td > a')->text());
		$this->assertStringContainsString('admin', $crawler->filter('tbody')->filter('tr')->eq(1)->filter('td > a')->text());
		$this->assertStringContainsString('user2', $crawler->filter('tbody')->filter('tr')->eq(2)->filter('td > a')->text());

		// Sorting by `Has thanked` desc
		$crawler = self::request('GET', 'app.php/thankslist?sk=f&sd=d');
		$this->assertStringContainsString('admin', $crawler->filter('tbody')->filter('tr')->eq(0)->filter('td > a')->text());
		$this->assertStringContainsString('user2', $crawler->filter('tbody')->filter('tr')->eq(1)->filter('td > a')->text());
		$this->assertStringContainsString('user1', $crawler->filter('tbody')->filter('tr')->eq(2)->filter('td > a')->text());

		// Sorting by `Has thanked` asc
		$crawler = self::request('GET', 'app.php/thankslist?sk=f&sd=a');
		$this->assertStringContainsString('user1', $crawler->filter('tbody')->filter('tr')->eq(0)->filter('td > a')->text());
		$this->assertStringContainsString('admin', $crawler->filter('tbody')->filter('tr')->eq(1)->filter('td > a')->text());
		$this->assertStringContainsString('user2', $crawler->filter('tbody')->filter('tr')->eq(2)->filter('td > a')->text());

		// Sorting by `Been thanked` desc
		$crawler = self::request('GET', 'app.php/thankslist?sk=e&sd=d');
		$this->assertStringContainsString('user1', $crawler->filter('tbody')->filter('tr')->eq(0)->filter('td > a')->text());
		$this->assertStringContainsString('admin', $crawler->filter('tbody')->filter('tr')->eq(1)->filter('td > a')->text());
		$this->assertStringContainsString('user2', $crawler->filter('tbody')->filter('tr')->eq(2)->filter('td > a')->text());

		// Sorting by `Been thanked` asc
		$crawler = self::request('GET', 'app.php/thankslist?sk=e&sd=a');
		$this->assertStringContainsString('user2', $crawler->filter('tbody')->filter('tr')->eq(0)->filter('td > a')->text());
		$this->assertStringContainsString('admin', $crawler->filter('tbody')->filter('tr')->eq(1)->filter('td > a')->text());
		$this->assertStringContainsString('user1', $crawler->filter('tbody')->filter('tr')->eq(2)->filter('td > a')->text());
	}

	public function test_thankslist_last_active_header_respects_viewonline()
	{
		$this->get_db();
		$this->add_lang('memberlist');

		$prefix = 'vl' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$reader_name = $prefix . 'r';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$reader_id = $this->create_registered_user($reader_name);
		$option_id = $this->get_acl_option_id('u_viewonline');
		$old_flood_interval = $this->get_config_value('flood_interval');
		$topic_id = 0;
		$post_ids = [];

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->login($author_name);
			$topic = $this->create_topic(2, 'Viewonline header topic ' . uniqid('', true), 'Viewonline header body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			$this->logout();

			$this->insert_thanks((int) $topic['post_id'], $topic_id, 2, $author_id, $giver_id);

			$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
				VALUES (' . (int) $reader_id . ', 0, ' . (int) $option_id . ', 0)';
			$this->db->sql_query($sql);
			$this->clear_user_permissions($reader_id);
			$this->purge_cache();

			$this->login($reader_name);
			$crawler = self::request('GET', 'app.php/thankslist');
			$this->assertGreaterThan(0, $crawler->filter('table.table1 tbody tr')->count());
			$this->assertCount(0, $crawler->filter('table.table1 thead th.active'));

			$this->logout();
			$this->login();
			$crawler = self::request('GET', 'app.php/thankslist');
			$active_header = $crawler->filter('table.table1 thead th.active');
			$this->assertCount(1, $active_header);
			$this->assertContainsLang('LAST_ACTIVE', $active_header->text());
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . (int) $reader_id . ' AND forum_id = 0 AND auth_option_id = ' . (int) $option_id;
			$this->db->sql_query($sql);
			$this->clear_user_permissions($reader_id);
			if (count($post_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_toplist()
	{
		$this->login();
		$this->admin_login();

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_reput_module&mode=thanks");
		$form = $crawler->selectButton('Submit')->form();
		$values = $form->getValues();
		// Enable forum rating options (post and topic ones are enabled by default)
		$values['config[thanks_forum_reput_view]'] = true;
		$form->setValues($values);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

		$crawler = self::request('GET', 'app.php/toplist');
		$this->assertContainsLang('TOPLIST', $crawler->filter('h2')->text());
		$this->assertContainsLang('RATING_TOP_POST', $crawler->filter('h3')->eq(0)->text());
		$this->assertContainsLang('RATING_TOP_TOPIC', $crawler->filter('h3')->eq(1)->text());
		$this->assertContainsLang('RATING_TOP_FORUM', $crawler->filter('h3')->eq(2)->text());

		$rating_bars = $crawler->filter('dd[class="lastpost"] .thanks-reput.is-bar');
		$this->assertGreaterThanOrEqual(3, $rating_bars->count());
		$this->assertStringContainsString('--thanks-reput-percent: 100%', $rating_bars->eq(0)->attr('style'));
		$this->assertStringContainsString('--thanks-reput-color: #e0a800', $rating_bars->eq(0)->attr('style'));
		$this->assertStringContainsString('--thanks-reput-color-back: #d9d9d9', $rating_bars->eq(0)->attr('style'));
		$this->assertGreaterThan(0, $rating_bars->eq(0)->filter('.thanks-reput-fill')->count());

		// Switch to the stars style and make sure the two-layer icon markup is rendered.
		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_reput_module&mode=thanks");
		$form = $crawler->selectButton('Submit')->form();
		$values = $form->getValues();
		$values['config[thanks_reput_style]'] = 'stars';
		$form->setValues($values);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

		$crawler = self::request('GET', 'app.php/toplist');
		$star_ratings = $crawler->filter('dd[class="lastpost"] .thanks-reput.is-stars');
		$this->assertGreaterThanOrEqual(3, $star_ratings->count());
		$this->assertGreaterThan(0, $star_ratings->eq(0)->filter('.thanks-reput-row.thanks-reput-back')->count());
		$this->assertGreaterThan(0, $star_ratings->eq(0)->filter('.thanks-reput-clip .thanks-reput-row')->count());

		// The per-post and per-topic rankings must still show aggregated counts
		// after both controllers aggregate thanks before joining post/topic data.
		$crawler = self::request('GET', 'app.php/toplist?mode=post');
		$this->assertGreaterThan(0, $crawler->filter('li.row dd.posts')->count(), 'The post rating should list posts.');
		$this->assertSame(1, preg_match('/^\d+/', trim($crawler->filter('li.row dd.posts')->eq(0)->text())));

		$crawler = self::request('GET', 'app.php/toplist?mode=topic');
		$this->assertGreaterThan(0, $crawler->filter('li.row dd.posts')->count(), 'The topic rating should list topics.');
		$this->assertSame(1, preg_match('/^\d+/', trim($crawler->filter('li.row dd.posts')->eq(0)->text())));

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_reput_module&mode=thanks");
		$form = $crawler->selectButton('Submit')->form();
		$values = $form->getValues();
		// Disable all rating options
		$values['config[thanks_post_reput_view]'] = false;
		$values['config[thanks_topic_reput_view]'] = false;
		$values['config[thanks_forum_reput_view]'] = false;
		$form->setValues($values);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

		$crawler = self::request('GET', 'app.php/toplist');
		$this->assertContainsLang('RATING_VIEW_TOPLIST_NO', $crawler->filter('html')->text());
		$this->assertNotContainsLang('TOPLIST', $crawler->filter('ul[class="dropdown-contents"]')->text());
		$this->assertCount(0, $crawler->filter('.fa-star-o'));
	}

	public function test_classic_display_style()
	{
		$this->login();
		$this->admin_login();

		// Switch to the classic button + inline list display.
		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_module&mode=thanks");
		$form = $crawler->selectButton('Submit')->form();
		$values = $form->getValues();
		$values['config[thanks_display_style]'] = 'classic';
		$form->setValues($values);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

		try
		{
			$this->get_db();

			// Reuse a post that already has thanks so the shared counters stay untouched.
			$admin_id = (int) key($this->user_exists('admin'));

			$sql = 'SELECT p.post_id, p.topic_id
				FROM ' . POSTS_TABLE . ' p
				WHERE p.poster_id <> ' . $admin_id . '
					AND EXISTS (
						SELECT 1
						FROM phpbb_thanks t
						WHERE t.post_id = p.post_id
					)
				ORDER BY p.post_id DESC';
			$result = $this->db->sql_query_limit($sql, 1);
			$post = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);
			$this->assertNotEmpty($post, 'A thanked post by another user is required for the classic display test.');

			$post_id = (int) $post['post_id'];
			$topic_id = (int) $post['topic_id'];

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");

			$this->assertCount(1, $crawler->filter('ul.post-buttons a#lnk_thanks_post' . $post_id));
			$this->assertCount(0, $crawler->filter('.thanks-post-footer #lnk_thanks_post' . $post_id));
			$this->assertCount(1, $crawler->filter('#list_thanks' . $post_id . ' a[data-thanks-modal]'));
			$this->assertCount(0, $crawler->filter('#list_thanks' . $post_id . ' #clear_list_thanks' . $post_id));

			// The clear action is available in the modal for moderators.
			$data = $this->request_ajax_json("app.php/thankslist/post/{$post_id}");
			$this->assertTrue($data['can_clear']);
			$this->assertStringContainsString('list_thanks=post', $data['clear_url']);

			// With the modal disabled the clear action stays in the inline list.
			$this->logout();
			$this->login();
			$this->admin_login();
			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_module&mode=thanks");
			$form = $crawler->selectButton('Submit')->form();
			$values = $form->getValues();
			$values['config[thanks_list_modal]'] = false;
			$form->setValues($values);
			$crawler = self::submit($form);
			$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$this->assertCount(1, $crawler->filter('#list_thanks' . $post_id . ' #clear_list_thanks' . $post_id));
			$this->assertCount(0, $crawler->filter('#list_thanks' . $post_id . ' a[data-thanks-modal]'));
		}
		finally
		{
			$this->get_db();
			$this->db->sql_query("UPDATE " . CONFIG_TABLE . " SET config_value = 'pill' WHERE config_name = 'thanks_display_style'");
			$this->db->sql_query("UPDATE " . CONFIG_TABLE . " SET config_value = '1' WHERE config_name = 'thanks_list_modal'");
			$this->purge_cache();
		}
	}

	public function test_thanklist_givens_results()
	{
		$this->login();

		$user1_id = (int) key($this->user_exists('user1'));

		$crawler = self::request('GET', "app.php/thankslist/givens/{$user1_id}/true");
		$this->assertGreaterThan(0, $crawler->filter('div[class*="search post"]')->count(), 'Given thanks results should not be empty');

		$crawler = self::request('GET', "app.php/thankslist/givens/{$user1_id}/false");
		$this->assertGreaterThan(0, $crawler->filter('div[class*="search post"]')->count(), 'Received thanks results should not be empty');
	}

	public function test_thanklist_top_limit()
	{
		$this->login();

		$crawler = self::request('GET', 'app.php/thankslist?top=2');

		$this->assertStringContainsString('2 users', $crawler->filter('div.pagination')->text());
		$this->assertCount(2, $crawler->filter('tbody')->filter('tr'));
	}
}
