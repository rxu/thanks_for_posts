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
class thanking_test extends thanksforposts_functional_test_case
{
	protected function setUp(): void
	{
		parent::setUp();
		$this->ensure_thanks_fixture();
	}

	public function test_toplist_on_index()
	{
		$this->login();
		$this->admin_login();

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_module&mode=thanks");
		$form = $crawler->selectButton('Submit')->form();
		$values = $form->getValues();
		// Specify the number of users to show in the toplist on index page
		$values['config[thanks_top_number]'] = 5;
		$form->setValues($values);
		$crawler = self::submit($form);
		$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

		// Now test toplist on index exists
		$crawler = self::request('GET', "index.php?sid={$this->sid}");
		$this->assertStringContainsString($this->lang('REPUT_TOPLIST', 5), $crawler->filter('div[class="stat-block thanks-list"] > h3')->text());

		// From controller test:
		// user1 has: received thanks - 4
		// admin has: received thanks - 1
		$this->assertEquals('user1', $crawler->filter('div[class="stat-block thanks-list"] > p > a')->eq(0)->text());
		$this->assertEquals('admin', $crawler->filter('div[class="stat-block thanks-list"] > p > a')->eq(1)->text());
	}

	public function test_toplist_on_index_cache_invalidates_on_thank_and_remove()
	{
		$this->get_db();

		$prefix = 'tc' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$old_top_number = $this->get_config_value('thanks_top_number');
		$old_flood_interval = $this->get_config_value('flood_interval');
		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('thanks_top_number', 100);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Index toplist cache topic ' . uniqid('', true), 'Index toplist cache body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$crawler = self::request('GET', 'index.php');
			$toplist_text = $crawler->filter('.stat-block.thanks-list')->count() ? $crawler->filter('.stat-block.thanks-list')->text() : '';
			$this->assertStringNotContainsString($author_name, $toplist_text);

			$this->login($giver_name);
			$hash = $this->get_thanks_link_hash(2, $topic_id);
			$this->assertNotSame('', $hash);

			$thanks_url = "viewtopic.php?f=2&t={$topic_id}&p={$post_id}&thanks={$post_id}&to_id={$author_id}&from_id={$giver_id}&hash={$hash}&sid={$this->sid}";
			self::request('GET', $thanks_url);

			$crawler = self::request('GET', "index.php?sid={$this->sid}");
			$toplist_text = $crawler->filter('.stat-block.thanks-list')->text();
			$this->assertStringContainsString($author_name . ' (1)', $toplist_text);

			$remove_url = "viewtopic.php?f=2&t={$topic_id}&p={$post_id}&rthanks={$post_id}&to_id={$author_id}&from_id={$giver_id}&hash={$hash}&sid={$this->sid}";
			self::request('GET', $remove_url);

			$crawler = self::request('GET', "index.php?sid={$this->sid}");
			$toplist_text = $crawler->filter('.stat-block.thanks-list')->count() ? $crawler->filter('.stat-block.thanks-list')->text() : '';
			$this->assertStringNotContainsString($author_name, $toplist_text);
		}
		finally
		{
			$this->logout();
			$this->set_config_value('thanks_top_number', $old_top_number);
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_profile_info()
	{
		$this->login();

		// Test if user1 profile info displayed
		$crawler = self::request('GET', "memberlist.php?mode=viewprofile&un=user1");

		// With the modal enabled the counters are shown in the User statistics block.
		$stats = $crawler->filter('div[class="panel bg2"] dl.details dd.thanks-profile-stats');
		$this->assertCount(1, $stats);
		$stat_labels = $crawler->filter('div[class="panel bg2"] dl.details dt')->each(function ($node) {
			return trim($node->text());
		});
		$this->assertContains(html_entity_decode($this->lang('GRATITUDES')) . ':', $stat_labels);
		$this->assertStringContainsString(html_entity_decode($this->lang('GIVEN')) . ': 1 time', $stats->text());
		$this->assertStringContainsString(html_entity_decode($this->lang('RECEIVED')) . ': 4 times', $stats->text());
		$this->assertCount(2, $stats->filter('a[data-thanks-modal][href*="/thankslist/profile/"]'));

		// The standalone thanks panel is only used when the modal is disabled.
		$headings = $crawler->filter('h3')->each(function ($node) {
			return trim($node->text());
		});
		$this->assertNotContains(html_entity_decode($this->lang('GRATITUDES')), $headings);

		// The clear actions live in the modal, not on the profile page.
		$this->assertCount(0, $crawler->filter('a[href*="list_thanks="]'));
		$this->assertCount(1, $crawler->filter('#thanks-modal'));
	}

	public function test_profile_thanks_modal_endpoint()
	{
		$this->login();
		$this->get_db();

		$user1_id = (int) key($this->user_exists('user1'));
		$this->assertGreaterThan(0, $user1_id);

		// Received thanks are listed with the users who thanked the profile owner.
		$data = $this->request_profile_data($user1_id, false);
		$this->assertSame(4, (int) $data['total']);
		$this->assertSame(html_entity_decode($this->lang('RECEIVED')), $data['title']);
		$this->assertFalse($data['has_more']);
		$this->assertStringContainsString('thanks-modal-user', $data['html']);
		$this->assertStringContainsString('for post', $data['html']);
		$this->assertTrue($data['can_clear']);
		$this->assertStringContainsString('list_thanks=receive', $data['clear_url']);

		// Given thanks are listed with the users the profile owner thanked.
		$data = $this->request_profile_data($user1_id, true);
		$this->assertSame(1, (int) $data['total']);
		$this->assertSame(html_entity_decode($this->lang('GIVEN')), $data['title']);

		// Without AJAX the same URL renders a paginated fallback page.
		$crawler = self::request('GET', "app.php/thankslist/profile/{$user1_id}/false");
		$this->assertStringContainsString(html_entity_decode($this->lang('RECEIVED')), $crawler->filter('h2')->text());
		$this->assertCount(4, $crawler->filter('.thanks-modal-users > .thanks-modal-user'));

		// The modal loads the list in pages.
		$old_per_page = $this->get_config_value('thanks_modal_per_page');
		$this->set_config_value('thanks_modal_per_page', 1);

		try
		{
			$data = $this->request_profile_data($user1_id, false);
			$this->assertTrue($data['has_more']);
			$this->assertSame(1, (int) $data['next_start']);
		}
		finally
		{
			$this->set_config_value('thanks_modal_per_page', $old_per_page);
		}
	}

	public function test_classic_modal_without_count()
	{
		$this->get_db();

		$old_style = $this->get_config_value('thanks_display_style');
		$old_count = $this->get_config_value('thanks_show_count');
		$old_modal = $this->get_config_value('thanks_list_modal');

		$this->set_config_value('thanks_display_style', 'classic');
		$this->set_config_value('thanks_show_count', 0);
		$this->set_config_value('thanks_list_modal', 1);

		try
		{
			$this->login('user1');

			$sql = 'SELECT p.post_id, p.topic_id
				FROM ' . POSTS_TABLE . ' p
				WHERE p.forum_id = 2
					AND EXISTS (
						SELECT 1
						FROM phpbb_thanks t
						WHERE t.post_id = p.post_id
					)
				ORDER BY p.post_id DESC';
			$result = $this->db->sql_query_limit($sql, 1);
			$post = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);
			$this->assertNotEmpty($post, 'A thanked post is required for the modal availability test.');

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$post['topic_id']}&sid={$this->sid}");

			// The modal stays available even though the thanks count is hidden.
			$this->assertCount(1, $crawler->filter('#thanks-modal'));
			$this->assertGreaterThan(0, $crawler->filter('#list_thanks' . $post['post_id'] . ' a[data-thanks-modal]')->count());
		}
		finally
		{
			$this->set_config_value('thanks_display_style', $old_style);
			$this->set_config_value('thanks_show_count', $old_count);
			$this->set_config_value('thanks_list_modal', $old_modal);
		}
	}

	public function test_profile_inline_list_when_modal_disabled()
	{
		$this->get_db();
		$old = $this->get_config_value('thanks_list_modal');
		$this->set_config_value('thanks_list_modal', 0);

		try
		{
			$this->login();

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&un=user1');

			$this->assertCount(1, $crawler->filter('#show_thanked'));
			$this->assertCount(0, $crawler->filter('dd.thanks-profile-stats'));
			$this->assertCount(0, $crawler->filter('a[data-thanks-modal][href*="thankslist/profile/"]'));
			$this->assertStringContainsString('admin', $crawler->filter('#show_thanked')->text());
			$this->assertCount(1, $crawler->filter('div[class="panel bg1"] a[href*="list_thanks=give"]'));
			$this->assertCount(1, $crawler->filter('div[class="panel bg1"] a[href*="list_thanks=receive"]'));
		}
		finally
		{
			$this->set_config_value('thanks_list_modal', $old);
		}
	}

	public function test_guest_cannot_view_profile_thanks_modal()
	{
		$this->get_db();
		$user1_id = (int) key($this->user_exists('user1'));

		$this->logout();
		$crawler = self::request('GET', "app.php/thankslist/profile/{$user1_id}/false");
		$this->assertGreaterThan(0, $crawler->filter('input[name="username"]')->count(), 'Expected a login form for guest access to the profile thanks list.');
	}

	public function test_remove_thank()
	{
		$this->login();

		$this->get_db();
		$sql = 'SELECT post_id, topic_id FROM ' . POSTS_TABLE . '
			ORDER BY post_id DESC';
		$result = $this->db->sql_query_limit($sql, 1);
		$post = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		$crawler = self::request('GET', "viewtopic.php?f=2&t={$post['topic_id']}&sid={$this->sid}");
		$thanks_button_title = $crawler->filter('a[id="lnk_thanks_post' . $post['post_id'] . '"]')->attr('title');
		$thanks_link = str_replace('./', '', html_entity_decode($crawler->filter('a[id="lnk_thanks_post' . $post['post_id'] . '"]')->attr('href')));
		$badge = $crawler->filter('a[data-thanks-modal][data-post-id="' . $post['post_id'] . '"]');
		$this->assertGreaterThan(0, $badge->count(), 'The thanks count should open the modal.');
		$this->assertStringContainsString('thankslist/post/' . $post['post_id'], $badge->attr('href'));
		$this->assertEquals($this->lang('REMOVE_THANKS') . 'user1', $thanks_button_title);

		// Test thank removal
		$crawler = self::request('GET', $thanks_link);
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$post['topic_id']}&sid={$this->sid}&p={$post['post_id']}#p{$post['post_id']}");
		$thanks_button_title = $crawler->filter('#lnk_thanks_post' . $post['post_id'])->attr('title');
		$this->assertEquals($this->lang('THANK_POST') . 'user1', $thanks_button_title);
	}

	public function test_thanks_are_updated_on_thank_actions()
	{
		$this->get_db();
		$this->login('user1');

		$sql = 'SELECT user_id FROM ' . USERS_TABLE . " WHERE username_clean = 'user1'";
		$result = $this->db->sql_query($sql);
		$user1_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);
		$this->assertGreaterThan(0, $user1_id);

		$post = $this->ensure_unthanked_post($user1_id);
		$this->assertNotEmpty($post, 'No unthanked post found for thanks test.');

		$received_before = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_before = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);

		$hash = $this->get_thanks_link_hash($post['forum_id'], $post['topic_id']);

		$thanks_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&thanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::request('GET', $thanks_url);

		$received_after = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_after = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);

		$remove_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::request('GET', $remove_url);

		$received_removed = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_removed = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);

		$this->assertSame($received_before + 1, $received_after);
		$this->assertSame($given_before + 1, $given_after);
		$this->assertSame($received_before, $received_removed);
		$this->assertSame($given_before, $given_removed);
	}

	public function test_ajax_thanks_updates_counters()
	{
		$this->get_db();
		$this->login('user1');

		$sql = 'SELECT user_id FROM ' . USERS_TABLE . " WHERE username_clean = 'user1'";
		$result = $this->db->sql_query($sql);
		$user1_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);
		$this->assertGreaterThan(0, $user1_id);

		$post = $this->ensure_unthanked_post($user1_id);
		$this->assertNotEmpty($post, 'No unthanked post found for AJAX counters test.');

		$received_before = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_before = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);

		$hash = $this->get_thanks_link_hash($post['forum_id'], $post['topic_id']);

		$thanks_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&thanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		$data = $this->request_ajax_json($thanks_url);

		$this->assertSame('insert', $data['mode']);
		$this->assertSame((int) $post['post_id'], (int) $data['post_id']);
		$this->assertSame((int) $post['poster_id'], (int) $data['to_id']);
		$this->assertSame($user1_id, (int) $data['from_id']);
		$this->assertSame($received_before + 1, (int) $data['received_count']);
		$this->assertArrayHasKey('html_thanks', $data);
		$this->assertArrayHasKey('html_reput', $data);
		$this->assertStringContainsString('list_thanks' . $post['post_id'], $data['html_thanks']);
		$this->assertStringContainsString('div_post_reput' . $post['post_id'], $data['html_reput']);

		$this->assertSame($received_before + 1, $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']));
		$this->assertSame($given_before + 1, $this->get_thanks_count('user_id', $user1_id, $post['forum_id']));

		$remove_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		$data = $this->request_ajax_json($remove_url);

		$this->assertSame('delete', $data['mode']);
		$this->assertSame((int) $post['post_id'], (int) $data['post_id']);
		$this->assertSame((int) $post['poster_id'], (int) $data['to_id']);
		$this->assertSame($user1_id, (int) $data['from_id']);
		$this->assertSame($received_before, (int) $data['received_count']);
		$this->assertSame($received_before, $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']));
		$this->assertSame($given_before, $this->get_thanks_count('user_id', $user1_id, $post['forum_id']));
	}

	public function test_delete_post_removes_thanks()
	{
		$this->get_db();

		$admin_id = (int) key($this->user_exists('admin'));

		$this->login();
		$topic = $this->create_topic(2, 'Delete thanks test ' . uniqid('', true), 'Delete thanks test body');
		$reply = $this->create_post(2, $topic['topic_id'], 'Re: Delete thanks test', 'Delete thanks reply body');

		$this->logout();
		$this->login('user1');
		$user1_id = (int) key($this->user_exists('user1'));

		$received_before = $this->get_thanks_count('poster_id', $admin_id, 2);
		$given_before = $this->get_thanks_count('user_id', $user1_id, 2);

		$hash = $this->get_thanks_link_hash(2, $topic['topic_id']);

		$thanks_url = "viewtopic.php?f=2&t={$topic['topic_id']}&p={$reply['post_id']}&thanks={$reply['post_id']}&to_id={$admin_id}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::request('GET', $thanks_url);

		$this->assertSame($received_before + 1, $this->get_thanks_count('poster_id', $admin_id, 2));
		$this->assertSame($given_before + 1, $this->get_thanks_count('user_id', $user1_id, 2));

		$this->logout();
		$this->login();
		$this->delete_post(2, $reply['post_id']);

		$this->assertSame($received_before, $this->get_thanks_count('poster_id', $admin_id, 2));
		$this->assertSame($given_before, $this->get_thanks_count('user_id', $user1_id, 2));
	}

	public function test_acp_refresh_cleans_invalid_thanks()
	{
		$this->get_db();

		$prefix = 'rf' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$second_giver_name = $prefix . 'g2';

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$second_giver_id = $this->create_registered_user($second_giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$this->set_config_value('flood_interval', 0);

		$topic_id = $post_id = 0;
		$missing_post_id = 16000000;

		try
		{
			$this->login($author_name);
			$topic = $this->create_topic(2, 'Refresh drift topic ' . uniqid('', true), 'Refresh drift body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			// A self-thanks row, two giver rows with a stale forum ID and a row for a missing post.
			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $author_id);
			$this->insert_thanks($post_id, $topic_id, 999999, $author_id, $giver_id);
			$this->insert_thanks($post_id, $topic_id, 999999, $author_id, $second_giver_id);
			$this->insert_thanks($missing_post_id, $topic_id, 2, $author_id, $giver_id);
			$this->purge_cache();

			$this->login();
			$this->admin_login();

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_refresh_module&mode=thanks");
			$form = $crawler->selectButton('Refresh')->form();
			$crawler = self::submit($form);
			$form = $crawler->selectButton('Yes')->form();
			$crawler = self::submit($form);
			$this->assertContainsLang('THANKS_REFRESHED_MSG', $crawler->filter('div[class="successbox"] > p')->text());
			// Two thanks rows were updated for a single post.
			$this->assertSame('2', trim($crawler->filter('dd > span')->eq(0)->text()));

			$this->assertSame(2, $this->get_thanks_count('post_id', $post_id, 2));
			$this->assertSame(0, $this->get_thanks_count('user_id', $author_id, 2));
			$this->assertSame(0, $this->get_thanks_count('post_id', $missing_post_id, 2));

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(2, (int) $data['total']);
			$this->assertStringContainsString($giver_name, $data['html']);
			$this->assertStringContainsString($second_giver_name, $data['html']);

			// Running refresh again is a no-op.
			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_refresh_module&mode=thanks");
			$form = $crawler->selectButton('Refresh')->form();
			$crawler = self::submit($form);
			$form = $crawler->selectButton('Yes')->form();
			$crawler = self::submit($form);
			$this->assertSame('0', trim($crawler->filter('dd > span')->eq(0)->text()));
			$this->assertSame('0', trim($crawler->filter('dd > span')->eq(1)->text()));
			$this->assertSame(2, $this->get_thanks_count('post_id', $post_id, 2));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($missing_post_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $missing_post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_remove_thanks_disabled()
	{
		$this->get_db();
		$old = $this->get_config_value('remove_thanks');
		$this->set_config_value('remove_thanks', 0);

		try
		{
			$this->login('user1');

			$sql = 'SELECT post_id, topic_id FROM ' . POSTS_TABLE . ' WHERE forum_id = 2';
			$result = $this->db->sql_query_limit($sql, 1);
			$post = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id=1&from_id=1&sid={$this->sid}");
			$this->assertContainsLang('DISABLE_REMOVE_THANKS', $crawler->filter('html')->text());
		}
		finally
		{
			$this->set_config_value('remove_thanks', $old);
		}
	}

	public function test_only_first_post()
	{
		$this->get_db();
		$old = $this->get_config_value('thanks_only_first_post');
		$this->set_config_value('thanks_only_first_post', 1);

		try
		{
			$this->login();
			$topic = $this->create_topic(2, 'First post only ' . uniqid('', true), 'First post only body');
			$reply = $this->create_post(2, $topic['topic_id'], 'Re: First post only', 'Reply body');

			$this->logout();
			$this->login('user1');

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
			$buttons = $crawler->filter('a[id^="lnk_thanks_post"]');
			$this->assertCount(1, $buttons);
			$this->assertSame('lnk_thanks_post' . $topic['post_id'], $buttons->attr('id'));

			// The UI hides the button for replies, but the action must also be
			// rejected server-side when requested directly.
			$user1_id = (int) key($this->user_exists('user1'));
			$admin_id = (int) key($this->user_exists('admin'));
			$hash = $this->get_thanks_link_hash(2, $topic['topic_id']);
			$this->assertNotSame('', $hash);

			$thanks_url = "viewtopic.php?f=2&t={$topic['topic_id']}&p={$reply['post_id']}&thanks={$reply['post_id']}&to_id={$admin_id}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
			self::request('GET', $thanks_url);

			$this->assertSame(0, $this->get_thanks_count('post_id', $reply['post_id'], 2));
		}
		finally
		{
			$this->set_config_value('thanks_only_first_post', $old);
		}
	}

	public function test_counters_view_disabled()
	{
		$this->get_db();
		$old = $this->get_config_value('thanks_counters_view');
		$this->set_config_value('thanks_counters_view', 0);

		try
		{
			$this->login('user1');
			$crawler = self::request('GET', 'viewtopic.php?f=2&t=1&sid=' . $this->sid);
			$this->assertCount(0, $crawler->filter('dd[data-user-give-id]'));
		}
		finally
		{
			$this->set_config_value('thanks_counters_view', $old);
		}
	}

	public function test_guest_access_thankslist_toplist()
	{
		$crawler = self::request('GET', 'app.php/thankslist');
		$this->assertGreaterThan(0, $crawler->filter('input[name="username"]')->count(), 'Expected a login form for guest access to thankslist');

		$crawler = self::request('GET', 'app.php/toplist');
		$this->assertGreaterThan(0, $crawler->filter('input[name="username"]')->count(), 'Expected a login form for guest access to toplist');
	}

	public function test_index_thanks_list_link_for_guest_and_user_without_permission()
	{
		$this->get_db();

		$prefix = 'il' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$no_view_name = $prefix . 'n';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$no_view_id = $this->create_registered_user($no_view_name);

		$old_top_number = $this->get_config_value('thanks_top_number');
		$u_view_option = $this->get_acl_option_id('u_viewthanks');
		$topic_id = $post_id = 0;

		try
		{
			$this->login($author_name);
			$topic = $this->create_topic(2, 'Index toplist link topic ' . uniqid('', true), 'Index toplist link body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			$this->set_config_value('thanks_top_number', 100);

			$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
				VALUES (' . $no_view_id . ', 0, ' . $u_view_option . ', 0)';
			$this->db->sql_query($sql);
			$this->clear_user_permissions($no_view_id);
			$this->purge_cache();

			$crawler = self::request('GET', 'index.php');
			$index_link = $crawler->filter('.stat-block.thanks-list > h3 > a');
			$this->assertCount(1, $index_link);
			$this->assertStringContainsString('thankslist', (string) $index_link->attr('href'));
			$this->assertCount(0, $crawler->filter('a[role="menuitem"][href*="thankslist"]'));

			$this->login($no_view_name);
			$crawler = self::request('GET', 'index.php');
			$index_link = $crawler->filter('.stat-block.thanks-list > h3 > a');
			$this->assertCount(1, $index_link);
			$this->assertStringContainsString('thankslist', (string) $index_link->attr('href'));
			$this->assertCount(0, $crawler->filter('a[role="menuitem"][href*="thankslist"]'));
		}
		finally
		{
			if (!empty($this->sid))
			{
				$this->logout();
			}
			$this->set_config_value('thanks_top_number', $old_top_number);

			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . $no_view_id . ' AND forum_id = 0 AND auth_option_id = ' . $u_view_option;
			$this->db->sql_query($sql);
			$this->clear_user_permissions($no_view_id);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_id, $no_view_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_anonymous_cannot_thank_or_remove_thanks()
	{
		$this->get_db();

		$prefix = 'an' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$option_id = $this->get_acl_option_id('f_thanks');
		$old_flood_interval = $this->get_config_value('flood_interval');
		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Anonymous thanks guard ' . uniqid('', true), 'Anonymous thanks guard body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			// Grant f_thanks directly to the anonymous user so only the server-side guard can reject it.
			$this->db->sql_query('INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
				VALUES (' . ANONYMOUS . ', 2, ' . (int) $option_id . ', 1)');
			$this->clear_user_permissions(ANONYMOUS);
			$this->purge_cache();

			$sql = 'SELECT user_form_salt FROM ' . USERS_TABLE . ' WHERE user_id = ' . ANONYMOUS;
			$result = $this->db->sql_query($sql);
			$salt = (string) $this->db->sql_fetchfield('user_form_salt');
			$this->db->sql_freeresult($result);
			$hash = substr(hash_hmac('sha256', 'thanks_for_posts', $salt), 0, 16);

			$thanks_url = "viewtopic.php?f=2&t={$topic_id}&p={$post_id}&thanks={$post_id}&to_id={$author_id}&from_id=" . ANONYMOUS . "&hash={$hash}";
			self::request('GET', $thanks_url);
			$this->assertSame(0, $this->get_thanks_count('post_id', $post_id, 2));

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			$remove_url = "viewtopic.php?f=2&t={$topic_id}&p={$post_id}&rthanks={$post_id}&to_id={$author_id}&from_id=" . ANONYMOUS . "&hash={$hash}";
			$crawler = self::request('GET', $remove_url);
			$this->assertContainsLang('INCORRECT_THANKS', $crawler->filter('html')->text());
			$this->assertSame(1, $this->get_thanks_count('post_id', $post_id, 2));
		}
		finally
		{
			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . ANONYMOUS . ' AND forum_id = 2 AND auth_option_id = ' . (int) $option_id;
			$this->db->sql_query($sql);
			$this->clear_user_permissions(ANONYMOUS);
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_f_thanks_controls_button()
	{
		$this->get_db();

		$user1_id = (int) key($this->user_exists('user1'));
		$option_id = $this->get_acl_option_id('f_thanks');

		$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
			VALUES (' . $user1_id . ', 2, ' . $option_id . ', 0)';
		$this->db->sql_query($sql);
		$this->clear_user_permissions($user1_id);

		try
		{
			$this->login('user1');

			$sql = 'SELECT post_id, topic_id FROM ' . POSTS_TABLE . '
				WHERE forum_id = 2 AND poster_id <> ' . $user1_id;
			$result = $this->db->sql_query_limit($sql, 1);
			$post = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);
			$this->assertNotEmpty($post, 'No post by another user found for f_thanks test.');

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$post['topic_id']}&sid={$this->sid}");
			$this->assertCount(0, $crawler->filter('a[id^="lnk_thanks_post"]'));
		}
		finally
		{
			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . $user1_id . ' AND forum_id = 2 AND auth_option_id = ' . $option_id;
			$this->db->sql_query($sql);
			$this->clear_user_permissions($user1_id);
		}
	}

	public function test_inline_thanks_list_requires_u_viewthanks()
	{
		$this->get_db();

		$prefix = 'la' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$no_view_name = $prefix . 'f';
		$view_only_name = $prefix . 'v';

		$author_id = $this->create_registered_user($author_name, true);
		$giver_id = $this->create_registered_user($giver_name);
		$no_view_id = $this->create_registered_user($no_view_name);
		$view_only_id = $this->create_registered_user($view_only_name);

		$old_style = $this->get_config_value('thanks_display_style');
		$old_postlist = $this->get_config_value('thanks_postlist_view');
		$old_modal = $this->get_config_value('thanks_list_modal');
		$old_count = $this->get_config_value('thanks_show_count');
		$u_view_option = $this->get_acl_option_id('u_viewthanks');
		$f_thanks_option = $this->get_acl_option_id('f_thanks');

		$post_id = $topic_id = 0;

		try
		{
			$this->login($author_name);
			$topic = $this->create_topic(2, 'Inline list permission topic ' . uniqid('', true), 'Inline list permission body');
			$this->logout();
			$post_id = (int) $topic['post_id'];
			$topic_id = (int) $topic['topic_id'];

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);

			$this->set_config_value('thanks_display_style', 'classic');
			$this->set_config_value('thanks_postlist_view', 1);
			$this->set_config_value('thanks_list_modal', 1);
			$this->set_config_value('thanks_show_count', 1);

			// f_thanks without u_viewthanks: names must not be exposed in HTML or AJAX.
			$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
				VALUES (' . $no_view_id . ', 0, ' . $u_view_option . ', 0)';
			$this->db->sql_query($sql);

			// u_viewthanks without f_thanks: the inline list and modal link remain available.
			$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
				VALUES (' . $view_only_id . ', 2, ' . $f_thanks_option . ', 0)';
			$this->db->sql_query($sql);

			$this->clear_user_permissions($no_view_id);
			$this->clear_user_permissions($view_only_id);
			$this->purge_cache();

			$this->login($no_view_name);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$list = $crawler->filter('#list_thanks' . $post_id);
			$this->assertCount(1, $list);
			$this->assertCount(0, $list->filter('.notice'));
			$this->assertStringNotContainsString($giver_name, $list->text());

			$thanks_link = $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]');
			$this->assertCount(1, $thanks_link);
			$link = str_replace('./', '', html_entity_decode($thanks_link->attr('href')));
			$data = $this->request_ajax_json($link);
			$this->assertStringNotContainsString($giver_name, $data['html_thanks']);
			$this->assertStringNotContainsString('class="notice"', $data['html_thanks']);

			$this->logout();
			$this->login($view_only_name);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$list = $crawler->filter('#list_thanks' . $post_id . ' .notice');
			$this->assertCount(1, $list);
			$this->assertStringContainsString($giver_name, $list->text());
			$this->assertCount(1, $list->filter('a[data-thanks-modal]'));
			$this->assertCount(0, $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]'));
		}
		finally
		{
			$this->set_config_value('thanks_display_style', $old_style);
			$this->set_config_value('thanks_postlist_view', $old_postlist);
			$this->set_config_value('thanks_list_modal', $old_modal);
			$this->set_config_value('thanks_show_count', $old_count);

			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . $no_view_id . ' AND forum_id = 0 AND auth_option_id = ' . $u_view_option;
			$this->db->sql_query($sql);
			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . $view_only_id . ' AND forum_id = 2 AND auth_option_id = ' . $f_thanks_option;
			$this->db->sql_query($sql);
			$this->clear_user_permissions($no_view_id);
			$this->clear_user_permissions($view_only_id);

			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_classic_show_count_visible_without_u_viewthanks()
	{
		$this->get_db();

		$prefix = 'cs' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$viewer_name = $prefix . 'v';

		$author_id = $this->create_registered_user($author_name, true);
		$giver_id = $this->create_registered_user($giver_name);
		$viewer_id = $this->create_registered_user($viewer_name);

		$old_style = $this->get_config_value('thanks_display_style');
		$old_count = $this->get_config_value('thanks_show_count');
		$old_postlist = $this->get_config_value('thanks_postlist_view');
		$old_modal = $this->get_config_value('thanks_list_modal');
		$u_view_option = $this->get_acl_option_id('u_viewthanks');

		$post_id = $topic_id = 0;

		try
		{
			$this->login($author_name);
			$topic = $this->create_topic(2, 'Classic count topic ' . uniqid('', true), 'Classic count body');
			$this->logout();
			$post_id = (int) $topic['post_id'];
			$topic_id = (int) $topic['topic_id'];

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);

			$this->set_config_value('thanks_display_style', 'classic');
			$this->set_config_value('thanks_show_count', 1);
			$this->set_config_value('thanks_postlist_view', 0);
			$this->set_config_value('thanks_list_modal', 1);

			$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
				VALUES (' . $viewer_id . ', 0, ' . $u_view_option . ', 0)';
			$this->db->sql_query($sql);
			$this->clear_user_permissions($viewer_id);
			$this->purge_cache();

			// A guest without thanks view permission still sees the public count.
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}");
			$badge = $crawler->filter('.thanks-badge[data-post-id="' . $post_id . '"]');
			$this->assertCount(1, $badge);
			$this->assertSame('1', trim($badge->text()));
			$this->assertCount(0, $crawler->filter('#list_thanks' . $post_id . ' .notice'));

			$this->login($viewer_name);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$badge = $crawler->filter('.thanks-badge[data-post-id="' . $post_id . '"]');
			$this->assertCount(1, $badge);
			$this->assertSame('1', trim($badge->text()));
			$this->assertCount(0, $crawler->filter('#list_thanks' . $post_id . ' .notice'));

			$thanks_link = $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]');
			$this->assertCount(1, $thanks_link);
			$link = str_replace('./', '', html_entity_decode($thanks_link->attr('href')));
			$data = $this->request_ajax_json($link);
			$this->assertSame(2, (int) $data['post_thanks_count']);
			$this->assertTrue($data['s_show_count']);
		}
		finally
		{
			$this->set_config_value('thanks_display_style', $old_style);
			$this->set_config_value('thanks_show_count', $old_count);
			$this->set_config_value('thanks_postlist_view', $old_postlist);
			$this->set_config_value('thanks_list_modal', $old_modal);

			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . $viewer_id . ' AND forum_id = 0 AND auth_option_id = ' . $u_view_option;
			$this->db->sql_query($sql);
			$this->clear_user_permissions($viewer_id);

			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_delete_thanks_rejects_foreign_context_and_hidden_posts()
	{
		$this->get_db();

		$prefix = 'dv' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';

		$author_id = $this->create_registered_user($author_name, true);
		$giver_id = $this->create_registered_user($giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');

		$topic_id = $post_id = $reply_id = $other_topic_id = $other_post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Delete validation topic ' . uniqid('', true), 'Delete validation body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$reply = $this->create_post(2, $topic_id, 'Re: Delete validation', 'Delete validation reply');
			$reply_id = (int) $reply['post_id'];
			$other_topic = $this->create_topic(2, 'Delete validation other ' . uniqid('', true), 'Delete validation other body');
			$other_topic_id = (int) $other_topic['topic_id'];
			$other_post_id = (int) $other_topic['post_id'];
			$this->logout();

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			$this->insert_thanks($reply_id, $topic_id, 2, $author_id, $giver_id);
			$this->purge_cache();

			$this->login($giver_name);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$link = $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]');
			$this->assertCount(1, $link);
			$hash = (string) $this->get_parameter_from_link(html_entity_decode($link->attr('href')), 'hash');
			$this->assertNotSame('', $hash);

			// A post from another topic cannot be removed through the current page.
			$url = "viewtopic.php?f=2&t={$other_topic_id}&p={$other_post_id}&rthanks={$post_id}&to_id={$author_id}&from_id={$giver_id}&hash={$hash}&sid={$this->sid}";
			$crawler = self::request('GET', $url);
			$this->assertContainsLang('INCORRECT_THANKS', $crawler->filter('html')->text());
			$this->assertSame(1, $this->get_thanks_count('post_id', $post_id, 2));

			// Hidden and nonexistent posts behave identically.
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . ' WHERE post_id = ' . $reply_id);
			$this->purge_cache();
			$hidden_url = "viewtopic.php?f=2&t={$topic_id}&p={$post_id}&rthanks={$reply_id}&to_id={$author_id}&from_id={$giver_id}&hash={$hash}&sid={$this->sid}";
			$crawler = self::request('GET', $hidden_url);
			$this->assertContainsLang('INCORRECT_THANKS', $crawler->filter('html')->text());
			$this->assertSame(1, $this->get_thanks_count('post_id', $reply_id, 2));

			$sql = 'SELECT MAX(post_id) AS max_post_id FROM ' . POSTS_TABLE;
			$result = $this->db->sql_query($sql);
			$missing_id = (int) $this->db->sql_fetchfield('max_post_id') + 100000;
			$this->db->sql_freeresult($result);

			$missing_url = "viewtopic.php?f=2&t={$topic_id}&p={$post_id}&rthanks={$missing_id}&to_id={$author_id}&from_id={$giver_id}&hash={$hash}&sid={$this->sid}";
			$crawler = self::request('GET', $missing_url);
			$this->assertContainsLang('INCORRECT_THANKS', $crawler->filter('html')->text());

			$this->assertSame(2, $this->get_thanks_count('poster_id', $author_id, 2));
			$this->assertSame(2, $this->get_thanks_count('user_id', $giver_id, 2));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);

			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			if ($other_topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $other_topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $other_topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_m_thanks_only_moderator_can_clear()
	{
		$this->login('user2');

		$crawler = self::request('GET', "memberlist.php?mode=viewprofile&u=2&list_thanks=give&sid={$this->sid}");
		$this->assertContainsLang('NOT_AUTHORISED', $crawler->filter('html')->text());
	}

	public function test_ajax_disabled_falls_back()
	{
		$this->get_db();
		$old = $this->get_config_value('thanks_ajax_enabled');
		$this->set_config_value('thanks_ajax_enabled', 0);

		try
		{
			$this->login('user1');
			$user1_id = (int) key($this->user_exists('user1'));
			$post = $this->ensure_unthanked_post($user1_id);
			$this->assertNotEmpty($post, 'No unthanked post found for AJAX disabled test.');

			$crawler = self::request('GET', "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&sid={$this->sid}");
			$link = $crawler->filter('a[id="lnk_thanks_post' . $post['post_id'] . '"]');
			$this->assertNull($link->attr('data-ajax'));
		}
		finally
		{
			$this->set_config_value('thanks_ajax_enabled', $old);
		}
	}

	public function test_clear_list_of_thanks_via_profile()
	{
		$this->get_db();

		$user2_id = (int) key($this->user_exists('user2'));

		$given_before = $this->get_thanks_count('user_id', $user2_id, 2);
		$this->assertGreaterThan(0, $given_before, 'user2 should have given thanks before the clear test.');

		$this->login();

		$crawler = self::request('GET', "memberlist.php?mode=viewprofile&u={$user2_id}&list_thanks=give&sid={$this->sid}");
		$form = $crawler->selectButton($this->lang('YES'))->form();
		$crawler = self::submit($form);

		$this->assertSame(0, $this->get_thanks_count('user_id', $user2_id, 2));
	}

	public function test_global_announcement_thanks()
	{
		$this->get_db();
		$old = $this->get_config_value('thanks_global_post');

		try
		{
			$this->set_config_value('thanks_global_post', 0);

			$this->login();
			$this->create_topic(2, 'Global announce ' . uniqid('', true), 'Global announce body', ['topic_type' => POST_GLOBAL]);

			$sql = 'SELECT t.topic_id, t.topic_first_post_id AS post_id, t.topic_poster AS poster_id
				FROM ' . TOPICS_TABLE . ' t
				WHERE t.topic_type = ' . POST_GLOBAL . '
				ORDER BY t.topic_id DESC';
			$result = $this->db->sql_query_limit($sql, 1);
			$global = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);
			$this->assertNotEmpty($global, 'Global announcement was not created.');

			$this->logout();
			$this->login('user1');
			$user1_id = (int) key($this->user_exists('user1'));

			// With thanks_global_post disabled the thanks button is hidden on global announcements.
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$global['topic_id']}&sid={$this->sid}");
			$this->assertCount(0, $crawler->filter('a[id^="lnk_thanks_post"]'));

			// A direct thanks request is rejected while the flag is disabled.
			$direct_url = "viewtopic.php?f=2&t={$global['topic_id']}&p={$global['post_id']}&thanks={$global['post_id']}&to_id={$global['poster_id']}&from_id={$user1_id}&sid={$this->sid}";
			$crawler = self::request('GET', $direct_url);
			$this->assertContainsLang('GLOBAL_INCORRECT_THANKS', $crawler->filter('html')->text());

			// With thanks_global_post enabled the button appears and a thanks can be added.
			$this->set_config_value('thanks_global_post', 1);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$global['topic_id']}&sid={$this->sid}");
			$button = $crawler->filter('#lnk_thanks_post' . $global['post_id']);
			$this->assertGreaterThan(0, $button->count(), 'Thanks button missing for global announcement with thanks_global_post enabled.');

			$received_before = $this->get_thanks_count('poster_id', $global['poster_id'], 2);
			$thanks_link = str_replace('./', '', html_entity_decode($button->attr('href')));
			self::request('GET', $thanks_link);

			$this->assertSame($received_before + 1, $this->get_thanks_count('poster_id', $global['poster_id'], 2));
		}
		finally
		{
			$this->set_config_value('thanks_global_post', $old);
		}
	}

	public function test_viewtopic_marks_thanks_notifications_read_and_clears_email_markers()
	{
		$this->get_db();

		$prefix = 'mr' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$author_id = $this->create_registered_user($author_name);
		$this->create_registered_user($giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Notification markread topic ' . uniqid('', true), 'Notification markread body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$type_id = $this->get_notification_type_id('gfksx.thanksforposts.notification.type.thanks');
			$sql = 'SELECT notification_read
				FROM ' . NOTIFICATIONS_TABLE . '
				WHERE item_id = ' . $post_id . '
					AND user_id = ' . $author_id . '
					AND notification_type_id = ' . $type_id;
			$result = $this->db->sql_query($sql);
			$this->assertSame(0, (int) $this->db->sql_fetchfield('notification_read'));
			$this->db->sql_freeresult($result);

			$this->insert_notification_email($type_id, $post_id, $topic_id, $author_id);
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id));

			$this->login($author_name);
			self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");

			$sql = 'SELECT notification_read
				FROM ' . NOTIFICATIONS_TABLE . '
				WHERE item_id = ' . $post_id . '
					AND user_id = ' . $author_id . '
					AND notification_type_id = ' . $type_id;
			$result = $this->db->sql_query($sql);
			$this->assertSame(1, (int) $this->db->sql_fetchfield('notification_read'));
			$this->db->sql_freeresult($result);
			$this->assertSame(0, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id));
		}
		finally
		{
			if (!empty($this->sid))
			{
				$this->logout();
			}
			$this->set_config_value('flood_interval', $old_flood_interval);
			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
				$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_thanks_notifications_keep_history_on_toggle()
	{
		$this->get_db();

		$prefix = 'nt' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Notification history topic ' . uniqid('', true), 'Notification history body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);

			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame($author_id, (int) $rows[0]['user_id']);
			$this->assertSame([$giver_id], array_map('intval', array_column($rows[0]['notification_data']['thankers'], 'user_id')));

			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks_remove', $rows[1]['notification_type_name']);
			$this->assertSame($author_id, (int) $rows[1]['user_id']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));

			// Re-adding thanks keeps both history entries without duplicating the thanker.
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks_remove', $rows[1]['notification_type_name']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_thanks_notifications_keep_history_on_remove()
	{
		$this->get_db();

		$prefix = 'nk' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_a_name = $prefix . 'ga';
		$giver_b_name = $prefix . 'gb';
		$this->create_registered_user($author_name);
		$giver_a_id = $this->create_registered_user($giver_a_name);
		$giver_b_id = $this->create_registered_user($giver_b_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Notification multi thanker topic ' . uniqid('', true), 'Notification multi thanker body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);

			$this->login($giver_b_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();
			$this->login($giver_a_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));

			// Removing one thanks preserves the historical thanks notification.
			$this->login($giver_a_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks_remove', $rows[1]['notification_type_name']);
			$this->assertSame([$giver_a_id], $this->get_notification_thanker_ids($rows[1]));

			// Re-adding thanks keeps the removal history and does not duplicate the thanker.
			$this->login($giver_a_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks_remove', $rows[1]['notification_type_name']);
			$this->assertSame([$giver_a_id], $this->get_notification_thanker_ids($rows[1]));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_delete_topic_removes_thanks_notifications()
	{
		$this->get_db();

		$prefix = 'nd' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$this->create_registered_user($author_name);
		$this->create_registered_user($giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$topic_id = 0;
		$post_ids = [];

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Notification delete topic ' . uniqid('', true), 'Notification delete body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			$reply = $this->create_post(2, $topic_id, 'Re: Notification delete topic', 'Notification delete reply');
			$post_ids[] = (int) $reply['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . '
				WHERE ' . $this->db->sql_in_set('item_id', $post_ids));

			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_ids[0]));
			// Add and remove thanks on the reply to leave a removal notification.
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_ids[1]));
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_ids[1]));
			$this->logout();

			$rows = $this->get_post_notifications($post_ids);
			$types = array_column($rows, 'notification_type_name');
			$this->assertContains('gfksx.thanksforposts.notification.type.thanks', $types);
			$this->assertContains('gfksx.thanksforposts.notification.type.thanks_remove', $types);

			$thanks_type_ids = $this->get_thanks_notification_type_ids();
			foreach ($post_ids as $post_id)
			{
				foreach ($thanks_type_ids as $type_id)
				{
					$this->insert_notification_email($type_id, $post_id, $topic_id, (int) key($this->user_exists('admin')));
				}
			}
			$this->assertGreaterThan(0, $this->count_rows('phpbb_notification_emails', $this->db->sql_in_set('item_id', $post_ids)));

			$this->login();
			$this->delete_topic($topic_id);
			$topic_id = 0;

			$this->assertCount(0, $this->get_post_notifications($post_ids));
			$this->assertSame(0, $this->count_rows('phpbb_notification_emails', $this->db->sql_in_set('item_id', $post_ids)));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			if (count($post_ids))
			{
				$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . '
					WHERE ' . $this->db->sql_in_set('item_id', $post_ids));
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_clear_list_keeps_thanks_notifications()
	{
		$this->get_db();

		$prefix = 'nc' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_a_name = $prefix . 'ga';
		$giver_b_name = $prefix . 'gb';
		$this->create_registered_user($author_name);
		$giver_a_id = $this->create_registered_user($giver_a_name);
		$giver_b_id = $this->create_registered_user($giver_b_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Notification clear topic ' . uniqid('', true), 'Notification clear body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);

			foreach ([$giver_b_name, $giver_a_name] as $giver_name)
			{
				$this->login($giver_name);
				self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
				$this->logout();
			}

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));

			// Clearing given thanks keeps the historical notification data intact.
			foreach ([$giver_a_id, $giver_b_id] as $giver_id)
			{
				$this->login();
				$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $giver_id . '&list_thanks=give&sid=' . $this->sid);
				$form = $crawler->selectButton($this->lang('YES'))->form();
				self::submit($form);
				$this->logout();

				$rows = $this->get_post_notifications($post_id);
				$this->assertCount(1, $rows);
				$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
				$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));
			}

			// Re-adding thanks does not duplicate history, and clearing the post keeps it too.
			$this->login($giver_a_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$this->login();
			$crawler = self::request('GET', 'viewtopic.php?f=2&t=' . $topic_id . '&p=' . $post_id . '&list_thanks=post&sid=' . $this->sid);
			$form = $crawler->selectButton($this->lang('YES'))->form();
			self::submit($form);
			$this->logout();

			$this->assertSame(0, $this->get_thanks_count('post_id', $post_id, 2));
			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
				$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_thanks_toggle_keeps_notification_emails_and_history()
	{
		$this->get_db();

		$prefix = 'ne' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$topic_id = $post_id = 0;
		$thanks_type = 'gfksx.thanksforposts.notification.type.thanks';
		$remove_type = 'gfksx.thanksforposts.notification.type.thanks_remove';

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Notification email toggle ' . uniqid('', true), 'Notification email toggle body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			$thanks_type_id = $this->get_notification_type_id($thanks_type);
			$remove_type_id = $this->get_notification_type_id($remove_type);

			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame($thanks_type, $rows[0]['notification_type_name']);
			$this->insert_notification_email($thanks_type_id, $post_id, $topic_id, $author_id);
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $thanks_type_id));

			// Removing the last thanks keeps both history notifications and the email marker.
			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($thanks_type, $rows[0]['notification_type_name']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame($remove_type, $rows[1]['notification_type_name']);
			$this->assertSame($author_id, (int) $rows[1]['user_id']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $thanks_type_id));

			$this->insert_notification_email($remove_type_id, $post_id, $topic_id, $author_id);
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $remove_type_id));

			// Thanking again keeps the removal marker and does not duplicate history.
			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($thanks_type, $rows[0]['notification_type_name']);
			$this->assertSame($author_id, (int) $rows[0]['user_id']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame($remove_type, $rows[1]['notification_type_name']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $thanks_type_id));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $remove_type_id));

			// A subsequent removal keeps the existing history rows as well.
			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($remove_type, $rows[1]['notification_type_name']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));
			$this->assertSame(2, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_id], $post_id ? [$post_id] : []);
		}
	}
}
