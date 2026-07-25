<?php
// Copy this file to db_connect.php and fill in your credentials
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'fraud_detection';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
