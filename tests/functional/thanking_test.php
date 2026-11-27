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

		$this->assertStringContainsString($this->lang('GRATITUDES'), $crawler->filter('div[class="panel bg1"] > div > h3')->text());
		$this->assertStringContainsString(html_entity_decode($this->lang('RECEIVED')) . ': 4 times', $crawler->filter('div[class="panel bg1"] > div > div[class="column2"] > dl > dt')->text());
		$this->assertStringContainsString($this->lang('THANKS_LIST'), $crawler->filter('div[class="panel bg1"] > div > div[class="column2"] > dl > dd > a')->text());
		$this->assertStringContainsString('./memberlist.php?mode=viewprofile&u=2', $crawler->filter('div[id="show_thanked"] > span > a')->attr('href'));
		$this->assertStringContainsString('admin', $crawler->filter('div[id="show_thanked"] > span > a')->text());
		$this->assertStringContainsString($this->lang('FOR_MESSAGE'), $crawler->filter('div[id="show_thanked"] > span > a')->eq(1)->text());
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
		$this->assertStringContainsString($this->lang('THANK_TEXT_1'), $crawler->filter('div[id="list_thanks' . $post['post_id'] . '"]')->text());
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

		$thanks_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&thanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&sid={$this->sid}";
		self::request('GET', $thanks_url);

		$received_after = $this->get_thanks_count('poster_id', $post['poster_id'], $post['forum_id']);
		$given_after = $this->get_thanks_count('user_id', $user1_id, $post['forum_id']);
		$poster_stats_after = $this->get_stats_row($post['poster_id'], $post['forum_id']);
		$giver_stats_after = $this->get_stats_row($user1_id, $post['forum_id']);

		$remove_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&sid={$this->sid}";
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

		$thanks_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&thanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&sid={$this->sid}";
		self::$client->request('GET', self::$root_url . $thanks_url, [], [], $headers);
		$data = json_decode(self::get_content(), true);

		$this->assertIsArray($data, 'AJAX add response is not valid JSON.');
		$this->assertSame('insert', $data['mode']);
		$this->assertSame((int) $post['post_id'], (int) $data['post_id']);
		$this->assertSame((int) $post['poster_id'], (int) $data['to_id']);
		$this->assertSame($user1_id, (int) $data['from_id']);
		$this->assertSame($received_before + 1, (int) $data['received_count']);

		$poster_stats_after = $this->get_stats_row($post['poster_id'], $post['forum_id']);
		$giver_stats_after = $this->get_stats_row($user1_id, $post['forum_id']);
		$this->assertSame($received_before + 1, (int) $poster_stats_after['received_count']);
		$this->assertSame($given_before + 1, (int) $giver_stats_after['given_count']);

		$remove_url = "viewtopic.php?f={$post['forum_id']}&t={$post['topic_id']}&p={$post['post_id']}&rthanks={$post['post_id']}&to_id={$post['poster_id']}&from_id={$user1_id}&sid={$this->sid}";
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
