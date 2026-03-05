<?php
// contoh: BASE_URL/helpers/drive_image.php?id=xxxx

if (!isset($_GET['id'])) {
    http_response_code(400);
    exit('Missing id');
}

$id = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['id']);
$url = "https://drive.google.com/uc?export=view&id={$id}";

// ambil gambar dari drive
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');

$data = curl_exec($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

if ($data) {
    header("Content-Type: {$contentType}");
    echo $data;
} else {
    http_response_code(404);
    echo "Image not found";
}
