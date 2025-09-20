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

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial";
      background-color: #7A73D1; /* purple background */
    }
    .card {
      background-color: #B5A8D5; /* light purple cards */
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
    h2, h4, .display-4, .card-header {
      color: white;
    }
    .card-header {
      background-color: #211C84;
    }
    a {
      color: #211C84;
      font-weight: bold;
    }
    a:hover {
      color: #58558f;
    }
    .offer h4, .offer p, .offer small {
      color: white;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center text-white">Hello there and welcome! </div>
    <div class="row justify-content-center">
      <div class="col-md-12">
        <?php $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']); ?>
        <?php foreach ($getProposalsByUserID as $proposal) { ?>
        <div class="card shadow mt-4 mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <h2><a href="#" class="text-white"><?php echo $proposal['username']; ?></a></h2>
                <img src="<?php echo '../images/'.$proposal['image']; ?>" class="img-fluid" alt="">
                <p class="mt-4 mb-4 text-white"><?php echo $proposal['description']; ?></p>
                <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?> PHP</i></h4>
                <div class="float-right">
                  <a href="#">Check out services</a>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header"><h2>All Offers</h2></div>
                  <div class="card-body overflow-auto">
                    <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                    <?php foreach ($getOffersByProposalID as $offer) { ?>
                    <div class="offer">
                      <h4><?php echo $offer['username']; ?> 
                        <span class="text-dark">( <?php echo $offer['contact_number']; ?> )</span>
                      </h4>
                      <small><i><?php echo $offer['offer_date_added']; ?></i></small>
                      <p><?php echo $offer['description']; ?></p>
                      <hr>
                    </div>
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
</body>
</html>
