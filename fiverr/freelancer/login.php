<?php require_once 'classloader.php'; ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Freelancer Panel</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <style>
      body {
        font-family: "Arial", sans-serif;
        background: url("https://i.pinimg.com/736x/4a/29/f5/4a29f5894432b10ed543ccae39c93e17.jpg") no-repeat center center fixed;
        background-size: cover;
      }
      .login-container {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
      }
      .card {
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.9);
      }
      .card-header {
        text-align: center;
        background: transparent;
        border-bottom: none;
      }
      .card-header h2 {
        font-weight: bold;
        color: #333;
      }
      .btn-custom {
        background: #007bff;
        border: none;
        transition: 0.3s;
      }
      .btn-custom:hover {
        background: #0056b3;
      }
      .form-control {
        border-radius: 8px;
      }
      .message {
        text-align: center;
        margin-bottom: 15px;
        font-weight: bold;
      }
    </style>
  </head>
  <body>
    <div class="container login-container">
      <div class="col-md-6">
        <div class="card shadow-lg p-4">
          <div class="card-header">
            <h2>Welcome Back!</h2>
            <p class="text-muted">Login to your account</p>
          </div>
          <form action="core/handleForms.php" method="POST">
            <div class="card-body">

              <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                if ($_SESSION['status'] == "200") {
                  echo "<div class='alert alert-success text-center'>{$_SESSION['message']}</div>";
                } else {
                  echo "<div class='alert alert-danger text-center'>{$_SESSION['message']}</div>";
                }
                unset($_SESSION['message']);
                unset($_SESSION['status']);
              }
              ?>

              <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="Enter email" required>
              </div>

              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter password" required>
              </div>

              <button type="submit" class="btn btn-custom btn-block mt-3" name="loginUserBtn">Login</button>

              <div class="text-center mt-3">
                <small>Don't have an account? <a href="register.php">Register here</a></small>
              </div>

            </div>
          </form>
        </div>
      </div>
    </div>
  </body>
</html>
