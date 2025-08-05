<?php
// Connecting database with my website
$host = 'localhost';
$dbname = 'clouddr1_myfirstdatabaseone';
$dbusername = 'clouddr1_myfirstdatabaseone';
$dbpassword = 'myfirstdatabaseone';

try {
    // Use the variables you defined above, not the undefined ones
    $admin_pdo = new PDO(
        "mysql:host=$host;dbname=$dbname", 
        $dbusername, 
        $dbpassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    // Test the connection
    $admin_pdo->query("SELECT 1");
    
} catch (PDOException $e) {
    // More secure error handling - don't expose details to users
    error_log("Database Connection Error: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}