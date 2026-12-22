<?php

require_once __DIR__ . '/api/db.php';
require_once __DIR__ . '/preferences.php';
require_once __DIR__ . '/session.php';

function uploadPdf(mysqli $mysqli, array $file): string {
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        return 'size_error';
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return 'upload_error';
    }

    $size = $file['size'];
    if ($size === 0 || $size > 5 * 1024 * 1024) {
        return 'size_error';
    }

    $filename = $file['name'];
    if (!preg_match('/\A[^\p{C}]{1,255}\z/u', $filename) || strlen($filename) > 255) {
        return 'filename_error';
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $content = file_get_contents($file['tmp_name']);
    if ($content === false) {
        return 'upload_error';
    }
    if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'pdf'
        || $mime !== 'application/pdf'
        || !str_starts_with($content, '%PDF-')
        || !preg_match('/%%EOF[\x00\x09\x0A\x0C\x0D\x20]*\z/', substr($content, -2048))) {
        return 'format_error';
    }

    $stmt = $mysqli->prepare("INSERT INTO pdf_files (filename, size, content) VALUES (?, ?, ?)");
    $blob = null;
    $stmt->bind_param("sib", $filename, $size, $blob);
    $stmt->send_long_data(2, $content);
    $stmt->execute();
    return 'uploaded';
}

session_name('PR4SESSID');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'path' => '/',
    'secure' => isHttps(),
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_set_save_handler(new MysqlSessionHandler($mysqli), true);
if (!session_start()) {
    http_response_code(500);
    exit;
}

$_SESSION['token'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['token'] ?? '';
    $action = $_POST['action'] ?? '';

    if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 6 * 1024 * 1024) {
        $_SESSION['message'] = 'size_error';
    } elseif (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit($text['bad_request']);
    } elseif ($action === 'preferences') {
        savePreferences(
            readName($_POST['name'] ?? ''),
            readTheme($_POST['theme'] ?? ''),
            readLanguage($_POST['language'] ?? '')
        );
        $_SESSION['message'] = 'saved';
    } elseif ($action === 'upload') {
        $_SESSION['message'] = uploadPdf($mysqli, $_FILES['pdf'] ?? []);
    } else {
        http_response_code(400);
        header('Content-Type: text/plain; charset=UTF-8');
        exit($text['bad_request']);
    }

    session_write_close();
    header('Location: /', true, 303);
    exit;
}

$visits = $_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
session_write_close();

$files = $mysqli->query("SELECT id, filename, size FROM pdf_files ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="<?= escape($language) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($text['title']) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="<?= escape($theme) ?>">
<main>
    <h1><?= escape($text['title']) ?></h1>
    <nav>
        <a href="/delivery.html"><?= escape($text['delivery']) ?></a>
        <a href="/contacts.html"><?= escape($text['contacts']) ?></a>
        <a href="/api/users.php"><?= escape($text['users']) ?></a>
        <a href="/api/orders.php"><?= escape($text['orders']) ?></a>
    </nav>

    <p><?= escape(sprintf($text['hello'], $name !== '' ? $name : $text['guest'])) ?></p>
    <p><?= escape(sprintf($text['visits'], $visits)) ?></p>
    <?php if ($message !== ''): ?>
        <p class="message" role="status"><?= escape($text[$message]) ?></p>
    <?php endif; ?>

    <section>
        <h2><?= escape($text['preferences']) ?></h2>
        <form method="post" action="/">
            <input type="hidden" name="action" value="preferences">
            <input type="hidden" name="token" value="<?= escape($token) ?>">
            <label>
                <?= escape($text['name']) ?>
                <input type="text" name="name" maxlength="40" value="<?= escape($name) ?>">
            </label>
            <label>
                <?= escape($text['theme']) ?>
                <select name="theme">
                    <option value="light" <?= $theme === 'light' ? 'selected' : '' ?>><?= escape($text['light']) ?></option>
                    <option value="dark" <?= $theme === 'dark' ? 'selected' : '' ?>><?= escape($text['dark']) ?></option>
                </select>
            </label>
            <label>
                <?= escape($text['language']) ?>
                <select name="language">
                    <option value="ru" <?= $language === 'ru' ? 'selected' : '' ?>>Русский</option>
                    <option value="en" <?= $language === 'en' ? 'selected' : '' ?>>English</option>
                </select>
            </label>
            <button type="submit"><?= escape($text['save']) ?></button>
        </form>
    </section>

    <section>
        <h2><?= escape($text['files']) ?></h2>
        <form method="post" action="/" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload">
            <input type="hidden" name="token" value="<?= escape($token) ?>">
            <label>
                <?= escape($text['choose']) ?>
                <input type="file" name="pdf" accept=".pdf,application/pdf" required>
            </label>
            <button type="submit"><?= escape($text['upload']) ?></button>
        </form>

        <?php if ($files->num_rows === 0): ?>
            <p><?= escape($text['empty']) ?></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th scope="col"><?= escape($text['file']) ?></th>
                        <th scope="col"><?= escape($text['size']) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($file = $files->fetch_assoc()): ?>
                        <tr>
                            <td><a href="/download.php?id=<?= (int)$file['id'] ?>" download><?= escape($file['filename']) ?></a></td>
                            <td><?= (int)$file['size'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
