<?php
/**
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace sourekv\userstylesandlanguages\migrations;

class install_acp_module extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return array('\phpbb\db\migration\data\v330\v330');
	}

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
