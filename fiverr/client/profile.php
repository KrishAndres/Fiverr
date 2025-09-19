<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
} 
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin Dashboard</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    body {
      font-family: "Arial", sans-serif;
      background-color: #f4f6f9;
    }
    .card {
      border-radius: 12px;
    }
    .profile-img {
      max-width: 200px;
      border-radius: 50%;
      border: 4px solid #007bff;
    }
    .form-control {
      border-radius: 8px;
    }
    .btn-primary {
      border-radius: 8px;
      padding: 10px 20px;
    }
    .section-title {
      font-weight: bold;
      margin-bottom: 20px;
      color: #007bff;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <?php $userInfo = $userObj->getUsers($_SESSION['user_id']); ?>

  <div class="container mt-5">
    <div class="text-center mb-4">
      <h1 class="display-4">Welcome, <?php echo $userInfo['username']; ?>!</h1>
      <p class="text-muted">Manage your profile and settings</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow mb-4">
          <div class="card-body">
            <div class="row">

              <!-- Profile Display -->
              <div class="col-md-5 text-center border-right">
                <h4 class="section-title">Your Profile</h4>
                <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" 
                     class="profile-img mb-3" alt="Profile Picture">
                <h5 class="mt-3"><strong>Username:</strong> <?php echo $userInfo['username']; ?></h5>
                <p><strong>Email:</strong> <?php echo $userInfo['email']; ?></p>
                <p><strong>Phone:</strong> <?php echo $userInfo['contact_number']; ?></p>
              </div>

              <!-- Profile Update Form -->
              <div class="col-md-7">
                <h4 class="section-title">Update Information</h4>
                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?php echo $userInfo['username']; ?>" disabled>
                  </div>
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" value="<?php echo $userInfo['email']; ?>" disabled>
                  </div>
                  <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" class="form-control" name="contact_number" 
                           value="<?php echo $userInfo['contact_number']; ?>" required>
                  </div>
                  <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio_description" class="form-control" rows="3"><?php echo $userInfo['bio_description']; ?></textarea>
                  </div>
                  <div class="form-group">
                    <label>Upload New Picture</label>
                    <input type="file" class="form-control" name="display_picture">
                  </div>
                  <button type="submit" class="btn btn-primary float-right" name="updateUserBtn">Save Changes</button>
                </form>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
