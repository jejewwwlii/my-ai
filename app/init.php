<?php
function autoloadCore($className) {
    $filename = __DIR__."/core/" . $className . ".php";

    if (file_exists($filename)) {
        require $filename;
    }else{
        $filename = __DIR__."/models/" . $className . ".php";
        if (file_exists($filename)) {
            require $filename;
        }
    }
}

spl_autoload_register('autoloadCore');

if (file_exists(__DIR__.'/config/config.php')) {
    require 'config/config.php';
}else{
    echo 'please copy config-sample.php to config.php';
    die;
}

if (file_exists(dirname(__DIR__, 1).'/vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
}

if (PRODUCTION) {
    ini_set('display_errors', 0);
}else{
    ini_set('display_errors', 1);
    ini_set('xdebug.var_display_max_depth', '10');
    ini_set('xdebug.var_display_max_children', '256');
    ini_set('xdebug.var_display_max_data', '1024');
}