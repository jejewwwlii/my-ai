<?php
function isWorkingHours() {
    date_default_timezone_set('Asia/Jakarta');
    $day = date('N'); // 1 (Mon) to 7 (Sun)
    $time = date('H:i');

    $isHoliday = false; // You can enhance this with a holiday DB
    $start = '08:00';
    $end   = '18:00';

    return ($day >= 1 && $day <= 5) && ($time >= $start && $time <= $end) && !$isHoliday;
}

?>
