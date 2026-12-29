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

namespace gfksx\thanksforposts\event;

/**
* Event listener
*/
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
	/** @var array topic_thanks */
	protected $topic_thanks = [];

	/** @var int max_topic_thanks */
	protected $max_topic_thanks = 0;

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

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\controller\helper */
	protected $controller_helper;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var string phpbb_root_path */
	protected $phpbb_root_path;

	/** @var string phpEx */
	protected $php_ext;

	/** @var \gfksx\thanksforposts\core\helper */
	protected $helper;

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config                 $config                Config object
	 * @param \phpbb\db\driver\driver_interface    $db                    DBAL object
	 * @param \phpbb\auth\auth                     $auth                  Auth object
	 * @param \phpbb\template\template             $template              Template object
	 * @param \phpbb\user                          $user                  User object
	 * @param \phpbb\request\request_interface     $request               Request object
	 * @param \phpbb\controller\helper             $controller_helper     Controller helper object
	 * @param \phpbb\language\language             $language              Language object
	 * @param string                               $phpbb_root_path       phpbb_root_path
	 * @param string                               $php_ext               phpEx
	 * @param rxu\thanksforposts\core\helper       $helper                The extension helper object
	 * @access public
	 */
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\db\driver\driver_interface $db,
		\phpbb\auth\auth $auth,
		\phpbb\template\template $template,
		\phpbb\user $user,
		\phpbb\request\request_interface $request,
		\phpbb\controller\helper $controller_helper,
		\phpbb\language\language $language,
		$phpbb_root_path, $php_ext, $helper
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->auth = $auth;
		$this->template = $template;
		$this->user = $user;
		$this->request = $request;
		$this->controller_helper = $controller_helper;
		$this->language = $language;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->php_ext = $php_ext;
		$this->helper = $helper;
	}

	static public function getSubscribedEvents()
	{
		return [
			'core.index_modify_page_title'				=> 'get_thanks_list',
			'core.memberlist_view_profile'				=> 'memberlist_viewprofile',
			'core.delete_posts_in_transaction'			=> 'delete_post_thanks',
			'core.set_post_visibility_after'			=> 'invalidate_thanks_cache',
			'core.set_topic_visibility_after'			=> 'invalidate_thanks_cache',
			'core.move_topics_before_query'				=> 'move_topics_before_query',
			'core.move_posts_after'						=> 'move_posts_after',
			'core.acp_manage_forums_move_content_sql_before'	=> 'acp_manage_forums_move_content_sql_before',
			'core.delete_forum_content_before_query'	=> 'delete_forum_content_before_query',
			'core.delete_user_after'					=> 'delete_user_after',
			'core.viewforum_modify_topicrow'			=> 'viewforum_output_topics_reput',
			'core.viewforum_modify_topics_data'			=> 'viewforum_get_topics_reput',
			// Set lower priority for the case another ext want to change $post_list first
			'core.viewtopic_get_post_data'				=> ['viewtopic_handle_thanks', -2],
			'core.viewtopic_modify_post_row'			=> 'viewtopic_modify_postrow',
			'core.display_forums_before'				=> 'forumlist_display_rating',
			'core.display_forums_modify_template_vars'	=> 'forumlist_modify_template_vars',
			'core.user_setup'							=> 'load_language_on_setup',
			'core.page_header_after'					=> 'add_header_quicklinks',
			'core.viewtopic_modify_page_title'			=> 'markread',
			'core.viewtopic_assign_template_vars_before'=> 'viewtopic_check_f_thanks_auth',
			'paybas.recenttopics.modify_tpl_ary'		=> 'recenttopics_output_topics_reput',
			'paybas.recenttopics.modify_topics_list'	=> 'recenttopics_get_topics_reput',
			'core.permissions'							=> 'add_permission',
		];
	}

	public function get_thanks_list($event)
	{
		// Generate thankslist if required
		$thanks_list = [];
		if ($this->config['thanks_top_number'])
		{
			$thanks_list = $this->helper->get_toplist_index();
		}
		$s_thanks_list = $this->config['thanks_top_number'] && !empty($thanks_list);
		$vars = [
			'S_THANKS_LIST'		=> $s_thanks_list,
			'L_TOP_THANKS_LIST'	=> $this->config['thanks_top_number'] ? $this->language->lang('REPUT_TOPLIST', (int) $this->config['thanks_top_number']) : false,
		];
		if ($s_thanks_list)
		{
			// The index block links to the thanks list even for users whose
			// header quick link is hidden, so build the route here when needed.
			$vars['U_INDEX_THANKS_LIST'] = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller');
		}
		$this->template->assign_vars($vars);

		$this->template->assign_block_vars_array('toplistonindex', $thanks_list);
	}

	public function memberlist_viewprofile($event)
	{
		$member = $event['member'];
		$user_id = (int) $member['user_id'];

		if ($this->request->is_set('list_thanks'))
		{
			$this->helper->clear_list_thanks($user_id, $this->request->variable('list_thanks', ''));
		}
		if ($this->config['thanks_profilelist_view'])
		{
			$this->helper->output_thanks_memberlist($user_id);
		}
	}

	public function delete_post_thanks($event)
	{
		$post_ids = $event['post_ids'];
		$this->helper->delete_post_thanks($post_ids);
	}

	public function invalidate_thanks_cache($event)
	{
		$this->helper->invalidate_thanks_cache();
	}

	public function move_topics_before_query($event)
	{
		$event['table_ary'] = $this->helper->move_topic_thanks($event['topic_ids'], (int) $event['forum_id'], $event['table_ary']);
	}

	public function move_posts_after($event)
	{
		$forum_id = isset($event['forum_row']['forum_id']) ? (int) $event['forum_row']['forum_id'] : 0;
		$this->helper->move_post_thanks($event['post_ids'], (int) $event['topic_id'], $forum_id);
	}

	public function acp_manage_forums_move_content_sql_before($event)
	{
		$event['table_ary'] = $this->helper->move_forum_content_thanks($event['table_ary']);
	}

	public function delete_forum_content_before_query($event)
	{
		$event['table_ary'] = $this->helper->delete_forum_content_thanks((int) $event['forum_id'], $event['table_ary']);
	}

	public function delete_user_after($event)
	{
		$this->helper->delete_user_thanks($event['user_ids']);
	}

	public function viewforum_get_topics_reput($event)
	{
		$topic_list = $event['topic_list'];
		if (!empty($topic_list))
		{
			$this->topic_thanks = $this->helper->get_thanks_topic_number($topic_list);
			$this->max_topic_thanks = $this->helper->get_max_topic_thanks();
		}
	}

	public function viewforum_output_topics_reput($event)
	{
		$topic_row = $event['topic_row'];
		$topic_id = $topic_row['TOPIC_ID'];
		if ($this->max_topic_thanks && !empty($this->topic_thanks))
		{
			$topic_row = array_merge($topic_row, $this->helper->get_thanks_topic_reput($topic_id, $this->max_topic_thanks, $this->topic_thanks));
		}
		$event['topic_row'] = $topic_row;
	}

	public function viewtopic_handle_thanks($event)
	{
		$post_list = $event['post_list'];
		$forum_id = (int) $event['forum_id'];
		$topic_id = (int) $event['topic_id'];
		$this->helper->array_all_thanks($post_list, $forum_id);

		if ($this->request->is_set('thanks') && !$this->request->is_set('rthanks'))
		{
			$this->helper->insert_thanks($this->request->variable('thanks', 0), $this->user->data['user_id'], $forum_id, $post_list, $topic_id);
		}

		if ($this->request->is_set('rthanks') && !$this->request->is_set('thanks'))
		{
			$this->helper->delete_thanks($this->request->variable('rthanks', 0), $forum_id, $post_list, $topic_id);
		}

		if ($this->request->is_set('list_thanks'))
		{
			$this->helper->clear_list_thanks($this->request->variable('p', 0), $this->request->variable('list_thanks', ''));
		}
	}

	public function viewtopic_modify_postrow($event)
	{
		$row = $event['row'];
		$postrow = $event['post_row'];
		$topic_data = $event['topic_data'];
		$forum_id = (int) $row['forum_id'];
		$poster_id = (int) $row['user_id'];

		$this->helper->output_thanks($poster_id, $postrow, $row, $topic_data, $forum_id);

		$event['post_row'] = $postrow;
	}

	public function forumlist_display_rating($event)
	{
		if (!$this->config['thanks_forum_reput_view'])
		{
			return;
		}

		$forum_thanks_rating = [];
		foreach ($event['forum_rows'] as $row)
		{
			$forum_thanks_rating[] = (int) $row['forum_id'];
		}
		if (!count($forum_thanks_rating))
		{
			return;
		}

		$this->helper->get_max_forum_thanks();
		$this->helper->get_thanks_forum_number($forum_thanks_rating);
	}

	public function forumlist_modify_template_vars($event)
	{
		$forum_row = $event['forum_row'];
		$row = $event['row'];
		if ($this->config['thanks_forum_reput_view'])
		{
			$forum_row = array_merge($forum_row, $this->helper->get_thanks_forum_reput($row['forum_id']));
		}
		$event['forum_row'] = $forum_row;
	}

	public function load_language_on_setup($event)
	{
		$lang_set_ext = $event['lang_set_ext'];
		$lang_set_ext[] = [
			'ext_name' => 'gfksx/thanksforposts',
			'lang_set' => 'thanks_mod',
		];
		$event['lang_set_ext'] = $lang_set_ext;
	}

	public function add_header_quicklinks($event)
	{
		$s_display_thankslist = $this->auth->acl_get('u_viewthanks');
		$s_display_toplist = $this->auth->acl_get('u_viewtoplist') && ($this->config['thanks_post_reput_view'] || $this->config['thanks_topic_reput_view'] || $this->config['thanks_forum_reput_view']);
		$this->template->assign_vars([
			'U_THANKS_LIST'			=> $s_display_thankslist ? $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller') : '',
			'U_REPUT_TOPLIST'		=> $s_display_toplist ? $this->controller_helper->route('gfksx_thanksforposts_toplist_controller') : '',
			'S_DISPLAY_THANKSLIST'	=> $s_display_thankslist,
			'S_DISPLAY_TOPLIST'		=> $s_display_toplist,
			'THANKS_ICON'			=> $this->helper->get_thanks_icon(false),
			'THANKS_ICON_COLOR'		=> $this->helper->get_thanks_icon_color(false),
			'S_THANKS_MODAL_AVAILABLE'=> !empty($this->config['thanks_postlist_view']) && !empty($this->config['thanks_list_modal']) && $this->auth->acl_get('u_viewthanks'),
			'S_AJAX_ENABLED'		=> (bool) $this->config['thanks_ajax_enabled'],
		]);
	}

	public function markread($event)
	{
		$post_list = $event['post_list'];
		$this->helper->notification_markread($post_list);
	}

	public function viewtopic_check_f_thanks_auth($event)
	{
		$forum_id = (int) $event['forum_id'];
		$this->template->assign_vars([
			'S_FORUM_THANKS'	=> (bool) ($this->auth->acl_get('f_thanks', $forum_id)),
		]);
	}

	public function recenttopics_output_topics_reput($event)
	{
		$topic_row = $event['tpl_ary'];
		$topic_id = $topic_row['TOPIC_ID'];
		if ($this->max_topic_thanks && !empty($this->topic_thanks))
		{
			$topic_row = array_merge($topic_row, $this->helper->get_thanks_topic_reput($topic_id, $this->max_topic_thanks, $this->topic_thanks));
		}
		$event['tpl_ary'] = $topic_row;
	}

	public function recenttopics_get_topics_reput($event)
	{
		$topic_list = $event['topic_list'];
		if (!empty($topic_list))
		{
			$this->topic_thanks = $this->helper->get_thanks_topic_number($topic_list);
			$this->max_topic_thanks = $this->helper->get_max_topic_thanks();
		}
	}

	public function add_permission($event)
	{
		$permissions = array_merge($event['permissions'], [
			'f_thanks'		=> ['lang' => 'ACL_F_THANKS', 'cat' => 'misc'],
			'm_thanks'		=> ['lang' => 'ACL_M_THANKS', 'cat' => 'misc'],
			'u_viewthanks'	=> ['lang' => 'ACL_U_VIEWTHANKS', 'cat' => 'misc'],
			'u_viewtoplist'	=> ['lang' => 'ACL_U_VIEWTOPLIST', 'cat' => 'misc'],
		]);
		$event['permissions'] = $permissions;
	}
}
