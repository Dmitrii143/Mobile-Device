<?php
/**
 * mirtayna/mobiledevice
 *
 * Сохраняет тип устройства при публикации поста и выводит его
 * в мини-профиле темы (в том числе на ЧПУ-страницах SEO Framework Lite).
 *
 * @license GPL-2.0-only
 */

namespace mirtayna\mobiledevice\event;

use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\user;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use mirtayna\mobiledevice\core\detector;

class listener implements EventSubscriberInterface
{
	/** @var array<string, string> код из БД → языковой ключ */
	private const LANG_KEYS = [
		'iphone'		=> 'MOBILE_DEVICE_IPHONE',
		'ipad'			=> 'MOBILE_DEVICE_IPAD',
		'ipod'			=> 'MOBILE_DEVICE_IPOD',
		'android'		=> 'MOBILE_DEVICE_ANDROID',
		'android_tablet'=> 'MOBILE_DEVICE_ANDROID_TABLET',
		'other'			=> 'MOBILE_DEVICE_OTHER',
		'desktop'		=> 'MOBILE_DEVICE_DESKTOP',
	];

	public function __construct(
		private readonly language $language,
		private readonly request_interface $request,
		private readonly user $user,
	)
	{
	}

	public static function getSubscribedEvents(): array
	{
		return [
			'core.user_setup'					=> 'load_language_on_setup',
			'core.submit_post_modify_sql_data'	=> 'save_device_kind',
			'core.viewtopic_post_rowset_data'	=> 'add_rowset_data',
			'core.viewtopic_modify_post_row'	=> 'modify_post_row',
		];
	}

	/**
	 * Подключаем языковой файл расширения
	 */
	public function load_language_on_setup($event): void
	{
		$lang_set_ext = $event['lang_set_ext'] ?? [];
		$lang_set_ext[] = [
			'ext_name' => 'mirtayna/mobiledevice',
			'lang_set' => 'common',
		];
		$event['lang_set_ext'] = $lang_set_ext;
	}

	/**
	 * Запись типа устройства в posts при создании поста/ответа
	 */
	public function save_device_kind($event): void
	{
		if (!in_array($event['post_mode'], ['post', 'reply'], true))
		{
			return;
		}

		if (!empty($this->user->data['is_bot']))
		{
			return;
		}

		$kind = detector::detect((string) $this->request->server('HTTP_USER_AGENT'));
		if ($kind === '')
		{
			return;
		}

		$sql_data = $event['sql_data'];
		$sql_data[POSTS_TABLE]['sql']['post_device_kind'] = $kind;
		$event['sql_data'] = $sql_data;
	}

	/**
	 * Прокидываем поле в rowset_data (нужно и нативному viewtopic, и TopicController)
	 */
	public function add_rowset_data($event): void
	{
		$rowset_data = $event['rowset_data'];
		$rowset_data['post_device_kind'] = (string) ($event['row']['post_device_kind'] ?? '');
		$event['rowset_data'] = $rowset_data;
	}

	/**
	 * Готовая подпись в мини-профиле
	 */
	public function modify_post_row($event): void
	{
		$kind = (string) ($event['row']['post_device_kind'] ?? '');
		if ($kind === '' || !isset(self::LANG_KEYS[$kind]))
		{
			return;
		}

		$post_row = $event['post_row'];
		$post_row['POST_DEVICE_TITLE'] = $this->language->lang(self::LANG_KEYS[$kind]);
		$event['post_row'] = $post_row;
	}
}