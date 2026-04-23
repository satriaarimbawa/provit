<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!extension_loaded('curl')) {
    die('cURL tidak aktif di server!');
}
if (!extension_loaded('openssl')) {
    die('OpenSSL tidak aktif di server!');
}
require_once '../app/init.php';
$app = new App;
