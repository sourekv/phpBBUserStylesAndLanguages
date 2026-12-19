<?php
/**
 * @copyright (c) 2026 Vladimir Sourek
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace sourekv\userstylesandlanguages\acp;

/**
 * ACP module listing the style and language of each user.
 */
class main_module
{
	public $u_action;
	public $tpl_name;
	public $page_title;

	/**
	 * Show the filtered and sorted list of users.
	 *
	 * @param string $id Module id
	 * @param string $mode Module mode
	 * @return void
	 */
	public function main($id, $mode)
	{
		global $config, $db, $phpbb_admin_path, $phpbb_container, $phpEx, $request, $template, $user;

		$this->tpl_name = 'acp_userstylesandlanguages';
		$this->page_title = 'ACP_USAL_TITLE';

		$style_id = $request->variable('style_id', 0);
		$lang_iso = $request->variable('lang_iso', '');
		$sort_key = $request->variable('sk', 'n');
		$sort_dir = ($request->variable('sd', 'a') === 'd') ? 'd' : 'a';
		$start = max(0, $request->variable('start', 0));
		$per_page = 50;
		$cache_ttl = 3600;

		$styles = $languages = array();

		$result = $db->sql_query('SELECT style_id, style_name FROM ' . STYLES_TABLE . ' ORDER BY style_name', $cache_ttl);
		while ($row = $db->sql_fetchrow($result))
		{
			$styles[(int) $row['style_id']] = $row['style_name'];
		}
		$db->sql_freeresult($result);

		$result = $db->sql_query('SELECT lang_iso, lang_local_name FROM ' . LANG_TABLE . ' ORDER BY lang_english_name', $cache_ttl);
		while ($row = $db->sql_fetchrow($result))
		{
			$languages[$row['lang_iso']] = $row['lang_local_name'];
		}
		$db->sql_freeresult($result);

		// Guests and bots are not listed
		$where = $db->sql_in_set('user_type', array(USER_IGNORE), true);
		if ($style_id)
		{
			$where .= ' AND user_style = ' . (int) $style_id;
		}
		if ($lang_iso !== '')
		{
			$where .= " AND user_lang = '" . $db->sql_escape($lang_iso) . "'";
		}

		$result = $db->sql_query('SELECT COUNT(user_id) AS total FROM ' . USERS_TABLE . ' WHERE ' . $where);
		$total = (int) $db->sql_fetchfield('total');
		$db->sql_freeresult($result);

		$sort_columns = array(
			'n'	=> 'username_clean',
			's'	=> 'user_style',
			'l'	=> 'user_lang',
			'v'	=> 'user_lastvisit',
		);
		if (!isset($sort_columns[$sort_key]))
		{
			$sort_key = 'n';
		}

		$pagination = $phpbb_container->get('pagination');
		$start = $pagination->validate_start($start, $per_page, $total);

		$sql = 'SELECT user_id, username, user_colour, user_style, user_lang, user_lastvisit
			FROM ' . USERS_TABLE . '
			WHERE ' . $where . '
			ORDER BY ' . $sort_columns[$sort_key] . ($sort_dir === 'd' ? ' DESC' : ' ASC') . ', username_clean ASC';
		$result = $db->sql_query_limit($sql, $per_page, $start);
		while ($row = $db->sql_fetchrow($result))
		{
			$template->assign_block_vars('users', array(
				'USERNAME'		=> get_username_string('username', $row['user_id'], $row['username'], $row['user_colour']),
				'COLOUR'		=> get_username_string('colour', $row['user_id'], $row['username'], $row['user_colour']),
				'STYLE'			=> isset($styles[(int) $row['user_style']]) ? $styles[(int) $row['user_style']] : '#' . (int) $row['user_style'],
				'LANGUAGE'		=> isset($languages[$row['user_lang']]) ? $languages[$row['user_lang']] : $row['user_lang'],
				'LAST_VISIT'	=> $row['user_lastvisit'] ? $user->format_date($row['user_lastvisit']) : ' - ',
				'U_USER'		=> append_sid("{$phpbb_admin_path}index.$phpEx", 'i=users&amp;mode=prefs&amp;u=' . (int) $row['user_id']),
			));
		}
		$db->sql_freeresult($result);

		foreach ($styles as $value => $name)
		{
			$template->assign_block_vars('styles', array('VALUE' => $value, 'NAME' => $name, 'S_SELECTED' => $value === $style_id));
		}
		foreach ($languages as $value => $name)
		{
			$template->assign_block_vars('languages', array('VALUE' => $value, 'NAME' => $name, 'S_SELECTED' => (string) $value === $lang_iso));
		}

		$params = array('style_id' => $style_id, 'lang_iso' => $lang_iso, 'sk' => $sort_key, 'sd' => $sort_dir);
		$base_url = $this->u_action . '&amp;' . http_build_query($params, '', '&amp;');
		$pagination->generate_template_pagination($base_url, 'pagination', 'start', $total, $per_page, $start);

		$template->assign_vars(array(
			'SORT_KEY'			=> $sort_key,
			'SORT_DIR'			=> $sort_dir,
			'TOTAL'				=> $total,
			'S_STYLE_FORCED'	=> !empty($config['override_user_style']),
			'U_ACTION'			=> $this->u_action,
		));
	}
}
