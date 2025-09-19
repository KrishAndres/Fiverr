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

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f8f9fa;
    }
    .welcome-banner {
      padding: 2rem;
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: white;
      border-radius: 12px;
      margin-bottom: 2rem;
    }
    .proposal-card {
      transition: 0.2s ease-in-out;
    }
    .proposal-card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 6px 15px rgba(0,0,0,0.15);
    }
    .offer {
      background: #f1f3f5;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
    }
    .offer small {
      display: block;
      color: #6c757d;
    }
    .btn-primary, .btn-danger {
      border-radius: 20px;
      padding: 6px 18px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid">
    <!-- Welcome Banner -->
    <div class="welcome-banner text-center">
      <h2>Welcome back, <span class="font-weight-bold"><?php echo $_SESSION['username']; ?></span> </h2>
    </div>

    <!-- Session Messages -->
    <div class="text-center">
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          $color = ($_SESSION['status'] == "200") ? "success" : "danger";
          echo "<div class='alert alert-$color'>{$_SESSION['message']}</div>";
        }
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      ?>
    </div>

    <!-- Proposals -->
    <div class="row">
      <div class="col-md-12">
        <?php $getProposals = $proposalObj->getProposals(); ?>
        <?php foreach ($getProposals as $proposal) { ?>
        <div class="card proposal-card shadow-sm mb-4">
          <div class="card-body">
            <div class="row">
              <!-- Proposal Info -->
              <div class="col-md-5">
                <h4>
                  <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id'] ?>" class="text-dark">
                    <?php echo $proposal['username']; ?>
                  </a>
                </h4>
                <img src="<?php echo '../images/'.$proposal['image']; ?>" class="img-fluid rounded mb-3" alt="">
                <p><?php echo $proposal['description']; ?></p>
                <h5 class="text-success">
                  <?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP
                </h5>
              </div>

              <!-- Offers -->
              <div class="col-md-7">
                <div class="card h-100">
                  <div class="card-header bg-primary text-white"><h5 class="mb-0">Offers</h5></div>
                  <div class="card-body overflow-auto" style="max-height: 400px;">
                    <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                    <?php foreach ($getOffersByProposalID as $offer) { ?>
                    <div class="offer">
                      <h6 class="mb-1"><?php echo $offer['username']; ?> 
                        <span class="text-muted">(<?php echo $offer['contact_number']; ?>)</span>
                      </h6>
                      <small><?php echo $offer['offer_date_added']; ?></small>
                      <p><?php echo $offer['description']; ?></p>

                      <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                        <form action="core/handleForms.php" method="POST" class="d-inline">
                          <input type="hidden" name="offer_id" value="<?php echo $offer['offer_id']; ?>">
                          <button type="submit" class="btn btn-sm btn-danger" name="deleteOfferBtn">Delete</button>
                        </form>

                        <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none mt-2">
                          <input type="text" class="form-control mb-2" name="description" value="<?php echo $offer['description']; ?>">
                          <input type="hidden" name="offer_id" value="<?php echo $offer['offer_id']; ?>">
                          <button type="submit" class="btn btn-sm btn-primary btn-block" name="updateOfferBtn">Update</button>
                        </form>
                      <?php } ?>
                    </div>
                    <?php } ?>
                  </div>

                  <!-- Add Offer -->
                  <div class="card-footer">
                    <form action="core/handleForms.php" method="POST">
                      <label for="desc">Add a new offer:</label>
                      <input type="text" class="form-control mb-2" name="description" placeholder="Enter offer description...">
                      <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                      <button type="submit" class="btn btn-primary float-right" name="insertOfferBtn">Submit</button>
                    </form>
                  </div>
                </div>
              </div>
            </div> 
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <script>
    $('.offer').on('dblclick', function () {
      $(this).find('.updateOfferForm').toggleClass('d-none');
    });
  </script>
</body>
</html>
