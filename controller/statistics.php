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

namespace gfksx\thanksforposts\controller;

class statistics
{
	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\controller\helper */
	protected $controller_helper;

	/** @var \phpbb\user_loader */
	protected $user_loader;

	/** @var \gfksx\thanksforposts\core\statistics */
	protected $statistics;

	/** @var string phpbb_root_path */
	protected $phpbb_root_path;

	/** @var string phpEx */
	protected $php_ext;

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config					$config				Config object
	 * @param \phpbb\auth\auth						$auth				Auth object
	 * @param \phpbb\template\template				$template			Template object
	 * @param \phpbb\user							$user				User object
	 * @param \phpbb\language\language				$language			Language object
	 * @param \phpbb\request\request_interface		$request			Request object
	 * @param \phpbb\controller\helper				$controller_helper	Controller helper object
	 * @param \phpbb\user_loader					$user_loader		User loader object
	 * @param \gfksx\thanksforposts\core\statistics	$statistics			Statistics object
	 * @param string								$phpbb_root_path	phpbb_root_path
	 * @param string								$php_ext			phpEx
	 * @access public
	 */
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\auth\auth $auth,
		\phpbb\template\template $template,
		\phpbb\user $user,
		\phpbb\language\language $language,
		\phpbb\request\request_interface $request,
		\phpbb\controller\helper $controller_helper,
		\phpbb\user_loader $user_loader,
		\gfksx\thanksforposts\core\statistics $statistics,
		$phpbb_root_path, $php_ext
	)
	{
		$this->config = $config;
		$this->auth = $auth;
		$this->template = $template;
		$this->user = $user;
		$this->language = $language;
		$this->request = $request;
		$this->controller_helper = $controller_helper;
		$this->user_loader = $user_loader;
		$this->statistics = $statistics;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->php_ext = $php_ext;
	}

	/**
	 * Display the public thanks statistics page.
	 *
	 * @return \Symfony\Component\HttpFoundation\Response
	 */
	public function main()
	{
		$this->language->add_lang(['thanks_mod', 'thanks_stats'], 'gfksx/thanksforposts');

		if (empty($this->config['thanks_stats_enable']))
		{
			trigger_error($this->language->lang('THANKS_STATS_DISABLED'));
		}

		$can_basic = $this->auth->acl_get('u_viewthanksstats');
		$can_full = $can_basic && $this->auth->acl_get('u_viewthanks');

		if (!$can_basic)
		{
			if ($this->user->data['user_id'] != ANONYMOUS)
			{
				trigger_error('NO_VIEW_USERS_THANKS');
			}

			login_box('', $this->language->lang('LOGIN_EXPLAIN_THANKS'));
		}

		$is_basic = !$can_full;
		$period = $this->request->variable('period', '30');
		$user_id = (int) $this->user->data['user_id'];
		$ex_fid_ary = array_keys($this->auth->acl_getf('!f_read', true)) ?: false;

		$data = $this->statistics->get_data($ex_fid_ary, $period, $user_id, !$is_basic);

		$this->user_loader->load_users($data['user_ids']);

		$u_stats = $this->controller_helper->route('gfksx_thanksforposts_stats_controller');
		$u_thankslist = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller');

		$this->assign_period_links($data['period']);
		$this->assign_summary($data, $is_basic);
		$this->assign_series($data['series']);
		$this->assign_weekday($data['weekday']);
		$this->assign_top_receivers($data['top_receivers']);
		$this->assign_top_givers($data['top_givers']);
		$this->assign_rising($data['rising']);
		$this->assign_newcomers($data['newcomers']);
		$this->assign_mutual($data['mutual']);
		$this->assign_returning($data['returning']);
		$this->assign_distribution($data['distribution']);
		$this->assign_clubs($data['clubs']);
		$this->assign_records($data['records']);
		$this->assign_forums($data['forums']);
		$this->assign_personal($data['personal']);

		$this->template->assign_vars([
			'PAGE_TITLE'		=> $this->language->lang('THANKS_STATS'),
			'U_THANKS_STATS'	=> $u_stats,
			'U_THANKS_LIST'		=> $u_thankslist,
			'U_LOGIN'			=> append_sid("{$this->phpbb_root_path}ucp.{$this->php_ext}", 'mode=login'),
			'S_THANKS_STATS_BASIC'	=> $is_basic,
			'S_THANKS_STATS_ALL'	=> (bool) $data['is_all'],
			'S_IS_LOGGED_IN'		=> ($user_id != ANONYMOUS),
		]);

		if (!$is_basic)
		{
			$this->template->assign_block_vars('navlinks', [
				'BREADCRUMB_NAME'	=> $this->language->lang('GRATITUDES'),
				'U_BREADCRUMB'		=> $u_thankslist,
			]);
		}

		$this->template->assign_block_vars('navlinks', [
			'BREADCRUMB_NAME'	=> $this->language->lang('THANKS_STATS'),
			'U_BREADCRUMB'		=> $u_stats,
		]);

		make_jumpbox(append_sid("{$this->phpbb_root_path}viewforum.{$this->php_ext}"));

		return $this->controller_helper->render(
			'@gfksx_thanksforposts/thanks_stats_body.html',
			$this->language->lang('THANKS_STATS')
		);
	}

	/**
	 * Assign the period navigation links.
	 *
	 * @param string $active
	 * @return void
	 */
	protected function assign_period_links($active)
	{
		$periods = ['7', '30', '90', '365', 'all'];
		foreach ($periods as $period)
		{
			$this->template->assign_vars([
				'U_PERIOD_' . strtoupper($period)	=> $this->controller_helper->route('gfksx_thanksforposts_stats_controller', ['period' => $period]),
				'S_PERIOD_' . strtoupper($period)	=> ($active === $period),
			]);
		}
	}

	/**
	 * Assign the KPI cards.
	 *
	 * @param array $data
	 * @param bool  $is_basic
	 * @return void
	 */
	protected function assign_summary($data, $is_basic)
	{
		$growth = $data['growth'];
		$growth_text = '';
		if ($growth !== null)
		{
			$growth_text = ($growth > 0 ? '+' : '') . number_format($growth, 1) . '%';
		}

		$per_day = 0;
		if ($data['period_days'])
		{
			$per_day = $data['current']['thanks'] / $data['period_days'];
		}
		else if (!empty($data['total']['first_time']))
		{
			$days = max(1, (int) ceil((time() - $data['total']['first_time']) / 86400));
			$per_day = $data['current']['thanks'] / $days;
		}

		$this->template->assign_vars([
			'S_HAS_DATA'			=> ($data['total']['thanks'] > 0),
			'S_HAS_PERIOD_DATA'		=> ($data['current']['thanks'] > 0),
			'S_HAS_UNKNOWN_TIME'	=> ($data['unknown_time'] > 0),
			'UNKNOWN_TIME'			=> $data['unknown_time'],
			'TOTAL_THANKS'			=> $data['total']['thanks'],
			'TOTAL_GIVERS'			=> $data['total']['givers'],
			'TOTAL_RECEIVERS'		=> $data['total']['receivers'],
			'PERIOD_THANKS'			=> $data['current']['thanks'],
			'PERIOD_GIVERS'			=> $data['current']['givers'],
			'PERIOD_RECEIVERS'		=> $data['current']['receivers'],
			'PERIOD_PER_DAY'		=> number_format($per_day, 1),
			'S_HAS_GROWTH'			=> ($growth !== null),
			'GROWTH'				=> $growth_text,
			'S_GROWTH_UP'			=> ($growth !== null && $growth > 0),
			'S_GROWTH_DOWN'			=> ($growth !== null && $growth < 0),
			'S_FULL_STATS'			=> !$is_basic,
			'S_HAS_PERSONAL'		=> !empty($data['personal']),
			'MEDIAN'				=> number_format($data['stats']['median'], 1),
			'P90'					=> number_format($data['stats']['p90'], 1),
			'TOP10_SHARE'			=> number_format($data['stats']['top10_share'], 1) . '%',
			'AVERAGE'				=> number_format($data['stats']['average'], 1),
		]);
	}

	/**
	 * Assign the timeline bars.
	 *
	 * @param array $series
	 * @return void
	 */
	protected function assign_series($series)
	{
		foreach ($series as $row)
		{
			$this->template->assign_block_vars('stats_series', [
				'LABEL'			=> $row['label'],
				'TITLE'			=> $row['title'],
				'COUNT'			=> $row['count'],
				'HEIGHT'		=> $row['height'],
				'S_SHOW_LABEL'	=> (bool) $row['show_label'],
			]);
		}
	}

	/**
	 * Assign the weekday rhythm bars.
	 *
	 * @param array $weekday
	 * @return void
	 */
	protected function assign_weekday($weekday)
	{
		$days = ['MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY', 'SUNDAY'];

		foreach ($weekday as $row)
		{
			$this->template->assign_block_vars('stats_weekday', [
				'LABEL'		=> $this->language->lang($days[$row['day']]),
				'COUNT'		=> $row['count'],
				'HEIGHT'	=> $row['height'],
			]);
		}
	}

	/**
	 * Assign the most-thanked authors.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_top_receivers($rows)
	{
		$rank = 0;
		foreach ($rows as $row)
		{
			$username = $this->user_loader->get_username($row['user_id'], 'full');
			if (!$username)
			{
				continue;
			}

			$rank++;
			$this->template->assign_block_vars('stats_top_receivers', [
				'RANK'			=> $rank,
				'USERNAME_FULL'	=> $username,
				'U_PROFILE'		=> $this->user_loader->get_username($row['user_id'], 'profile'),
				'COUNT'			=> $row['count'],
				'UNIQUE'		=> $row['unique'],
			]);
		}
	}

	/**
	 * Assign the most-generous users.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_top_givers($rows)
	{
		$rank = 0;
		foreach ($rows as $row)
		{
			$username = $this->user_loader->get_username($row['user_id'], 'full');
			if (!$username)
			{
				continue;
			}

			$rank++;
			$this->template->assign_block_vars('stats_top_givers', [
				'RANK'			=> $rank,
				'USERNAME_FULL'	=> $username,
				'U_PROFILE'		=> $this->user_loader->get_username($row['user_id'], 'profile'),
				'COUNT'			=> $row['count'],
				'UNIQUE'		=> $row['unique'],
			]);
		}
	}

	/**
	 * Assign the fastest-growing authors.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_rising($rows)
	{
		foreach ($rows as $row)
		{
			$username = $this->user_loader->get_username($row['user_id'], 'full');
			if (!$username)
			{
				continue;
			}

			$delta = (int) $row['delta'];
			$this->template->assign_block_vars('stats_rising', [
				'USERNAME_FULL'	=> $username,
				'U_PROFILE'		=> $this->user_loader->get_username($row['user_id'], 'profile'),
				'CURRENT'		=> $row['current'],
				'PREVIOUS'		=> $row['previous'],
				'DELTA'			=> ($delta > 0 ? '+' : '') . $delta,
				'S_UP'			=> ($delta > 0),
				'S_DOWN'		=> ($delta < 0),
			]);
		}
	}

	/**
	 * Assign the best newcomers.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_newcomers($rows)
	{
		foreach ($rows as $row)
		{
			$username = $this->user_loader->get_username($row['user_id'], 'full');
			if (!$username)
			{
				continue;
			}

			$this->template->assign_block_vars('stats_newcomers', [
				'USERNAME_FULL'	=> $username,
				'U_PROFILE'		=> $this->user_loader->get_username($row['user_id'], 'profile'),
				'COUNT'			=> $row['count'],
			]);
		}
	}

	/**
	 * Assign the mutual thanks summary.
	 *
	 * @param array $mutual
	 * @return void
	 */
	protected function assign_mutual($mutual)
	{
		$this->template->assign_vars([
			'MUTUAL_RATE'	=> number_format($mutual['rate'], 1) . '%',
			'MUTUAL_PAIRS'	=> $mutual['pairs'],
			'MUTUAL_TOTAL'	=> $mutual['total'],
		]);

		foreach ($mutual['users'] as $row)
		{
			$username = $this->user_loader->get_username($row['user_id'], 'full');
			if (!$username)
			{
				continue;
			}

			$this->template->assign_block_vars('stats_mutual_users', [
				'USERNAME_FULL'	=> $username,
				'U_PROFILE'		=> $this->user_loader->get_username($row['user_id'], 'profile'),
				'PARTNERS'		=> $row['partners'],
			]);
		}
	}

	/**
	 * Assign the returning-reader authors.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_returning($rows)
	{
		foreach ($rows as $row)
		{
			$username = $this->user_loader->get_username($row['user_id'], 'full');
			if (!$username)
			{
				continue;
			}

			$this->template->assign_block_vars('stats_returning', [
				'USERNAME_FULL'	=> $username,
				'U_PROFILE'		=> $this->user_loader->get_username($row['user_id'], 'profile'),
				'RETURNING'		=> $row['returning'],
				'TOTAL'			=> $row['total'],
				'RATE'			=> number_format($row['rate'], 0) . '%',
			]);
		}
	}

	/**
	 * Assign the delivered-thanks distribution.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_distribution($rows)
	{
		$labels = [
			'1'			=> 'THANKS_STATS_BUCKET_1',
			'2_5'		=> 'THANKS_STATS_BUCKET_2_5',
			'6_10'		=> 'THANKS_STATS_BUCKET_6_10',
			'11_25'		=> 'THANKS_STATS_BUCKET_11_25',
			'26_50'		=> 'THANKS_STATS_BUCKET_26_50',
			'51_100'	=> 'THANKS_STATS_BUCKET_51_100',
			'100_plus'	=> 'THANKS_STATS_BUCKET_100_PLUS',
		];

		foreach ($rows as $row)
		{
			$this->template->assign_block_vars('stats_distribution', [
				'LABEL'		=> $this->language->lang($labels[$row['bucket']]),
				'COUNT'		=> $row['count'],
				'PERCENT'	=> number_format($row['percent'], 1) . '%',
				'HEIGHT'	=> $row['height'],
			]);
		}
	}

	/**
	 * Assign the milestone clubs.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_clubs($rows)
	{
		$labels = [
			100		=> 'THANKS_STATS_CLUB_100',
			500		=> 'THANKS_STATS_CLUB_500',
			1000	=> 'THANKS_STATS_CLUB_1000',
		];

		foreach ($rows as $row)
		{
			$this->template->assign_block_vars('stats_clubs', [
				'LABEL'	=> $this->language->lang($labels[$row['threshold']] ?? 'THANKS_STATS_CLUB_100'),
				'COUNT'	=> $row['count'],
			]);
		}
	}

	/**
	 * Assign the period records.
	 *
	 * @param array $records
	 * @return void
	 */
	protected function assign_records($records)
	{
		$vars = [
			'S_HAS_BEST_DAY'	=> !empty($records['best_day']),
			'S_HAS_BEST_HOUR'	=> !empty($records['best_hour']),
			'S_HAS_BEST_POST'	=> !empty($records['best_post']),
			'S_HAS_BEST_TOPIC'	=> !empty($records['best_topic']),
			'S_HAS_FIRST_THANKS'=> !empty($records['first_time']),
			'S_HAS_LAST_THANKS'	=> !empty($records['last_time']),
		];

		if (!empty($records['best_day']))
		{
			$vars['BEST_DAY_DATE'] = $this->user->format_date(strtotime($records['best_day']['date'] . ' 12:00:00 UTC'));
			$vars['BEST_DAY_COUNT'] = $records['best_day']['count'];
		}

		if (!empty($records['best_hour']))
		{
			$vars['BEST_HOUR'] = sprintf('%02d:00', $records['best_hour']['hour']);
			$vars['BEST_HOUR_COUNT'] = $records['best_hour']['count'];
		}

		if (!empty($records['best_post']))
		{
			$vars['BEST_POST_SUBJECT'] = $records['best_post']['subject'] ?: $this->language->lang('THANKS_STATS_BEST_POST');
			$vars['BEST_POST_COUNT'] = $records['best_post']['count'];
			$vars['U_BEST_POST'] = append_sid(
				"{$this->phpbb_root_path}viewtopic.{$this->php_ext}",
				'p=' . $records['best_post']['post_id'] . '#p' . $records['best_post']['post_id']
			);
		}

		if (!empty($records['best_topic']))
		{
			$vars['BEST_TOPIC_TITLE'] = $records['best_topic']['title'] ?: $this->language->lang('THANKS_STATS_BEST_TOPIC');
			$vars['BEST_TOPIC_COUNT'] = $records['best_topic']['count'];
			$vars['U_BEST_TOPIC'] = append_sid(
				"{$this->phpbb_root_path}viewtopic.{$this->php_ext}",
				't=' . $records['best_topic']['topic_id']
			);
		}

		if (!empty($records['first_time']))
		{
			$vars['FIRST_THANKS_DATE'] = $this->user->format_date($records['first_time']);
		}

		if (!empty($records['last_time']))
		{
			$vars['LAST_THANKS_DATE'] = $this->user->format_date($records['last_time']);
		}

		$this->template->assign_vars($vars);
	}

	/**
	 * Assign the forum table.
	 *
	 * @param array $rows
	 * @return void
	 */
	protected function assign_forums($rows)
	{
		foreach ($rows as $row)
		{
			$forum_name = $row['name'] ?: $this->language->lang('THANKS_STATS_UNKNOWN_FORUM');
			$this->template->assign_block_vars('stats_forums', [
				'FORUM_NAME'	=> $forum_name,
				'U_VIEW_FORUM'	=> $row['forum_id'] ? append_sid("{$this->phpbb_root_path}viewforum.{$this->php_ext}", 'f=' . $row['forum_id']) : '',
				'S_HAS_LINK'	=> (bool) $row['forum_id'],
				'COUNT'			=> $row['count'],
				'GIVERS'		=> $row['givers'],
				'RECEIVERS'		=> $row['receivers'],
				'PERCENT'		=> number_format($row['percent'], 1) . '%',
				'HEIGHT'		=> $row['height'],
			]);
		}
	}

	/**
	 * Assign the current user's card.
	 *
	 * @param array|null $personal
	 * @return void
	 */
	protected function assign_personal($personal)
	{
		if (empty($personal))
		{
			return;
		}

		$this->template->assign_vars([
			'MY_RECEIVED'			=> $personal['received'],
			'MY_GIVEN'				=> $personal['given'],
			'MY_PERIOD_RECEIVED'	=> $personal['period_received'],
			'MY_PERIOD_GIVEN'		=> $personal['period_given'],
			'MY_RANK'				=> '#' . $personal['rank'],
			'MY_PERCENTILE'			=> number_format($personal['percentile'], 0),
			'MY_MUTUAL'				=> $personal['mutual'],
			'MY_BEST_STREAK'		=> $personal['best_streak'],
			'S_HAS_MY_TOP_POST'		=> !empty($personal['top_post']),
			'S_HAS_MY_TOP_FORUM'	=> !empty($personal['top_forum']),
			'S_HAS_MY_TOP_GIVER'	=> !empty($personal['top_giver']),
			'S_HAS_MY_TOP_AUTHOR'	=> !empty($personal['top_author']),
		]);

		if (!empty($personal['top_post']))
		{
			$this->template->assign_vars([
				'MY_TOP_POST_SUBJECT'	=> $personal['top_post']['subject'] ?: $this->language->lang('THANKS_STATS_MY_TOP_POST'),
				'MY_TOP_POST_COUNT'		=> $personal['top_post']['count'],
				'U_MY_TOP_POST'			=> append_sid(
					"{$this->phpbb_root_path}viewtopic.{$this->php_ext}",
					'p=' . $personal['top_post']['post_id'] . '#p' . $personal['top_post']['post_id']
				),
			]);
		}

		if (!empty($personal['top_forum']))
		{
			$this->template->assign_vars([
				'MY_TOP_FORUM_NAME'		=> $personal['top_forum']['name'] ?: $this->language->lang('THANKS_STATS_UNKNOWN_FORUM'),
				'MY_TOP_FORUM_COUNT'	=> $personal['top_forum']['count'],
				'U_MY_TOP_FORUM'		=> $personal['top_forum']['forum_id'] ? append_sid("{$this->phpbb_root_path}viewforum.{$this->php_ext}", 'f=' . $personal['top_forum']['forum_id']) : '',
			]);
		}

		if (!empty($personal['top_giver']))
		{
			$username = $this->user_loader->get_username($personal['top_giver']['user_id'], 'full');
			$this->template->assign_var('S_HAS_MY_TOP_GIVER', (bool) $username);
			if ($username)
			{
				$this->template->assign_vars([
					'MY_TOP_GIVER_FULL'		=> $username,
					'U_MY_TOP_GIVER'		=> $this->user_loader->get_username($personal['top_giver']['user_id'], 'profile'),
					'MY_TOP_GIVER_COUNT'	=> $personal['top_giver']['count'],
				]);
			}
		}

		if (!empty($personal['top_author']))
		{
			$username = $this->user_loader->get_username($personal['top_author']['user_id'], 'full');
			$this->template->assign_var('S_HAS_MY_TOP_AUTHOR', (bool) $username);
			if ($username)
			{
				$this->template->assign_vars([
					'MY_TOP_AUTHOR_FULL'	=> $username,
					'U_MY_TOP_AUTHOR'		=> $this->user_loader->get_username($personal['top_author']['user_id'], 'profile'),
					'MY_TOP_AUTHOR_COUNT'	=> $personal['top_author']['count'],
				]);
			}
		}
	}
}
