<?php
/**
 * mirtayna/mobiledevice
 *
 * Компактный детект устройства по User-Agent.
 * Возвращает код: iphone, ipad, ipod, android, android_tablet, other
 * или '' (десктоп / бот / неопознано).
 *
 * @license GPL-2.0-only
 */

namespace mirtayna\mobiledevice\core;

final class detector
{
	private const BOT_RE = '/bot|crawl|spider|slurp|yandex|bingpreview|facebookexternalhit|mediapartners|HeadlessChrome/i';

	public static function detect(?string $user_agent): string
	{
		$ua = trim((string) $user_agent);

		if ($ua === '' || preg_match(self::BOT_RE, $ua))
		{
			return '';
		}

		if (preg_match('/iPad/i', $ua))
		{
			return 'ipad';
		}
		if (preg_match('/iPhone/i', $ua))
		{
			return 'iphone';
		}
		if (preg_match('/iPod/i', $ua))
		{
			return 'ipod';
		}

		if (preg_match('/Android/i', $ua))
		{
			// Android-планшет не содержит слова Mobile в UA, смартфон — содержит
			return preg_match('/Mobile/i', $ua) ? 'android' : 'android_tablet';
		}

		if (preg_match('/Windows Phone|IEMobile|Opera Mini|BlackBerry|BB10|webOS|Mobi/i', $ua))
		{
			return 'other';
		}
		// Всё не-мобильное и не-бот — компьютер
		return 'desktop';
	}
}