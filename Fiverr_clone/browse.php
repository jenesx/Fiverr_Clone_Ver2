<?php
require_once 'classloader.php';
$db = new Database();
$conn = $db->getConnection();

$subcategory_id = isset($_GET['subcategory_id']) ? intval($_GET['subcategory_id']) : 0;

$stmt = $conn->prepare("SELECT * FROM proposals WHERE subcategory_id = ?");
$stmt->execute([$subcategory_id]);
$proposals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Browse Proposals</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
  <?php include 'client/includes/navbar.php'; ?>

  <div class="container mt-4">
    <h3>Proposals</h3>
    <?php if (count($proposals) > 0): ?>
      <div class="row">
        <?php foreach ($proposals as $proposal): ?>
          <div class="col-md-4 mb-3">
            <div class="card">
              <?php if (!empty($proposal['image'])): ?>
                <img src="<?= htmlspecialchars($proposal['image']); ?>" class="card-img-top" alt="Proposal Image">
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($proposal['description']); ?></h5>
                <p class="card-text">Price: $<?= htmlspecialchars($proposal['min_price']); ?> - $<?= htmlspecialchars($proposal['max_price']); ?></p>
                <a href="proposal_details.php?id=<?= $proposal['proposal_id']; ?>" class="btn btn-primary">View Details</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>No proposals found in this subcategory.</p>
    <?php endif; ?>
  </div>
</body>
</html>
