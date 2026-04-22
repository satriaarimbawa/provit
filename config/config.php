<?php
// Membuat BASEURL dinamis dengan dukungan Proxy (InfinityFree/Cloudflare)
$protocol = 'http://';
if ((isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1)) || 
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) {
    $protocol = 'https://';
}

$domainName = $_SERVER['HTTP_HOST'];
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptName = rtrim($scriptName, '/');

define('BASEURL', $protocol . $domainName . $scriptName);

// Database (Jika diperlukan nanti)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'provit_db');
