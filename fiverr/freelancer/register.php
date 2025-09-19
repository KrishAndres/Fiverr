<?php require_once 'classloader.php'; ?>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: url("https://i.pinimg.com/736x/4a/29/f5/4a29f5894432b10ed543ccae39c93e17.jpg") no-repeat center center fixed;
      background-size: cover;
      background-position: center;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 16px;
      backdrop-filter: blur(6px);
    }
    .card-header {
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: #fff;
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
      text-align: center;
    }
    .btn-custom {
      border-radius: 25px;
      padding: 10px;
      font-weight: bold;
      width: 100%;
    }
    h2 {
      font-size: 1.5rem;
      margin: 0;
    }
  </style>

  <title>Freelancer Registration</title>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <!-- Flash Messages -->
          <div class="text-center mt-3">
            <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                if ($_SESSION['status'] == "200") {
                  echo "<div class='alert alert-success'>{$_SESSION['message']}</div>";
                } else {
                  echo "<div class='alert alert-danger'>{$_SESSION['message']}</div>"; 
                }
              }
              unset($_SESSION['message']);
              unset($_SESSION['status']);
            ?>
          </div>

          <!-- Card Header -->
          <div class="card-header">
            <h2>Client Panel Registration</h2>
            <p class="mb-0">Register now as a client!</p>
          </div>

          <!-- Form -->
          <form action="core/handleForms.php" method="POST">
            <div class="card-body">
              <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
              </div>
              <div class="form-group">
                <label>Email address</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
              </div>
              <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" class="form-control" name="confirm_password" placeholder="Re-enter your password" required>
              </div>
              <button type="submit" class="btn btn-primary btn-custom mt-3" name="insertNewUserBtn">Register</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</body>
</html>
