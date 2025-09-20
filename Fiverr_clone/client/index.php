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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { 
      font-family: "Arial"; 
      background-color: #7A73D1; /* Purple background */
    }
    .card {
      background-color: #B5A8D5; /* Light purple */
      border: none;
    }
    .card-header h2, 
    .card-body h2, 
    .card-body h4, 
    .card-body label {
      color: white; /* White headers */
    }
    .display-4 {
      color: white;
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
    .btn-danger {
      background-color: #d9534f;
      border: none;
    }
    .btn-danger:hover {
      background-color: #c9302c;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center text-white">
      Hello there and welcome! 
      <span class="text-success"><?php echo $_SESSION['username']; ?></span>. 
      Double click to edit your offers and then press enter to save!
    </div>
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
      <div class="col-md-12">
        <?php $getProposals = $proposalObj->getProposals(); ?>
        <?php foreach ($getProposals as $proposal) { ?>
        <div class="card shadow mt-4 mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <h2>
                  <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id'] ?>" class="text-white">
                    <?php echo $proposal['username']; ?>
                  </a>
                </h2>
                <img src="<?php echo '../images/'.$proposal['image']; ?>" class="img-fluid rounded" alt="">
                <p class="mt-4 mb-4 text-white"><?php echo $proposal['description']; ?></p>
                <h4><i class="text-white"><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?> PHP</i></h4>
              </div>
              <div class="col-md-6">
                <div class="card shadow" style="height: 600px;">
                  <div class="card-header bg-dark">
                    <h2 class="text-white">All Offers</h2>
                  </div>
                  <div class="card-body overflow-auto">
                    <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                    <?php foreach ($getOffersByProposalID as $offer) { ?>
                    <div class="offer mb-3 p-2 rounded" style="background:#9b8fc7;">
                      <h4 class="text-white">
                        <?php echo $offer['username']; ?> 
                        <span class="text-light">( <?php echo $offer['contact_number']; ?> )</span>
                      </h4>
                      <small><i class="text-white"><?php echo $offer['offer_date_added']; ?></i></small>
                      <p class="text-white"><?php echo $offer['description']; ?></p>
                      <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                        <form action="core/handleForms.php" method="POST" class="mb-2">
                          <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                          <input type="submit" class="btn btn-danger btn-sm" value="Delete" name="deleteOfferBtn">
                        </form>
                        <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none">
                          <div class="form-group">
                            <label class="text-white">Description</label>
                            <input type="text" class="form-control" value="<?php echo $offer['description']; ?>" name="description">
                            <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                            <input type="submit" class="btn custom-btn form-control mt-2" name="updateOfferBtn" value="Update">
                          </div>
                        </form>
                      <?php } ?>
                      <hr class="bg-white">
                    </div>
                    <?php } ?>
                  </div>
                  <div class="card-footer bg-light">
                    <?php 
                      $alreadyOffered = $offerObj->getOfferByUserAndProposal($_SESSION['user_id'], $proposal['proposal_id']);
                      if (!$alreadyOffered) { 
                    ?>
                    <form action="core/handleForms.php" method="POST">
                      <div class="form-group">
                        <label class="text-dark">Description</label>
                        <input type="text" class="form-control" name="description">
                        <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                        <input type="submit" class="btn custom-btn float-right mt-3" name="insertOfferBtn" value="Submit Offer"> 
                      </div>
                    </form>
                    <?php } else { ?>
                      <div class="alert alert-warning text-center">You already submitted an offer for this proposal.</div>
                    <?php } ?>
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
        var updateOfferForm = $(this).find('.updateOfferForm');
        updateOfferForm.toggleClass('d-none');
      });
  </script>
</body>
</html>
