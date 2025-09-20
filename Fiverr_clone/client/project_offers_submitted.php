<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
  exit;
} 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial";
      background-color: #7A73D1; /* purple background */
    }
    .card {
      background-color: #B5A8D5; /* light purple card */
      border: none;
    }
    .card h2, 
    .card p, 
    .card label {
      color: white;
    }
    .display-4 {
      color: white;
    }
    .btn-primary {
      background-color: #211C84;
      border: none;
    }
    .btn-primary:hover {
      background-color: #58558f;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center mb-4">Here are all the submitted project offers!</div>
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow p-4">
          <div class="card-body">
            <h2 class="text-center">All Project Offers</h2>
            <p class="text-center">This is where the submitted offers will be displayed.</p>
            <div class="text-center">
              <button class="btn btn-primary">Refresh Offers</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
