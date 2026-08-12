<?php
// Database configuration
$host = 'localhost';
$dbname = 'easybuy';
$username = 'root';
$password = '';

try {
  // Create PDO connection
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

  // Set error mode to exception
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Set default fetch mode to associative array
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  // Log error and show friendly message
  error_log("Database Connection Error: " . $e->getMessage());
  die("Sorry, there was a problem connecting to the database. Please try again later.");
}
