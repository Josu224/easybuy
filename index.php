<?php
// Include database connection
require_once 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EasyBuy - Your Online Store</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header>
    <nav class="navbar">
      <div class="container">
        <h1 class="logo">EasyBuy</h1>
        <ul class="nav-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="login.php">Login</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="container">
    <section class="products-section">
      <h2>Our Products</h2>

      <?php
      try {
        // Fetch all products from database
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        $products = $stmt->fetchAll();

        if (count($products) > 0) {
          echo '<div class="products-grid">';

          foreach ($products as $product) {
            $stockStatus = '';
            $stockClass = '';

            // Determine stock status
            if ($product['quantity'] <= 0) {
              $stockStatus = 'OUT OF STOCK';
              $stockClass = 'out-of-stock';
            } elseif ($product['quantity'] <= 3) {
              $stockStatus = 'Low Stock';
              $stockClass = 'low-stock';
            }
      ?>

            <div class="product-card">
              <div class="product-info">
                <h3 class="product-name"><?php echo htmlspecialchars($product['productname']); ?></h3>

                <?php if (!empty($product['description'])): ?>
                  <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                <?php endif; ?>

                <p class="product-price">₦<?php echo number_format($product['price'], 2); ?></p>

                <p class="product-stock <?php echo $stockClass; ?>">
                  <?php if ($product['quantity'] > 0): ?>
                    Stock: <?php echo $product['quantity']; ?>
                  <?php endif; ?>
                  <?php echo $stockStatus; ?>
                </p>
              </div>
            </div>

      <?php
          }

          echo '</div>';
        } else {
          // No products found
          echo '<div class="no-products">';
          echo '<p>No products available at the moment. Please check back later!</p>';
          echo '</div>';
        }
      } catch (PDOException $e) {
        // Log error and show friendly message
        error_log("Error fetching products: " . $e->getMessage());
        echo '<div class="error-message">';
        echo '<p>Unable to load products at this time. Please try again later.</p>';
        echo '</div>';
      }
      ?>

    </section>
  </main>

  <footer>
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> EasyBuy. All rights reserved.</p>
    </div>
  </footer>
</body>

</html>