<?php
//Conecting database with my website
$host = 'localhost';
$dbname = 'clouddr1_myfirstdatabaseone';
$dbusername = 'clouddr1_myfirstdatabaseone';
$dbpassword = 'myfirstdatabaseone';

// Error reporting (disable in production later)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Base URL
define('BASE_URL', 'https://clouddrone.top');

// Timezone
date_default_timezone_set('Asia/Dhaka');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname",
    $dbusername, $dbpassword);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, 
PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}