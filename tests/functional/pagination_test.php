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

/**
 * @group functional
 */
class pagination_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	public function test_thankslist_pagination_and_sorting()
	{
		$this->get_db();

		$old_topics_per_page = $this->get_config_value('topics_per_page');
		$saved_stats = $this->get_all_stats();
		$prefix = 'pg' . substr(uniqid(), -5);
		$stats_users = [];
		$user_ids = [];

		try
		{
			$this->db->sql_query('DELETE FROM phpbb_thanks_stats');

			for ($i = 0; $i < 7; $i++)
			{
				$username = $prefix . 'r' . $i;
				$user_id = $this->create_test_user($username);
				$user_ids[] = $user_id;
				$this->insert_stats($user_id, 2, 7 - $i, 0);
				$stats_users[] = [
					'username'	=> $username,
					'id'		=> $user_id,
					'received'	=> 7 - $i,
					'givens'	=> 0,
				];
			}

			for ($i = 0; $i < 45; $i++)
			{
				$username = $prefix . 'g' . $i;
				$user_id = $this->create_test_user($username);
				$user_ids[] = $user_id;
				$this->insert_stats($user_id, 2, 0, 1);
				$stats_users[] = [
					'username'	=> $username,
					'id'		=> $user_id,
					'received'	=> 0,
					'givens'	=> 1,
				];
			}

			$this->set_config_value('topics_per_page', 25);
			$this->purge_cache();
			$this->login();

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
		}
		finally
		{
			$this->set_config_value('topics_per_page', $old_topics_per_page);
			$this->db->sql_query('DELETE FROM phpbb_thanks_stats');
			foreach ($saved_stats as $stats_row)
			{
				$this->db->sql_query('INSERT INTO phpbb_thanks_stats ' . $this->db->sql_build_array('INSERT', $stats_row));
			}
			$this->purge_cache();
		}
	}

	public function test_givens_pagination_stable_order()
	{
		$this->get_db();

		$old_posts_per_page = $this->get_config_value('posts_per_page');
		$prefix = 'pg' . substr(uniqid(), -5);
		$giver_id = $this->create_test_user($prefix . 'giver');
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

	private function create_test_user($username)
	{
		$this->create_user($username);

		return $this->get_user_id($username);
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

	private function get_user_id($username)
	{
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . "
			WHERE username_clean = '" . $this->db->sql_escape(strtolower($username)) . "'";
		$result = $this->db->sql_query($sql);
		$user_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);

		return $user_id;
	}

	private function insert_thanks($post_id, $topic_id, $forum_id, $poster_id, $user_id)
	{
		$sql = 'INSERT INTO phpbb_thanks ' . $this->db->sql_build_array('INSERT', [
			'post_id'		=> (int) $post_id,
			'poster_id'		=> (int) $poster_id,
			'user_id'		=> (int) $user_id,
			'topic_id'		=> (int) $topic_id,
			'forum_id'		=> (int) $forum_id,
			'thanks_time'	=> time(),
		]);
		$this->db->sql_query($sql);
	}

	private function insert_stats($user_id, $forum_id, $received_count, $given_count)
	{
		$sql = 'INSERT INTO phpbb_thanks_stats ' . $this->db->sql_build_array('INSERT', [
			'user_id'			=> (int) $user_id,
			'forum_id'			=> (int) $forum_id,
			'received_count'	=> (int) $received_count,
			'given_count'		=> (int) $given_count,
		]);
		$this->db->sql_query($sql);
	}

	private function get_all_stats()
	{
		$rows = [];
		$sql = 'SELECT user_id, forum_id, received_count, given_count
			FROM phpbb_thanks_stats';
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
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
		$this->purge_cache();
	}
}
