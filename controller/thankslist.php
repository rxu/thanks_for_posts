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

class thankslist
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

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\pagination */
	protected $pagination;

	/** @var \phpbb\profilefields\manager */
	protected $profilefields_manager;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\controller\helper */
	protected $controller_helper;

	/** @var \phpbb\user_loader */
	protected $user_loader;

	/** @var \gfksx\thanksforposts\core\helper */
	protected $helper;

	/** @var string POSTS_TABLE */
	protected $posts_table;

	/** @var string SESSIONS_TABLE */
	protected $sessions_table;

	/** @var string THANKS_TABLE */
	protected $thanks_table;

	/** @var string USERS_TABLE */
	protected $users_table;

	/** @var string phpbb_root_path */
	protected $phpbb_root_path;

	/** @var string phpEx */
	protected $php_ext;

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config					$config					Config object
	 * @param \phpbb\db\driver\driver_interface		$db						DBAL object
	 * @param \phpbb\auth\auth						$auth					Auth object
	 * @param \phpbb\template\template				$template				Template object
	 * @param \phpbb\user							$user					User object
	 * @param \phpbb\language\language				$language				Language object
	 * @param \phpbb\cache\driver\driver_interface	$cache					Cache driver object
	 * @param \phpbb\pagination						$pagination				Pagination object
	 * @param \phpbb\profilefields\manager			$profilefields_manager	Profile fields manager object
	 * @param \phpbb\request\request_interface		$request				Request object
	 * @param \phpbb\controller\helper				$controller_helper		Controller helper object
	 * @param \phpbb\user_loader					$user_loader			User loader object
	 * @param \gfksx\thanksforposts\core\helper		$helper					Extension helper object
	 * @param string								$posts_table			POSTS_TABLE
	 * @param string								$sessions_table			SESSIONS_TABLE
	 * @param string								$thanks_table			THANKS_TABLE
	 * @param string								$users_table			USERS_TABLE
	 * @param string								$phpbb_root_path		phpbb_root_path
	 * @param string								$php_ext				phpEx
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
		\phpbb\pagination $pagination,
		\phpbb\profilefields\manager $profilefields_manager,
		\phpbb\request\request_interface $request,
		\phpbb\controller\helper $controller_helper,
		\phpbb\user_loader $user_loader,
		\gfksx\thanksforposts\core\helper $helper,
		$posts_table, $thanks_table, $sessions_table, $users_table, $phpbb_root_path, $php_ext
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->auth = $auth;
		$this->template = $template;
		$this->user = $user;
		$this->language = $language;
		$this->cache = $cache;
		$this->pagination = $pagination;
		$this->profilefields_manager = $profilefields_manager;
		$this->request = $request;
		$this->controller_helper = $controller_helper;
		$this->user_loader = $user_loader;
		$this->helper = $helper;
		$this->sessions_table = $sessions_table;
		$this->thanks_table = $thanks_table;
		$this->users_table = $users_table;
		$this->posts_table = $posts_table;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->php_ext = $php_ext;
	}

	/**
	 * Display the thanks list for a single post.
	 *
	 * With an AJAX request this returns a JSON response containing the next
	 * portion of the list. Without AJAX it renders a full page with regular
	 * pagination, providing a no-JavaScript fallback for the modal.
	 *
	 * @param int $post_id
	 * @return \Symfony\Component\HttpFoundation\Response|null
	 */
	public function post($post_id)
	{
		$this->language->add_lang('thanks_mod', 'gfksx/thanksforposts');

		if (!$this->config['thanks_postlist_view'])
		{
			trigger_error($this->language->lang('NO_VIEW_USERS_THANKS'));
		}

		if (!$this->auth->acl_get('u_viewthanks'))
		{
			if ($this->user->data['user_id'] != ANONYMOUS)
			{
				trigger_error('NO_VIEW_USERS_THANKS');
			}

			login_box('', $this->language->lang('LOGIN_EXPLAIN_THANKS'));
		}

		$post_id = (int) $post_id;
		$post = $this->helper->get_post_info($post_id);

		if (!$post || !$this->helper->can_view_post($post))
		{
			trigger_error($this->language->lang('THANKS_POST_NOT_FOUND'));
		}

		$forum_id = (int) $post['forum_id'];

		$per_page = max(1, (int) $this->config['thanks_modal_per_page']);
		$start = $this->request->variable('start', 0);

		$sql = 'SELECT COUNT(*) AS total_thanks
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
			WHERE t.post_id = ' . $post_id;
		$result = $this->db->sql_query($sql);
		$total = (int) $this->db->sql_fetchfield('total_thanks');
		$this->db->sql_freeresult($result);

		$start = $this->pagination->validate_start($start, $per_page, $total);

		$sql = 'SELECT t.user_id, t.thanks_time
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
			WHERE t.post_id = ' . $post_id . '
			ORDER BY t.thanks_time DESC, t.user_id ASC';
		$result = $this->db->sql_query_limit($sql, $per_page, $start);

		$user_ids = $thanks_users = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$user_ids[] = (int) $row['user_id'];
			$thanks_users[] = $row;
		}
		$this->db->sql_freeresult($result);

		$this->user_loader->load_users($user_ids);

		$loaded = 0;
		foreach ($thanks_users as $row)
		{
			$user_id = (int) $row['user_id'];

			$this->template->assign_block_vars('thanks_users', [
				'USERNAME_FULL'	=> $this->user_loader->get_username($user_id, 'full'),
				'U_PROFILE'		=> $this->user_loader->get_username($user_id, 'profile'),
				'AVATAR_IMG'	=> $this->user_loader->get_avatar($user_id),
				'THANKS_TIME'	=> $this->user->format_date((int) $row['thanks_time']),
				'U_POST_LINK'	=> '',
			]);
			$loaded++;
		}

		$has_more = ($start + $loaded) < $total;
		$next_start = $has_more ? ($start + $per_page) : $total;
		$thanks_icon = $this->helper->get_thanks_icon(false);
		$thanks_icon_color = $this->helper->get_thanks_icon_color(false);
		$total_label = $this->language->lang('THANKS', $total);
		$can_clear = $this->auth->acl_get('m_thanks', $forum_id);
		$clear_url = append_sid("{$this->phpbb_root_path}viewtopic.{$this->php_ext}", 'f=' . $forum_id . '&amp;p=' . $post_id . '&amp;list_thanks=post');

		$this->template->assign_vars([
			'TOTAL'				=> $total,
			'TOTAL_LABEL'		=> $total_label,
			'THANKS_ICON'		=> $thanks_icon,
			'THANKS_ICON_COLOR'	=> $thanks_icon_color,
			'POST_SUBJECT'		=> censor_text($post['post_subject']),
			'POST_AUTHOR_FULL'	=> get_username_string('full', (int) $post['poster_id'], $post['username'], $post['user_colour'], $post['post_username'] ?? ''),
			'U_VIEW_POST'		=> append_sid("{$this->phpbb_root_path}viewtopic.{$this->php_ext}", 'p=' . $post_id . '#p' . $post_id),
			'U_THANKS'			=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller'),
			'S_MOD_THANKS'		=> $can_clear,
			'U_CLEAR_LIST_THANKS_POST' => $clear_url,
		]);

		if ($this->request->is_ajax())
		{
			$this->template->set_filenames([
				'body' => '@gfksx_thanksforposts/thanks_modal_list.html',
			]);

			$json_response = new \phpbb\json_response();
			$json_response->send([
				'html'			=> $this->template->assign_display('body'),
				'total'			=> $total,
				'total_label'	=> $total_label,
				'has_more'		=> $has_more,
				'next_start'	=> $next_start,
				'can_clear'		=> (bool) $can_clear,
				'clear_url'		=> htmlspecialchars_decode($clear_url, ENT_COMPAT),
			]);
		}

		$pagination_url = $this->controller_helper->route('gfksx_thanksforposts_thankslist_post', ['post_id' => $post_id]);
		$this->pagination->generate_template_pagination($pagination_url, 'pagination', 'start', $total, $per_page, $start);

		$this->template->assign_vars([
			'PAGE_NUMBER'	=> $this->pagination->on_page($total, $per_page, $start),
		]);

		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $this->language->lang('GRATITUDES'),
			'U_BREADCRUMB'		=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller'),
		]);

		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $this->language->lang('THANKS_MODAL_TITLE'),
			'U_BREADCRUMB'		=> $pagination_url,
		]);

		make_jumpbox(append_sid("{$this->phpbb_root_path}viewforum.{$this->php_ext}"));

		return $this->controller_helper->render('@gfksx_thanksforposts/thanks_post_list.html', $this->language->lang('THANKS_MODAL_TITLE'));
	}

	/**
	 * Display the thanks list for a user profile.
	 *
	 * With an AJAX request this returns a JSON response containing the next
	 * portion of the list for the modal window. Without AJAX it renders a full
	 * page with regular pagination, providing a no-JavaScript fallback.
	 *
	 * @param int    $user_id Profile user ID
	 * @param string $give    'true' for thanks given, 'false' for thanks received
	 * @return \Symfony\Component\HttpFoundation\Response|null
	 */
	public function profile($user_id, $give)
	{
		$this->language->add_lang('thanks_mod', 'gfksx/thanksforposts');

		if (!$this->config['thanks_profilelist_view'])
		{
			trigger_error($this->language->lang('NO_VIEW_USERS_THANKS'));
		}

		if (!$this->auth->acl_get('u_viewthanks'))
		{
			if ($this->user->data['user_id'] != ANONYMOUS)
			{
				trigger_error('NO_VIEW_USERS_THANKS');
			}

			login_box('', $this->language->lang('LOGIN_EXPLAIN_THANKS'));
		}

		$user_id = (int) $user_id;
		$give = ($give === 'true');

		$this->user_loader->load_users([$user_id]);
		$member = $this->user_loader->get_user($user_id);

		if (empty($member) || $user_id == ANONYMOUS || (int) $member['user_id'] !== $user_id)
		{
			trigger_error($this->language->lang('NO_USER'));
		}

		// For "given" lists we display the users the profile owner thanked,
		// for "received" lists the users who thanked the profile owner.
		$listed_field = $give ? 'poster_id' : 'user_id';
		$owner_field = $give ? 'user_id' : 'poster_id';
		$visibility_sql = $this->helper->get_visibility_sql('post', 'p.');
		$topic_visibility_sql = $this->helper->get_visibility_sql('topic', 'tt.');

		$per_page = max(1, (int) $this->config['thanks_modal_per_page']);
		$start = $this->request->variable('start', 0);

		$sql = 'SELECT COUNT(*) AS total_thanks
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
			INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.' . $listed_field . '
			WHERE t.' . $owner_field . ' = ' . $user_id . '
				AND ' . $visibility_sql . '
				AND ' . $topic_visibility_sql;
		$result = $this->db->sql_query($sql);
		$total = (int) $this->db->sql_fetchfield('total_thanks');
		$this->db->sql_freeresult($result);

		$start = $this->pagination->validate_start($start, $per_page, $total);

		$sql = 'SELECT t.' . $listed_field . ' AS listed_id, t.post_id, t.thanks_time
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
			INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.' . $listed_field . '
			WHERE t.' . $owner_field . ' = ' . $user_id . '
				AND ' . $visibility_sql . '
				AND ' . $topic_visibility_sql . '
			ORDER BY t.thanks_time DESC, t.post_id DESC, t.' . $listed_field . ' ASC';
		$result = $this->db->sql_query_limit($sql, $per_page, $start);

		$user_ids = $thanks_users = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$user_ids[] = (int) $row['listed_id'];
			$thanks_users[] = $row;
		}
		$this->db->sql_freeresult($result);

		$this->user_loader->load_users($user_ids);

		$loaded = 0;
		foreach ($thanks_users as $row)
		{
			$listed_id = (int) $row['listed_id'];
			$post_id = (int) $row['post_id'];

			$this->template->assign_block_vars('thanks_users', [
				'USERNAME_FULL'	=> $this->user_loader->get_username($listed_id, 'full'),
				'U_PROFILE'		=> $this->user_loader->get_username($listed_id, 'profile'),
				'AVATAR_IMG'	=> $this->user_loader->get_avatar($listed_id),
				'THANKS_TIME'	=> $this->user->format_date((int) $row['thanks_time']),
				'U_POST_LINK'	=> append_sid("{$this->phpbb_root_path}viewtopic.{$this->php_ext}", 'p=' . $post_id . '#p' . $post_id),
			]);
			$loaded++;
		}

		$has_more = ($start + $loaded) < $total;
		$next_start = $has_more ? ($start + $per_page) : $total;
		$title = html_entity_decode($this->language->lang($give ? 'GIVEN' : 'RECEIVED'), ENT_QUOTES);
		$total_label = $this->language->lang('THANKS', $total);
		$empty_label = $this->language->lang('THANKS_LIST_EMPTY');
		$can_clear = $this->auth->acl_get('m_thanks');
		$clear_url = append_sid("{$this->phpbb_root_path}memberlist.{$this->php_ext}", 'mode=viewprofile&amp;u=' . $user_id . '&amp;list_thanks=' . ($give ? 'give' : 'receive'));
		$u_profile = append_sid("{$this->phpbb_root_path}memberlist.{$this->php_ext}", 'mode=viewprofile&amp;u=' . $user_id);

		$this->template->assign_vars([
			'TOTAL'						=> $total,
			'TOTAL_LABEL'				=> $total_label,
			'MODAL_TITLE'				=> $title,
			'PROFILE_USER_FULL'			=> $this->user_loader->get_username($user_id, 'full'),
			'U_VIEW_PROFILE'			=> $u_profile,
			'THANKS_ICON'				=> $this->helper->get_thanks_icon(false),
			'THANKS_ICON_COLOR'			=> $this->helper->get_thanks_icon_color(false),
			'S_MOD_THANKS'				=> $can_clear,
			'U_CLEAR_LIST_THANKS_PROFILE'	=> $clear_url,
		]);

		if ($this->request->is_ajax())
		{
			$this->template->set_filenames([
				'body' => '@gfksx_thanksforposts/thanks_modal_list.html',
			]);

			$json_response = new \phpbb\json_response();
			$json_response->send([
				'html'			=> $this->template->assign_display('body'),
				'total'			=> $total,
				'total_label'	=> $total_label,
				'title'			=> $title,
				'empty_label'	=> $empty_label,
				'has_more'		=> $has_more,
				'next_start'	=> $next_start,
				'can_clear'		=> (bool) $can_clear,
				'clear_url'		=> htmlspecialchars_decode($clear_url, ENT_COMPAT),
			]);
		}

		$pagination_url = $this->controller_helper->route('gfksx_thanksforposts_thankslist_profile', ['user_id' => $user_id, 'give' => $give ? 'true' : 'false']);
		$this->pagination->generate_template_pagination($pagination_url, 'pagination', 'start', $total, $per_page, $start);

		$this->template->assign_vars([
			'PAGE_NUMBER'	=> $this->pagination->on_page($total, $per_page, $start),
		]);

		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $this->language->lang('GRATITUDES'),
			'U_BREADCRUMB'		=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller'),
		]);

		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $title,
			'U_BREADCRUMB'		=> $pagination_url,
		]);

		make_jumpbox(append_sid("{$this->phpbb_root_path}viewforum.{$this->php_ext}"));

		return $this->controller_helper->render('@gfksx_thanksforposts/thanks_profile_list.html', $title);
	}

	public function main($mode, $author_id, $give)
	{
		$this->language->add_lang(['memberlist', 'groups', 'search']);
		$this->language->add_lang('thanks_mod', 'gfksx/thanksforposts');

		// Grab data
		$row_number	= $total_users = 0;
		$rows = $user_ids = $cp_row = [];
		$sthanks = false;

		if (!$this->auth->acl_gets('u_viewthanks'))
		{
			if ($this->user->data['user_id'] != ANONYMOUS)
			{
				trigger_error('NO_VIEW_USERS_THANKS');
			}
			login_box('', $this->language->lang('LOGIN_EXPLAIN_THANKS'));
		}

		$top = max(0, (int) $this->request->variable('top', 0));
		$start = $this->request->variable('start', 0);
		$default_key = 'e';
		$sort_key = $this->request->variable('sk', $default_key);
		if (!in_array($sort_key, ['e', 'f']))
		{
			$sort_key = $default_key;
		}
		$sort_dir = $this->request->variable('sd', 'd');
		$topic_id = $this->request->variable('t', 0);
		$return_chars = $this->request->variable('ch', ($topic_id) ? -1 : 300);

		switch ($mode)
		{
			case 'givens':
				$per_page = $this->config['posts_per_page'];
				$page_title = $this->language->lang('SEARCH');
				$template_html = '@gfksx_thanksforposts/thanks_results.html';
				$visibility_sql = $this->helper->get_visibility_sql('post', 'p.');
				$topic_visibility_sql = $this->helper->get_visibility_sql('topic', 'tt.');

				switch ($give)
				{
					case 'true':
						$u_search = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $author_id, 'give' => 'true']);

						$sql = 'SELECT COUNT(DISTINCT t.post_id) AS total_match_count
							FROM ' . $this->thanks_table . ' t
							INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
							INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
							INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
							INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
							WHERE t.user_id = ' . (int) $author_id . '
								AND ' . $visibility_sql . '
								AND ' . $topic_visibility_sql;
						$where = 'user_id';
					break;

					case 'false':
					default:
						$u_search = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $author_id, 'give' => 'false']);

						$sql = 'SELECT COUNT(DISTINCT t.post_id) AS total_match_count
							FROM ' . $this->thanks_table . ' t
							INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
							INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
							INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
							INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
							WHERE t.poster_id = ' . (int) $author_id . '
								AND ' . $visibility_sql . '
								AND ' . $topic_visibility_sql;
						$where = 'poster_id';
					break;
				}
				$result = $this->db->sql_query($sql);

				if (!$row = $this->db->sql_fetchrow($result))
				{
					break;
				}
				else
				{
					$total_match_count = (int) $row['total_match_count'];
					$this->db->sql_freeresult($result);

					$start = $this->pagination->validate_start($start, $per_page, $total_match_count);

					$sql_array = [
						'SELECT'	=> 'u.username, u.user_colour, p.poster_id, p.post_id, p.topic_id, p.forum_id, p.post_time, p.post_subject, p.post_username, p.bbcode_bitfield, p.bbcode_uid, p.enable_bbcode, p.enable_smilies, p.enable_magic_url',
						'FROM'		=> [$this->thanks_table => 't', $this->posts_table => 'p', TOPICS_TABLE => 'tt'],
						'LEFT_JOIN' => [
							[
								'FROM'	=> [$this->users_table => 'u'],
								'ON'	=> 't.poster_id = u.user_id',
							],
							[
								'FROM'	=> [$this->users_table => 'ut'],
								'ON'	=> 't.user_id = ut.user_id',
							],
						],
						'WHERE'		=> 't.post_id = p.post_id AND tt.topic_id = p.topic_id AND t.' . $where . ' = ' . (int) $author_id . '
							AND u.user_id = t.poster_id AND ut.user_id = t.user_id AND ' . $visibility_sql . ' AND ' . $topic_visibility_sql,
						'ORDER_BY'	=> 'p.post_time DESC, p.post_id DESC',
					];
					$sql = $this->db->sql_build_query('SELECT_DISTINCT', $sql_array);
					$result = $this->db->sql_query_limit($sql, $per_page, $start);

					$rowset = [];
					while ($row = $this->db->sql_fetchrow($result))
					{
						$rowset[] = $row;
					}
					$this->db->sql_freeresult($result);

					if (!empty($rowset))
					{
						// post_text is ntext on MSSQL and cannot be used in SELECT DISTINCT,
						// so fetch it separately.
						$post_ids = [];
						foreach ($rowset as $row)
						{
							$post_ids[] = (int) $row['post_id'];
						}
						$sql = 'SELECT post_id, post_text
							FROM ' . $this->posts_table . '
							WHERE ' . $this->db->sql_in_set('post_id', $post_ids);
						$result = $this->db->sql_query($sql);
						$post_texts = [];
						while ($row = $this->db->sql_fetchrow($result))
						{
							$post_texts[(int) $row['post_id']] = $row['post_text'];
						}
						$this->db->sql_freeresult($result);

						$text_only_message = '';
						foreach ($rowset as $row)
						{
							$row['post_text'] = $post_texts[(int) $row['post_id']] ?? '';
							$post_subject = censor_text($row['post_subject']);
							// We pre-process some variables here for later usage
							$row['post_text'] = censor_text($row['post_text']);
							$text_only_message = $row['post_text'];

							// Make list items visible as such
							if ($row['bbcode_uid'])
							{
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

							if ($row['display_text_only'])
							{
								// Limit the message length to return_chars value
								$row['post_text'] = get_context($row['post_text'], [], $return_chars);
								$row['post_text'] = bbcode_nl2br($row['post_text']);
							}
							else
							{
								$flags = (($row['enable_bbcode']) ? OPTION_FLAG_BBCODE : 0) + (($row['enable_smilies']) ? OPTION_FLAG_SMILIES : 0) + (($row['enable_magic_url']) ? OPTION_FLAG_LINKS : 0);
								$row['post_text'] =	generate_text_for_display($row['post_text'], $row['bbcode_uid'], $row['bbcode_bitfield'], $flags);
							}

							$this->template->assign_block_vars('searchresults', [
								'POST_AUTHOR_FULL'	=> get_username_string('full', $row['poster_id'], $row['username'], $row['user_colour'], $row['post_username']),
								'POST_AUTHOR_COLOUR'=> get_username_string('colour', $row['poster_id'], $row['username'], $row['user_colour'], $row['post_username']),
								'POST_AUTHOR'		=> get_username_string('username', $row['poster_id'], $row['username'], $row['user_colour'], $row['post_username']),
								'U_POST_AUTHOR'		=> get_username_string('profile', $row['poster_id'], $row['username'], $row['user_colour'], $row['post_username']),
								'POST_SUBJECT'		=> ($this->auth->acl_get('f_read', $row['forum_id'])) ? $post_subject : ((!empty($row['forum_id'])) ? '' : $post_subject),
								'POST_DATE'			=> (!empty($row['post_time'])) ? $this->user->format_date($row['post_time']) : '',
								'MESSAGE'			=> ($this->auth->acl_get('f_read', $row['forum_id'])) ? $row['post_text'] : ((!empty($row['forum_id'])) ? $this->language->lang('SORRY_AUTH_READ') : $row['post_text']),
								'FORUM_ID'			=> $row['forum_id'],
								'TOPIC_ID'			=> $row['topic_id'],
								'POST_ID'			=> $row['post_id'],
								'U_VIEW_TOPIC'		=> append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 't=' . $row['topic_id']),
								'U_VIEW_FORUM'		=> append_sid("{$this->phpbb_root_path}viewforum.$this->php_ext", 'f=' . $row['forum_id']),
								'U_VIEW_POST'		=> (!empty($row['post_id'])) ? append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", "t=" . $row['topic_id'] . '&amp;p=' . $row['post_id']) . '#p' . $row['post_id'] : '',
							]);
						}
					}
				}

				if ($total_match_count > 1000)
				{
					$total_match_count--;
					$l_search_matches = $this->language->lang('FOUND_MORE_SEARCH_MATCHES', $total_match_count);
				}
				else
				{
					$l_search_matches = $this->language->lang('FOUND_SEARCH_MATCHES', $total_match_count);
				}
				$this->pagination->generate_template_pagination($u_search, 'pagination', 'start', $total_match_count, $per_page, $start);
				$this->template->assign_vars([
					'PAGE_NUMBER'		=> $this->pagination->on_page($total_match_count, $per_page, $start),
					'TOTAL_MATCHES'		=> $total_match_count,
					'SEARCH_MATCHES'	=> $l_search_matches,
					'U_THANKS'			=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller'),
				]);

			break;

			default:
				$page_title = $this->language->lang('THANKS_USER');
				$template_html = 'thankslist_body.html';
				$visibility_sql = $this->helper->get_visibility_sql('post', 'p.');
				$topic_visibility_sql = $this->helper->get_visibility_sql('topic', 'tt.');

				$sql = 'SELECT COUNT(*) AS total_users
					FROM (
						SELECT t.poster_id AS user_id
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
						INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
						INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
						INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
						WHERE ' . $visibility_sql . '
							AND ' . $topic_visibility_sql . '
						UNION
						SELECT t.user_id
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
						INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
						INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
						INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
						WHERE ' . $visibility_sql . '
							AND ' . $topic_visibility_sql . '
					) thanks_users';
				$result = $this->db->sql_query($sql);
				$total_users = (int) $this->db->sql_fetchfield('total_users') ?: 0;
				$this->db->sql_freeresult($result);

				if (!$total_users)
				{
					trigger_error($this->language->lang('THANKS_LIST_EMPTY'));
				}

				// Build a relevant pagination_url
				$params = [
					'sk'	=> $sort_key,
					'sd'	=> $sort_dir,
				];
				$pagination_url = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller', $params);

				if ($top)
				{
					$limit = $top;
					$start = 0;
					$total_users = min($total_users, $top);
					$page_title = $this->language->lang('REPUT_TOPLIST', $top);
				}
				else
				{
					$limit = (int) $this->config['topics_per_page'];
				}

				$start = $this->pagination->validate_start($start, $limit, $total_users);

				$stats_field = ($sort_key == 'f') ? 'givens' : 'received';
				$sort_dir_sql = ($sort_dir == 'a') ? 'ASC' : 'DESC';

				// Aggregate thanks on visible posts per user
				$sql = 'SELECT user_id, SUM(received_count) AS received, SUM(given_count) AS givens
					FROM (
						SELECT t.poster_id AS user_id, COUNT(*) AS received_count, 0 AS given_count
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
						INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
						INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
						INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
						WHERE ' . $visibility_sql . '
							AND ' . $topic_visibility_sql . '
						GROUP BY t.poster_id
						UNION ALL
						SELECT t.user_id, 0 AS received_count, COUNT(*) AS given_count
						FROM ' . $this->thanks_table . ' t
						INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
						INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = p.topic_id
						INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
						INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
						WHERE ' . $visibility_sql . '
							AND ' . $topic_visibility_sql . '
						GROUP BY t.user_id
					) thanks_tally_data
					GROUP BY user_id
					HAVING SUM(received_count) > 0 OR SUM(given_count) > 0
					ORDER BY ' . $stats_field . ' ' . $sort_dir_sql . ', user_id ASC';
				$result = $this->db->sql_query_limit($sql, $limit, $start);

				while ($row = $this->db->sql_fetchrow($result))
				{
					$rows[(int) $row['user_id']] = [
						'received'	=> (int) $row['received'],
						'givens'	=> (int) $row['givens'],
					];
				}
				$this->db->sql_freeresult($result);

				$user_ids = array_keys($rows);

				$sql = 'SELECT session_user_id, MAX(session_time) AS session_time
					FROM ' . $this->sessions_table . '
					WHERE session_time >= ' . (time() - (int) $this->config['session_length']) . '
						AND ' . $this->db->sql_in_set('session_user_id', $user_ids) . '
					GROUP BY session_user_id';
				$result_sessions = $this->db->sql_query($sql);

				$session_times = [];
				while ($session = $this->db->sql_fetchrow($result_sessions))
				{
					$session_times[$session['session_user_id']] = $session['session_time'];
				}
				$this->db->sql_freeresult($result_sessions);

				// Load custom profile fields
				if ($this->config['load_cpf_memberlist'])
				{
					$cp_row = $this->profilefields_manager->generate_profile_fields_template_headlines('field_show_on_ml');
					foreach ($cp_row as $profile_field)
					{
						$this->template->assign_block_vars('custom_fields', $profile_field);
					}

					// Grab all profile fields from users in id cache for later use - similar to the poster cache
					$profile_fields_cache = $this->profilefields_manager->grab_profile_fields_data($user_ids);

					// Filter the fields we don't want to show
					foreach ($profile_fields_cache as $user_id => $user_profile_fields)
					{
						foreach ($user_profile_fields as $field_ident => $profile_field)
						{
							if (!$profile_field['data']['field_show_on_ml'])
							{
								unset($profile_fields_cache[$user_id][$field_ident]);
							}
						}
					}
				}

				$this->user_loader->load_users($user_ids);
				foreach ($user_ids as $user_id)
				{
					$row = $this->user_loader->get_user($user_id);
					$row['session_time'] = (!empty($session_times[$row['user_id']])) ? (int) $session_times[$row['user_id']] : 0;
					$row['last_visit'] = (!empty($row['session_time'])) ? (int) $row['session_time'] : (int) $row['user_lastvisit'];

					$sthanks = true;

					// Custom Profile Fields
					$cp_row = [];
					if ($this->config['load_cpf_memberlist'] && isset($profile_fields_cache[$user_id]))
					{
						$cp_row = $this->profilefields_manager->generate_profile_fields_template_data($profile_fields_cache[$user_id], false);
					}

					if (!function_exists('phpbb_show_profile'))
					{
						include($this->phpbb_root_path . 'includes/functions_display.' . $this->php_ext);
					}

					$memberrow = array_merge(phpbb_show_profile($row, false, false, false), [
						'ROW_NUMBER'			=> $row_number + ($start + 1),
						'GIVENS'				=> $rows[$user_id]['givens'],
						'RECEIVED'				=> $rows[$user_id]['received'],
						'U_SEARCH_USER_GIVENS'	=> ($this->auth->acl_get('u_search')) ? $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $user_id, 'give' => 'true']) : '',
						'U_SEARCH_USER_RECEIVED'=> ($this->auth->acl_get('u_search')) ? $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $user_id, 'give' => 'false']) : ''
					]);

					if (isset($cp_row['row']) && count($cp_row['row']))
					{
						$memberrow = array_merge($memberrow, $cp_row['row']);
					}

					$this->template->assign_block_vars('memberrow', $memberrow);

					if (isset($cp_row['blockrow']) && count($cp_row['blockrow']))
					{
						foreach ($cp_row['blockrow'] as $field_data)
						{
							$this->template->assign_block_vars('memberrow.custom_fields', $field_data);
						}
					}
					$row_number++;
				}
				$this->pagination->generate_template_pagination($pagination_url, 'pagination', 'start', $total_users, $limit, $start);
				$this->template->assign_vars([
					'PAGE_NUMBER'		=> $this->pagination->on_page($total_users, $limit, $start),
					'U_SORT_THANKS_R'	=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller', ['mode' => $mode, 'sk' => 'e', 'sd' => (($sort_key == 'e' && $sort_dir == 'd') ? 'a' : 'd')]),
					'U_SORT_THANKS_G'	=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller', ['mode' => $mode, 'sk' => 'f', 'sd' => (($sort_key == 'f' && $sort_dir == 'd') ? 'a' : 'd')]),
					'S_VIEWONLINE'		=> $this->auth->acl_get('u_viewonline'),
				]);
			break;
		}

		// Output the page
		$u_thankslist = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller');
		$this->template->assign_vars([
			'TOTAL_USERS'		=> $this->language->lang('LIST_USERS', $total_users),
			'U_THANKS'			=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller'),
			'S_THANKS'			=> $sthanks,
		]);

		// Add breadcrumb
		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $this->language->lang('GRATITUDES'),
			'U_BREADCRUMB'		=> $u_thankslist,
		]);

		make_jumpbox(append_sid("{$this->phpbb_root_path}viewforum.$this->php_ext"));

		// Send all data to the template file
		return $this->controller_helper->render($template_html, $page_title);
	}
}
