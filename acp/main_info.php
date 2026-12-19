<?php
/**
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace sourekv\userstylesandlanguages\acp;

class main_info
{
	public function module()
	{
		return array(
			'filename'	=> '\sourekv\userstylesandlanguages\acp\main_module',
			'title'		=> 'ACP_USAL_TITLE',
			'modes'		=> array(
				'list'	=> array(
					'title'	=> 'ACP_USAL_TITLE',
					'auth'	=> 'ext_sourekv/userstylesandlanguages && acl_a_user',
					'cat'	=> array('ACP_CAT_USERS'),
				),
			),
		);
	}
}
