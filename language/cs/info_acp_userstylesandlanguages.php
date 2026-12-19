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
	'ACP_USAL_TITLE'	=> 'Styly a jazyky uživatelů',
	'ACP_USAL_EXPLAIN'	=> 'Ukazuje, jaký styl a jazyk má který uživatel nastavený. Hosté a roboti se nezobrazují. Kliknutím na jméno otevřete nastavení uživatele.',
	'ACP_USAL_STYLE_FORCED'	=> 'Fórum přepisuje styl uživatelů, takže všichni vidí výchozí styl. Tabulka ukazuje, co mají uživatelé zvoleno.',
	'ACP_USAL_USER'	=> 'Uživatel',
	'ACP_USAL_STYLE'	=> 'Styl',
	'ACP_USAL_LANGUAGE'	=> 'Jazyk',
	'ACP_USAL_LAST_VISIT'	=> 'Poslední návštěva',
	'ACP_USAL_ALL'	=> 'Vše',
	'ACP_USAL_SORT'	=> 'Řadit podle',
	'ACP_USAL_ASC'	=> 'Vzestupně',
	'ACP_USAL_DESC'	=> 'Sestupně',
	'ACP_USAL_TOTAL'	=> 'Nalezeno uživatelů',
	'ACP_USAL_NONE'	=> 'Filtru neodpovídá žádný uživatel.',
));
