<?php
$host = "localhost"; // Database host
$dbname = "ecommerce"; // Your database name
$username = "root"; // Default username in XAMPP
$password = ""; // Leave blank in XAMPP (unless you set one)

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>