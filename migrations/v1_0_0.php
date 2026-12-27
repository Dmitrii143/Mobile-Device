<?php
/**
 * mirtayna/mobiledevice
 *
 * @license GPL-2.0-only
 */

namespace mirtayna\mobiledevice\migrations;

class v1_0_0 extends \phpbb\db\migration\migration
{
	public function update_schema()
	{
		return [
			'add_columns' => [
				$this->table_prefix . 'posts' => [
					'post_device_kind' => ['VCHAR:20', ''],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_columns' => [
				$this->table_prefix . 'posts' => [
					'post_device_kind',
				],
			],
		];
	}
}
