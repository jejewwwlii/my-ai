<?php
    define('URL', 'http://localhost/');
    define('URL_FOLDER',  URL.'framework_module/');

    define('BASE_URL', URL_FOLDER."public/");
    define('DOWNLOAD_BASE', BASE_URL.'access_file/access');
    define('IMAGE_DEFAULT', BASE_URL.'images/');
    define('UPLOAD_BASE', '/framework_module');
    define('VENDOR_BASE', URL_FOLDER.'vendor/');

    define('FILE_SERVER_IP', '192.168.16.92');
    define('FILE_SERVER_USERNAME', '');
    define('FILE_SERVER_PASSWORD', '');

    define('MAILER_USERNAME', 'username@gmail.com');
    define('MAILER_PASSWORD', 'password');

    define('PRIVATE_KEY', 'C:/Users/ukrida/Documents/sso-key/sso_private_key.pem');
    define('PUBLIC_KEY', 'C:/Users/ukrida/Documents/sso-key/sso_public_key.pem');
    define('PRIVATE_KEY_PARAPRASE', 'ukridajaya');

    define('PORTAL_URL', 'https://portal.ukrida.ac.id/');

    $priv = array(
        'Super_Administrator' => 1,
    );

    $dbase['default'] = [
        'DB_HOST' => 'localhost',
        'DB_USER' => 'root',
        'DB_PASS' => '123123',
        'DB_NAME' => 'framework',
        'DB_TYPE' => 'mysql'
    ];

    $menu = array(
        "master" => array(
            "id"    => 1000,
            "child" => array(
                "master_1" => 1001,
            )
        ),
    );

    $role = [
        'default' => 1,
        'NAME' => 'USER'
    ];

    define('PRIV', $priv);
    define('MENU', $menu);
    define('ROLE', $role);
    define('DATABASE', $dbase);
    define('PRODUCTION', true);
