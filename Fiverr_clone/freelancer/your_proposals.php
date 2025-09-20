<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}

if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
  exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { 
      font-family: "Arial"; 
      background-color: #7A73D1; 
    }
    .card {
      background-color: #B5A8D5;
      border: none;
    }
    .custom-btn {
      background-color: #211C84;
      color: white;
      border: none;
    }
    .custom-btn:hover {
      background-color: #58558f;
      color: white;
    }
    h2, h4, .display-4 {
      color: white;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center">Double click to edit!</div>
    <div class="text-center">
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          if ($_SESSION['status'] == "200") {
            echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
          } else {
            echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
      ?>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <?php $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']); ?>
        <?php foreach ($getProposalsByUserID as $proposal) { ?>
        <div class="card proposalCard shadow mt-4 mb-4">
          <div class="card-body">
            <h2><a href="#" class="text-white"><?php echo $proposal['username']; ?></a></h2>
            <img src="<?php echo "../images/".$proposal['image']; ?>" class="img-fluid" alt="">
            <p class="mt-4 text-white"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
            <p class="mt-2 text-white"><?php echo $proposal['description']; ?></p>
            <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?></i></h4>
            <form action="core/handleForms.php" method="POST">
              <div class="form-group">
                <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                <input type="hidden" name="image" value="<?php echo $proposal['image']; ?>">
                <input type="submit" name="deleteProposalBtn" class="btn btn-danger float-right" value="Delete">
              </div>
            </form>
            <form action="core/handleForms.php" method="POST" class="updateProposalForm d-none">
              <div class="row mt-4">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="text-white">Minimum Price</label>
                    <input type="number" class="form-control" name="min_price" value="<?php echo $proposal['min_price']; ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="text-white">Maximum Price</label>
                    <input type="number" class="form-control" name="max_price" value="<?php echo $proposal['max_price']; ?>">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="text-white">Description</label>
                    <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                    <textarea name="description" class="form-control"><?php echo $proposal['description']; ?></textarea>
                    <input type="submit" class="btn custom-btn form-control mt-2" name="updateProposalBtn" value="Update">
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <script>
    $('.proposalCard').on('dblclick', function () {
      var updateProposalForm = $(this).find('.updateProposalForm');
      updateProposalForm.toggleClass('d-none');
    });
  </script>
</body>
</html>
