# Mobile Device (mirtayna)

Расширение для phpBB 3.3, которое выводит в мини-профиле поста устройство, с которого он отправлен: iPhone, iPad, iPod, Android-смартфон, Android-планшет, мобильное устройство или ПК. Строка появляется под рангом автора; её нет только у ботов и при пустом User-Agent.

Это замена `sniper/mobiledevice` (dmzx/Mobile-Device). Отличие в объёме и в том, где тратится ресурс: нет журнала `mobile_logs`, нет UCP-настроек и ACP-модуля, никаких запросов при просмотре страницы — тип устройства определяется и пишется в `posts.post_device_kind` один раз, в момент публикации. Детект занимает один файл вместо 20 КБ UA-регэкспов и списка моделей 2015 года, поддерживается и нативный `viewtopic.php`, и ЧПУ-страницы phpBB SEO Framework Lite (`TopicController` диспатчит те же события, что и `viewtopic.php`).

## Требования

- phpBB 3.3.0 или новее; проверено на 3.3.19.
- PHP 8.1 или новее — в конструкторе слушателя используется промоушен свойств с `readonly`.
- Перед установкой отключите `sniper/mobiledevice`. Если данные того расширения больше не нужны, удалите его: за ним остаются колонки `posts.post_device_title`, `users.mobile_browser`, `users.device_name` и таблица `mobile_logs`. Своя колонка называется `post_device_kind` именно поэтому — имена не пересекаются.

## Установка

1. Скопируйте каталог `mirtayna/mobiledevice` в `ext/` (полный путь: `ext/mirtayna/mobiledevice`).
2. ACP → Настройки → Управление расширениями → включите «Mobile Device (mirtayna)».
3. Миграция `v1_0_0` добавит колонку `post_device_kind` (`VCHAR:20`, значение по умолчанию `''`) в таблицу `phpbb_posts`.
4. Очистите кэш: ACP → Обслуживание.
5. Проверьте: ответьте в теме с телефона — под рангом появится «Отправлено с Android-смартфон» или «Отправлено с iPhone»; с компьютера — «Отправлено с ПК».

Права доступа, настройки ACP и пункты UCP расширение не создаёт.

## Как работает

| Событие | Действие |
| --- | --- |
| `core.user_setup` | подключает языковой файл `common` из `language/<код>/common.php` |
| `core.submit_post_modify_sql_data` | при `post_mode` = `post` или `reply` пишет код устройства в `posts.post_device_kind`, включая `desktop`; боты (`is_bot`) пропускаются |
| `core.viewtopic_post_rowset_data` | копирует `post_device_kind` из `row` в `rowset_data` |
| `core.viewtopic_modify_post_row` | подставляет строку из `MOBILE_DEVICE_*` в `post_row['POST_DEVICE_TITLE']` |

Детект — статический метод `detector::detect(?string $user_agent): string` в `core/detector.php`. Пустой User-Agent и боты (`bot`, `crawl`, `spider`, `slurp`, `yandex`, `bingpreview`, `facebookexternalhit`, `mediapartners`, `HeadlessChrome`) дают пустую строку. Всё остальное, что не опознано как мобильное, получает код `desktop`.

| User-Agent | Код | Языковой ключ |
| --- | --- | --- |
| iPad | `ipad` | `MOBILE_DEVICE_IPAD` |
| iPhone | `iphone` | `MOBILE_DEVICE_IPHONE` |
| iPod | `ipod` | `MOBILE_DEVICE_IPOD` |
| Android и есть `Mobile` | `android` | `MOBILE_DEVICE_ANDROID` |
| Android без `Mobile` | `android_tablet` | `MOBILE_DEVICE_ANDROID_TABLET` |
| Windows Phone, IEMobile, Opera Mini, BlackBerry, BB10, webOS, `Mobi` | `other` | `MOBILE_DEVICE_OTHER` |
| всё остальное (не мобильное и не бот) | `desktop` | `MOBILE_DEVICE_DESKTOP` |
| пустой User-Agent или бот | `''` | метка не выводится |

Константа `LANG_KEYS` в `event/listener.php` держит соответствие кодов языковым ключам, в том числе `desktop` → `MOBILE_DEVICE_DESKTOP`. Если кода в этой константе нет, строка не выводится — так отсекается пустое значение.

## Шаблон

Один шаблон: `styles/prosilver/template/event/viewtopic_body_postrow_rank_after.html`. Если `postrow.POST_DEVICE_TITLE` заполнено, он выводит `<dd class="profile-mobile">` с фразой `MOBILE_POSTED_FROM` («Отправлено с %s»). Точка вставки `viewtopic_body_postrow_rank_after` есть в `viewtopic_body.html` prosilver 3.3.19, тема Crayon Bluedark построена на prosilver и событие наследует. Правка про `desktop` шаблона не касается.

## Структура файлов

```
ext/mirtayna/mobiledevice/
├── composer.json
├── ext.php
├── config/services.yml
├── core/detector.php
├── event/listener.php
├── migrations/v1_0_0.php
├── language/ru/common.php
├── language/en/common.php
├── styles/prosilver/template/event/viewtopic_body_postrow_rank_after.html
└── README.md
```

- `composer.json` — метаданные расширения: имя `mirtayna/mobiledevice`, версия 1.0.0, display-name «Mobile Device (mirtayna)», `php >= 8.1.0`, `phpbb/phpbb >= 3.3.0,<4.0.0@dev`, лицензия GPL-2.0-only.
- `ext.php` — класс `mirtayna\mobiledevice\ext` поверх `\phpbb\extension\base`, пустой.
- `config/services.yml` — объявление слушателя `mirtayna.mobiledevice.listener` с аргументами `@language`, `@request`, `@user` и тегом `event.listener`.
- `core/detector.php` — класс `mirtayna\mobiledevice\core\detector`, метод `detect()`.
- `event/listener.php` — класс `mirtayna\mobiledevice\event\listener`; константа `LANG_KEYS` держит соответствие кодов языковым ключам.
- `migrations/v1_0_0.php` — добавление и откат колонки `post_device_kind`.
- `language/ru/common.php`, `language/en/common.php` — ключи `MOBILE_DEVICE_IPHONE`, `MOBILE_DEVICE_IPAD`, `MOBILE_DEVICE_IPOD`, `MOBILE_DEVICE_ANDROID`, `MOBILE_DEVICE_ANDROID_TABLET`, `MOBILE_DEVICE_OTHER`, `MOBILE_DEVICE_DESKTOP` («ПК» / «PC»), `MOBILE_POSTED_FROM`.
- `styles/.../viewtopic_body_postrow_rank_after.html` — вывод метки.

## Ограничения и заметки

- Посты, опубликованные до установки или до правки с кодом `desktop`, остаются пустыми: в `post_device_kind` у них `''`, метка не показывается. «ПК» задним числом не проставляется. Перенос данных из `post_device_title` делается отдельным SQL-сопоставлением кодов — в поставку не входит.
- iPadOS 13+ в Safari отдаёт десктопный User-Agent (`Macintosh`), поэтому такие планшеты не опознаются как iPad и получают код `desktop` — то есть метку «Отправлено с ПК». Это ограничение метода определения, а не ошибка детекта.
- Боты и пустой User-Agent по-прежнему остаются без метки: `post_device_kind` у них не заполняется.
- Устройства из списка `other` не различаются между собой — расширение пишет один общий код.

## Лицензия

GPL-2.0-only. Автор — Дмитрий Королёв.
