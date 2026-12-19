<?php
/**
 * @copyright (c) 2026 Vladimir Sourek
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'ACP_USAL_TITLE'	=> 'User styles and languages',
	'ACP_USAL_EXPLAIN'	=> 'Shows which style and language each user has selected. Guests and bots are not listed. Click a name to open the user’s preferences.',
	'ACP_USAL_STYLE_FORCED'	=> 'The board overrides user styles, so everyone sees the default style. The table shows what users had selected.',
	'ACP_USAL_USER'	=> 'User',
	'ACP_USAL_STYLE'	=> 'Style',
	'ACP_USAL_LANGUAGE'	=> 'Language',
	'ACP_USAL_LAST_VISIT'	=> 'Last visit',
	'ACP_USAL_ALL'	=> 'All',
	'ACP_USAL_SORT'	=> 'Sort by',
	'ACP_USAL_ASC'	=> 'Ascending',
	'ACP_USAL_DESC'	=> 'Descending',
	'ACP_USAL_TOTAL'	=> 'Users found',
	'ACP_USAL_NONE'	=> 'No users match the filter.',
));
