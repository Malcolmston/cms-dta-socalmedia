<?php
session_start();

require_once __DIR__ . '/Account.php';
require_once __DIR__ . '/Basic.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    http_response_code(403);
    exit;
}

$userId = (int)($_GET['user_id'] ?? 0);
if ($userId === 0) {
    http_response_code(400);
    exit;
}

$account = Basic::load($userId);
$image   = $account->getImage();

if ($image === null) {
    http_response_code(404);
    exit;
}

$finfo    = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->buffer($image);

header('Content-Type: '   . $mimeType);
header('Content-Length: ' . strlen($image));
header('Cache-Control: private, max-age=86400');
echo $image;
