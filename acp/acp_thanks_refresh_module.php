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

namespace gfksx\thanksforposts\acp;

/**
* @package acp
*/
class acp_thanks_refresh_module
{
	var $u_action;
	public $tpl_name;
	public $page_title;

	function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\cache\driver\driver_interface $cache Cache driver object */
		$cache = $phpbb_container->get('cache.driver');

		/** @var \phpbb\config\config $config Config object */
		$config = $phpbb_container->get('config');

		/** @var \phpbb\db\driver\driver_interface $db DBAL object */
		$db = $phpbb_container->get('dbal.conn');

		/** @var \phpbb\language\language $language Language object */
		$language = $phpbb_container->get('language');

		/** @var \phpbb\request\request $request Request object */
		$request  = $phpbb_container->get('request');

		/** @var \phpbb\template\template $template Template object */
		$template = $phpbb_container->get('template');

		/** @var string $thanks_table _thanks database table */
		$thanks_table = $phpbb_container->getParameter('tables.thanks');

		/** @var \gfksx\thanksforposts\core\helper $helper Extension helper */
		$helper = $phpbb_container->get('gfksx.thanksforposts.helper');

		$this->tpl_name = 'acp_thanks_refresh';
		$this->page_title = 'ACP_THANKS_REFRESH';

		add_form_key('acp_thanks_refresh');

		$posts_delete_us = [];
		$del_thanks = $end_thanks = $del_uthanks = $end_posts_thanks = $end_users_thanks = $thanks_update = 0;
		$all_users_thanks = $all_thanks = $all_posts_number = $all_posts_thanks = 0;
		$rebuild = false;
		$rebuild_done = false;
		$rebuild_next = 0;
		$rebuild_max = 0;
		$rebuild_percent = 0;

		$refresh = $request->variable('refresh', false);
		$rebuild_continue = $request->variable('rebuild_continue', false);

		if (!$refresh && !$rebuild_continue)
		{
			$cache->destroy('_all_posts_thanks');
			$cache->destroy('_all_users_thanks');
			$cache->destroy('_all_thanks');
			$cache->destroy('_all_posts');
			$cache->destroy('_all_posts_number');

			// Count all posts, thanks, users
			$sql = 'SELECT COUNT(DISTINCT post_id) as all_posts_thanks
				FROM ' . $thanks_table;
			$result = $db->sql_query($sql);
			$all_posts_thanks = (int) $db->sql_fetchfield('all_posts_thanks');
			$db->sql_freeresult($result);

			$sql = 'SELECT COUNT(DISTINCT user_id) as all_users_thanks
				FROM ' . $thanks_table;
			$result = $db->sql_query($sql);
			$all_users_thanks = (int) $db->sql_fetchfield('all_users_thanks');
			$db->sql_freeresult($result);

			$sql = 'SELECT COUNT(post_id) as total_match_count
				FROM ' . $thanks_table;
			$result = $db->sql_query($sql);
			$all_thanks = (int) $db->sql_fetchfield('total_match_count');
			$db->sql_freeresult($result);

			$all_posts = [];
			$sql_ary = [
				'SELECT' =>  't.*',
				'FROM' => [$thanks_table => 't'],
				'LEFT_JOIN' => [
					[
						'FROM' => [POSTS_TABLE => 'p'],
						'ON' => 't.post_id = p.post_id',
					],
				],
				'WHERE' => 'p.post_id IS NULL',
			];
			$result = $db->sql_query($db->sql_build_query('SELECT', $sql_ary));

			while ($row = $db->sql_fetchrow($result))
			{
				$all_posts[] = (int) $row['post_id'];
			}
			$db->sql_freeresult($result);

			$all_posts_number = (int) $config['num_posts'];

			$cache->put('_all_posts_thanks', $all_posts_thanks);
			$cache->put('_all_users_thanks', $all_users_thanks);
			$cache->put('_all_thanks', $all_thanks);
			$cache->put('_all_posts', $all_posts);
			$cache->put('_all_posts_number', $all_posts_number);

			$template->assign_vars([
				'S_REFRESH'	=> false,
			]);
		}

