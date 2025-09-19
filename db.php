<?php
// db.php - Database connection
$host = 'localhost';
$dbname = 'dbs96d5oveni4l';
$username = 'uxp2tzs9hrqjd';
$password = 'ddmb1bzrxjkd';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>