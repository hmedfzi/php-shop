<?php

//config
define('BASE_PATH', dirname(__DIR__));
define('DISPLAY_ERROR', true);
define('CURRENT_DOMAIN', trim(currentDomain(), '/') . '/myshop/');
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_NAME', 'shop');
define('DB_PASSWORD', '');

//mail config
define('MAIL_HOST', 'smtp.gmail.com');
define('SMTP_AUTH', true);
define('MAIL_USERNAME', '');
define('MAIL_PASSWORD', '');
define('MAIL_PORT', 587);
define('SENDER_MAIL', '');
define('SENDER_NAME', '');
