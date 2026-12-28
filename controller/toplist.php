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

namespace gfksx\thanksforposts\controller;

class toplist
{
	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\language\language $language */
	protected $language;

	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var string phpbb_root_path */
	protected $phpbb_root_path;

	/** @var string phpEx */
	protected $php_ext;

	/** @var \phpbb\pagination */
	protected $pagination;

	/** @var \gfksx\thanksforposts\core\helper */
	protected $gfksx_helper;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\controller\helper */
	protected $controller_helper;

	/** @var \phpbb\user_loader */
	protected $user_loader;

	/** @var string FORUMS_TABLE */
	protected $forums_table;

	/** @var string THANKS_TABLE */
	protected $thanks_table;

	/** @var string USERS_TABLE */
	protected $users_table;

	/** @var string POSTS_TABLE */
	protected $posts_table;

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config					$config				Config object
	 * @param \phpbb\db\driver\driver_interface		$db					DBAL object
	 * @param \phpbb\auth\auth						$auth				Auth object
	 * @param \phpbb\template\template				$template			Template object
	 * @param \phpbb\user							$user				User object
	 * @param \phpbb\language\language				$language			Language object
	 * @param \phpbb\cache\driver\driver_interface	$cache				Cache driver object
	 * @param string								$phpbb_root_path	phpbb_root_path
	 * @param string								$php_ext			phpEx
	 * @param \phpbb\pagination						$pagination			Pagination object
	 * @param \gfksx\thanksforposts\core\helper		$gfksx_helper		Helper object
	 * @param \phpbb\request\request_interface		$request			Request object
	 * @param \phpbb\controller\helper				$controller_helper	Controller helper object
	 * @param \phpbb\user_loader					$user_loader		User loader object
	 * @param string								$forums_table		FORUMS_TABLE
	 * @param string								$thanks_table		THANKS_TABLE
	 * @param string								$users_table		USERS_TABLE
	 * @param string								$posts_table		POSTS_TABLE
	 * @access public
	 */
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\db\driver\driver_interface $db,
		\phpbb\auth\auth $auth,
		\phpbb\template\template $template,
		\phpbb\user $user,
		\phpbb\language\language $language,
		\phpbb\cache\driver\driver_interface $cache,
		$phpbb_root_path, $php_ext,
		\phpbb\pagination $pagination,
		\gfksx\thanksforposts\core\helper $gfksx_helper,
		\phpbb\request\request_interface $request,
		\phpbb\controller\helper $controller_helper,
		\phpbb\user_loader $user_loader,
		$forums_table, $thanks_table, $users_table, $posts_table
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->auth = $auth;
		$this->template = $template;
		$this->user = $user;
		$this->language = $language;
		$this->cache = $cache;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->php_ext = $php_ext;
		$this->pagination = $pagination;
		$this->gfksx_helper = $gfksx_helper;
		$this->request = $request;
		$this->controller_helper = $controller_helper;
		$this->user_loader = $user_loader;
		$this->forums_table = $forums_table;
		$this->thanks_table = $thanks_table;
		$this->users_table = $users_table;
		$this->posts_table = $posts_table;
	}

	public function main()
	{
		$this->language->add_lang(['memberlist', 'groups', 'search']);
		$this->language->add_lang('thanks_mod', 'gfksx/thanksforposts');

		// Grab data
		$mode = $this->request->variable('mode', '');
		$full_post_rating = $full_topic_rating = $full_forum_rating = false;
		$u_search_post = $u_search_topic = $u_search_forum = '';
		$topic_id = $this->request->variable('t', 0);
		$return_chars = $this->request->variable('ch', ($topic_id) ? -1 : 300);
		$rowset = $user_list = [];
		$pagination_url = $this->controller_helper->route('gfksx_thanksforposts_toplist_controller', ['mode' => $mode]);

		if (!$this->auth->acl_gets('u_viewtoplist'))
		{
			if ($this->user->data['user_id'] != ANONYMOUS)
			{
				trigger_error('RATING_NO_VIEW_TOPLIST');
			}
			login_box('', $this->language->lang('RATING_LOGIN_EXPLAIN'));
		}

		$mode_config = [
			'post'	=> 'thanks_post_reput_view',
			'topic'	=> 'thanks_topic_reput_view',
			'forum'	=> 'thanks_forum_reput_view',
		];

		if (isset($mode_config[$mode]) && !$this->config[$mode_config[$mode]])
		{
			trigger_error('RATING_VIEW_TOPLIST_NO');
		}

		$ex_fid_ary = $this->gfksx_helper->get_excluded_forum_ids();
		$notoplist = true;
		$start	= $this->request->variable('start', 0);
		$max_post_thanks = $this->config['thanks_post_reput_view'] ? $this->gfksx_helper->get_max_post_thanks() : 1;
		$max_topic_thanks = $this->config['thanks_topic_reput_view'] ? $this->gfksx_helper->get_max_topic_thanks() : 1;
		$max_forum_thanks = $this->config['thanks_forum_reput_view'] ? $this->gfksx_helper->get_max_forum_thanks() : 1;

		switch ($mode)
		{
				case 'post':
					$sql = 'SELECT COUNT(DISTINCT p.post_id) AS total_post_count
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
						INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
						INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
						INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
						WHERE ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
							AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.');
					$result = $this->db->sql_query($sql);
					$total_match_count = (int) $this->db->sql_fetchfield('total_post_count');
					$this->db->sql_freeresult($result);

					$full_post_rating = true;
					$notoplist = false;
				break;

				case 'topic':
					$sql = 'SELECT COUNT(DISTINCT tt.topic_id) AS total_topic_count
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p
							ON p.post_id = t.post_id AND p.topic_id = t.topic_id
						INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = t.topic_id
						INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
						INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
						WHERE ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
							AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.');
					$result = $this->db->sql_query($sql);
					$total_match_count = (int) $this->db->sql_fetchfield('total_topic_count');
					$this->db->sql_freeresult($result);

					$full_topic_rating = true;
					$notoplist = false;
				break;

				case 'forum':
					$sql = 'SELECT COUNT(DISTINCT f.forum_id) AS total_forum_count
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p
							ON p.post_id = t.post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id
						INNER JOIN ' . TOPICS_TABLE . ' tt
							ON tt.topic_id = t.topic_id AND tt.forum_id = t.forum_id
						INNER JOIN ' . $this->forums_table . ' f ON f.forum_id = t.forum_id
						INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
						INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
						WHERE t.forum_id <> 0
							AND ' . $this->db->sql_in_set('t.forum_id', $ex_fid_ary, true, true) . '
							AND ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
							AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.');
					$result = $this->db->sql_query($sql);
					$total_match_count = (int) $this->db->sql_fetchfield('total_forum_count');
					$this->db->sql_freeresult($result);

					$full_forum_rating = true;
					$notoplist = false;
				break;

				default:
				$total_match_count = 0;
				break;
		}

		$per_page = max(1, ($full_post_rating || $full_topic_rating || $full_forum_rating)
			? (int) $this->config['topics_per_page']
			: (int) $this->config['thanks_number_row_reput']);
		$start = $this->pagination->validate_start($start, $per_page, $total_match_count);

		$page_title = ($full_post_rating || $full_topic_rating || $full_forum_rating)
			? $this->language->lang('REPUT_TOPLIST', $total_match_count)
			: $this->language->lang('TOPLIST');

		// Post rating
		if (!$full_forum_rating && !$full_topic_rating && $this->config['thanks_post_reput_view'])
		{
			$end = ($full_post_rating) ? max(1, (int) $this->config['topics_per_page']) : max(1, (int) $this->config['thanks_number_row_reput']);

			// Aggregate thanks per post over existing, visible posts and topics.
			$sql = 'SELECT t.post_id, COUNT(*) AS post_thanks
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
				INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
				INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
				WHERE ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
					AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.') . '
				GROUP BY t.post_id
				ORDER BY post_thanks DESC, t.post_id ASC';
			$result = $this->db->sql_query_limit($sql, $end, $start);

			$u_search_post = $this->controller_helper->route('gfksx_thanksforposts_toplist_controller', ['mode' => 'post']);

			if (!$row = $this->db->sql_fetchrow($result))
			{
				trigger_error('RATING_VIEW_TOPLIST_NO');
			}
			else
			{
				$notoplist = false;
				$text_only_message = '';
				do
				{
					$rowset[(int) $row['post_id']] = $row;
				}
				while ($row = $this->db->sql_fetchrow($result));
				$this->db->sql_freeresult($result);
				unset($row);

				$posts_data_sql = [
					'SELECT'	=> 'p.post_id, p.post_subject, p.post_time, p.poster_id, p.post_username,
						p.forum_id, p.post_text, p.bbcode_uid, p.bbcode_bitfield',
					'FROM'		=> [$this->posts_table => 'p', TOPICS_TABLE => 'tt'],
					'WHERE'		=> 'tt.topic_id = p.topic_id
						AND ' . $this->db->sql_in_set('p.post_id', array_keys($rowset)) . '
						AND ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
						AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.'),
				];
				$sql = $this->db->sql_build_query('SELECT',$posts_data_sql);
				$result = $this->db->sql_query($sql);
				while ($row = $this->db->sql_fetchrow($result))
				{
					// We pre-process some variables here for later usage
					$row['post_text'] = censor_text($row['post_text']);
					$text_only_message = $row['post_text'];

					// Make list items visible as such
					if ($row['bbcode_uid'])
					{
						$text_only_message = str_replace('[*:' . $row['bbcode_uid'] . ']', '&sdot;&nbsp;', $text_only_message);

						// No BBCode in text only message
						strip_bbcode($text_only_message, $row['bbcode_uid']);
					}

					if ($return_chars == -1 || utf8_strlen($text_only_message) < ($return_chars + 3))
					{
						$row['display_text_only'] = false;
					}
					else
					{
						$row['post_text'] = $text_only_message;
						$row['display_text_only'] = true;
					}
					unset($text_only_message);

					// Replace naughty words such as farty pants
					$row['post_subject'] = censor_text($row['post_subject']);

					if ($row['display_text_only'])
					{
						$row['post_text'] = get_context($row['post_text'], [], $return_chars);
						$row['post_text'] = bbcode_nl2br($row['post_text']);
					}
					else
					{
						$parse_flags = ($row['bbcode_bitfield'] ? OPTION_FLAG_BBCODE : 0) | OPTION_FLAG_SMILIES;
						$row['post_text'] = generate_text_for_display($row['post_text'], $row['bbcode_uid'], $row['bbcode_bitfield'], $parse_flags, false);
					}

					$post_id = (int) $row['post_id'];
					$rowset[$post_id] = array_merge($rowset[$post_id], $row);
					$rowset[$post_id]['user_id'] = (int) $row['poster_id'];
					$user_list[] = (int) $row['poster_id'];
				}
				$this->db->sql_freeresult($result);

				$this->user_loader->load_users($user_list);

				foreach ($rowset as $row)
				{
					if (!array_key_exists('forum_id', $row))
					{
						continue;
					}

					$this->template->assign_block_vars('toppostrow', array_merge([
						'MESSAGE'					=> $this->auth->acl_get('f_read', $row['forum_id']) ? $row['post_text'] : ((!empty($row['forum_id'])) ? $this->language->lang('SORRY_AUTH_READ') : ''),
						'POST_DATE'					=> !empty($row['post_time']) ? $this->user->format_date($row['post_time']) : '',
						'POST_ID'					=> append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'p=' . $row['post_id'] . '#p' . $row['post_id']),
						'POST_SUBJECT'				=> $this->auth->acl_get('f_read', $row['forum_id']) ? $row['post_subject'] : ((!empty($row['forum_id'])) ? $this->language->lang('SORRY_AUTH_READ') : ''),
						'POST_AUTHOR'				=> $this->user_loader->get_username((int) $row['user_id'], 'full', $row['post_username']),
						'POST_REPUT'				=> $this->gfksx_helper->get_reput_percent($row['post_thanks'], $max_post_thanks),
						'POST_THANKS'				=> $row['post_thanks'],
						'S_THANKS_POST_REPUT_VIEW' 	=> (bool) $this->config['thanks_post_reput_view'],
					], $this->gfksx_helper->get_reput_template_vars()));
				}
				unset($rowset, $user_list);
			}
		}

		// Topic rating
		if (!$full_forum_rating && !$full_post_rating && $this->config['thanks_topic_reput_view'])
		{
			$end = ($full_topic_rating) ? max(1, (int) $this->config['topics_per_page']) : max(1, (int) $this->config['thanks_number_row_reput']);

			// Aggregate thanks per topic over existing, visible posts and topics.
			$sql = 'SELECT tt.topic_id, COUNT(*) AS topic_thanks
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->posts_table . ' p
					ON p.post_id = t.post_id AND p.topic_id = t.topic_id
				INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = t.topic_id
				INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
				WHERE ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
					AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.') . '
				GROUP BY tt.topic_id
				ORDER BY topic_thanks DESC, tt.topic_id ASC';
			$result = $this->db->sql_query_limit($sql, $end, $start);
			$u_search_topic = $this->controller_helper->route('gfksx_thanksforposts_toplist_controller', ['mode' => 'topic']);

			if (!$row = $this->db->sql_fetchrow($result))
			{
				$this->db->sql_freeresult($result);
				trigger_error('RATING_VIEW_TOPLIST_NO');
			}
			else
			{
				$notoplist = false;

				$rowset = $user_list = [];
				do
				{
					$rowset[(int) $row['topic_id']] = $row;
				}
				while ($row = $this->db->sql_fetchrow($result));
				unset($row);
				$this->db->sql_freeresult($result);

				$topics_data_sql = [
					'SELECT'	=> 't.topic_title, t.topic_id, t.topic_time,
						t.topic_poster, t.topic_first_poster_name, t.topic_first_poster_colour,
						t.forum_id, t.topic_type, t.topic_status, t.poll_start',
					'FROM'		=> [TOPICS_TABLE => 't'],
					'WHERE'		=> $this->db->sql_in_set('t.topic_id', array_keys($rowset)),
				];

				$sql = $this->db->sql_build_query('SELECT',$topics_data_sql);
				$result = $this->db->sql_query($sql);
				while ($row = $this->db->sql_fetchrow($result))
				{
					$rowset[(int) $row['topic_id']] = array_merge($rowset[(int) $row['topic_id']], $row);
					$user_list[] = (int) $row['topic_poster'];
				}
				unset($row);
				$this->db->sql_freeresult($result);

				$this->user_loader->load_users($user_list);

				foreach ($rowset as $row)
				{
					if (!array_key_exists('forum_id', $row))
					{
						continue;
					}

					// Get folder img, topic status/type related information
					$folder_img = $folder_alt = $topic_type = '';
					if (!function_exists('topic_status'))
					{
						include($this->phpbb_root_path . 'includes/functions_display.' . $this->php_ext);
					}

					topic_status($row, 0, false, $folder_img, $folder_alt, $topic_type);
					$view_topic_url_params = 'f=' . (($row['forum_id']) ? $row['forum_id'] : '') . '&amp;t=' . $row['topic_id'];
					$view_topic_url = append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", $view_topic_url_params);

					$this->template->assign_block_vars('toptopicrow', array_merge([
						'TOPIC_IMG_STYLE'			=> $folder_img,
						'TOPIC_FOLDER_IMG_SRC'		=> $row['forum_id'] ? 'topic_read' : 'announce_read',
						'TOPIC_TITLE'				=> ($this->auth->acl_get('f_read', $row['forum_id'])) ? $row['topic_title'] : ((!empty($row['forum_id'])) ? $this->language->lang('SORRY_AUTH_READ') : ''),
						'U_VIEW_TOPIC'				=> $view_topic_url,
						'TOPIC_AUTHOR'				=> $this->user_loader->get_username((int) $row['topic_poster'], 'full', $row['topic_first_poster_name']),
						'TOPIC_THANKS'				=> $row['topic_thanks'],
						'TOPIC_REPUT'				=> $this->gfksx_helper->get_reput_percent($row['topic_thanks'], $max_topic_thanks),
						'S_THANKS_TOPIC_REPUT_VIEW' => (bool) $this->config['thanks_topic_reput_view'],
					], $this->gfksx_helper->get_reput_template_vars()));
				}
				unset($rowset, $row, $user_list);
			}
		}

		// Forum rating
		if (!$full_topic_rating && !$full_post_rating && $this->config['thanks_forum_reput_view'])
		{
			$end = ($full_forum_rating) ? max(1, (int) $this->config['topics_per_page']) : max(1, (int) $this->config['thanks_number_row_reput']);

			$sql = 'SELECT f.forum_name, f.forum_id, COUNT(*) AS forum_thanks
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->posts_table . ' p
					ON p.post_id = t.post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id
				INNER JOIN ' . TOPICS_TABLE . ' tt
					ON tt.topic_id = t.topic_id AND tt.forum_id = t.forum_id
				INNER JOIN ' . $this->forums_table . ' f ON f.forum_id = t.forum_id
				INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
				WHERE t.forum_id <> 0
					AND ' . $this->db->sql_in_set('t.forum_id', $ex_fid_ary, true, true) . '
					AND ' . $this->gfksx_helper->get_visibility_sql('post', 'p.') . '
					AND ' . $this->gfksx_helper->get_visibility_sql('topic', 'tt.') . '
				GROUP BY f.forum_id, f.forum_name
				ORDER BY forum_thanks DESC, f.forum_id ASC';
			$result = $this->db->sql_query_limit($sql, $end, $start);
			$u_search_forum = $this->controller_helper->route('gfksx_thanksforposts_toplist_controller', ['mode' => 'forum']);

			if (!$row = $this->db->sql_fetchrow($result))
			{
				trigger_error('RATING_VIEW_TOPLIST_NO');
			}
			else
			{
				$notoplist = false;
				do
				{
					if (!empty($row['forum_id']))
					{
						$u_viewforum = append_sid("{$this->phpbb_root_path}viewforum.$this->php_ext", 'f=' . $row['forum_id']);
						$folder_image = 'forum_read';
						$this->template->assign_block_vars('topforumrow', array_merge([
							'FORUM_FOLDER_IMG_SRC'		=> $this->user->img('forum_read', 'NO_NEW_POSTS', false, '', 'src'),
							'FORUM_IMG_STYLE'			=> $folder_image,
							'FORUM_NAME'				=> ($this->auth->acl_get('f_read', $row['forum_id'])) ? $row['forum_name'] : ((!empty($row['forum_id'])) ? $this->language->lang('SORRY_AUTH_READ') : ''),
							'U_VIEW_FORUM'				=> $u_viewforum,
							'FORUM_THANKS'				=> $row['forum_thanks'],
							'FORUM_REPUT'				=> $this->gfksx_helper->get_reput_percent($row['forum_thanks'], $max_forum_thanks),
							'S_THANKS_FORUM_REPUT_VIEW' => (bool) $this->config['thanks_forum_reput_view'],
						], $this->gfksx_helper->get_reput_template_vars()));
					}
				}
				while ($row = $this->db->sql_fetchrow($result));
				$this->db->sql_freeresult($result);
			}
		}

		if ($notoplist)
		{
			trigger_error('RATING_VIEW_TOPLIST_NO');
		}

		$this->pagination->generate_template_pagination($pagination_url, 'pagination', 'start', $total_match_count, $per_page, $start);

		// Output the page
		$u_toplist = $this->controller_helper->route('gfksx_thanksforposts_toplist_controller');
		$this->template->assign_vars([
			'PAGE_NUMBER'				=> $this->pagination->on_page($total_match_count, $per_page, $start),
			'PAGE_TITLE'				=> $page_title,
			'PHPBB_VERSION'				=> phpbb_version_compare(PHPBB_VERSION, '3.2.0', '>=') ? '3.2' : '3.1',
			'S_THANKS_FORUM_REPUT_VIEW' => (bool) $this->config['thanks_forum_reput_view'],
			'S_THANKS_TOPIC_REPUT_VIEW' => (bool) $this->config['thanks_topic_reput_view'],
			'S_THANKS_POST_REPUT_VIEW'	=> (bool) $this->config['thanks_post_reput_view'],
			'S_FULL_POST_RATING'		=> $full_post_rating,
			'S_FULL_TOPIC_RATING'		=> $full_topic_rating,
			'S_FULL_FORUM_RATING'		=> $full_forum_rating,
			'U_SEARCH_POST'				=> $u_search_post,
			'U_SEARCH_TOPIC'			=> $u_search_topic,
			'U_SEARCH_FORUM'			=> $u_search_forum,
		]);

		// Add breadcrumb
		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $this->language->lang('TOPLIST'),
			'U_BREADCRUMB'		=> $u_toplist,
		]);

		make_jumpbox(append_sid("{$this->phpbb_root_path}viewforum.$this->php_ext"));

		// Send all data to the template file
		return $this->controller_helper->render('@gfksx_thanksforposts/toplist_body.html', $page_title);
	}
}
