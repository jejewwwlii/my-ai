<?php
require __DIR__ . '/vendor/autoload.php';

// Buat client Google manual
putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/app/helpers/presensi-integrasi-94237af0b177.json');

$client = new Google_Client();
$client->setApplicationName("Presensi Integration");
$client->setScopes(Google_Service_Sheets::SPREADSHEETS_READONLY);
$client->useApplicationDefaultCredentials();

// Buat service Google Sheets
$service = new Google_Service_Sheets($client);

// ID Spreadsheet dan Range
$spreadsheetId = '1hzULDLeuBMZszD5GztsFpkYrsLT6N6Lz5rLRcuJ7D4Q';
$range = 'Form Responses 1!A:E';

// Ambil data
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$values = $response->getValues();

if (empty($values)) {
    echo "❌ Tidak ada data ditemukan di Google Sheet.";
} else {
    echo "✅ Koneksi Berhasil! Berikut data dari Google Sheet:<br><br>";
    foreach ($values as $row) {
        echo implode(' | ', $row) . "<br>";
    }
}
