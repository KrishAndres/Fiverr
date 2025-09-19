<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
} 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Freelancer Dashboard</title>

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
    .proposal-img {
      max-width: 100%;
      max-height: 250px;
      object-fit: cover;
      border-radius: 8px;
    }
    .proposal-meta {
      font-size: 0.9rem;
      color: #6c757d;
    }
    .price-range {
      font-size: 1.2rem;
      font-weight: bold;
      color: #007bff;
    }
    .form-title {
      font-weight: bold;
      font-size: 1.3rem;
      margin-bottom: 1rem;
      color: #333;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid mt-4">
    <div class="text-center mb-4">
      <h1 class="display-4">Welcome, <span class="text-success"><?php echo $_SESSION['username']; ?></span></h1>
      <p class="lead">Add a new proposal or check out others!</p>
    </div>

    <div class="row">
      <!-- Proposal Form -->
      <div class="col-md-5">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <?php  
            if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
              $color = $_SESSION['status'] == "200" ? "success" : "danger";
              echo "<div class='alert alert-$color'>{$_SESSION['message']}</div>";
            }
            unset($_SESSION['message']);
            unset($_SESSION['status']);
            ?>

            <div class="form-title"> Add New Proposal</div>
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" name="description" rows="3" required></textarea>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label>Minimum Price</label>
                  <input type="number" class="form-control" name="min_price" required>
                </div>
                <div class="form-group col-md-6">
                  <label>Maximum Price</label>
                  <input type="number" class="form-control" name="max_price" required>
                </div>
              </div>
              <div class="form-group">
                <label>Upload Image</label>
                <input type="file" class="form-control" name="image" required>
              </div>
              <button type="submit" class="btn btn-primary float-right" name="insertNewProposalBtn">Submit Proposal</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Proposals List -->
      <div class="col-md-7">
        <?php $getProposals = $proposalObj->getProposals(); ?>
        <?php if ($getProposals) { ?>
          <?php foreach ($getProposals as $proposal) { ?>
            <div class="card shadow-sm mb-4">
              <div class="card-body">
                <h4>
                  <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>">
                    <?php echo htmlspecialchars($proposal['username']); ?>
                  </a>
                </h4>
                <img src="<?php echo '../images/' . $proposal['image']; ?>" class="proposal-img my-3" alt="Proposal Image">
                <p class="proposal-meta"> Posted on <?php echo date("F j, Y", strtotime($proposal['proposals_date_added'])); ?></p>
                <p><?php echo nl2br(htmlspecialchars($proposal['description'])); ?></p>
                <p class="price-range">₱<?php echo number_format($proposal['min_price']); ?> - ₱<?php echo number_format($proposal['max_price']); ?></p>
                <div class="text-right">
                  <a href="#" class="btn btn-outline-primary btn-sm">View Services</a>
                </div>
              </div>
            </div>
          <?php } ?>
        <?php } else { ?>
          <div class="alert alert-info text-center mt-4" role="alert">
            <i class="fas fa-info-circle"></i> No proposals available yet. Be the first to add one!
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>
