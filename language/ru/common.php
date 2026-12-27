<?php
/**
 * mirtayna/mobiledevice — русские строки
 *
 * @license GPL-2.0-only
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'MOBILE_DEVICE_IPHONE'			=> 'iPhone',
	'MOBILE_DEVICE_IPAD'			=> 'iPad',
	'MOBILE_DEVICE_IPOD'			=> 'iPod',
	'MOBILE_DEVICE_ANDROID'			=> 'Android-смартфон',
	'MOBILE_DEVICE_ANDROID_TABLET'	=> 'Android-планшет',
	'MOBILE_DEVICE_OTHER'			=> 'мобильное устройство',
	'MOBILE_POSTED_FROM'			=> 'Отправлено с %s',
	'MOBILE_DEVICE_DESKTOP'			=> 'ПК',
]);
