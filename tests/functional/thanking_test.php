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

/**
 * @group functional
 */
class thanking_test extends \phpbb_functional_test_case
{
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
		$this->assertStringContainsString($this->lang('CONFIG_UPDATED'), $crawler->filter('.successbox')->text());

		// Now test toplist on index exists
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');
		$crawler = self::request('GET', "index.php?sid={$this->sid}");
		$this->assertStringContainsString($this->lang('REPUT_TOPLIST', 5), $crawler->filter('div[class="stat-block thanks-list"] > h3')->text());

		// From controller test:
		// user1 has: received thanks - 4
		// admin has: received thanks - 1
		$this->assertEquals('user1', $crawler->filter('div[class="stat-block thanks-list"] > p > a')->eq(0)->text());
		$this->assertEquals('admin', $crawler->filter('div[class="stat-block thanks-list"] > p > a')->eq(1)->text());
	}

	public function test_profile_info()
	{
		$this->login();

		// Test if user1 profile info displayed
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');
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

		$user1_id = $this->get_user_id('user1');
		$this->assertGreaterThan(0, $user1_id);

		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

		// Received thanks are listed with the users who thanked the profile owner.
		self::$client->request('GET', self::$root_url . "app.php/thankslist/profile/{$user1_id}/false", [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
		$data = json_decode(self::get_content(), true);
		$this->assertIsArray($data);
		$this->assertSame(4, (int) $data['total']);
		$this->assertSame(html_entity_decode($this->lang('RECEIVED')), $data['title']);
		$this->assertFalse($data['has_more']);
		$this->assertStringContainsString('thanks-modal-user', $data['html']);
		$this->assertStringContainsString('for post', $data['html']);
		$this->assertTrue($data['can_clear']);
		$this->assertStringContainsString('list_thanks=receive', $data['clear_url']);

		// Given thanks are listed with the users the profile owner thanked.
		self::$client->request('GET', self::$root_url . "app.php/thankslist/profile/{$user1_id}/true", [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
		$data = json_decode(self::get_content(), true);
		$this->assertIsArray($data);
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
			self::$client->request('GET', self::$root_url . "app.php/thankslist/profile/{$user1_id}/false", [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
			$data = json_decode(self::get_content(), true);
			$this->assertIsArray($data);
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
			$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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
		$user1_id = $this->get_user_id('user1');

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

		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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

	public function test_stats_are_updated_on_thank_actions()
	{
		$this->get_db();
		$this->login('user1');

		$sql = 'SELECT user_id FROM ' . USERS_TABLE . " WHERE username_clean = 'user1'";
		$result = $this->db->sql_query($sql);
		$user1_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);
		$this->assertGreaterThan(0, $user1_id);

		$post = $this->ensure_unthanked_post($user1_id);
		$this->assertNotEmpty($post, 'No unthanked post found for stats test.');

		$received_before = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_before = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);

		$hash = $this->get_thanks_link_hash($post['forum_id'], $post['topic_id']);

		$thanks_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&thanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::request('GET', $thanks_url);

		$received_after = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_after = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);
		$poster_stats_after = $this->get_stats_row($post['poster_id'], $post['forum_id']);
		$giver_stats_after = $this->get_stats_row($user1_id, $post['forum_id']);

		$remove_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::request('GET', $remove_url);

		$received_removed = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_removed = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);
		$poster_stats_removed = $this->get_stats_row($post['poster_id'], $post['forum_id']);
		$giver_stats_removed = $this->get_stats_row($user1_id, $post['forum_id']);

		$this->assertSame($received_before + 1, $received_after);
		$this->assertSame($given_before + 1, $given_after);
		$this->assertSame($received_before + 1, (int) $poster_stats_after['received_count']);
		$this->assertSame($given_before + 1, (int) $giver_stats_after['given_count']);

		$this->assertSame($received_before, $received_removed);
		$this->assertSame($given_before, $given_removed);
		$this->assertSame($received_before, (int) $poster_stats_removed['received_count']);
		$this->assertSame($given_before, (int) $giver_stats_removed['given_count']);
	}

	public function test_ajax_thanks_updates_stats()
	{
		$this->get_db();
		$this->login('user1');

		$sql = 'SELECT user_id FROM ' . USERS_TABLE . " WHERE username_clean = 'user1'";
		$result = $this->db->sql_query($sql);
		$user1_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);
		$this->assertGreaterThan(0, $user1_id);

		$post = $this->ensure_unthanked_post($user1_id);
		$this->assertNotEmpty($post, 'No unthanked post found for AJAX stats test.');

		$received_before = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_before = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);

		$headers = ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'];

		$hash = $this->get_thanks_link_hash($post['forum_id'], $post['topic_id']);

		$thanks_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&thanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::$client->request('GET', self::$root_url . $thanks_url, [], [], $headers);
		$data = json_decode(self::get_content(), true);

		$this->assertIsArray($data, 'AJAX add response is not valid JSON.');
		$this->assertSame('insert', $data['mode']);
		$this->assertSame((int) $post['post_id'], (int) $data['post_id']);
		$this->assertSame((int) $post['poster_id'], (int) $data['to_id']);
		$this->assertSame($user1_id, (int) $data['from_id']);
		$this->assertSame($received_before + 1, (int) $data['received_count']);
		$this->assertArrayHasKey('html_thanks', $data);
		$this->assertArrayHasKey('html_reput', $data);
		$this->assertStringContainsString('list_thanks' . $post['post_id'], $data['html_thanks']);
		$this->assertStringContainsString('div_post_reput' . $post['post_id'], $data['html_reput']);

		$poster_stats_after = $this->get_stats_row($post['poster_id'], $post['forum_id']);
		$giver_stats_after = $this->get_stats_row($user1_id, $post['forum_id']);
		$this->assertSame($received_before + 1, (int) $poster_stats_after['received_count']);
		$this->assertSame($given_before + 1, (int) $giver_stats_after['given_count']);

		$remove_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::$client->request('GET', self::$root_url . $remove_url, [], [], $headers);
		$data = json_decode(self::get_content(), true);

		$this->assertIsArray($data, 'AJAX delete response is not valid JSON.');
		$this->assertSame('delete', $data['mode']);
		$this->assertSame((int) $post['post_id'], (int) $data['post_id']);
		$this->assertSame((int) $post['poster_id'], (int) $data['to_id']);
		$this->assertSame($user1_id, (int) $data['from_id']);
		$this->assertSame($received_before, (int) $data['received_count']);

		$poster_stats_removed = $this->get_stats_row($post['poster_id'], $post['forum_id']);
		$giver_stats_removed = $this->get_stats_row($user1_id, $post['forum_id']);
		$this->assertSame($received_before, (int) $poster_stats_removed['received_count']);
		$this->assertSame($given_before, (int) $giver_stats_removed['given_count']);
	}

	public function test_delete_post_removes_thanks_and_stats()
	{
		$this->get_db();

		$admin_id = $this->get_user_id('admin');

		$this->login();
		$topic = $this->create_topic(2, 'Delete stats test ' . uniqid('', true), 'Delete stats test body');
		$reply = $this->create_post(2, $topic['topic_id'], 'Re: Delete stats test', 'Delete stats reply body');

		$this->logout();
		$this->login('user1');
		$user1_id = $this->get_user_id('user1');

		$received_before = $this->get_thanks_count('poster_id', $admin_id, 2);
		$given_before = $this->get_thanks_count('user_id', $user1_id, 2);

		$hash = $this->get_thanks_link_hash(2, $topic['topic_id']);

		$thanks_url = "viewtopic.php?f=2&t={$topic['topic_id']}&p={$reply['post_id']}&thanks={$reply['post_id']}&to_id={$admin_id}&from_id={$user1_id}&hash={$hash}&sid={$this->sid}";
		self::request('GET', $thanks_url);

		$this->assertSame($received_before + 1, $this->get_thanks_count('poster_id', $admin_id, 2));
		$this->assertSame($given_before + 1, $this->get_thanks_count('user_id', $user1_id, 2));
		$this->assertSame($received_before + 1, (int) $this->get_stats_row($admin_id, 2)['received_count']);

		$this->logout();
		$this->login();
		$this->delete_post(2, $reply['post_id']);

		$this->assertSame($received_before, $this->get_thanks_count('poster_id', $admin_id, 2));
		$this->assertSame($given_before, $this->get_thanks_count('user_id', $user1_id, 2));
		$this->assertSame($received_before, (int) $this->get_stats_row($admin_id, 2)['received_count']);
	}

	public function test_acp_refresh_rebuilds_stats_after_drift()
	{
		$this->get_db();

		$user1_id = $this->get_user_id('user1');
		$stats_before = $this->get_stats_row($user1_id, 2);

		$sql = 'UPDATE phpbb_thanks_stats
			SET received_count = received_count + 100
			WHERE user_id = ' . $user1_id . ' AND forum_id = 2';
		$this->db->sql_query($sql);

		$this->login();
		$this->admin_login();
		$this->add_lang_ext('gfksx/thanksforposts', 'info_acp_thanks');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_refresh_module&mode=thanks");
		$form = $crawler->selectButton('Refresh')->form();
		$crawler = self::submit($form);
		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);
		$this->assertStringContainsString($this->lang('THANKS_REFRESHED_MSG'), $crawler->filter('div[class="successbox"] > p')->text());

		$this->assertSame((int) $stats_before['received_count'], (int) $this->get_stats_row($user1_id, 2)['received_count']);
	}

	public function test_remove_thanks_disabled()
	{
		$this->get_db();
		$old = $this->get_config_value('remove_thanks');
		$this->set_config_value('remove_thanks', 0);

		try
		{
			$this->login('user1');
			$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

			$sql = 'SELECT post_id, topic_id FROM ' . POSTS_TABLE . ' WHERE forum_id = 2';
			$result = $this->db->sql_query_limit($sql, 1);
			$post = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);

			$crawler = self::request('GET', "viewtopic.php?f=2&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id=1&from_id=1&sid={$this->sid}");
			$this->assertStringContainsString($this->lang('DISABLE_REMOVE_THANKS'), $crawler->filter('html')->text());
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
			$user1_id = $this->get_user_id('user1');
			$admin_id = $this->get_user_id('admin');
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

	public function test_f_thanks_controls_button()
	{
		$this->get_db();

		$user1_id = $this->get_user_id('user1');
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

	public function test_m_thanks_only_moderator_can_clear()
	{
		$this->login('user2');

		$crawler = self::request('GET', "memberlist.php?mode=viewprofile&u=2&list_thanks=give&sid={$this->sid}");
		$this->assertStringContainsString($this->lang('NOT_AUTHORISED'), $crawler->filter('html')->text());
	}

	public function test_ajax_disabled_falls_back()
	{
		$this->get_db();
		$old = $this->get_config_value('thanks_ajax_enabled');
		$this->set_config_value('thanks_ajax_enabled', 0);

		try
		{
			$this->login('user1');
			$user1_id = $this->get_user_id('user1');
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

		$user2_id = $this->get_user_id('user2');

		$given_before = $this->get_thanks_count('user_id', $user2_id, 2);
		$this->assertGreaterThan(0, $given_before, 'user2 should have given thanks before the clear test.');

		$this->login();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

		$crawler = self::request('GET', "memberlist.php?mode=viewprofile&u={$user2_id}&list_thanks=give&sid={$this->sid}");
		$form = $crawler->selectButton($this->lang('YES'))->form();
		$crawler = self::submit($form);

		$this->assertSame(0, $this->get_thanks_count('user_id', $user2_id, 2));
		$this->assertSame(0, (int) $this->get_stats_row($user2_id, 2)['given_count']);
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
			$user1_id = $this->get_user_id('user1');
			$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

			// With thanks_global_post disabled the thanks button is hidden on global announcements.
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$global['topic_id']}&sid={$this->sid}");
			$this->assertCount(0, $crawler->filter('a[id^="lnk_thanks_post"]'));

			// A direct thanks request is rejected while the flag is disabled.
			$direct_url = "viewtopic.php?f=2&t={$global['topic_id']}&p={$global['post_id']}&thanks={$global['post_id']}&to_id={$global['poster_id']}&from_id={$user1_id}&sid={$this->sid}";
			$crawler = self::request('GET', $direct_url);
			$this->assertStringContainsString($this->lang('GLOBAL_INCORRECT_THANKS'), $crawler->filter('html')->text());

			// With thanks_global_post enabled the button appears and a thanks can be added.
			$this->set_config_value('thanks_global_post', 1);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$global['topic_id']}&sid={$this->sid}");
			$button = $crawler->filter('#lnk_thanks_post' . $global['post_id']);
			$this->assertGreaterThan(0, $button->count(), 'Thanks button missing for global announcement with thanks_global_post enabled.');

			$received_before = $this->get_thanks_count('poster_id', $global['poster_id'], 2);
			$thanks_link = str_replace('./', '', html_entity_decode($button->attr('href')));
			self::request('GET', $thanks_link);

			$this->assertSame($received_before + 1, $this->get_thanks_count('poster_id', $global['poster_id'], 2));
			$this->assertSame($received_before + 1, (int) $this->get_stats_row($global['poster_id'], 2)['received_count']);
		}
		finally
		{
			$this->set_config_value('thanks_global_post', $old);
		}
	}

	public function test_stats_table_matches_thanks_table()
	{
		$this->get_db();

		$sql = 'SELECT user_id, forum_id, SUM(received_count) AS received_count, SUM(given_count) AS given_count
			FROM (
				SELECT poster_id AS user_id, forum_id, COUNT(*) AS received_count, 0 AS given_count
				FROM phpbb_thanks
				GROUP BY poster_id, forum_id
				UNION ALL
				SELECT user_id, forum_id, 0 AS received_count, COUNT(*) AS given_count
				FROM phpbb_thanks
				GROUP BY user_id, forum_id
			) thanks_stats_data
			GROUP BY user_id, forum_id
			HAVING SUM(received_count) > 0 OR SUM(given_count) > 0
			ORDER BY user_id, forum_id';
		$result = $this->db->sql_query($sql);

		$expected = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$key = (int) $row['user_id'] . ':' . (int) $row['forum_id'];
			$expected[$key] = [
				'received_count'	=> (int) $row['received_count'],
				'given_count'		=> (int) $row['given_count'],
			];
		}
		$this->db->sql_freeresult($result);

		$sql = 'SELECT user_id, forum_id, received_count, given_count
			FROM phpbb_thanks_stats
			WHERE received_count > 0 OR given_count > 0
			ORDER BY user_id, forum_id';
		$result = $this->db->sql_query($sql);

		$actual = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$key = (int) $row['user_id'] . ':' . (int) $row['forum_id'];
			$actual[$key] = [
				'received_count'	=> (int) $row['received_count'],
				'given_count'		=> (int) $row['given_count'],
			];
		}
		$this->db->sql_freeresult($result);

		$this->assertSame($expected, $actual);
	}

	private function ensure_unthanked_post($user_id)
	{
		// Look for an existing post in forum 2 by another user that user1 has not thanked yet.
		$sql = 'SELECT p.post_id, p.topic_id, p.poster_id, p.forum_id
			FROM ' . POSTS_TABLE . ' p
			WHERE p.forum_id = 2
				AND p.poster_id <> ' . (int) $user_id . '
				AND NOT EXISTS (
					SELECT 1
					FROM phpbb_thanks t
					WHERE t.post_id = p.post_id
						AND t.user_id = ' . (int) $user_id . '
				)';
		$result = $this->db->sql_query_limit($sql, 1);
		$post = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if ($post)
		{
			return $post;
		}

		// No existing post left to thank: create one as admin, then thank it as user1.
		$this->logout();
		$this->login();
		$topic = $this->create_topic(2, 'Thanks stats test ' . uniqid('', true), 'Thanks stats test body');
		$this->logout();
		$this->login('user1');

		$sql = 'SELECT p.post_id, p.topic_id, p.poster_id, p.forum_id
			FROM ' . POSTS_TABLE . ' p
			WHERE p.post_id = ' . (int) $topic['post_id'];
		$result = $this->db->sql_query($sql);
		$post = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $post;
	}

	private function get_thanks_link_hash($forum_id, $topic_id)
	{
		// The link hash is generated per user, so reuse it from a rendered thanks button.
		$crawler = self::request('GET', "viewtopic.php?f={$forum_id}&t={$topic_id}&sid={$this->sid}");
		$link = $crawler->filter('a[id^="lnk_thanks_post"]')->first();

		if (!$link->count())
		{
			return '';
		}

		$query = parse_url(html_entity_decode($link->attr('href')), PHP_URL_QUERY);
		parse_str($query, $params);

		return isset($params['hash']) ? (string) $params['hash'] : '';
	}

	private function get_user_id($username)
	{
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . "
			WHERE username_clean = '" . $this->db->sql_escape($username) . "'";
		$result = $this->db->sql_query($sql);
		$user_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);

		return $user_id;
	}

	private function get_acl_option_id($option)
	{
		$sql = 'SELECT auth_option_id
			FROM ' . ACL_OPTIONS_TABLE . "
			WHERE auth_option = '" . $this->db->sql_escape($option) . "'";
		$result = $this->db->sql_query($sql);
		$option_id = (int) $this->db->sql_fetchfield('auth_option_id');
		$this->db->sql_freeresult($result);

		return $option_id;
	}

	private function clear_user_permissions($user_id)
	{
		// phpBB caches a user's resolved permissions in the user_permissions
		// column of the users table. Clear it so the next request recomputes
		// them from the (possibly changed) ACL tables.
		$sql = 'UPDATE ' . USERS_TABLE . "
			SET user_permissions = '', user_perm_from = 0
			WHERE user_id = " . (int) $user_id;
		$this->db->sql_query($sql);
	}

	private function get_config_value($name)
	{
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$result = $this->db->sql_query($sql);
		$value = $this->db->sql_fetchfield('config_value');
		$this->db->sql_freeresult($result);

		return $value;
	}

	private function set_config_value($name, $value)
	{
		$sql = 'UPDATE ' . CONFIG_TABLE . "
			SET config_value = '" . $this->db->sql_escape((string) $value) . "'
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$this->db->sql_query($sql);

		// phpBB caches non-dynamic config values in the file cache, so a direct
		// DB update is not picked up by subsequent HTTP requests unless the cache
		// is purged.
		$this->purge_cache();
	}

	private function get_thanks_count($field, $user_id, $forum_id)
	{
		$sql = 'SELECT COUNT(*) AS thanks_count
			FROM phpbb_thanks
			WHERE ' . $field . ' = ' . (int) $user_id . '
				AND forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$count = (int) $this->db->sql_fetchfield('thanks_count');
		$this->db->sql_freeresult($result);

		return $count;
	}

	private function get_stats_row($user_id, $forum_id)
	{
		$sql = 'SELECT received_count, given_count
			FROM phpbb_thanks_stats
			WHERE user_id = ' . (int) $user_id . '
				AND forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $row ?: [
			'received_count'	=> 0,
			'given_count'		=> 0,
		];
	}
}
