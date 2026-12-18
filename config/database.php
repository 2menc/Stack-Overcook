<?php
require_once 'config/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli($address, $user, $password, $dbName);
$db->set_charset('utf8mb4');
