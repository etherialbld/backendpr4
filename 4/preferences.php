<?php

function readName($value): string {
    $name = is_string($value) ? trim($value) : '';
    return preg_match('/\A[^\p{C}]{0,40}\z/u', $name) ? $name : '';
}

function readTheme($value): string {
    return $value === 'dark' ? 'dark' : 'light';
}

function readLanguage($value): string {
    return $value === 'en' ? 'en' : 'ru';
}

function escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function isHttps(): bool {
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

function savePreferences(string $name, string $theme, string $language): void {
    $options = [
        'expires' => time() + 30 * 24 * 60 * 60,
        'path' => '/',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax'
    ];
    setcookie('pr4_name', $name, $options);
    setcookie('pr4_theme', $theme, $options);
    setcookie('pr4_language', $language, $options);
}

$name = readName($_COOKIE['pr4_name'] ?? '');
$theme = readTheme($_COOKIE['pr4_theme'] ?? '');
$language = readLanguage($_COOKIE['pr4_language'] ?? '');

$translations = [
    'ru' => [
        'title' => 'Маркетплейс',
        'delivery' => 'Доставка',
        'contacts' => 'Контакты',
        'users' => 'API пользователей',
        'orders' => 'API заказов',
        'hello' => 'Здравствуйте, %s!',
        'guest' => 'гость',
        'visits' => 'Открытий страницы в этой сессии: %d',
        'preferences' => 'Настройки интерфейса',
        'name' => 'Имя пользователя',
        'theme' => 'Тема',
        'light' => 'Светлая',
        'dark' => 'Тёмная',
        'language' => 'Язык',
        'save' => 'Сохранить настройки',
        'saved' => 'Настройки сохранены.',
        'files' => 'PDF-документы',
        'choose' => 'Выберите PDF-файл размером до 5 МиБ',
        'upload' => 'Загрузить',
        'uploaded' => 'PDF загружен.',
        'upload_error' => 'Выберите файл и повторите загрузку.',
        'size_error' => 'Размер файла должен быть больше нуля и не превышать 5 МиБ.',
        'format_error' => 'Загрузите файл в формате PDF с расширением .pdf.',
        'filename_error' => 'Имя файла должно содержать до 255 байт в кодировке UTF-8.',
        'empty' => 'Загруженных документов пока нет.',
        'file' => 'Имя файла',
        'size' => 'Размер, байт',
        'not_found' => 'Документ не найден.',
        'bad_request' => 'Запрос не удалось обработать. Обновите страницу.'
    ],
    'en' => [
        'title' => 'Marketplace',
        'delivery' => 'Delivery',
        'contacts' => 'Contacts',
        'users' => 'Users API',
        'orders' => 'Orders API',
        'hello' => 'Hello, %s!',
        'guest' => 'guest',
        'visits' => 'Page views in this session: %d',
        'preferences' => 'Interface settings',
        'name' => 'User name',
        'theme' => 'Theme',
        'light' => 'Light',
        'dark' => 'Dark',
        'language' => 'Language',
        'save' => 'Save settings',
        'saved' => 'Settings saved.',
        'files' => 'PDF documents',
        'choose' => 'Choose a PDF file up to 5 MiB',
        'upload' => 'Upload',
        'uploaded' => 'PDF uploaded.',
        'upload_error' => 'Choose a file and try uploading it again.',
        'size_error' => 'The file must be larger than zero and at most 5 MiB.',
        'format_error' => 'Upload a PDF file with a .pdf extension.',
        'filename_error' => 'The file name must use UTF-8 and be at most 255 bytes long.',
        'empty' => 'There are no uploaded documents yet.',
        'file' => 'File name',
        'size' => 'Size in bytes',
        'not_found' => 'Document not found.',
        'bad_request' => 'The request could not be processed. Refresh the page.'
    ]
];

$text = $translations[$language];
