<?php
/**
 * @copyright (c) 2026 Vladimir Sourek
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace sourekv\userstylesandlanguages\migrations;

/**
 * Adds the ACP module.
 */
class install_acp_module extends \phpbb\db\migration\migration
{
	/**
	 * Migrations required first.
	 *
	 * @return array
	 */
	public static function depends_on()
	{
		return array('\phpbb\db\migration\data\v330\v330');
	}

	/**
	 * Add the module to Users and Groups.
	 *
	 * @return array
	 */
	public function update_data()
	{
		return array(
			array('module.add', array('acp', 'ACP_CAT_USERS', array(
				'module_basename'	=> '\sourekv\userstylesandlanguages\acp\main_module',
				'modes'				=> array('list'),
			))),
		);
	}
}
