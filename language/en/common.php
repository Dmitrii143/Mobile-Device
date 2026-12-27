<?php
/**
 * mirtayna/mobiledevice — английские строки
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
	'MOBILE_DEVICE_ANDROID'			=> 'Android phone',
	'MOBILE_DEVICE_ANDROID_TABLET'	=> 'Android tablet',
	'MOBILE_DEVICE_OTHER'			=> 'mobile device',
	'MOBILE_POSTED_FROM'			=> 'Posted from %s',
	'MOBILE_DEVICE_DESKTOP'			=> 'PC',
]);
