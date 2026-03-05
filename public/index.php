<?php
session_start();
// session_destroy();
$_SESSION['UkridaID'] = "12345";
$_SESSION['priv'] = 1;
$_SESSION['full_name'] = 'Catharina Murtiningsih';
//$_SESSION['sid'] = 'SYSTEM';
require '../app/init.php';

$app = new App();


