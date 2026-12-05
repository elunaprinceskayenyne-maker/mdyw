<?php
// Database connection (default XAMPP settings)
try {
    $conn = new PDO("mysql:host=localhost;dbname=madayaw_inventory;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $ex) {
    die("Cannot connect to the database. Start MySQL in XAMPP and import database.sql.");
}
session_start();

// Makes text safe to show on the page
function e($text) {
    return htmlspecialchars((string) $text);
}
