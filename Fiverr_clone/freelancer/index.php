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
$db = new Database();
$conn = $db->getPdo();
$stmt = $conn->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
      background-color: #58558fff;
      color: white;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center text-white">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Add Proposal Here!</div>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card mt-4 mb-4">
          <div class="card-body">
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
              <div class="card-body">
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
                <h1 class="mb-4 mt-4">Add Proposal Here!</h1>
                <div class="form-group">
                  <label for="subcategory_id">Select Subcategory</label>
                  <select name="subcategory_id" class="form-control" required>
                    <option value="">-- Choose Subcategory --</option>
                    <?php foreach ($categories as $cat): ?>
                      <optgroup label="<?= htmlspecialchars($cat['name']); ?>">
                        <?php
                        $stmt2 = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ?");
                        $stmt2->execute([$cat['category_id']]);
                        $subcats = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($subcats as $sub): ?>
                          <option value="<?= $sub['subcategory_id']; ?>"><?= htmlspecialchars($sub['name']); ?></option>
                        <?php endforeach; ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Description</label>
                  <input type="text" class="form-control" name="description" required>
                </div>
                <div class="form-group">
                  <label>Minimum Price</label>
                  <input type="number" class="form-control" name="min_price" required>
                </div>
                <div class="form-group">
                  <label>Max Price</label>
                  <input type="number" class="form-control" name="max_price" required>
                </div>
                <div class="form-group">
                  <label>Image</label>
                  <input type="file" class="form-control" name="image" required>
                  <input type="submit" class="btn custom-btn float-right mt-4" name="insertNewProposalBtn" value="Add Proposal">
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-7">
        <?php $getProposals = $proposalObj->getProposals(); ?>
        <?php foreach ($getProposals as $proposal): ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="other_profile_view.php?user_id=<?= $proposal['user_id']; ?>"><?= $proposal['username']; ?></a></h2>
              <p class="text-muted mb-2"><?= htmlspecialchars($proposal['category_name']); ?> → <?= htmlspecialchars($proposal['subcategory_name']); ?></p>
              <img src="<?= '../images/' . $proposal['image']; ?>" alt="" class="img-fluid">
              <p class="mt-4"><i><?= $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?= $proposal['description']; ?></p>
              <h4><i><?= number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>
              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</body>
</html>
