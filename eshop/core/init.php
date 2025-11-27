<?php
const CORE_DIR  = 'core/';
const APP_DIR   = 'app/';
const ADMIN_DIR = APP_DIR . 'admin/';


set_include_path(
    get_include_path()
    . PATH_SEPARATOR . CORE_DIR
    . PATH_SEPARATOR . APP_DIR
    . PATH_SEPARATOR . ADMIN_DIR
);
spl_autoload_extensions('.class.php');
spl_autoload_register();


const ERROR_LOG = ADMIN_DIR . 'error.log';
const ERROR_MSG = 'Срочно обратитесь к администратору! admin@email.info';

function errors_log($message, $file, $line): void {
    $date = date('Y-m-d H:i:s');
    $msg  = "[$date] $message ($file:$line)\n";
    error_log($msg, 3, ERROR_LOG);
}

function error_handler($errno, $errstr, $errfile, $errline): bool {
    errors_log($errstr, $errfile, $errline);
    if (!ini_get('display_errors')) {
        echo ERROR_MSG;
    }
    return true;
}

set_error_handler('error_handler');

function exception_handler(Throwable $e): void {
    errors_log($e->getMessage(), $e->getFile(), $e->getLine());
    echo ERROR_MSG;
}

set_exception_handler('exception_handler');


const DB = [
    'HOST' => 'localhost',
    'USER' => 'root',
    'PASS' => 12345,
    'NAME' => 'eshop',
];


session_start();


Eshop::init(DB);

Basket::init();


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

if (strpos($path, '/admin') === 0) {
    if (
        !Eshop::isAdmin()
        && !in_array($path, ['/admin/create_user', '/admin/save_user'], true)
    ) {
        header('Location: /enter');
        exit;
    }
}
