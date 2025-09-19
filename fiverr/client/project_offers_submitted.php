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
    .dashboard-header {
      background: linear-gradient(90deg, #007bff, #6610f2);
      color: white;
      padding: 2rem;
      border-radius: 12px;
      margin-bottom: 2rem;
    }
    .card {
      border-radius: 12px;
      transition: 0.2s ease-in-out;
    }
    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
    }
    .empty-state {
      text-align: center;
      padding: 3rem;
      color: #6c757d;
    }
    .btn-custom {
      border-radius: 20px;
      padding: 6px 18px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid">
    <!-- Dashboard Header -->
    <div class="dashboard-header text-center">
      <h2 class="font-weight-bold">Welcome</h2>
      <p class="lead mb-0">Here are all the submitted project offers.</p>
    </div>

    <!-- Dashboard Content -->
    <div class="row">
      <div class="col-md-12">
        <?php 
          // Example query if you want to fetch offers/projects
          // $projects = $proposalObj->getAllProposals(); 
        ?>

        <?php if (empty($projects)) { ?>
          <div class="empty-state">
            <h4>No offers submitted yet</h4>
            <p>Once freelancers submit their proposals, they will appear here.</p>
          </div>
        <?php } else { ?>
          <?php foreach ($projects as $project) { ?>
          <div class="card mb-4 shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><?php echo $project['title']; ?></h5>
              <p class="card-text"><?php echo $project['description']; ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">By: <?php echo $project['username']; ?></span>
                <span class="badge badge-success p-2"><?php echo number_format($project['budget']); ?> PHP</span>
              </div>
            </div>
          </div>
          <?php } ?>
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>
