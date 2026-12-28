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

namespace gfksx\thanksforposts\tests\functional;

require_once __DIR__ . '/base.php';

/**
 * @group functional
 */
class pagination_test extends thanksforposts_functional_test_case
{
	public function test_thankslist_pagination_and_sorting()
	{
		$this->get_db();

		$old_topics_per_page = $this->get_config_value('topics_per_page');
		$saved_thanks = $this->fetch_all('phpbb_thanks');
		$prefix = 'pg' . substr(uniqid(), -5);
		$stats_users = [];
		$user_ids = [];
		$receiver_ids = [];
		$giver_ids = [];
		$post_ids = [];
		$topic_id = 0;

		try
		{
			$this->db->sql_query('DELETE FROM phpbb_thanks');
			$received_counts = [12, 9, 8, 7, 5, 3, 1];
			for ($i = 0; $i < count($received_counts); $i++)
			{
				$username = $prefix . 'r' . $i;
				$user_id = (int) $this->create_user($username);
				$receiver_ids[] = $user_id;
				$user_ids[] = $user_id;
				$stats_users[] = [
					'username'	=> $username,
					'id'		=> $user_id,
					'received'	=> $received_counts[$i],
					'givens'	=> 0,
				];
			}

			for ($i = 0; $i < 45; $i++)
			{
				$username = $prefix . 'g' . $i;
				$user_id = (int) $this->create_user($username);
				$giver_ids[] = $user_id;
				$user_ids[] = $user_id;
				$stats_users[] = [
					'username'	=> $username,
					'id'		=> $user_id,
					'received'	=> 0,
					'givens'	=> 1,
				];
			}

			$this->login();
			$topic = $this->create_topic(2, $prefix . ' pagination topic', 'Pagination topic body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			for ($i = 1; $i < count($receiver_ids); $i++)
			{
				$post = $this->create_post(2, $topic_id, $prefix . ' pagination post ' . $i, 'Pagination post body ' . $i);
				$post_ids[] = (int) $post['post_id'];
			}

			foreach ($receiver_ids as $i => $receiver_id)
			{
				$this->db->sql_query('UPDATE ' . POSTS_TABLE . '
					SET poster_id = ' . (int) $receiver_id . '
					WHERE post_id = ' . (int) $post_ids[$i]);
			}

			$giver_index = 0;
			foreach ($receiver_ids as $i => $receiver_id)
			{
				for ($j = 0; $j < $received_counts[$i]; $j++)
				{
					$this->insert_thanks((int) $post_ids[$i], $topic_id, 2, $receiver_id, $giver_ids[$giver_index++]);
				}
			}

			$this->set_config_value('topics_per_page', 25);
			$this->purge_cache();

			$sort_cases = [
				['sk' => 'e', 'sd' => 'd'],
				['sk' => 'e', 'sd' => 'a'],
				['sk' => 'f', 'sd' => 'd'],
				['sk' => 'f', 'sd' => 'a'],
			];

			foreach ($sort_cases as $sort)
			{
				$expected = $this->sort_stats_users($stats_users, $sort['sk'], $sort['sd']);
				$expected_names = array_column($expected, 'username');

				$actual_names = [];
				$page_sizes = [25, 25, 2];
				foreach ($page_sizes as $page_index => $page_size)
				{
					$crawler = self::request('GET', 'app.php/thankslist?' . http_build_query([
						'sk'		=> $sort['sk'],
						'sd'		=> $sort['sd'],
						'start'		=> $page_index * 25,
					]));
					$page_names = $this->get_thankslist_usernames($crawler);
					$this->assertCount($page_size, $page_names, 'Unexpected rows count on page ' . $page_index . ' for ' . $sort['sk'] . $sort['sd']);
					$actual_names = array_merge($actual_names, $page_names);
				}

				$this->assertSame($expected_names, $actual_names, 'Unexpected order for ' . $sort['sk'] . $sort['sd']);
				$this->assertCount(count($expected_names), array_unique($actual_names), 'Duplicate or missing users for ' . $sort['sk'] . $sort['sd']);
			}

			$expected_default = array_column($this->sort_stats_users($stats_users, 'e', 'd'), 'username');
			$crawler = self::request('GET', 'app.php/thankslist?start=999');
			$last_page_names = $this->get_thankslist_usernames($crawler);
			$this->assertCount(2, $last_page_names);
			$this->assertSame(array_slice($expected_default, 50), $last_page_names);

			$crawler = self::request('GET', 'app.php/thankslist?top=-5');
			$this->assertCount(25, $this->get_thankslist_usernames($crawler));
			$this->assertStringNotContainsString('-5', $crawler->filter('div.pagination')->text());
		}
		finally
		{
			$this->set_config_value('topics_per_page', $old_topics_per_page);
			if (count($post_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
			}
			if (count($user_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks
					WHERE ' . $this->db->sql_in_set('user_id', $user_ids) . '
						OR ' . $this->db->sql_in_set('poster_id', $user_ids));
			}
			foreach ($saved_thanks as $thanks_row)
			{
				$this->db->sql_query('INSERT INTO phpbb_thanks ' . $this->db->sql_build_array('INSERT', $thanks_row));
			}
			$this->purge_cache();
		}
	}

	public function test_givens_pagination_stable_order()
	{
		$this->get_db();

		$old_posts_per_page = $this->get_config_value('posts_per_page');
		$prefix = 'pg' . substr(uniqid(), -5);
		$giver_id = (int) $this->create_user($prefix . 'giver');
		$topic_id = 0;
		$post_ids = [];
		$posts = [];

		try
		{
			$this->login();
			$author_id = $this->get_user_id('admin');

			$first_subject = $prefix . ' topic';
			$topic = $this->create_topic(2, $first_subject, 'Pagination topic body');
			$topic_id = (int) $topic['topic_id'];
			$posts[] = ['post_id' => (int) $topic['post_id'], 'subject' => $first_subject];
			$post_ids[] = (int) $topic['post_id'];

			for ($i = 1; $i < 7; $i++)
			{
				$subject = $prefix . ' post ' . $i;
				$post = $this->create_post(2, $topic_id, $subject, 'Pagination post body ' . $i);
				$posts[] = ['post_id' => (int) $post['post_id'], 'subject' => $subject];
				$post_ids[] = (int) $post['post_id'];
			}

			$this->db->sql_query('UPDATE phpbb_posts
				SET post_time = 1700000000
				WHERE ' . $this->db->sql_in_set('post_id', $post_ids));

			foreach ($post_ids as $post_id)
			{
				$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			}

			usort($posts, function ($a, $b) {
				return $b['post_id'] <=> $a['post_id'];
			});
			$expected_subjects = array_column($posts, 'subject');

			$this->set_config_value('posts_per_page', 3);
			$this->purge_cache();

			$actual_subjects = [];
			foreach ([3, 3, 1] as $page_index => $page_size)
			{
				$crawler = self::request('GET', 'app.php/thankslist/givens/' . $giver_id . '/true?' . http_build_query([
					'start'	=> $page_index * 3,
				]));
				$this->assertStringContainsString('Search found 7 matches', $crawler->filter('h2')->text());

				$page_subjects = $this->get_givens_subjects($crawler);
				$this->assertCount($page_size, $page_subjects, 'Unexpected givens rows count on page ' . $page_index);
				$actual_subjects = array_merge($actual_subjects, $page_subjects);
			}

			$this->assertSame($expected_subjects, $actual_subjects);
			$this->assertCount(count($expected_subjects), array_unique($actual_subjects));

			// Out-of-range starts are clamped to the last page with results.
			foreach (['6', '7', '999', '-5'] as $start)
			{
				$crawler = self::request('GET', 'app.php/thankslist/givens/' . $giver_id . '/true?' . http_build_query([
					'start'	=> $start,
				]));
				$html = $crawler->filter('h2')->text();
				$this->assertStringContainsString('Search found 7 matches', $html);
				$page_subjects = $this->get_givens_subjects($crawler);
				$expected_page = ($start === '-5') ? array_slice($expected_subjects, 0, 3) : array_slice($expected_subjects, 6, 1);
				$this->assertSame($expected_page, $page_subjects);
			}
		}
		finally
		{
			$this->set_config_value('posts_per_page', $old_posts_per_page);
			if ($giver_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE user_id = ' . (int) $giver_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_modal_lists_validate_start_and_tie_order()
	{
		$this->get_db();

		$old_per_page = $this->get_config_value('thanks_modal_per_page');
		$old_flood_interval = $this->get_config_value('flood_interval');
		$prefix = 'pm' . substr(uniqid(), -5);
		$author_name = $prefix . 'a';
		$author_id = $this->create_registered_user($author_name, true);
		$giver_ids = [];
		$giver_names = [];
		for ($i = 0; $i < 4; $i++)
		{
			$giver_names[] = $prefix . 'g' . $i;
			$giver_ids[] = $this->create_registered_user($giver_names[$i]);
		}
		$topic_id = $post_id = 0;
		$time = 1700001234;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('thanks_modal_per_page', 2);

			$this->login($author_name);
			$topic = $this->create_topic(2, $prefix . ' modal start topic', 'Modal start body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			foreach ($giver_ids as $giver_id)
			{
				$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			}
			$this->db->sql_query('UPDATE phpbb_thanks
				SET thanks_time = ' . $time . '
				WHERE post_id = ' . $post_id);
			$this->purge_cache();

			$this->login($author_name);

			foreach (['4', '999', '-5'] as $start)
			{
				$crawler = self::request('GET', 'app.php/thankslist/post/' . $post_id . '?' . http_build_query([
					'start'	=> $start,
				]));
				$this->assertCount(2, $crawler->filter('.thanks-modal-user'), 'Post list start ' . $start);
			}

			foreach (['4', '999', '-5'] as $start)
			{
				$crawler = self::request('GET', 'app.php/thankslist/profile/' . $author_id . '/false?' . http_build_query([
					'start'	=> $start,
				]));
				$this->assertCount(2, $crawler->filter('.thanks-modal-user'), 'Profile list start ' . $start);
			}

			$actual_names = [];
			foreach ([0, 2] as $start)
			{
				$crawler = self::request('GET', 'app.php/thankslist/profile/' . $author_id . '/false?' . http_build_query([
					'start'	=> $start,
				]));
				$names = $crawler->filter('.thanks-modal-username')->each(function ($node) {
					return trim($node->text());
				});
				$actual_names = array_merge($actual_names, $names);
			}
			$this->assertSame($giver_names, $actual_names);
		}
		finally
		{
			$this->set_config_value('thanks_modal_per_page', $old_per_page);
			$this->set_config_value('flood_interval', $old_flood_interval);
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

	public function test_toplist_validate_start()
	{
		$this->get_db();

		$old_topics_per_page = $this->get_config_value('topics_per_page');
		$old_number_row_reput = $this->get_config_value('thanks_number_row_reput');
		$old_flood_interval = $this->get_config_value('flood_interval');
		$rating_config = [];
		foreach (['thanks_post_reput_view', 'thanks_topic_reput_view', 'thanks_forum_reput_view'] as $name)
		{
			$rating_config[$name] = $this->get_config_value($name);
		}
		$prefix = 'pt' . substr(uniqid(), -5);
		$giver_name = $prefix . 'g';
		$giver_id = $this->create_registered_user($giver_name);
		$topic_id = 0;
		$post_ids = [];

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('topics_per_page', 2);
			foreach (array_keys($rating_config) as $name)
			{
				$this->set_config_value($name, 1);
			}

			$this->login();
			$admin_id = $this->get_user_id('admin');
			$topic = $this->create_topic(2, $prefix . ' toplist start topic', 'Toplist start body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			for ($i = 1; $i <= 2; $i++)
			{
				$post = $this->create_post(2, $topic_id, $prefix . ' toplist post ' . $i, 'Toplist post body ' . $i);
				$post_ids[] = (int) $post['post_id'];
			}
			foreach ($post_ids as $post_id)
			{
				$this->insert_thanks($post_id, $topic_id, 2, $admin_id, $giver_id);
			}
			$this->purge_cache();

			foreach (['post', 'topic'] as $mode)
			{
				$first_page = self::request('GET', 'app.php/toplist?mode=' . $mode);
				$first_count = $first_page->filter('li.row')->count();

				$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode . '&start=999');
				$html = $crawler->filter('html')->text();
				$this->assertNotContainsLang('RATING_VIEW_TOPLIST_NO', $html);
				$last_count = $crawler->filter('li.row')->count();
				$this->assertGreaterThan(0, $last_count);
				$this->assertLessThanOrEqual(2, $last_count);

				$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode . '&start=-5');
				$html = $crawler->filter('html')->text();
				$this->assertNotContainsLang('RATING_VIEW_TOPLIST_NO', $html);
				$this->assertCount($first_count, $crawler->filter('li.row'));
			}

			$crawler = self::request('GET', 'app.php/toplist?start=999');
			$html = $crawler->filter('html')->text();
			$this->assertNotContainsLang('RATING_VIEW_TOPLIST_NO', $html);
			$this->assertGreaterThan(0, $crawler->filter('li.row')->count());

			$this->set_config_value('thanks_number_row_reput', 0);
			$crawler = self::request('GET', 'app.php/toplist');
			$html = $crawler->filter('html')->text();
			$this->assertNotContainsLang('RATING_VIEW_TOPLIST_NO', $html);
			$this->assertGreaterThan(0, $crawler->filter('li.row')->count());
		}
		finally
		{
			$this->set_config_value('topics_per_page', $old_topics_per_page);
			$this->set_config_value('thanks_number_row_reput', $old_number_row_reput);
			$this->set_config_value('flood_interval', $old_flood_interval);
			foreach ($rating_config as $name => $value)
			{
				$this->set_config_value($name, $value);
			}
			if (count($post_ids))
			{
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

	private function sort_stats_users(array $users, $sort_key, $sort_dir)
	{
		usort($users, function ($a, $b) use ($sort_key, $sort_dir) {
			$field = ($sort_key == 'f') ? 'givens' : 'received';
			if ($a[$field] != $b[$field])
			{
				return ($sort_dir == 'a' ? 1 : -1) * ($a[$field] <=> $b[$field]);
			}

			return $a['id'] <=> $b['id'];
		});

		return $users;
	}

	private function get_thankslist_usernames($crawler)
	{
		$usernames = [];
		$rows = $crawler->filter('table.table1 tbody tr');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$usernames[] = trim($rows->eq($i)->filter('td')->eq(0)->filter('a')->last()->text());
		}

		return $usernames;
	}

	private function get_givens_subjects($crawler)
	{
		$subjects = [];
		$results = $crawler->filter('div[class*="search post"] h3 a');
		for ($i = 0, $count = $results->count(); $i < $count; $i++)
		{
			$subjects[] = trim($results->eq($i)->text());
		}

		return $subjects;
	}

}
