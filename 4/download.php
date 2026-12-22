<?php

require_once __DIR__ . '/api/db.php';
require_once __DIR__ . '/preferences.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$file = null;
if ($id) {
    $stmt = $mysqli->prepare("SELECT filename, size, content FROM pdf_files WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $file = $stmt->get_result()->fetch_assoc();
}

if (!$file) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($text['not_found']);
}

header('Content-Type: application/pdf');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . $file['size']);
header('Content-Disposition: attachment; filename="document.pdf"; filename*=UTF-8\'\'' . rawurlencode($file['filename']));
echo $file['content'];
