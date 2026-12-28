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

namespace gfksx\thanksforposts\core;

class helper
{
	/** Number of user ID ranges rebuilt per database batch. */
	const REBUILD_BATCH_SIZE = 1000;

	/** Maximum time (in seconds) spent rebuilding counters per request. */
	const REBUILD_TIME_LIMIT = 5;

	/** @var array thankers */
	protected $thankers = [];

	/** @var array thankers grouped by post id */
	protected $thankers_by_post = [];

	/** @var array thanks counts grouped by post id */
	protected $thanks_counts_by_post = [];

	/** @var array forum_thanks */
	protected $forum_thanks = [];

	/** @var int max_post_thanks */
	protected $max_post_thanks = 1;

	/** @var int max_topic_thanks */
	protected $max_topic_thanks = 0;

	/** @var int max_forum_thanks */
	protected $max_forum_thanks = 0;

	/** @var string|null Visibility fingerprint for cached maxima */
	protected $thanks_max_visibility_key;

	/** @var int poster_list_count */
	protected $poster_list_count;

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

	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\notification\manager */
	protected $notification_manager;

	/** @var \phpbb\controller\helper */
	protected $controller_helper;

	/** @var \phpbb\event\dispatcher_interface */
	protected $phpbb_dispatcher;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\user_loader */
	protected $user_loader;

	/** @var \phpbb\content_visibility */
	protected $content_visibility;

	/** @var array|null Forum IDs excluded for the current request */
	protected $excluded_forum_ids;

	/** @var string phpbb_root_path */
	protected $phpbb_root_path;

	/** @var string phpEx */
	protected $php_ext;

	/** @var string THANKS_TABLE */
	protected $thanks_table;

	/** @var string THANKS_STATS_TABLE */
	protected $thanks_stats_table;

	/** @var string USERS_TABLE */
	protected $users_table;

	/** @var string POSTS_TABLE */
	protected $posts_table;

