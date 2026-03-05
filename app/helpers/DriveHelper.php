<?php
function convertDriveLink($url) {
    if (!$url) return null;

    // Tangkap ID dari berbagai bentuk link Drive
    if (preg_match('/(?:id=|\/d\/)([a-zA-Z0-9_-]{25,})/', $url, $matches)) {
        $id = $matches[1];
        return BASE_URL . "app/helpers/drive_image.php?id={$id}";
    }

    return $url;
}
?>
