<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}

// Include database connection
require_once 'db_config.php';

// Validate and get product ID
$id = $_GET['id'] ?? 0;
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
  // Invalid ID, redirect to dashboard with error
  $_SESSION['error'] = 'Invalid product ID.';
  header('Location: dashboard.php');
  exit();
}

try {
  // Check if product exists
  $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
  $stmt->execute([$id]);
  $product = $stmt->fetch();

  if (!$product) {
    // Product not found
    $_SESSION['error'] = 'Product not found.';
    header('Location: dashboard.php');
    exit();
  }

  // Delete the product
  $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
  $stmt->execute([$id]);

  // Success message
  $_SESSION['success'] = 'Product deleted successfully.';
} catch (PDOException $e) {
  error_log("Delete product error: " . $e->getMessage());
  $_SESSION['error'] = 'An error occurred while deleting the product.';
}

// Redirect to dashboard
header('Location: dashboard.php');
exit();