		// Continue a rebuild started by a previous request.
		if ($rebuild_continue)
		{
			if (!check_form_key('acp_thanks_refresh'))
			{
				trigger_error($language->lang('FORM_INVALID') . adm_back_link($this->u_action));
			}

			$all_users_thanks = (int) $cache->get('_all_users_thanks');
			$all_thanks = (int) $cache->get('_all_thanks');
			$all_posts_thanks = (int) $cache->get('_all_posts_thanks');
			$all_posts_number = (int) $cache->get('_all_posts_number');

			$rebuild_next = max(0, $request->variable('rebuild_start', 0));
			$rebuild_max = max(0, $request->variable('rebuild_max', 0));
			$result = $helper->rebuild_thanks_stats($rebuild_next, $rebuild_max);

			$rebuild = true;
			$rebuild_done = $result['done'];
			$rebuild_next = $result['next'];
			$rebuild_max = $result['max'];
		}
		// Update
		else if ($refresh)
		{
			if (confirm_box(true))
			{
				$all_users_thanks = (int) $cache->get('_all_users_thanks');
				$all_thanks = (int) $cache->get('_all_thanks');
				$all_posts = (array) $cache->get('_all_posts');
				$all_posts_number = (int) $cache->get('_all_posts_number');
				$all_posts_thanks = (int) $cache->get('_all_posts_thanks');

				// Update deleted posts thanks
				if (!empty($all_posts))
				{
					$sql = 'DELETE FROM ' . $thanks_table . '
						WHERE ' . $db->sql_in_set('post_id', $all_posts, false);
					$db->sql_query($sql);
					$del_thanks = (int) $db->sql_affectedrows();
					$end_thanks = $all_thanks - $del_thanks;
				}

				// Update deleted users thanks
				$sql_ary = [
					'SELECT' =>  't.post_id',
					'FROM' => [$thanks_table => 't'],
					'LEFT_JOIN' => [
						[
							'FROM' => [POSTS_TABLE => 'p'],
							'ON' => 't.post_id = p.post_id',
						],
					],
					'WHERE' => 'p.poster_id = '. ANONYMOUS,
				];
				$result = $db->sql_query($db->sql_build_query('SELECT', $sql_ary));

				while ($row = $db->sql_fetchrow($result))
				{
					$posts_delete_us[] = $row['post_id'];
				}
				$db->sql_freeresult($result);

				if (!empty($posts_delete_us))
				{
					$del_uthanks = count($posts_delete_us);
					$sql = 'DELETE FROM ' . $thanks_table . '
						WHERE ' . $db->sql_in_set('post_id', $posts_delete_us);
					$db->sql_query($sql);
				}

				// Update moved posts /topics /forums and changed posters data
				$sql_ary = [
					'SELECT' =>  'p.post_id',
					'FROM' => [POSTS_TABLE => 'p'],
					'LEFT_JOIN' => [
						[
							'FROM' => [$thanks_table => 't'],
							'ON' => 'p.post_id = t.post_id',
						],
					],
					'WHERE' => 'p.topic_id <> t.topic_id OR p.forum_id <> t.forum_id OR p.poster_id <> t.poster_id',
				];
				$result = $db->sql_query($db->sql_build_query('SELECT', $sql_ary));

				$update_post_ids = [];
				while ($row = $db->sql_fetchrow($result))
				{
					$update_post_ids[] = (int) $row['post_id'];
				}
				$db->sql_freeresult($result);

				// Update in batches to keep the number of queries low.
				foreach (array_chunk($update_post_ids, 200) as $post_ids_chunk)
				{
					$sql = 'SELECT post_id, forum_id, topic_id, poster_id
						FROM ' . POSTS_TABLE . '
						WHERE ' . $db->sql_in_set('post_id', $post_ids_chunk);
					$result = $db->sql_query($sql);

					$forum_cases = $topic_cases = $poster_cases = $chunk_ids = [];
					while ($row = $db->sql_fetchrow($result))
					{
						$post_id = (int) $row['post_id'];
						$chunk_ids[] = $post_id;
						$forum_cases[] = 'WHEN ' . $post_id . ' THEN ' . (int) $row['forum_id'];
						$topic_cases[] = 'WHEN ' . $post_id . ' THEN ' . (int) $row['topic_id'];
						$poster_cases[] = 'WHEN ' . $post_id . ' THEN ' . (int) $row['poster_id'];
					}
					$db->sql_freeresult($result);

					if (!$chunk_ids)
					{
						continue;
					}

					$sql = 'UPDATE ' . $thanks_table . '
						SET forum_id = CASE post_id ' . implode(' ', $forum_cases) . ' ELSE forum_id END,
							topic_id = CASE post_id ' . implode(' ', $topic_cases) . ' ELSE topic_id END,
							poster_id = CASE post_id ' . implode(' ', $poster_cases) . ' ELSE poster_id END
						WHERE ' . $db->sql_in_set('post_id', $chunk_ids);
					$db->sql_query($sql);
				}

				$end_thanks = $end_thanks - $del_uthanks;
				$del_thanks = $del_thanks + $del_uthanks;

				// Delete topic first posts thanks
				if (isset($config['thanks_only_first_post']) ? $config['thanks_only_first_post'] : false)
				{
					$sql = 'SELECT topic_first_post_id 
						FROM ' . TOPICS_TABLE;
					$result = $db->sql_query($sql);
					while ($row = $db->sql_fetchrow($result))
					{
						$all_first_posts[] = $row['topic_first_post_id'];
					}
					$db->sql_freeresult($result);

					if (!empty($all_first_posts))
					{
						$sql = 'DELETE FROM ' . $thanks_table . '
							WHERE ' . $db->sql_in_set('post_id', $all_first_posts, true);
						$db->sql_query($sql);
						$del_nofirst_thanks = $db->sql_affectedrows();
						$end_thanks = $end_thanks - $del_nofirst_thanks;
						$del_thanks = $del_thanks + $del_nofirst_thanks;
					}
				}

				// Delete global announces thanks
				if (isset($config['thanks_global_post']) ? !$config['thanks_global_post'] : false)
				{
					$sql = 'SELECT topic_id 
						FROM ' . TOPICS_TABLE .'
						WHERE topic_type = '. POST_GLOBAL;
					$result = $db->sql_query($sql);
					while ($row = $db->sql_fetchrow($result))
					{
						$all_global_posts[] = $row['topic_id'];
					}
					$db->sql_freeresult($result);

					if (!empty($all_global_posts))
					{
						$sql = 'DELETE FROM ' . $thanks_table . '
							WHERE ' . $db->sql_in_set('topic_id', $all_global_posts, false);
						$db->sql_query($sql);
						$del_global_thanks = $db->sql_affectedrows();
						$end_thanks = $end_thanks - $del_global_thanks;
						$del_thanks = $del_thanks + $del_global_thanks;
					}
				}

				// Delete selfthanks
				$sql = 'DELETE FROM ' . $thanks_table .'
					WHERE poster_id = user_id';
				$db->sql_query($sql);
				$del_selfthanks = $db->sql_affectedrows();

				$del_thanks = $del_thanks + $del_selfthanks;
				$end_thanks = $end_thanks - $del_selfthanks;

				// Rebuild materialized counters after all thanks fixes above
				$cache->destroy('sql', $thanks_table);
				$result = $helper->rebuild_thanks_stats();

				$rebuild = true;
				$rebuild_done = $result['done'];
				$rebuild_next = $result['next'];
				$rebuild_max = $result['max'];
			}
			else
			{
				$s_hidden_fields = build_hidden_fields([
					'refresh'		=> true,
				]);

				// Display mode
				confirm_box(false, 'REFRESH_THANKS', $s_hidden_fields);
				trigger_error($language->lang('TRUNCATE_NO_THANKS') . adm_back_link($this->u_action));
			}
		}

