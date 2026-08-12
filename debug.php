<?php
// Turn on all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h1>EasyBuy Debug Report</h1>";
echo "<hr>";

// Step 1: Check PHP
echo "<h2>1. PHP Status</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "PHP is working correctly!<br>";

// Step 2: Check if files exist
echo "<h2>2. File Check</h2>";
$required_files = [
  'db_config.php',
  'index.php',
  'login.php',
  'logout.php',
  'dashboard.php',
  'add_product.php',
  'edit_products.php',
  'delete_products.php',
  'style.css'
];

foreach ($required_files as $file) {
  if (file_exists($file)) {
    echo "✅ $file - EXISTS<br>";
  } else {
    echo "❌ $file - MISSING<br>";
  }
}

// Step 3: Test Database Connection
echo "<h2>3. Database Connection Test</h2>";

$host = 'localhost';
$dbname = 'easybuy';
$username = 'root';
$password = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "✅ Database connection SUCCESSFUL!<br>";

  // Check if users table exists
  try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "✅ Users table exists: " . $result['count'] . " user(s) found<br>";
  } catch (PDOException $e) {
    echo "❌ Users table error: " . $e->getMessage() . "<br>";
  }

  // Check if products table exists
  try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch();
    echo "✅ Products table exists: " . $result['count'] . " product(s) found<br>";
  } catch (PDOException $e) {
    echo "❌ Products table error: " . $e->getMessage() . "<br>";
  }
} catch (PDOException $e) {
  echo "❌ Database connection FAILED: " . $e->getMessage() . "<br>";
  echo "<p style='color: red;'><strong>Fix this first:</strong> Make sure MySQL is running and the 'easybuy' database exists.</p>";
}

// Step 4: Test Session
echo "<h2>4. Session Test</h2>";
if (session_start()) {
  echo "✅ Sessions are working<br>";
} else {
  echo "❌ Sessions are not working<br>";
}

// Step 5: Links to test
echo "<h2>5. Quick Links</h2>";
echo '<a href="index.php">📦 View Storefront (index.php)</a><br>';
echo '<a href="login.php">🔑 Login Page</a><br>';
echo '<a href="http://localhost/phpmyadmin" target="_blank">🗄️ Open phpMyAdmin</a><br>';

echo "<hr>";
echo "<p style='color: green;'><strong>If everything above shows ✅, your blank page issue is fixed!</strong></p>";
