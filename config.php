<?php
$root = &$_SERVER['DOCUMENT_ROOT'];
require($root . "/vendor/autoload.php");
session_save_path($root . "/session");
session_start();

$host = "localhost";
$db_name = "exam";
$user = "root";
$password = "Moredock1moredock1.";
$charset = "utf8";
$opt = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$tables_count = 2;

use Core\DB;

DB::setValueDB($host, $charset, $db_name, $user, $password);
DB::setOptDB($opt);
DB::connect();
