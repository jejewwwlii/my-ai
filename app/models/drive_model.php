<?php
class drive_model {
    public static function getFiles($folderId, $apiKey) {
        $query = "'{$folderId}' in parents and mimeType contains 'image/'";

        $url = "https://www.googleapis.com/drive/v3/files"
             . "?q=" . urlencode($query)
             . "&fields=files(id,name,mimeType,thumbnailLink)"
             . "&key={$apiKey}";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        return $data['files'] ?? [];
    }
}
?>
