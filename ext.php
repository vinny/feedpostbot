<?php
/**
 *
 * Feed post bot. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2017, Ger, https://github.com/GerB
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace ger\feedpostbot;

class ext extends \phpbb\extension\base
{
	public function is_enableable()
	{
		$language = $this->container->get('language');
		$language->add_lang('info_acp_feedpostbot', 'ger/feedpostbot');

		if (!ini_get('allow_url_fopen') && !function_exists('curl_init'))
		{
			trigger_error($language->lang('FPB_REQUIRE_URL_FOPEN'), E_USER_WARNING);
			return false;
		}

		return true;
	}
}
