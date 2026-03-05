<?php
header('Content-Type: image/jpeg');
echo file_get_contents('https://drive.google.com/uc?export=view&id=' . $_GET['id']);
exit;

ob_clean();
header_remove();

ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_GET['id'])) {
    http_response_code(400);
    exit('❌ Missing ID parameter');
}

$id = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['id']);
$url = "https://drive.google.com/uc?export=view&id={$id}";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
    CURLOPT_TIMEOUT => 20,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

// Tangani kegagalan
if ($httpCode !== 200 || !$response) {
    http_response_code(404);
    echo "⚠️ Tidak dapat mengambil file dari Google Drive (HTTP {$httpCode}).";
    exit;
}

// Jika ternyata HTML (Drive kirim halaman, bukan file)
if (stripos($response, '<!DOCTYPE html>') !== false) {
    http_response_code(403);
    echo "⚠️ Drive tidak mengizinkan akses langsung. Pastikan file sudah public (Anyone with link → Viewer).";
    exit;
}

// Jika tidak ada tipe konten, pakai default
if (!$contentType || stripos($contentType, 'text/html') !== false) {
    $contentType = 'image/jpeg';
}

header("Content-Type: {$contentType}");
header("Cache-Control: public, max-age=86400");
echo $response;
exit;
