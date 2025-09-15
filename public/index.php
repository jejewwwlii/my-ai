<?php
session_start();
//session_destroy();
$_SESSION['UkridaID'] = "412022025";
$_SESSION['priv'] = 1;
$_SESSION['full_name'] = 'Arnoldina Yansensia Ose Murtiningrum';
//$_SESSION['sid'] = 'SYSTEM';
require '../app/init.php';

$app = new App();


