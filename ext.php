<?php
/**
 * User styles and languages. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Vladimir Sourek
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace sourekv\userstylesandlanguages;

/**
 * Extension base class.
 */
class ext extends \phpbb\extension\base
{
	/**
	 * Require phpBB 3.3 or 4.0.
	 *
	 * @return bool
	 */
	public function is_enableable()
	{
		return phpbb_version_compare(PHPBB_VERSION, '3.3.0', '>=') && phpbb_version_compare(PHPBB_VERSION, '5.0.0-dev', '<');
	}
}
