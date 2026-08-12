<?php
// Turn on error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Include database connection
require_once 'db_config.php';

// Initialize error message
$error = '';
$debug_info = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
  header('Location: dashboard.php');
  exit();
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $debug_info .= "Form submitted<br>";
  $debug_info .= "Email entered: " . htmlspecialchars($email) . "<br>";

  // Validate inputs
  if (empty($email) || empty($password)) {
    $error = 'Please enter both email and password.';
  } else {
    try {
      // Find user by email
      $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
      $stmt->execute([$email]);
      $user = $stmt->fetch();

      if ($user) {
        $debug_info .= "User found in database<br>";
        $debug_info .= "User ID: " . $user['id'] . "<br>";
        $debug_info .= "User Name: " . htmlspecialchars($user['name']) . "<br>";
        $debug_info .= "Stored password hash: " . $user['password'] . "<br>";

        // Verify password
        if (password_verify($password, $user['password'])) {
          $debug_info .= "Password verification: SUCCESS<br>";

          // Create session
          $_SESSION['user_id'] = $user['id'];
          $_SESSION['user_name'] = $user['name'];
          $_SESSION['user_email'] = $user['email'];

          $debug_info .= "Session created. Redirecting...<br>";

          // Redirect to dashboard
          header('Location: dashboard.php');
          exit();
        } else {
          $debug_info .= "Password verification: FAILED<br>";
          $error = 'Invalid email or password.';
        }
      } else {
        $debug_info .= "No user found with email: " . htmlspecialchars($email) . "<br>";
        $error = 'Invalid email or password.';
      }
    } catch (PDOException $e) {
      $debug_info .= "Database error: " . $e->getMessage() . "<br>";
      $error = 'An error occurred. Please try again later.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - EasyBuy</title>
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
    <div class="auth-container">
      <h2>Login to Your Account</h2>

      <?php if (!empty($error)): ?>
        <div class="error-message">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" class="auth-form">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($_POST['email'] ?? 'john@example.com'); ?>"
            required
            placeholder="Enter your email">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            value="admin123"
            required
            placeholder="Enter your password">
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
      </form>

      <?php if (!empty($debug_info)): ?>
        <div style="margin-top: 20px; padding: 15px; background: #f0f0f0; border: 1px solid #ccc; border-radius: 5px;">
          <h3>Debug Information:</h3>
          <p><?php echo $debug_info; ?></p>
        </div>
      <?php endif; ?>

      <div class="auth-info">
        <p><strong>Test Account:</strong></p>
        <p>Email: john@example.com</p>
        <p>Password: admin123</p>
      </div>
    </div>
  </main>

  <footer>
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> EasyBuy. All rights reserved.</p>
    </div>
  </footer>
</body>

</html>