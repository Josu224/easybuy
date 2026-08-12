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

// Initialize variables
$success = '';
$error = '';
$productname = '';
$price = '';
$description = '';
$quantity = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $productname = trim($_POST['productname'] ?? '');
  $price = trim($_POST['price'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $quantity = trim($_POST['quantity'] ?? '');

  // Validate product name
  if (empty($productname)) {
    $error = 'Product name is required.';
  }
  // Validate price
  elseif (!is_numeric($price) || $price < 0) {
    $error = 'Price must be a valid positive number.';
  }
  // Validate quantity
  elseif (!is_numeric($quantity) || $quantity < 0 || strpos($quantity, '.') !== false) {
    $error = 'Quantity must be a valid whole number (0 or greater).';
  } else {
    try {
      // Insert product using prepared statement
      $stmt = $pdo->prepare("INSERT INTO products (productname, price, description, quantity) VALUES (?, ?, ?, ?)");
      $stmt->execute([$productname, $price, $description, $quantity]);

      $success = 'Product added successfully!';

      // Clear form fields
      $productname = '';
      $price = '';
      $description = '';
      $quantity = '';

      // Redirect after 2 seconds
      header("refresh:2;url=dashboard.php");
    } catch (PDOException $e) {
      error_log("Add product error: " . $e->getMessage());
      $error = 'An error occurred while adding the product. Please try again.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product - EasyBuy</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header>
    <nav class="navbar">
      <div class="container">
        <h1 class="logo">EasyBuy Dashboard</h1>
        <ul class="nav-links">
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="container">
    <div class="form-container">
      <h2>Add New Product</h2>

      <?php if (!empty($error)): ?>
        <div class="error-message">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="success-message">
          <?php echo htmlspecialchars($success); ?>
          <p>Redirecting to dashboard...</p>
        </div>
      <?php endif; ?>

      <form method="POST" action="add_product.php" class="product-form">
        <div class="form-group">
          <label for="productname">Product Name *</label>
          <input
            type="text"
            id="productname"
            name="productname"
            value="<?php echo htmlspecialchars($productname); ?>"
            required
            placeholder="Enter product name">
        </div>

        <div class="form-group">
          <label for="price">Price (₦) *</label>
          <input
            type="number"
            id="price"
            name="price"
            value="<?php echo htmlspecialchars($price); ?>"
            required
            step="0.01"
            min="0"
            placeholder="Enter price in Naira">
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Enter product description (optional)"><?php echo htmlspecialchars($description); ?></textarea>
        </div>

        <div class="form-group">
          <label for="quantity">Quantity *</label>
          <input
            type="number"
            id="quantity"
            name="quantity"
            value="<?php echo htmlspecialchars($quantity); ?>"
            required
            min="0"
            step="1"
            placeholder="Enter quantity in stock">
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Add Product</button>
          <a href="dashboard.php" class="btn btn-cancel">Cancel</a>
        </div>
      </form>
    </div>
  </main>

  <footer>
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> EasyBuy. All rights reserved.</p>
    </div>
  </footer>
</body>

</html>