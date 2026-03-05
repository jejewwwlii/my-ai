<?php
require_once __DIR__ . '/../vendor/autoload.php'; 
require_once __DIR__ . '/../app/helpers/GoogleSheetHelper.php';

function serveDriveImage() {
    $fileId = $_GET['id'] ?? null;

    if (!$fileId) {
        http_response_code(400);
        die('ID File tidak ditemukan.');
    }

    $helper = new GoogleSheetHelper();
    $data = $helper->getDriveFileContent($fileId);

    if ($data['error'] || !$data['content']) {
        http_response_code(404);
        die('File tidak dapat diakses.');
    }

    header('Content-Type: ' . $data['mimeType']);
    header('Content-Length: ' . strlen($data['content']));
    header('Cache-Control: public, max-age=3600'); 

    echo $data['content'];
    exit;
}


serveDriveImage();