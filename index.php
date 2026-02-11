<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (isset($_GET['path'])) {
	$patht = $_GET['path'];
} else {
	$patht = '22';
}
$base_path = __DIR__ . '/' . $patht . '/';
$config = 'config_users2.php';
require_once $base_path . "index.php";
