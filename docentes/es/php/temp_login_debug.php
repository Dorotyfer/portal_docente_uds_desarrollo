<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
$_POST = array('user' => 'test', 'pass' => 'test', 'navegador' => 'chrome');
echo "BEGIN\n";
include 'login.php';
echo "END\n";
