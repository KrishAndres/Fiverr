<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
} 

// Get user info by ID from URL
$userInfo = $userObj->getUsers($_GET['user_id']);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>User Profile</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    body {
      font-family: "Arial", sans-serif;
      background-color: #f4f6f9;
    }
    .profile-card {
      border-radius: 12px;
      overflow: hidden;
    }
    .profile-img {
      max-width: 200px;
      border-radius: 50%;
      border: 4px solid #007bff;
    }
    .info-label {
      font-weight: bold;
      color: #555;
    }
    .info-value {
      font-size: 1.1rem;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="text-center mb-4">
      <h1 class="display-4">User Profile</h1>
      <p class="text-muted">Viewing profile details of <strong><?php echo $userInfo['username']; ?></strong></p>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow profile-card p-4">
          <div class="row align-items-center">

            <!-- Profile Image & Basic Info -->
            <div class="col-md-4 text-center border-right">
              <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" 
                   class="profile-img mb-3" alt="Profile Picture">
              <h4 class="mt-3"><?php echo $userInfo['username']; ?></h4>
              <p class="text-muted">ID: <?php echo $userInfo['id']; ?></p>
            </div>

            <!-- Profile Details -->
            <div class="col-md-8">
              <div class="info-label">Email</div>
              <div class="info-value"><?php echo $userInfo['email']; ?></div>

              <div class="info-label">Phone Number</div>
              <div class="info-value"><?php echo $userInfo['contact_number']; ?></div>

              <div class="info-label">Bio</div>
              <div class="info-value">
                <?php echo !empty($userInfo['bio_description']) ? $userInfo['bio_description'] : "<i>No bio available</i>"; ?>
              </div>
            </div>

          </div>
        </div>

        <div class="mt-4 text-center">
          <a href="manageUsers.php" class="btn btn-secondary">← Back to Users</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