		if ($rebuild && $rebuild_done)
		{
			$sql = 'SELECT COUNT(post_id) as end_thanks
				FROM ' . $thanks_table;
			$result = $db->sql_query($sql);
			$end_thanks = (int) $db->sql_fetchfield('end_thanks');
			$db->sql_freeresult($result);

			$sql = 'SELECT COUNT(DISTINCT post_id) as end_posts_thanks
				FROM ' . $thanks_table;
			$result = $db->sql_query($sql);
			$end_posts_thanks = (int) $db->sql_fetchfield('end_posts_thanks');
			$db->sql_freeresult($result);

			$sql = 'SELECT COUNT(DISTINCT user_id) as end_users_thanks
				FROM ' . $thanks_table;
			$result = $db->sql_query($sql);
			$end_users_thanks = (int) $db->sql_fetchfield('end_users_thanks');
			$db->sql_freeresult($result);

			$del_thanks = max(0, $all_thanks - $end_thanks);
		}
		else if ($rebuild)
		{
			$rebuild_percent = ($rebuild_max > 0) ? min(100, (int) floor(($rebuild_next / ($rebuild_max + 1)) * 100)) : 0;
		}

		$template->assign_vars([
			'POSTS'			=> $all_posts_number,

			'POSTSTHANKS'	=> $all_posts_thanks,
			'USERSTHANKS'	=> $all_users_thanks,
			'ALLTHANKS'		=> $all_thanks,

			'DELTHANKS'		=> $del_thanks,
			'UPDATETHANKS'	=> $thanks_update,

			'POSTSEND'		=> $end_posts_thanks,
			'USERSEND'		=> $end_users_thanks,
			'THANKSEND'		=> $end_thanks,

			'S_REFRESH'				=> (bool) ($rebuild && $rebuild_done),
			'S_REBUILD_PROGRESS'	=> (bool) ($rebuild && !$rebuild_done),
			'REBUILD_START'			=> (int) $rebuild_next,
			'REBUILD_MAX'			=> (int) $rebuild_max,
			'REBUILD_PERCENT'		=> (int) $rebuild_percent,
		]);
	}
}