	/** @var string NOTIFICATIONS_TABLE */
	protected $notifications_table;

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config					$config					Config object
	 * @param \phpbb\db\driver\driver_interface		$db						DBAL object
	 * @param \phpbb\auth\auth						$auth					User object
	 * @param \phpbb\template\template				$template				Template object
	 * @param \phpbb\user							$user					User object
	 * @param \phpbb\cache\driver\driver_interface	$cache					Cache driver object
	 * @param \phpbb\request\request_interface		$request				Request object
	 * @param \phpbb\notification\manager			$notification_manager	Notification manager object
	 * @param \phpbb\controller\helper				$controller_helper		Controller helper object
	 * @param \phpbb\event\dispatcher_interface		$phpbb_dispatcher		Event dispatcher object
	 * @param \phpbb\language\language				$language				Language object
	 * @param \phpbb\user_loader					$user_loader			User loader object
	 * @param \phpbb\content_visibility				$content_visibility		Content visibility object
	 * @param string								$phpbb_root_path		phpbb_root_path
	 * @param string								$php_ext				phpEx
	 * @param string								$thanks_table			THANKS_TABLE
	 * @param string								$thanks_stats_table		THANKS_STATS_TABLE
	 * @param string								$users_table			USERS_TABLE
	 * @param string								$posts_table			POSTS_TABLE
	 * @param string								$notifications_table	NOTIFICATIONS_TABLE
	 * @access public
	 */
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\db\driver\driver_interface $db,
		\phpbb\auth\auth $auth,
		\phpbb\template\template $template,
		\phpbb\user $user,
		\phpbb\cache\driver\driver_interface $cache,
		\phpbb\request\request_interface $request,
		\phpbb\notification\manager $notification_manager,
		\phpbb\controller\helper $controller_helper,
		\phpbb\event\dispatcher_interface $phpbb_dispatcher,
		\phpbb\language\language $language,
		\phpbb\user_loader $user_loader,
		\phpbb\content_visibility $content_visibility,
		$phpbb_root_path, $php_ext, $thanks_table, $thanks_stats_table, $users_table, $posts_table, $notifications_table
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->auth = $auth;
		$this->template = $template;
		$this->user = $user;
		$this->cache = $cache;
		$this->request = $request;
		$this->notification_manager = $notification_manager;
		$this->controller_helper = $controller_helper;
		$this->phpbb_dispatcher = $phpbb_dispatcher;
		$this->language = $language;
		$this->user_loader = $user_loader;
		$this->content_visibility = $content_visibility;
		$this->phpbb_root_path = $phpbb_root_path;
		$this->php_ext = $php_ext;
		$this->thanks_table = $thanks_table;
		$this->thanks_stats_table = $thanks_stats_table;
		$this->users_table = $users_table;
		$this->posts_table = $posts_table;
		$this->notifications_table = $notifications_table;
	}

	/**
	 * Return forum IDs the current user cannot read.
	 *
	 * Includes forums without the f_read permission and password protected
	 * forums which have not been unlocked for the current user session.
	 * Password checks depend on the session, so the result is cached only
	 * for the lifetime of the current request.
	 *
	 * @return int[]
	 */
	public function get_excluded_forum_ids()
	{
		if ($this->excluded_forum_ids !== null)
		{
			return $this->excluded_forum_ids;
		}

		$excluded = array_map('intval', array_keys($this->auth->acl_getf('!f_read', true)));

		$sql = 'SELECT f.forum_id, f.forum_password, fa.forum_id AS access_forum_id
			FROM ' . FORUMS_TABLE . ' f
			LEFT JOIN ' . FORUMS_ACCESS_TABLE . " fa
				ON (fa.forum_id = f.forum_id
					AND fa.user_id = " . (int) $this->user->data['user_id'] . "
					AND fa.session_id = '" . $this->db->sql_escape($this->user->session_id) . "')";
		$result = $this->db->sql_query($sql);

		while ($row = $this->db->sql_fetchrow($result))
		{
			if ($row['forum_password'] && empty($row['access_forum_id']))
			{
				$excluded[] = (int) $row['forum_id'];
			}
		}
		$this->db->sql_freeresult($result);

		$this->excluded_forum_ids = array_values(array_unique($excluded));

		return $this->excluded_forum_ids;
	}

	/**
	 * Build the SQL condition limiting posts/topics to visible ones.
	 *
	 * @param string $mode  Either "topic" or "post"
	 * @param string $alias Table alias to prefix columns with
	 * @return string
	 */
	public function get_visibility_sql($mode, $alias = '')
	{
		return $this->content_visibility->get_global_visibility_sql($mode, $this->get_excluded_forum_ids(), $alias);
	}

	/**
	 * Check whether the current user may view a post.
	 *
	 * @param array $post Post data containing forum_id, poster_id and post_visibility
	 * @return bool
	 */
	public function can_view_post($post)
	{
		if (empty($post) || !isset($post['forum_id'], $post['post_visibility']))
		{
			return false;
		}

		$forum_id = (int) $post['forum_id'];

		if (in_array($forum_id, $this->get_excluded_forum_ids(), true))
		{
			return false;
		}

		return $this->content_visibility->is_visible('post', $forum_id, $post);
	}

	/**
	 * Adjust the materialized thanks counters for a user/forum pair.
	 *
	 * Positive deltas create the row if it does not exist yet. Negative deltas
	 * never go below zero. The method is intentionally DB-agnostic: it uses
	 * UPDATE first and INSERT only when the pair has no row yet.
	 *
	 * @param int  $user_id
	 * @param int  $forum_id
	 * @param int  $received_delta
	 * @param int  $given_delta
	 * @param bool $return_on_error Whether a duplicate-key insert may be retried by the caller
	 * @return bool True when the counters were updated, false when the caller should retry
	 */
	protected function adjust_thanks_stats($user_id, $forum_id, $received_delta = 0, $given_delta = 0, $return_on_error = true)
	{
		$user_id = (int) $user_id;
		$forum_id = (int) $forum_id;
		$received_delta = (int) $received_delta;
		$given_delta = (int) $given_delta;

		if (!$user_id || (!$received_delta && !$given_delta))
		{
			return true;
		}

		$set = [];
		if ($received_delta)
		{
			$set[] = 'received_count = ' . $this->get_thanks_counter_expression('received_count', $received_delta);
		}
		if ($given_delta)
		{
			$set[] = 'given_count = ' . $this->get_thanks_counter_expression('given_count', $given_delta);
		}

		$update_sql = 'UPDATE ' . $this->thanks_stats_table . '
			SET ' . implode(', ', $set) . '
			WHERE user_id = ' . $user_id . '
				AND forum_id = ' . $forum_id;
		$this->db->sql_query($update_sql);

		if (!$this->db->sql_affectedrows() && ($received_delta > 0 || $given_delta > 0))
		{
			$insert_sql = 'INSERT INTO ' . $this->thanks_stats_table . ' ' . $this->db->sql_build_array('INSERT', [
				'user_id'			=> $user_id,
				'forum_id'			=> $forum_id,
				'received_count'	=> 0,
				'given_count'		=> 0,
			]);

			if ($return_on_error)
			{
				// A concurrent request may have created the row between our
				// UPDATE and INSERT. Suppress the duplicate-key error so the
				// caller can retry the whole operation.
				$this->db->sql_return_on_error(true);
				$insert_result = $this->db->sql_query($insert_sql);
				$this->db->sql_return_on_error(false);

				if ($insert_result === false)
				{
					return false;
				}
			}
			else
			{
				$this->db->sql_query($insert_sql);
			}

			// The row now exists: apply the delta once for this request.
			$this->db->sql_query($update_sql);
		}

		return true;
	}

	/**
	 * Adjust both sides of a single thanks relation.
	 *
	 * Rows are updated in ascending user_id order to reduce the chance of
	 * deadlocks when two users thank each other at the same time.
	 *
	 * @param int  $poster_id
	 * @param int  $user_id
	 * @param int  $forum_id
	 * @param int  $delta
	 * @param bool $return_on_error Whether a duplicate-key insert may be retried by the caller
	 * @return bool True when the counters were updated, false when the caller should retry
	 */
	protected function adjust_thanks_stats_pair($poster_id, $user_id, $forum_id, $delta, $return_on_error = true)
	{
		$poster_id = (int) $poster_id;
		$user_id = (int) $user_id;
		$forum_id = (int) $forum_id;
		$delta = (int) $delta;

		if ($poster_id === $user_id)
		{
			return $this->adjust_thanks_stats($poster_id, $forum_id, $delta, $delta, $return_on_error);
		}

		if ($poster_id < $user_id)
		{
			if (!$this->adjust_thanks_stats($poster_id, $forum_id, $delta, 0, $return_on_error))
			{
				return false;
			}

			return $this->adjust_thanks_stats($user_id, $forum_id, 0, $delta, $return_on_error);
		}

		if (!$this->adjust_thanks_stats($user_id, $forum_id, 0, $delta, $return_on_error))
		{
			return false;
		}

		return $this->adjust_thanks_stats($poster_id, $forum_id, $delta, 0, $return_on_error);
	}

	/**
	 * Return the current cache epoch token for visibility-aware "max thanks" values.
	 *
	 * Visibility depends on the viewer and the current session, so each
	 * visibility group has its own cache key. The epoch token allows bulk
	 * changes to invalidate all groups without enumerating their keys.
	 *
	 * @return string
	 */
	protected function get_thanks_max_cache_epoch()
	{
		$epoch = $this->cache->get('_thanks_max_epoch');

		return $epoch === false ? '0' : (string) $epoch;
	}

	/**
	 * Build a visibility-aware cache key for one of the "max thanks" values.
	 *
	 * @param string $name Base cache key
	 * @return string
	 */
	protected function get_thanks_max_cache_key($name)
	{
		if ($this->thanks_max_visibility_key === null)
		{
			$this->thanks_max_visibility_key = md5(
				$this->get_visibility_sql('post', 'p.') . '|' .
				$this->get_visibility_sql('topic', 'tt.')
			);
		}

		return $name . '_' . $this->get_thanks_max_cache_epoch() . '_' . $this->thanks_max_visibility_key;
	}

	/**
	 * Invalidate the cached "max thanks" aggregate values.
	 *
	 * This is used after bulk changes (clearing lists, deleting posts, rebuilding
	 * counters) where any of the maxima may have decreased. Single thanks are
	 * handled by bump_thanks_maxima() instead.
	 *
	 * A unique token is stored instead of an incrementing counter so an expired
	 * or evicted epoch key can never resurrect stale visibility-group entries.
	 *
	 * @return void
	 */
	public function invalidate_thanks_cache()
	{
		$this->cache->put('_thanks_max_epoch', uniqid('', true), 31536000);
	}

	/**
	 * Raise the cached "max thanks" values after a single thanks was added.
	 *
	 * A new thanks can only increase a maximum, so the cached value for the
	 * current visibility group is replaced only when the affected post, topic or
	 * forum now has more visible thanks than the cached one. Other visibility
	 * groups keep their cached value until its short TTL expires.
	 *
	 * Deletions intentionally do not invalidate the maxima here: the short cache
	 * lifetime lets them expire, avoiding a full aggregate for every removal.
	 *
	 * @param int $post_id
	 * @param int $topic_id
	 * @param int $forum_id
	 * @return void
	 */
	protected function bump_thanks_maxima($post_id, $topic_id, $forum_id)
	{
		if ($this->config['thanks_post_reput_view'])
		{
			$this->bump_thanks_max_if_cached($this->get_thanks_max_cache_key('_thanks_max_post_thanks'), 'post_id', $post_id);
		}

		if ($this->config['thanks_topic_reput_view'])
		{
			$this->bump_thanks_max_if_cached($this->get_thanks_max_cache_key('_thanks_max_topic_thanks'), 'topic_id', $topic_id);
		}

		if ($this->config['thanks_forum_reput_view'] && (int) $forum_id)
		{
			$this->bump_thanks_max_if_cached($this->get_thanks_max_cache_key('_thanks_max_forum_thanks'), 'forum_id', $forum_id);
		}
	}

	/**
	 * Refresh one cached maximum if it was already populated and the new value is higher.
	 *
	 * On a cache miss the getter performs the authoritative aggregate, so there is
	 * no point in storing a possibly non-maximal value here.
	 *
	 * @param string $cache_key
	 * @param string $column
	 * @param int $value
	 * @return void
	 */
	protected function bump_thanks_max_if_cached($cache_key, $column, $value)
	{
		$cached = $this->cache->get($cache_key);

		if ($cached === false)
		{
			return;
		}

		$count = $this->count_thanks($column, $value);

		if ($count > (int) $cached)
		{
			$this->cache->put($cache_key, $count, 300);
		}
	}

	/**
	 * Count visible thanks rows matching a single indexed column.
	 *
	 * @param string $column One of post_id, topic_id or forum_id
	 * @param int $value
	 * @return int
	 */
	protected function count_thanks($column, $value)
	{
		if (!in_array($column, ['post_id', 'topic_id', 'forum_id'], true))
		{
			return 0;
		}

		$value = (int) $value;
		$post_visibility_sql = $this->get_visibility_sql('post', 'p.');
		$post_join = ' INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id';

		if ($column === 'post_id')
		{
			$sql = 'SELECT COUNT(*) AS thanks_count
				FROM ' . $this->thanks_table . ' t' . $post_join . '
				WHERE t.post_id = ' . $value . '
					AND ' . $post_visibility_sql;
		}
		else if ($column === 'topic_id')
		{
			$sql = 'SELECT COUNT(*) AS thanks_count
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id AND p.topic_id = t.topic_id
				INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = t.topic_id
				INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
				WHERE t.topic_id = ' . $value . '
					AND ' . $post_visibility_sql . '
					AND ' . $this->get_visibility_sql('topic', 'tt.');
		}
		else
		{
			$sql = 'SELECT COUNT(*) AS thanks_count
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->posts_table . ' p
					ON p.post_id = t.post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id
				INNER JOIN ' . TOPICS_TABLE . ' tt
					ON tt.topic_id = t.topic_id AND tt.forum_id = t.forum_id
				INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
				WHERE t.forum_id = ' . $value . '
					AND t.forum_id <> 0
					AND ' . $post_visibility_sql . '
					AND ' . $this->get_visibility_sql('topic', 'tt.');
		}

		$result = $this->db->sql_query($sql);
		$count = (int) $this->db->sql_fetchfield('thanks_count');
		$this->db->sql_freeresult($result);

		return $count;
	}

	/**
	 * Return a portable SQL expression for incrementing/decrementing a counter.
	 *
	 * @param string $column
	 * @param int $delta
	 * @return string
	 */
	protected function get_thanks_counter_expression($column, $delta)
	{
		$delta = (int) $delta;

		if ($delta > 0)
		{
			return $column . ' + ' . $delta;
		}

		$decrement = abs($delta);

		return 'CASE WHEN ' . $column . ' >= ' . $decrement . ' THEN ' . $column . ' - ' . $decrement . ' ELSE 0 END';
	}

	/**
	 * Delete thanks rows matching the given WHERE clause and adjust counters.
	 *
	 * The matching rows are aggregated before deletion so that the counters can
	 * be changed in a fixed number of UPDATE statements rather than one per row.
	 *
	 * @param string $where_sql Already escaped/validated WHERE clause
	 * @return int Number of deleted thanks rows
	 */
	protected function delete_thanks_with_stats($where_sql)
	{
		$this->db->sql_transaction('begin');

		$sql = 'SELECT poster_id, user_id, forum_id, COUNT(*) AS thanks_count
			FROM ' . $this->thanks_table . '
			WHERE ' . $where_sql . '
			GROUP BY poster_id, user_id, forum_id';
		$result = $this->db->sql_query($sql);

		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[] = $row;
		}
		$this->db->sql_freeresult($result);

		if (!count($rows))
		{
			$this->db->sql_transaction('commit');

			return 0;
		}

		$sql = 'DELETE FROM ' . $this->thanks_table . '
			WHERE ' . $where_sql;
		$this->db->sql_query($sql);
		$affected = $this->db->sql_affectedrows();

		if (!$affected)
		{
			$this->db->sql_transaction('commit');

			return 0;
		}

		$received_changes = $given_changes = [];
		foreach ($rows as $row)
		{
			$key = (int) $row['poster_id'] . ':' . (int) $row['forum_id'];
			$received_changes[$key] = ($received_changes[$key] ?? 0) + (int) $row['thanks_count'];

			$key = (int) $row['user_id'] . ':' . (int) $row['forum_id'];
			$given_changes[$key] = ($given_changes[$key] ?? 0) + (int) $row['thanks_count'];
		}

		foreach ($received_changes as $key => $count)
		{
			list($user_id, $forum_id) = array_map('intval', explode(':', $key));
			$this->adjust_thanks_stats($user_id, $forum_id, -$count, 0);
		}

		foreach ($given_changes as $key => $count)
		{
			list($user_id, $forum_id) = array_map('intval', explode(':', $key));
			$this->adjust_thanks_stats($user_id, $forum_id, 0, -$count);
		}

		$this->db->sql_transaction('commit');

		return $affected;
	}

	/**
	 * Return the highest user ID that has thanks or existing stats rows.
	 *
	 * @return int
	 */
	protected function get_max_thanks_user_id()
	{
		$max_user_id = 0;

		$sql = 'SELECT MAX(poster_id) AS max_user_id
			FROM ' . $this->thanks_table;
		$result = $this->db->sql_query($sql);
		$max_user_id = max($max_user_id, (int) $this->db->sql_fetchfield('max_user_id'));
		$this->db->sql_freeresult($result);

		$sql = 'SELECT MAX(user_id) AS max_user_id
			FROM ' . $this->thanks_table;
		$result = $this->db->sql_query($sql);
		$max_user_id = max($max_user_id, (int) $this->db->sql_fetchfield('max_user_id'));
		$this->db->sql_freeresult($result);

		$sql = 'SELECT MAX(user_id) AS max_user_id
			FROM ' . $this->thanks_stats_table;
		$result = $this->db->sql_query($sql);
		$max_user_id = max($max_user_id, (int) $this->db->sql_fetchfield('max_user_id'));
		$this->db->sql_freeresult($result);

		return $max_user_id;
	}

	/**
	 * Rebuild the materialized counters from the thanks table.
	 *
	 * Used by the ACP refresh tool to repair counters after bulk changes,
	 * moved posts, deleted users/forums, or legacy data. Each user ID range is
	 * deleted and rebuilt in its own transaction. The method keeps working
	 * until the request time budget is reached and returns the next range to
	 * continue from, so large boards can be rebuilt over multiple requests.
	 *
	 * @param int|null $start       First user ID to rebuild, null for a new rebuild
	 * @param int|null $max_user_id Last user ID to rebuild, null to detect it
	 * @param float    $time_limit  Maximum time to spend in this call, in seconds
	 * @return array{done: bool, next: int, max: int}
	 */
	public function rebuild_thanks_stats($start = null, $max_user_id = null, $time_limit = self::REBUILD_TIME_LIMIT)
	{
		$first_run = ($start === null);

		if ($first_run || $max_user_id === null)
		{
			$max_user_id = $this->get_max_thanks_user_id();
		}

		$start = ($start === null) ? 0 : max(0, (int) $start);
		$max_user_id = max(0, (int) $max_user_id);
		$time_limit = max(1, (float) $time_limit);
		$started = microtime(true);

		if ($first_run)
		{
			// Do not serve stale aggregates while a rebuild is in progress.
			$this->cache->destroy('sql', $this->thanks_stats_table);
		}

		if ($start > $max_user_id)
		{
			$this->cache->destroy('sql', $this->thanks_stats_table);
			$this->invalidate_thanks_cache();

			return [
				'done'	=> true,
				'next'	=> $start,
				'max'	=> $max_user_id,
			];
		}

		$done = false;

		while (!$done)
		{
			$end = min($start + self::REBUILD_BATCH_SIZE - 1, $max_user_id);

			$sql = 'DELETE FROM ' . $this->thanks_stats_table . '
				WHERE user_id BETWEEN ' . (int) $start . ' AND ' . (int) $end;
			$this->db->sql_transaction('begin');
			$this->db->sql_query($sql);

			$sql = 'INSERT INTO ' . $this->thanks_stats_table . ' (user_id, forum_id, received_count, given_count)
				SELECT user_id, forum_id, SUM(received_count), SUM(given_count)
				FROM (
					SELECT poster_id AS user_id, forum_id, COUNT(*) AS received_count, 0 AS given_count
					FROM ' . $this->thanks_table . '
					WHERE poster_id BETWEEN ' . (int) $start . ' AND ' . (int) $end . '
					GROUP BY poster_id, forum_id
					UNION ALL
					SELECT user_id, forum_id, 0 AS received_count, COUNT(*) AS given_count
					FROM ' . $this->thanks_table . '
					WHERE user_id BETWEEN ' . (int) $start . ' AND ' . (int) $end . '
					GROUP BY user_id, forum_id
				) thanks_stats_data
				GROUP BY user_id, forum_id';
			$this->db->sql_query($sql);
			$this->db->sql_transaction('commit');

			$start = $end + 1;
			$done = ($end >= $max_user_id);

			if (!$done && (microtime(true) - $started) >= $time_limit)
			{
				break;
			}
		}

		if ($done)
		{
			$this->cache->destroy('sql', $this->thanks_stats_table);
			$this->invalidate_thanks_cache();
		}

		return [
			'done'	=> $done,
			'next'	=> $start,
			'max'	=> $max_user_id,
		];
	}

	// Output thanks list
	public function get_thanks($post_id)
	{
		$view = $this->request->variable('view', '');
		$user_list = [];
		$maxcount = (int) $this->config['thanks_number_post'];

		$posts_thanks = $this->thankers_by_post[$post_id] ?? [];
		if (!$posts_thanks)
		{
			return false;
		}
		$further_thanks = max(0, (count($posts_thanks) - $maxcount));

		foreach ($posts_thanks as $key => $thanker)
		{
			if ($key == $maxcount)
			{
				break;
			}
			else
			{
				$user_list[$key]['THANKS_TIME_INFO'] = (($this->config['thanks_time_view'] && $thanker['thanks_time']) ? $this->user->format_date($thanker['thanks_time'], false, ($view == 'print') ? true : false) : '');
				$user_list[$key]['USERNAME_STRING'] = get_username_string('full', $thanker['user_id'], $thanker['username'], $thanker['user_colour']);
			}
		}

		return [
			'DATA'			=> $user_list,
			'FURTHER_THANKS'=> $further_thanks,
		];
	}

	public function get_thanks_number($post_id)
	{
		if (isset($this->thanks_counts_by_post[$post_id]))
		{
			return (int) $this->thanks_counts_by_post[$post_id];
		}

		return isset($this->thankers_by_post[$post_id]) ? count($this->thankers_by_post[$post_id]) : 0;
	}

	/**
	 * Return the thanks button/list display style.
	 *
	 * @return string classic|pill
	 */
	public function get_display_style()
	{
		$style = isset($this->config['thanks_display_style']) ? (string) $this->config['thanks_display_style'] : 'pill';

		return in_array($style, ['classic', 'pill'], true) ? $style : 'pill';
	}

	/**
	 * Return the Font Awesome icon used for the thanks button.
	 *
	 * @param bool $thanked Whether the thanked state is requested
	 * @return string
	 */
	public function get_thanks_icon($thanked = false)
	{
		$main_custom = isset($this->config['thanks_icon_custom']) ? trim((string) $this->config['thanks_icon_custom']) : '';
		$main_icon = $this->sanitize_thanks_icon($main_custom, '');

		if ($main_icon === '')
		{
			$main_icon = $this->sanitize_thanks_icon(isset($this->config['thanks_icon']) ? $this->config['thanks_icon'] : '', 'fa-thumbs-o-up');
		}

		if (!$thanked)
		{
			return $main_icon;
		}

		$thanked_custom = isset($this->config['thanks_icon_thanked_custom']) ? trim((string) $this->config['thanks_icon_thanked_custom']) : '';
		$thanked_icon = $this->sanitize_thanks_icon($thanked_custom, '');

		if ($thanked_icon === '')
		{
			$thanked_icon = $this->sanitize_thanks_icon(isset($this->config['thanks_icon_thanked']) ? $this->config['thanks_icon_thanked'] : '', '');
		}

		return ($thanked_icon !== '') ? $thanked_icon : $main_icon;
	}

	/**
	 * Return the icon colour as a CSS value.
	 *
	 * @param bool $thanked Whether the thanked state is requested
	 * @return string
	 */
	public function get_thanks_icon_color($thanked = false)
	{
		$main_color = $this->normalize_thanks_color(isset($this->config['thanks_icon_color']) ? $this->config['thanks_icon_color'] : '');

		if (!$thanked)
		{
			return $main_color;
		}

		$thanked_color = $this->normalize_thanks_color(isset($this->config['thanks_icon_color_thanked']) ? $this->config['thanks_icon_color_thanked'] : '');

		return $thanked_color ?: $main_color;
	}

	/**
	 * Return the rating display style: bar or stars.
	 *
	 * @return string
	 */
	public function get_reput_style()
	{
		$style = isset($this->config['thanks_reput_style']) ? (string) $this->config['thanks_reput_style'] : 'bar';

		return in_array($style, ['bar', 'stars'], true) ? $style : 'bar';
	}

	/**
	 * Return the Font Awesome icon used for the stars rating.
	 *
	 * @return string
	 */
	public function get_reput_icon()
	{
		$custom = isset($this->config['thanks_reput_icon_custom']) ? trim((string) $this->config['thanks_reput_icon_custom']) : '';
		$icon = $this->sanitize_thanks_icon($custom, '');

		if ($icon === '')
		{
			$icon = $this->sanitize_thanks_icon(isset($this->config['thanks_reput_icon']) ? $this->config['thanks_reput_icon'] : '', 'fa-star');
		}

		return $icon;
	}

	/**
	 * Return a rating colour as a HEX value or the supplied default.
	 *
	 * @param string $key Configuration key
	 * @param string $default Default colour
	 * @return string
	 */
	public function get_reput_color($key, $default)
	{
		$color = $this->normalize_thanks_color(isset($this->config[$key]) ? $this->config[$key] : '');

		return $color ?: $default;
	}

	/**
	 * Calculate a rating percentage clamped to the 0..100 range.
	 *
	 * @param int $count Thanks count
	 * @param int $max   Maximum thanks count used as 100%
	 * @return float
	 */
	public function get_reput_percent($count, $max)
	{
		$count = (int) $count;
		$max = max(1, (int) $max, $count);

		return round($count / ($max / 100), (int) $this->config['thanks_number_digits']);
	}

	/**
	 * Common template variables for the rating graphic.
	 *
	 * @return array
	 */
	public function get_reput_template_vars()
	{
		$level = max(1, (int) (isset($this->config['thanks_reput_level']) ? $this->config['thanks_reput_level'] : 10));
		$height = max(1, (int) (isset($this->config['thanks_reput_height']) ? $this->config['thanks_reput_height'] : 15));
		$icon = $this->get_reput_icon();

		return [
			'S_THANKS_REPUT_GRAPHIC'	=> (bool) (isset($this->config['thanks_reput_graphic']) ? $this->config['thanks_reput_graphic'] : false),
			'THANKS_REPUT_STYLE'		=> $this->get_reput_style(),
			'THANKS_REPUT_ICON'			=> $icon,
			'THANKS_REPUT_ICONS'		=> str_repeat('<i class="icon fa fa-fw ' . $icon . '" aria-hidden="true"></i>', $level),
			'THANKS_REPUT_LEVEL'		=> $level,
			'THANKS_REPUT_HEIGHT'		=> $height,
			'THANKS_REPUT_WIDTH'		=> $level * $height,
			'THANKS_REPUT_COLOR'		=> $this->get_reput_color('thanks_reput_color', '#e0a800'),
			'THANKS_REPUT_COLOR_BACK'	=> $this->get_reput_color('thanks_reput_color_back', '#d9d9d9'),
		];
	}

	/**
	 * Validate a Font Awesome class or return the fallback.
	 *
	 * @param string $value
	 * @param string $fallback
	 * @return string
	 */
	protected function sanitize_thanks_icon($value, $fallback)
	{
		$value = trim((string) $value);

		return preg_match('/^fa-[a-z0-9-]+$/', $value) ? $value : $fallback;
	}

	/**
	 * Normalise a HEX colour to lowercase #rrggbb. Returns an empty string when invalid.
	 *
	 * @param string $value
	 * @return string
	 */
	protected function normalize_thanks_color($value)
	{
		$value = trim((string) $value);

		if (preg_match('/^#([0-9a-fA-F]{3})$/', $value, $matches))
		{
			$parts = str_split($matches[1]);

			return '#' . strtolower($parts[0] . $parts[0] . $parts[1] . $parts[1] . $parts[2] . $parts[2]);
		}

		if (preg_match('/^#([0-9a-fA-F]{6})$/', $value, $matches))
		{
			return '#' . strtolower($matches[1]);
		}

		return '';
	}

	public function insert_thanks($post_id, $user_id, $forum_id, $post_list, $topic_id = 0)
	{
		$post_id = (int) $post_id;
		$user_id = (int) $user_id;
		$topic_id = (int) $topic_id;
		$post_list = array_map('intval', (array) $post_list);
		$to_id = (int) $this->request->variable('to_id', 0);
		$from_id = (int) $this->request->variable('from_id', 0);
		$row = $this->get_post_info($post_id);

		if (!$row)
		{
			return;
		}

		if ($this->user->data['user_type'] != USER_IGNORE && !empty($to_id))
		{
			$is_global = !empty($row['topic_type']) && $row['topic_type'] == POST_GLOBAL;
			$post_in_list = in_array($post_id, $post_list, true);
			$same_topic = !$topic_id || (int) $row['topic_id'] === $topic_id;
			$is_first_post = !$this->config['thanks_only_first_post'] || (int) $row['topic_first_post_id'] === $post_id;
			$is_anonymous = (int) $row['poster_id'] === ANONYMOUS;

			if ($post_in_list && $same_topic && $is_first_post && !$is_anonymous && (int) $row['poster_id'] !== $user_id && (int) $row['poster_id'] === $to_id && !$this->already_thanked($post_id, $user_id) && $this->auth->acl_get('f_thanks', $row['forum_id']) && (!$is_global || $this->config['thanks_global_post']) && $from_id === $user_id && check_link_hash($this->request->variable('hash', ''), 'thanks_for_posts'))
			{
				$thanks_data = [
					'user_id'		=> (int) $this->user->data['user_id'],
					'post_id'		=> $post_id,
					'poster_id'		=> $to_id,
					'topic_id'		=> (int) $row['topic_id'],
					'forum_id'		=> (int) $row['forum_id'],
					'thanks_time'	=> time(),
				];
				$stats_saved = false;

				for ($attempt = 0; $attempt < 2; $attempt++)
				{
					$this->db->sql_transaction('begin');

					$sql = 'INSERT INTO ' . $this->thanks_table . ' ' . $this->db->sql_build_array('INSERT', $thanks_data);
					$this->db->sql_query($sql);

					// A duplicate-key error on the stats row rolls back this
					// transaction and is retried once. On the retry the row
					// already exists, so only the UPDATE is executed.
					$stats_saved = $this->adjust_thanks_stats_pair($thanks_data['poster_id'], $thanks_data['user_id'], $thanks_data['forum_id'], 1, $attempt === 0);

					if ($stats_saved)
					{
						$this->db->sql_transaction('commit');
						break;
					}
				}

				if (!$stats_saved)
				{
					trigger_error($this->language->lang('INCORRECT_THANKS'));
				}

				$this->cache->destroy('sql', $this->thanks_table);
				$this->cache->destroy('sql', $this->thanks_stats_table);
				$this->bump_thanks_maxima($thanks_data['post_id'], $thanks_data['topic_id'], $thanks_data['forum_id']);
				$lang_act = 'GIVE';
				$thanks_data = array_merge($thanks_data, [
					'username'		=> $this->user->data['username'],
					'lang_act'		=> $lang_act,
					'post_subject'	=> $row['post_subject'],
				]);

				$this->add_notification($thanks_data);

				$this->handle_ajax_request('insert', $row, (int) $thanks_data['poster_id'], (int) $thanks_data['user_id'], $post_list);

				if ($this->config['thanks_info_page'])
				{
					meta_refresh(1, append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id .'&amp;p=' . $post_id . '#p' . $post_id));
					trigger_error($this->language->lang('THANKS_INFO_' . $lang_act) . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id .'&amp;p=' . $post_id . '#p' . $post_id) . '">', '</a>'));
				}
				else
				{
					redirect(append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id . '&amp;p=' . $post_id . '#p' . $post_id));
				}
			}
			else if ($is_global && !$this->config['thanks_global_post'])
			{
				trigger_error($this->language->lang('GLOBAL_INCORRECT_THANKS') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id . '&amp;p=' . $post_id . '#p' . $post_id) . '">', '</a>'));
			}
			else
			{
				trigger_error($this->language->lang('INCORRECT_THANKS') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="'.append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id . '&amp;p=' . $post_id . '#p' . $post_id) . '">', '</a>'));
			}
		}
	}

	public function clear_list_thanks($object_id, $mode = '')
	{
		if (empty($mode) || !in_array($mode, ['give', 'receive', 'post']))
		{
			trigger_error($this->language->lang('INCORRECT_THANKS'));
		}

		// Post lists belong to a single forum, user lists cover the whole board.
		$forum_id = 0;
		if ($mode === 'post')
		{
			$post = $this->get_post_info((int) $object_id);
			$forum_id = isset($post['forum_id']) ? (int) $post['forum_id'] : 0;
		}

		if (!$this->auth->acl_get('m_thanks', $forum_id))
		{
			trigger_error($this->language->lang('NOT_AUTHORISED'));
		}

		$s_hidden_fields = build_hidden_fields([
				'list_thanks'	=> $mode,
		]);

		$redirect_url = append_sid("{$this->phpbb_root_path}memberlist.$this->php_ext", 'mode=viewprofile&amp;u=' . (string) $object_id);

		switch ($mode)
		{
			case 'give':
				$field_act = 'user_id';
			break;

			case 'receive':
				$field_act = 'poster_id';
			break;

			case 'post':
				$field_act = 'post_id';
				$redirect_url = append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'p=' . (string) $object_id . '#p' . (string) $object_id);
			break;
		}

		if (confirm_box(true))
		{
			$this->delete_thanks_with_stats($field_act . ' = ' . (int) $object_id);
			$this->cache->destroy('sql', $this->thanks_table);
			$this->cache->destroy('sql', $this->thanks_stats_table);
			$this->invalidate_thanks_cache();

			if ($this->config['thanks_info_page'])
			{
				meta_refresh(1, $redirect_url);
				trigger_error($this->language->lang('CLEAR_LIST_THANKS_' . strtoupper($mode)) . '<br /><br />' . $this->language->lang('BACK_TO_PREV', '<a href="' . $redirect_url . '">', '</a>'));
			}
			else
			{
				redirect($redirect_url);
			}
		}
		else
		{
			confirm_box(false, 'CLEAR_LIST_THANKS', $s_hidden_fields);
			redirect($redirect_url);
		}
	}

	public function delete_thanks($post_id, $forum_id, $post_list, $topic_id = 0)
	{
		$post_id = (int) $post_id;
		$to_id = (int) $this->request->variable('to_id', 0);
		$from_id = (int) $this->request->variable('from_id', 0);
		$forum_id = ((int) $forum_id) ?: (int) $this->request->variable('f', 0);
		$topic_id = (int) $topic_id;
		$post_list = array_map('intval', (array) $post_list);
		$row = $this->get_post_info($post_id);

		$redirect_url = append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", "f=$forum_id&amp;p=$post_id#p$post_id");

		if ($row)
		{
			/**
			 * This event allows to interrupt before a thanks is deleted
			 *
			 * @event gfksx.thanksforposts.delete_thanks_before
			 * @var	int		post_id		The post id
			 * @var	int		forum_id	The forum id
			 * @since 2.0.3
			 */
			$vars = ['post_id', 'forum_id'];
			extract($this->phpbb_dispatcher->trigger_event('gfksx.thanksforposts.delete_thanks_before', compact($vars)));
		}

		if (!$this->config['remove_thanks'])
		{
			trigger_error($this->language->lang('DISABLE_REMOVE_THANKS') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . $redirect_url . '">', '</a>'));
		}

		if (!check_link_hash($this->request->variable('hash', ''), 'thanks_for_posts'))
		{
			trigger_error($this->language->lang('FORM_INVALID') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . $redirect_url . '">', '</a>'));
		}

		$invalid_request = !$row
			|| !in_array($post_id, $post_list, true)
			|| ($topic_id && (int) $row['topic_id'] !== $topic_id)
			|| (int) $row['poster_id'] === ANONYMOUS
			|| (int) $row['poster_id'] !== $to_id
			|| $from_id !== (int) $this->user->data['user_id']
			|| $this->user->data['user_type'] == USER_IGNORE
			|| empty($to_id)
			|| !$this->auth->acl_get('f_thanks', $row['forum_id']);

		if ($invalid_request)
		{
			trigger_error($this->language->lang('INCORRECT_THANKS') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . $redirect_url . '">', '</a>'));
		}

		$this->db->sql_transaction('begin');

		$sql = 'SELECT poster_id, user_id, forum_id
			FROM ' . $this->thanks_table . '
			WHERE post_id = ' . (int) $post_id . ' AND user_id = ' . (int) $this->user->data['user_id'];
		$result = $this->db->sql_query($sql);
		$thanks_row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		$sql = 'DELETE FROM ' . $this->thanks_table . '
			WHERE post_id =' . (int) $post_id . ' AND user_id = ' . (int) $this->user->data['user_id'];
		$this->db->sql_query($sql);
		$affected = $this->db->sql_affectedrows();

		if ($affected && $thanks_row)
		{
			$this->adjust_thanks_stats_pair($thanks_row['poster_id'], $thanks_row['user_id'], $thanks_row['forum_id'], -1);
		}

		$this->db->sql_transaction('commit');

		if ($affected && $thanks_row)
		{
			$this->cache->destroy('sql', $this->thanks_table);
			$this->cache->destroy('sql', $this->thanks_stats_table);
			// Do not invalidate the cached maxima for a single removal: they
			// are allowed to stay slightly high until their short TTL expires.
			$thanks_data = [
				'user_id'	=> (int) $thanks_row['user_id'],
				'post_id'	=> $post_id,
				'poster_id'	=> (int) $thanks_row['poster_id'],
				'topic_id'	=> (int) $row['topic_id'],
				'forum_id'	=> (int) $thanks_row['forum_id'],
				'thanks_time'	=> time(),
				'username'	=> $this->user->data['username'],
				'lang_act'	=> 'REMOVE',
				'post_subject'	=> $row['post_subject'],
			];
			$this->add_notification($thanks_data, 'gfksx.thanksforposts.notification.type.thanks_remove');

			$this->handle_ajax_request('delete', $row, (int) $thanks_row['poster_id'], (int) $thanks_row['user_id'], $post_list);

			if ($this->config['thanks_info_page'])
			{
				meta_refresh(1, $redirect_url);
				trigger_error($this->language->lang('THANKS_INFO_REMOVE') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . $redirect_url . '">', '</a>'));
			}
			else
			{
				redirect($redirect_url);
			}
		}
		else
		{
			trigger_error($this->language->lang('INCORRECT_THANKS') . '<br /><br />' . $this->language->lang('RETURN_POST', '<a href="' . $redirect_url . '">', '</a>'));
		}
	}

	// Display the text/image saying either to add or remove thanks
	public function get_thanks_text($post_id)
	{
		$already_thanked = $this->already_thanked($post_id, $this->user->data['user_id']);
		return [
			'THANK_ALT'			=> $this->language->lang($already_thanked ? 'REMOVE_THANKS' : 'THANK_POST'),
			'THANK_ALT_SHORT'	=> $this->language->lang($already_thanked ? 'REMOVE_THANKS_SHORT' : 'THANK_POST_SHORT'),
			'THANKED'			=> $already_thanked,
		];
	}

	// Change the variable sent via the link to avoid odd errors
	public function get_thanks_link($post_id)
	{
		return $this->already_thanked($post_id, $this->user->data['user_id']) ? 'rthanks' : 'thanks';
	}

	// Check if the user has already thanked that post
	public function already_thanked($post_id, $user_id)
	{
		if (isset($this->thankers_by_post[$post_id]))
		{
			foreach ($this->thankers_by_post[$post_id] as $thanker)
			{
				if ($thanker['user_id'] == $user_id)
				{
					return true;
				}
			}
		}

		return false;
	}

	/**
	 * Count received and given thanks on visible posts for the given users.
	 *
	 * @param array $user_ids User IDs to count
	 * @return array User ID => ['received' => int, 'given' => int]
	 */
	protected function get_visible_thanks_counts($user_ids)
	{
		$user_ids = array_values(array_unique(array_filter(array_map('intval', (array) $user_ids))));
		$counts = [];

		foreach ($user_ids as $user_id)
		{
			$counts[$user_id] = [
				'received'	=> 0,
				'given'		=> 0,
			];
		}

		if (!count($user_ids))
		{
			return $counts;
		}

		$visibility_sql = $this->get_visibility_sql('post', 'p.');

		$sql = 'SELECT t.poster_id AS user_id, COUNT(*) AS received_count
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
			INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
			WHERE ' . $this->db->sql_in_set('t.poster_id', $user_ids) . '
				AND ' . $visibility_sql . '
			GROUP BY t.poster_id';
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$counts[(int) $row['user_id']]['received'] = (int) $row['received_count'];
		}
		$this->db->sql_freeresult($result);

		$sql = 'SELECT t.user_id, COUNT(*) AS given_count
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
			WHERE ' . $this->db->sql_in_set('t.user_id', $user_ids) . '
				AND ' . $visibility_sql . '
			GROUP BY t.user_id';
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$counts[(int) $row['user_id']]['given'] = (int) $row['given_count'];
		}
		$this->db->sql_freeresult($result);

		return $counts;
	}

	public function output_thanks_memberlist($user_id)
	{
		// The inline lists expose the same data as the modal, so apply the same permission.
		if (!$this->auth->acl_get('u_viewthanks'))
		{
			return;
		}

		$user_id = (int) $user_id;
		$user_thankers = $user_thanked = [];
		$poster_limit = (int) $this->config['thanks_number'];

		// Get all user's received and given thanks counts on visible posts.
		$counts = $this->get_visible_thanks_counts([$user_id]);
		$poster_receive_count = $counts[$user_id]['received'];
		$poster_give_count = $counts[$user_id]['given'];

		// When the modal is available, the profile lists are loaded on demand,
		// so skip building the limited inline lists.
		$profile_modal = ($poster_receive_count || $poster_give_count)
			&& !empty($this->config['thanks_list_modal'])
			&& $this->auth->acl_get('u_viewthanks');
		$u_thanks_give_modal = $this->controller_helper->route('gfksx_thanksforposts_thankslist_profile', ['user_id' => (int) $user_id, 'give' => 'true']);
		$u_thanks_receive_modal = $this->controller_helper->route('gfksx_thanksforposts_thankslist_profile', ['user_id' => (int) $user_id, 'give' => 'false']);

		if (!$profile_modal)
		{
			$visibility_sql = $this->get_visibility_sql('post', 'p.');
			$sql_array = [
				'SELECT'	=> 't.user_id, t.post_id, u.username, u.user_colour',
				'FROM'		=> [$this->thanks_table => 't', $this->users_table => 'u', $this->posts_table => 'p'],
				'WHERE' 	=> 't.poster_id =' . (int) $user_id . ' AND u.user_id = t.user_id AND p.post_id = t.post_id AND ' . $visibility_sql,
				'ORDER_BY'	=> 't.post_id DESC, t.user_id ASC',
			];
			$sql = $this->db->sql_build_query('SELECT', $sql_array);
			$result = $this->db->sql_query_limit($sql, $poster_limit, 0);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$user_thankers[] = [
					'user_id' 		=> $row['user_id'],
					'post_id' 		=> $row['post_id'],
					'username'		=> $row['username'],
					'user_colour'	=> $row['user_colour'],
				];
			}
			$this->db->sql_freeresult($result);

			$collim = ($poster_limit > $poster_receive_count)? ceil($poster_receive_count/4) : ceil($poster_limit/4);
			$thanked_row = [];
			$i = $j = 0;
			foreach ($user_thankers as $thanker)
			{
				$i++;
				if ($i <= $poster_limit)
				{
					$thanked_row[$i]['USERNAME_FULL'] = get_username_string('full', $thanker['user_id'], $thanker['username'], $thanker['user_colour']);
					$thanked_row[$i]['U_POST_LINK'] = append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'p=' . $thanker['post_id']. '#p' . $thanker['post_id']);

					$j++;
					if ($j > $collim || $i == $poster_receive_count || $i == $poster_limit)
					{
						$thanked_row[$i]['S_SWITCH_COLUMN'] = true;
						$j = 0;
					}
				}
			}
			$this->template->assign_block_vars_array('thanked_row', $thanked_row);

			if ($poster_receive_count > $poster_limit)
			{
				$further_thanks = $poster_receive_count - $poster_limit;
				$further_thanks_text = $this->language->lang('FURTHER_THANKS', $further_thanks);
				$this->template->assign_var('FURTHER_THANKS_TEXT_RECEIVED', $further_thanks_text);
			}

			$sql_array = [
				'SELECT'	=> 't.poster_id, t.post_id, u.username, u.user_colour',
				'FROM'		=> [$this->thanks_table => 't', $this->users_table => 'u', $this->posts_table => 'p'],
				'WHERE'		=> 't.user_id =' . (int) $user_id . ' AND u.user_id = t.poster_id AND p.post_id = t.post_id AND ' . $visibility_sql,
				'ORDER_BY'	=> 't.post_id DESC, t.poster_id ASC',
			];
			$sql = $this->db->sql_build_query('SELECT', $sql_array);
			$result = $this->db->sql_query_limit($sql, $poster_limit, 0);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$user_thanked[] = [
					'poster_id' 	=> $row['poster_id'],
					'post_id' 		=> $row['post_id'],
					'postername'	=> $row['username'],
					'poster_colour'	=> $row['user_colour'],
				];
			}
			$this->db->sql_freeresult($result);

			$collim = ($poster_limit > $poster_give_count) ? ceil($poster_give_count/4) : ceil($poster_limit/4);
			$thanks_row = [];
			$i = $j = 0;
			foreach ($user_thanked as $thanked)
			{
				$i++;
				if ($i <= $poster_limit)
				{
					$thanks_row[$i]['USERNAME_FULL'] = get_username_string('full', $thanked['poster_id'], $thanked['postername'], $thanked['poster_colour']);
					$thanks_row[$i]['U_POST_LINK'] = append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'p=' . $thanked['post_id']. '#p' . $thanked['post_id']);

					$j++;
					if ($j > $collim || $i == $poster_give_count || $i == $poster_limit)
					{
						$j = 0;
						if ($i < $poster_limit && $i < $poster_give_count)
						{
							$thanks_row[$i]['S_SWITCH_COLUMN'] = true;
						}
					}
				}
			}
			$this->template->assign_block_vars_array('thanks_row', $thanks_row);

			if ($poster_give_count > $poster_limit)
			{
				$further_thanks = $poster_give_count - $poster_limit;
				$further_thanks_text = $this->language->lang('FURTHER_THANKS', $further_thanks);
				$this->template->assign_var('FURTHER_THANKS_TEXT_GIVEN', $further_thanks_text);
			}
		}

		$l_poster_receive_count = ($poster_receive_count) ? $this->language->lang('THANKS', $poster_receive_count) : '';
		$l_poster_give_count = ($poster_give_count) ? $this->language->lang('THANKS', $poster_give_count) : '';
		$this->template->assign_vars([
			'DELETE_IMG' 					=> $this->user->img('icon_post_delete', $this->language->lang('CLEAR_LIST_THANKS')),
			'POSTER_RECEIVE_COUNT'			=> $l_poster_receive_count,
			'POSTER_GIVE_COUNT'				=> $l_poster_give_count,
			'THANKS_PROFILELIST_VIEW'		=> $this->config['thanks_profilelist_view'],
			'S_THANKS_PROFILE_MODAL'		=> $profile_modal,
			'S_MOD_THANKS'					=> $this->auth->acl_get('m_thanks'),
			'U_THANKS_GIVE_MODAL'			=> $u_thanks_give_modal,
			'U_THANKS_RECEIVE_MODAL'		=> $u_thanks_receive_modal,
			'U_CLEAR_LIST_THANKS_GIVE'		=> append_sid("{$this->phpbb_root_path}memberlist.$this->php_ext", 'mode=viewprofile&amp;u=' . $user_id . '&amp;list_thanks=give'),
			'U_CLEAR_LIST_THANKS_RECEIVE'	=> append_sid("{$this->phpbb_root_path}memberlist.$this->php_ext", 'mode=viewprofile&amp;u=' . $user_id . '&amp;list_thanks=receive'),
		]);
	}

	public function output_thanks($poster_id, &$postrow, $row, $topic_data, $forum_id)
	{
		if (!empty($postrow))
		{
			$thanks_number = $this->get_thanks_number($row['post_id']);
			$thanks_text = $this->get_thanks_text($row['post_id']);
			$thank_mode = $this->get_thanks_link($row['post_id']);
			$already_thanked = $this->already_thanked($row['post_id'], $this->user->data['user_id']);
			$l_poster_receive_count = (isset($this->poster_list_count[$poster_id]['R']) && $this->poster_list_count[$poster_id]['R']) ? $this->language->lang('THANKS', (int) $this->poster_list_count[$poster_id]['R']) : '';
			$l_poster_give_count = (isset($this->poster_list_count[$poster_id]['G']) && $this->poster_list_count[$poster_id]['G']) ? $this->language->lang('THANKS', (int) $this->poster_list_count[$poster_id]['G']) : '';
			$is_global_thanks_disabled = ($topic_data['topic_type'] == POST_GLOBAL) && !$this->config['thanks_global_post'];
			$can_thank = !$is_global_thanks_disabled
				&& $poster_id != ANONYMOUS
				&& $this->user->data['user_id'] != ANONYMOUS
				&& $this->user->data['user_id'] != $poster_id
				&& $this->auth->acl_get('f_thanks', $forum_id)
				&& (!$already_thanked || $this->config['remove_thanks'])
				&& (!$this->config['thanks_only_first_post'] || $topic_data['topic_first_post_id'] == $row['post_id']);

			// The thanks action and the read-only counter are both placed in the
			// post-buttons list. That list is only rendered when at least one
			// regular post button exists, so keep a fallback in the post details.
			$show_post_buttons = !empty($postrow['U_EDIT'])
				|| !empty($postrow['U_DELETE'])
				|| !empty($postrow['U_REPORT'])
				|| !empty($postrow['U_WARN'])
				|| !empty($postrow['U_INFO'])
				|| !empty($postrow['U_QUOTE']);

			$display_style = $this->get_display_style();
			$thanks_list_enabled = !empty($this->config['thanks_postlist_view']);
			$show_count = !empty($this->config['thanks_show_count']);
			$can_view_thanks = $this->auth->acl_get('u_viewthanks');
			$thanks_modal = $thanks_list_enabled && !empty($this->config['thanks_list_modal']) && $can_view_thanks;
			$inline_list = $thanks_list_enabled && $can_view_thanks && ($display_style === 'classic' || !$thanks_modal || !$show_count);
			$u_thanks_modal = $this->controller_helper->route('gfksx_thanksforposts_thankslist_post', ['post_id' => (int) $row['post_id']]);

			// Correctly form URLs
			$u_receive_count_url = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $poster_id, 'give' => 'false']);
			$u_give_count_url = $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $poster_id, 'give' => 'true']);

			$postrow = array_merge($postrow, $thanks_text, [
				'THANKS'					=> $inline_list ? $this->get_thanks($row['post_id']) : false,
				'THANK_MODE'				=> $thank_mode,
				'THANKS_LINK'				=> append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id . '&amp;p=' . $row['post_id'] . '&amp;' . $thank_mode . '=' . $row['post_id'] . '&amp;to_id=' . $poster_id . '&amp;from_id=' . $this->user->data['user_id'] . '&amp;hash=' . generate_link_hash('thanks_for_posts')),
				'THANK_TEXT'				=> $this->language->lang('THANK_TEXT_1'),
				'THANK_TEXT_2'				=> ($thanks_number != 1) ? $this->language->lang('THANK_TEXT_2PL', $thanks_number) : $this->language->lang('THANK_TEXT_2'),
				'THANKS_FROM'				=> $this->language->lang('THANK_FROM'),
				'POSTER_RECEIVE_COUNT'		=> $l_poster_receive_count,
				'POSTER_GIVE_COUNT'			=> $l_poster_give_count,
				'POSTER_RECEIVE_COUNT_LINK'	=> $u_receive_count_url,
				'POSTER_GIVE_COUNT_LINK'	=> $u_give_count_url,
				'S_IS_OWN_POST'				=> $this->user->data['user_id'] == $poster_id,
				'S_POST_ANONYMOUS'			=> $poster_id == ANONYMOUS,
				'S_CAN_THANK'				=> $can_thank,
				'S_THANKS_MODAL'			=> $thanks_modal,
				'S_CAN_VIEW_THANKS'			=> $can_view_thanks,
				'S_THANKS_DISPLAY_CLASSIC'	=> ($display_style === 'classic'),
				'S_THANKS_DISPLAY_PILL'		=> ($display_style === 'pill'),
				'U_THANKS_MODAL'			=> $u_thanks_modal,
				'S_SHOW_POST_BUTTONS'		=> $show_post_buttons,
				'THANKS_ICON'				=> $this->get_thanks_icon(false),
				'THANKS_ICON_THANKED'		=> $this->get_thanks_icon(true),
				'THANKS_ICON_COLOR'			=> $this->get_thanks_icon_color(false),
				'THANKS_ICON_COLOR_THANKED'	=> $this->get_thanks_icon_color(true),
				'S_THANKS_SHOW_COUNT'		=> (bool) $this->config['thanks_show_count'],
				'THANK_IMG' 				=> ($already_thanked) ? $this->user->img('removethanks', $this->language->lang('REMOVE_THANKS') . get_username_string('username', $poster_id, $row['username'], $row['user_colour'], $row['post_username'])) : $this->user->img('thankposts', $this->language->lang('THANK_POST') . get_username_string('username', $poster_id, $row['username'], $row['user_colour'], $row['post_username'])),
				'DELETE_IMG' 				=> $this->user->img('icon_post_delete', $this->language->lang('CLEAR_LIST_THANKS')),
				'THANKS_POSTLIST_VIEW'		=> $inline_list,
				'THANKS_COUNTERS_VIEW'		=> $this->config['thanks_counters_view'],
				'S_ALREADY_THANKED'			=> $already_thanked,
				'S_REMOVE_THANKS'			=> (bool) $this->config['remove_thanks'],
				'S_FIRST_POST_ONLY'			=> (bool) $this->config['thanks_only_first_post'],
				'POST_REPUT'				=> $thanks_number ? $this->get_reput_percent($thanks_number, $this->max_post_thanks) : 0,
				'POST_THANKS_COUNT'			=> $thanks_number,
				'S_THANKS_POST_REPUT_VIEW' 	=> (bool) $this->config['thanks_post_reput_view'],
				'S_GLOBAL_POST_THANKS'		=> ($topic_data['topic_type'] == POST_GLOBAL) ? (bool) !$this->config['thanks_global_post'] : false,
				'U_CLEAR_LIST_THANKS_POST'	=> append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id . '&amp;p=' . $row['post_id'] . '&amp;list_thanks=post'),
				'S_MOD_THANKS'				=> $this->auth->acl_get('m_thanks', $forum_id),
				'S_ONLY_TOPICSTART'         => $topic_data['topic_first_post_id'] == $row['post_id'],
			], $this->get_reput_template_vars());
		}
	}

	// Refresh counts if post delete
	public function delete_post_thanks($post_ids)
	{
		$post_ids = (array) $post_ids;

		if (!count($post_ids))
		{
			return;
		}

		$this->delete_thanks_with_stats($this->db->sql_in_set('post_id', $post_ids));
		$this->cache->destroy('sql', $this->thanks_table);
		$this->cache->destroy('sql', $this->thanks_stats_table);
		$this->invalidate_thanks_cache();
	}

	/**
	 * Update thanks data when topics are moved to another forum.
	 *
	 * The thanks table is added to the core update list so all thanks rows of
	 * the moved topics get the new forum_id together with the topics and posts.
	 * Counters are transferred before that bulk update runs.
	 *
	 * @param array $topic_ids Moved topic IDs
	 * @param int   $forum_id  Target forum ID
	 * @param array $table_ary Tables updated by move_topics()
	 * @return array
	 */
	public function move_topic_thanks($topic_ids, $forum_id, $table_ary)
	{
		$topic_ids = array_values(array_filter(array_map('intval', (array) $topic_ids)));
		$forum_id = (int) $forum_id;

		if (!count($topic_ids) || !$forum_id)
		{
			return $table_ary;
		}

		if (!in_array($this->thanks_table, $table_ary, true))
		{
			$table_ary[] = $this->thanks_table;
		}

		$this->transfer_thanks_stats($this->db->sql_in_set('topic_id', $topic_ids), $forum_id);

		$this->cache->destroy('sql', $this->thanks_table);
		$this->cache->destroy('sql', $this->thanks_stats_table);
		$this->invalidate_thanks_cache();

		return $table_ary;
	}

	/**
	 * Update thanks data when posts are moved to another topic/forum.
	 *
	 * @param array $post_ids Moved post IDs
	 * @param int   $topic_id Target topic ID
	 * @param int   $forum_id Target forum ID
	 * @return void
	 */
	public function move_post_thanks($post_ids, $topic_id, $forum_id)
	{
		$post_ids = array_values(array_filter(array_map('intval', (array) $post_ids)));
		$topic_id = (int) $topic_id;
		$forum_id = (int) $forum_id;

		if (!count($post_ids) || !$topic_id || !$forum_id)
		{
			return;
		}

		$where_sql = $this->db->sql_in_set('post_id', $post_ids);

		$this->db->sql_transaction('begin');
		$this->transfer_thanks_stats($where_sql, $forum_id);

		$sql = 'UPDATE ' . $this->thanks_table . '
			SET forum_id = ' . $forum_id . ', topic_id = ' . $topic_id . '
			WHERE ' . $where_sql;
		$this->db->sql_query($sql);

		$this->db->sql_transaction('commit');

		$this->cache->destroy('sql', $this->thanks_table);
		$this->cache->destroy('sql', $this->thanks_stats_table);
		$this->invalidate_thanks_cache();
	}

	/**
	 * Remove thanks rows and stats of deleted users and adjust other counters.
	 *
	 * @param array $user_ids Deleted user IDs
	 * @return void
	 */
	public function delete_user_thanks($user_ids)
	{
		$user_ids = array_values(array_unique(array_filter(array_map('intval', (array) $user_ids))));

		if (!count($user_ids))
		{
			return;
		}

		$poster_in_sql = $this->db->sql_in_set('poster_id', $user_ids);
		$user_in_sql = $this->db->sql_in_set('user_id', $user_ids);

		$this->db->sql_transaction('begin');
		$this->delete_thanks_with_stats('(' . $poster_in_sql . ' OR ' . $user_in_sql . ')');

		$sql = 'DELETE FROM ' . $this->thanks_stats_table . '
			WHERE ' . $user_in_sql;
		$this->db->sql_query($sql);

		$this->db->sql_transaction('commit');

		$this->cache->destroy('sql', $this->thanks_table);
		$this->cache->destroy('sql', $this->thanks_stats_table);
		$this->invalidate_thanks_cache();
	}

	/**
	 * Transfer received/given counters to the target forum for matching rows.
	 *
	 * Rows already pointing to the target forum (e.g. posts merged within the
	 * same forum) do not change counters.
	 *
	 * @param string $where_sql    Condition selecting thanks rows to inspect
	 * @param int    $new_forum_id Target forum ID
	 * @return void
	 */
	protected function transfer_thanks_stats($where_sql, $new_forum_id)
	{
		$new_forum_id = (int) $new_forum_id;

		$sql = 'SELECT poster_id, user_id, forum_id, COUNT(*) AS thanks_count
			FROM ' . $this->thanks_table . '
			WHERE ' . $where_sql . '
			GROUP BY poster_id, user_id, forum_id';
		$result = $this->db->sql_query($sql);

		$received_changes = $given_changes = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$old_forum_id = (int) $row['forum_id'];
			if ($old_forum_id === $new_forum_id)
			{
				continue;
			}

			$thanks_count = (int) $row['thanks_count'];
			$poster_id = (int) $row['poster_id'];
			$user_id = (int) $row['user_id'];

			$received_changes[$poster_id][$old_forum_id] = ($received_changes[$poster_id][$old_forum_id] ?? 0) + $thanks_count;
			$given_changes[$user_id][$old_forum_id] = ($given_changes[$user_id][$old_forum_id] ?? 0) + $thanks_count;
		}
		$this->db->sql_freeresult($result);

		foreach ($received_changes as $user_id => $forums)
		{
			foreach ($forums as $old_forum_id => $thanks_count)
			{
				$this->adjust_thanks_stats($user_id, $old_forum_id, -$thanks_count, 0);
				$this->adjust_thanks_stats($user_id, $new_forum_id, $thanks_count, 0);
			}
		}

		foreach ($given_changes as $user_id => $forums)
		{
			foreach ($forums as $old_forum_id => $thanks_count)
			{
				$this->adjust_thanks_stats($user_id, $old_forum_id, 0, -$thanks_count);
				$this->adjust_thanks_stats($user_id, $new_forum_id, 0, $thanks_count);
			}
		}
	}

	// Create an array of all thanks info
	public function array_all_thanks($post_list, $forum_id)
	{
		$poster_list = $this->thankers = $this->thankers_by_post = $this->thanks_counts_by_post = [];

		$this->get_max_post_thanks();

		// Array all user who say thanks on viewtopic page
		if ($this->auth->acl_get('f_thanks', $forum_id) || $this->auth->acl_get('u_viewthanks'))
		{
			$sql = 'SELECT t.*, u.username, u.username_clean, u.user_colour
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
				WHERE ' . $this->db->sql_in_set('t.post_id', $post_list) . '
				ORDER BY t.thanks_time ASC';
			$result = $this->db->sql_query($sql);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->thankers[] = [
					'index' 			=> count($this->thankers),
					'user_id' 			=> $row['user_id'],
					'poster_id' 		=> $row['poster_id'],
					'post_id' 			=> $row['post_id'],
					'thanks_time'		=> $row['thanks_time'],
					'username'			=> $row['username'],
					'username_clean'	=> $row['username_clean'],
					'user_colour'		=> $row['user_colour'],
				];
			}
			$this->db->sql_freeresult($result);

			foreach ($this->thankers as $thanker)
			{
				$this->thankers_by_post[$thanker['post_id']][] = $thanker;
			}

			foreach ($this->thankers_by_post as $post_id => $thankers)
			{
				$this->thanks_counts_by_post[$post_id] = count($thankers);
			}
		}
		else if ($this->config['thanks_show_count'] && count($post_list))
		{
			// Guests and users without the thanks permission still see the
			// number of thanks next to the icon, so fetch a lightweight count.
			$sql = 'SELECT t.post_id, COUNT(*) AS thanks_count
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->users_table . ' u ON u.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
				WHERE ' . $this->db->sql_in_set('t.post_id', $post_list) . '
				GROUP BY t.post_id';
			$result = $this->db->sql_query($sql);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->thanks_counts_by_post[(int) $row['post_id']] = (int) $row['thanks_count'];
			}
			$this->db->sql_freeresult($result);
		}

		// Array thanks_count for all poster on viewtopic page
		if ($this->config['thanks_counters_view'])
		{
			$sql = 'SELECT DISTINCT poster_id FROM '. $this->posts_table . ' WHERE ' . $this->db->sql_in_set('post_id', $post_list);
			$result = $this->db->sql_query($sql);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$poster_list[] = $row['poster_id'];
				$this->poster_list_count[$row['poster_id']]['R'] = $this->poster_list_count[$row['poster_id']]['G'] = 0;
			}
			$this->db->sql_freeresult($result);

			$counts = $this->get_visible_thanks_counts($poster_list);
			foreach ($counts as $poster_id => $poster_counts)
			{
				$this->poster_list_count[$poster_id]['R'] = $poster_counts['received'];
				$this->poster_list_count[$poster_id]['G'] = $poster_counts['given'];
			}
		}
	}

	public function get_thanks_topic_reput($topic_id, $max_topic_thanks, $topic_thanks)
	{
		return array_merge([
			'TOPIC_REPUT'				=> (isset($topic_thanks[$topic_id])) ? $this->get_reput_percent($topic_thanks[$topic_id], $max_topic_thanks) : '',
			'S_THANKS_TOPIC_REPUT_VIEW' => (bool) $this->config['thanks_topic_reput_view'],
		], $this->get_reput_template_vars());
	}

	public function get_thanks_topic_number($topic_list)
	{
		$topic_thanks = [];
		if ($this->config['thanks_topic_reput_view'])
		{
			$sql = 'SELECT t.topic_id, COUNT(*) AS topic_thanks
				FROM ' . $this->thanks_table . ' t
				INNER JOIN ' . $this->posts_table . ' p
					ON p.post_id = t.post_id AND p.topic_id = t.topic_id
				INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = t.topic_id
				INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
				INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
				WHERE ' . $this->db->sql_in_set('t.topic_id', $topic_list) . '
					AND ' . $this->get_visibility_sql('post', 'p.') . '
					AND ' . $this->get_visibility_sql('topic', 'tt.') . '
				GROUP BY t.topic_id';
			$result = $this->db->sql_query($sql);

			while ($row = $this->db->sql_fetchrow($result))
			{
				$topic_thanks[$row['topic_id']] = $row['topic_thanks'];
			}
			$this->db->sql_freeresult($result);
		}
		return $topic_thanks;
	}

	// Max topic thanks
	public function get_max_topic_thanks()
	{
		if ($this->config['thanks_topic_reput_view'])
		{
			$cache_key = $this->get_thanks_max_cache_key('_thanks_max_topic_thanks');
			$max_topic_thanks = $this->cache->get($cache_key);
			if ($max_topic_thanks === false)
			{
				$max_topic_thanks = $this->query_max_topic_thanks();
				$this->cache->put($cache_key, $max_topic_thanks, 300);
			}
			$this->max_topic_thanks = (int) $max_topic_thanks;
		}
		return $this->max_topic_thanks;
	}

	// Max post thanks for toplist
	public function get_max_post_thanks()
	{
		if ($this->config['thanks_post_reput_view'])
		{
			$cache_key = $this->get_thanks_max_cache_key('_thanks_max_post_thanks');
			$max_post_thanks = $this->cache->get($cache_key);
			if ($max_post_thanks === false)
			{
				$max_post_thanks = $this->query_max_post_thanks();
				$this->cache->put($cache_key, $max_post_thanks, 300);
			}
			$this->max_post_thanks = (int) $max_post_thanks;
		}

		return $this->max_post_thanks ?: 1;
	}

	/**
	 * Query the highest number of visible thanks on a single topic.
	 *
	 * @return int
	 */
	protected function query_max_topic_thanks()
	{
		$sql = 'SELECT COUNT(t.topic_id) AS max_topic_thanks
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = t.topic_id
			INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
			WHERE p.topic_id = t.topic_id AND tt.topic_id = t.topic_id
				AND ' . $this->get_visibility_sql('post', 'p.') . '
				AND ' . $this->get_visibility_sql('topic', 'tt.') . '
			GROUP BY t.topic_id
			ORDER BY max_topic_thanks DESC';

		$result = $this->db->sql_query_limit($sql, 1);
		$max_topic_thanks = (int) $this->db->sql_fetchfield('max_topic_thanks');
		$this->db->sql_freeresult($result);

		return $max_topic_thanks;
	}

	/**
	 * Query the highest number of visible thanks on a single post.
	 *
	 * @return int
	 */
	protected function query_max_post_thanks()
	{
		$sql = 'SELECT COUNT(t.post_id) AS max_post_thanks
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
			WHERE ' . $this->get_visibility_sql('post', 'p.') . '
			GROUP BY t.post_id
			ORDER BY max_post_thanks DESC';

		$result = $this->db->sql_query_limit($sql, 1);
		$max_post_thanks = (int) $this->db->sql_fetchfield('max_post_thanks');
		$this->db->sql_freeresult($result);

		return $max_post_thanks;
	}

	// Generate thankslist if required
	public function get_toplist_index()
	{
		$sql = 'SELECT t.poster_id AS poster_id, COUNT(*) AS tally
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . $this->users_table . ' up ON up.user_id = t.poster_id
			INNER JOIN ' . $this->users_table . ' ut ON ut.user_id = t.user_id
			WHERE ' . $this->get_visibility_sql('post', 'p.') . '
			GROUP BY t.poster_id
			HAVING COUNT(*) > 0
			ORDER BY tally DESC';

		$result = $this->db->sql_query_limit($sql, (int) $this->config['thanks_top_number'], 0);

		$user_list = $thanks_list = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$user_list[$row['poster_id']] = $row;
		}
		unset($row);
		$this->db->sql_freeresult($result);

		$this->user_loader->load_users(array_keys($user_list));

		foreach ($user_list as $row)
		{
			$thanks_list[] = [
				'USERNAME'	=> $this->user_loader->get_username((int) $row['poster_id'], 'full'),
				'THANKS_COUNT'	=> (int) $row['tally'],
			];
		}

		return $thanks_list;
	}

	public function get_thanks_forum_reput($forum_id)
	{
		return array_merge([
			'FORUM_REPUT'				=> (isset($this->forum_thanks[$forum_id])) ? $this->get_reput_percent($this->forum_thanks[$forum_id], $this->max_forum_thanks) : '',
			'S_THANKS_FORUM_REPUT_VIEW'	=> (bool) $this->config['thanks_forum_reput_view'],
		], $this->get_reput_template_vars());
	}

	public function get_thanks_forum_number()
	{
		if ($this->config['thanks_forum_reput_view'])
		{
			if ($forum_thanks_rating = $this->cache->get('_forum_thanks_rating'))
			{
				$sql = 'SELECT t.forum_id, COUNT(*) AS forum_thanks
					FROM ' . $this->thanks_table . ' t
					INNER JOIN ' . $this->posts_table . ' p
						ON p.post_id = t.post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id
					INNER JOIN ' . TOPICS_TABLE . ' tt
						ON tt.topic_id = t.topic_id AND tt.forum_id = t.forum_id
					INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
					INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
					WHERE ' . $this->db->sql_in_set('t.forum_id', $forum_thanks_rating) . '
						AND t.forum_id <> 0
						AND ' . $this->get_visibility_sql('post', 'p.') . '
						AND ' . $this->get_visibility_sql('topic', 'tt.') . '
					GROUP BY t.forum_id';
				$result = $this->db->sql_query($sql);

				while ($row = $this->db->sql_fetchrow($result))
				{
					$this->forum_thanks[$row['forum_id']] = $row['forum_thanks'];
				}
				$this->db->sql_freeresult($result);
			}
		}
		return $this->forum_thanks;
	}

	public function get_max_forum_thanks()
	{
		if ($this->config['thanks_forum_reput_view'])
		{
			$cache_key = $this->get_thanks_max_cache_key('_thanks_max_forum_thanks');
			$max_forum_thanks = $this->cache->get($cache_key);
			if ($max_forum_thanks === false)
			{
				$max_forum_thanks = $this->query_max_forum_thanks();
				$this->cache->put($cache_key, $max_forum_thanks, 300);
			}
			$this->max_forum_thanks = (int) $max_forum_thanks;
		}
		return $this->max_forum_thanks;
	}

	/**
	 * Query the highest number of visible thanks in a single forum.
	 *
	 * @return int
	 */
	protected function query_max_forum_thanks()
	{
		$sql = 'SELECT COUNT(t.forum_id) AS max_forum_thanks
			FROM ' . $this->thanks_table . ' t
			INNER JOIN ' . $this->posts_table . ' p ON p.post_id = t.post_id
			INNER JOIN ' . TOPICS_TABLE . ' tt ON tt.topic_id = t.topic_id
			INNER JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = t.forum_id
			INNER JOIN ' . $this->users_table . ' tu ON tu.user_id = t.user_id
			INNER JOIN ' . $this->users_table . ' pu ON pu.user_id = t.poster_id
			WHERE p.topic_id = t.topic_id AND p.forum_id = t.forum_id
				AND tt.forum_id = t.forum_id AND t.forum_id <> 0
				AND ' . $this->get_visibility_sql('post', 'p.') . '
				AND ' . $this->get_visibility_sql('topic', 'tt.') . '
			GROUP BY t.forum_id
			ORDER BY max_forum_thanks DESC';

		$result = $this->db->sql_query_limit($sql, 1);
		$max_forum_thanks = (int) $this->db->sql_fetchfield('max_forum_thanks');
		$this->db->sql_freeresult($result);

		return $max_forum_thanks;
	}

	public function add_notification($notification_data, $notification_type_name = 'gfksx.thanksforposts.notification.type.thanks')
	{
		if ($this->notification_exists($notification_data, $notification_type_name))
		{
			$this->notification_manager->update_notifications($notification_type_name, $notification_data);
		}
		else
		{
			$this->notification_manager->add_notifications($notification_type_name, $notification_data);
		}
	}

	public function notification_exists($thanks_data, $notification_type_name)
	{
		$notification_type_id = $this->notification_manager->get_notification_type_id($notification_type_name);
		$sql = 'SELECT notification_id FROM ' . $this->notifications_table . '
			WHERE notification_type_id = ' . (int) $notification_type_id . '
				AND item_id = ' . (int) $thanks_data['post_id'];
		$result = $this->db->sql_query($sql);
		$item_id = $this->db->sql_fetchfield('notification_id');
		$this->db->sql_freeresult($result);

		return ($item_id) ?: false;
	}

	public function notification_markread($item_ids)
	{
		// Mark post notifications read for this user in this topic
		$this->notification_manager->mark_notifications_read(array(
			'gfksx.thanksforposts.notification.type.thanks',
			'gfksx.thanksforposts.notification.type.thanks_remove',
		), $item_ids, $this->user->data['user_id']);
	}

	public function get_post_info($post_id = false)
	{
		if (!$post_id)
		{
			return [];
		}

		$sql_array = [
			'SELECT'	=> 'p.post_id, p.poster_id, p.topic_id, p.forum_id, p.post_visibility, p.post_subject, p.post_username, u.username, u.user_colour, t.topic_type, t.topic_first_post_id',
			'FROM'		=> [$this->posts_table => 'p'],
			'LEFT_JOIN' => [
				[
					'FROM' => [$this->users_table => 'u'],
					'ON' => 'u.user_id = p.poster_id',
				],
				[
					'FROM' => [TOPICS_TABLE => 't'],
					'ON' => 't.topic_id = p.topic_id',
				],
			],
			'WHERE'		=> 'p.post_id =' . (int) $post_id,
		];
		$sql = $this->db->sql_build_query('SELECT', $sql_array);
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return ($row) ?: [];
	}

	public function handle_ajax_request($mode, $row, $to_id, $from_id, $post_list)
	{
		if ($this->request->is_ajax())
		{
			$forum_id = (int) $row['forum_id'];
			$post_id = (int) $row['post_id'];
			$poster_id = (int) $row['poster_id'];
			$this->array_all_thanks($post_list, $forum_id);
			$post_thanks_number = $this->get_thanks_number($post_id);
			$post_reput = $post_thanks_number ? $this->get_reput_percent($post_thanks_number, $this->max_post_thanks) : 0;
			$post_anonymous = $poster_id == ANONYMOUS;
			$received_count = empty($this->poster_list_count[$to_id]['R']) ? 0 : (int) $this->poster_list_count[$to_id]['R'];
			$given_count = empty($this->poster_list_count[$from_id]['G']) ? 0 : (int) $this->poster_list_count[$from_id]['G'];

			$display_style = $this->get_display_style();
			$thanks_list_enabled = !empty($this->config['thanks_postlist_view']);
			$show_count = !empty($this->config['thanks_show_count']);
			$can_view_thanks = $this->auth->acl_get('u_viewthanks');
			$thanks_modal = $thanks_list_enabled && !empty($this->config['thanks_list_modal']) && $can_view_thanks;
			$inline_list = $thanks_list_enabled && $can_view_thanks && ($display_style === 'classic' || !$thanks_modal || !$show_count);

			$this->template->set_filenames([
				'post_thanks_tpl'	=> '@gfksx_thanksforposts/ajax_post_thanks_view.html',
				'post_reput_tpl'	=> '@gfksx_thanksforposts/ajax_post_reput_view.html',
			]);

			$template_data = [
				'POST_AUTHOR_FULL'			=> get_username_string('full', $poster_id, $row['username'], $row['user_colour']),
				'POST_ID'					=> $post_id,
				'POSTER_ID'					=> $poster_id,
				'POSTER_GIVE_COUNT_LINK'	=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $poster_id, 'give' => 'true']),
				'POSTER_RECEIVE_COUNT_LINK'	=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $poster_id, 'give' => 'false']),
				'POST_REPUT'				=> $post_reput,
				'THANKS'					=> $inline_list ? $this->get_thanks($post_id) : false,
				'THANKS_POSTLIST_VIEW'		=> $inline_list,
				'THANK_TEXT'				=> $this->language->lang('THANK_TEXT_1'),
				'THANK_TEXT_2'				=> $post_thanks_number != 1 ? $this->language->lang('THANK_TEXT_2PL', $post_thanks_number) : $this->language->lang('THANK_TEXT_2'),

				'S_IS_BOT'					=> !empty($this->user->data['is_bot']),
				'S_MOD_THANKS'				=> $this->auth->acl_get('m_thanks', $forum_id),
				'S_POST_ANONYMOUS'			=> $post_anonymous,
				'S_THANKS_COUNTERS_VIEW'	=> (bool) $this->config['thanks_counters_view'],
				'S_THANKS_POST_REPUT_VIEW' 	=> (bool) $this->config['thanks_post_reput_view'],
				'S_THANKS_DISPLAY_CLASSIC'	=> ($display_style === 'classic'),
				'S_THANKS_DISPLAY_PILL'		=> ($display_style === 'pill'),
				'S_THANKS_MODAL'			=> $thanks_modal,
				'S_CAN_VIEW_THANKS'			=> $can_view_thanks,
				'S_THANKS_SHOW_COUNT'		=> $show_count,
				'U_THANKS_MODAL'			=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_post', ['post_id' => $post_id]),

				'U_CLEAR_LIST_THANKS_POST'	=> append_sid("{$this->phpbb_root_path}viewtopic.$this->php_ext", 'f=' . $forum_id . '&amp;p=' . $post_id . '&amp;list_thanks=post'),
			];

			$this->template->assign_vars(array_merge($template_data, $this->get_reput_template_vars()));
			$html_thanks = $this->template->assign_display('post_thanks_tpl');
			$html_reput = $this->template->assign_display('post_reput_tpl');

			// If post with maximum thanks count changes, refresh all post ratings on the page
			$post_reput_html = [];
			if ($post_thanks_number == $this->max_post_thanks)
			{
				for ($i = 0, $end = count($post_list); $i < $end; ++$i)
				{
					$id = $post_list[$i];
					$id_thanks_number = $this->get_thanks_number($id);
					if ($id == $post_id || $id_thanks_number == 0)
					{
						continue;
					}

					$this->template->assign_vars([
						'POST_ID'		=> $id,
						'POST_REPUT'	=> $this->get_reput_percent($id_thanks_number, $this->max_post_thanks),
					]);
					$post_reput_html[$id] = $this->template->assign_display('post_reput_tpl');
				}
			}

			$data = [
				'mode'				=> $mode,
				'html'				=> $html_thanks . $html_reput,
				'html_thanks'		=> $html_thanks,
				'html_reput'		=> $html_reput,
				'post_reput_html'	=> $post_reput_html,
				'post_id'			=> $post_id,
				'to_id'				=> $to_id,
				'from_id'			=> $from_id,
				'given_count'		=> (int) $given_count,
				'received_count'	=> (int) $received_count,
				'post_thanks_count'	=> (int) $post_thanks_number,

				'l_colon'			=> $this->language->lang('COLON'),
				'l_given'			=> $this->language->lang('GIVEN'),
				'l_received'		=> $this->language->lang('RECEIVED'),
				'l_thanks_given'	=> $this->language->lang('THANKS', $given_count),
				'l_thanks_received'	=> $this->language->lang('THANKS', $received_count),
				'l_thanks_count'	=> $this->language->lang('THANKS', $post_thanks_number),
				'l_thanks_info_give'=> $this->language->lang('THANKS_INFO_GIVE'),
				'l_thanks_info_remove'	=> $this->language->lang('THANKS_INFO_REMOVE'),
				'l_remove_thanks'		=> $this->language->lang('REMOVE_THANKS'),
				'l_remove_thanks_short'	=> $this->language->lang('REMOVE_THANKS_SHORT'),
				'l_thank_post'			=> $this->language->lang('THANK_POST'),
				'l_thank_post_short'	=> $this->language->lang('THANK_POST_SHORT'),

				's_remove_thanks'	=> (bool) $this->config['remove_thanks'],
				's_show_count'		=> (bool) $this->config['thanks_show_count'],

				'u_given'			=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $poster_id, 'give' => 'true']),
				'u_received'		=> $this->controller_helper->route('gfksx_thanksforposts_thankslist_controller_user', ['mode' => 'givens', 'author_id' => $poster_id, 'give' => 'false']),
			];

			$json_response = new \phpbb\json_response();
			$json_response->send($data);
		}
	}
}
