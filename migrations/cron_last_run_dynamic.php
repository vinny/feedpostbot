<?php
/**
 *
 * Feed post bot. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2017, Ger, https://github.com/GerB
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace ger\feedpostbot\migrations;

class cron_last_run_dynamic extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		$sql = 'SELECT is_dynamic
			FROM ' . $this->table_prefix . "config
			WHERE config_name = 'feedpostbot_cron_last_run'";
		$result = $this->db->sql_query($sql);
		$is_dynamic = $this->db->sql_fetchfield('is_dynamic');
		$this->db->sql_freeresult($result);

		return (bool) $is_dynamic;
	}

	public static function depends_on()
	{
		return array(
			'\ger\feedpostbot\migrations\enable_logs_config',
		);
	}

	public function update_data()
	{
		return array(
			array('custom', array(array($this, 'set_cron_last_run_dynamic'))),
		);
	}

	public function set_cron_last_run_dynamic()
	{
		$sql = 'UPDATE ' . $this->table_prefix . "config
			SET is_dynamic = 1
			WHERE config_name = 'feedpostbot_cron_last_run'";
		$this->db->sql_query($sql);
	}
}
