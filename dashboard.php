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

// Get product statistics
try {
  $stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
  $totalProducts = $stmt->fetch()['total'];

  // Fetch all products
  $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
  $products = $stmt->fetchAll();
} catch (PDOException $e) {
  error_log("Dashboard error: " . $e->getMessage());
  $error = 'Unable to load dashboard data.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - EasyBuy</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header>
    <nav class="navbar">
      <div class="container">
        <h1 class="logo">EasyBuy Dashboard</h1>
        <ul class="nav-links">
          <li><a href="index.php">Store</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="container">
    <section class="dashboard-section">
      <div class="dashboard-header">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        <div class="dashboard-stats">
          <p><strong>Total Products:</strong> <?php echo $totalProducts; ?></p>
        </div>
      </div>

      <?php if (isset($error)): ?>
        <div class="error-message">
          <?php echo $error; ?>
        </div>
      <?php endif; ?>

      <div class="dashboard-actions">
        <a href="add_product.php" class="btn btn-primary">Add Product</a>
      </div>

      <?php if (count($products) > 0): ?>
        <div class="table-responsive">
          <table class="product-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $product): ?>
                <tr>
                  <td><?php echo htmlspecialchars($product['id']); ?></td>
                  <td><?php echo htmlspecialchars($product['productname']); ?></td>
                  <td>₦<?php echo number_format($product['price'], 2); ?></td>
                  <td>
                    <?php if ($product['quantity'] <= 0): ?>
                      <span class="badge out-of-stock">Out of Stock</span>
                    <?php else: ?>
                      <?php echo $product['quantity']; ?>
                    <?php endif; ?>
                  </td>
                  <td class="action-buttons">
                    <a href="edit_products.php?id=<?php echo $product['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="delete_products.php?id=<?php echo $product['id']; ?>"
                      class="btn btn-delete"
                      onclick="return confirmDelete()">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="no-products">
          <p>No products in the database. Click "Add Product" to add your first product.</p>
        </div>
      <?php endif; ?>

    </section>
  </main>

  <footer>
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> EasyBuy. All rights reserved.</p>
    </div>
  </footer>

  <script>
    function confirmDelete() {
      return confirm('Are you sure you want to delete this product?');
    }
  </script>
</body>

</html>