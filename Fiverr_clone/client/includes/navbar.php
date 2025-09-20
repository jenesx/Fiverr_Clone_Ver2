<?php
require_once __DIR__ . '/../classloader.php';
$db = new Database();
$conn = $db->getPdo();
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #4D55CC;">
  <a class="navbar-brand font-weight-bold" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link font-weight-bold" href="project_offers_submitted.php">Project Offers Submitted</a>
      </li>
      <li class="nav-item">
        <a class="nav-link font-weight-bold" href="profile.php">Profile</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle font-weight-bold" href="#" id="categoriesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Categories
        </a>
        <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
          <?php foreach ($categories as $cat): ?>
            <?php
              $stmt = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ?");
              $stmt->execute([$cat['category_id']]);
              $subcats = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if ($subcats): ?>
              <div class="dropdown-submenu">
                <a class="dropdown-item dropdown-toggle" href="#"><?= htmlspecialchars($cat['name']); ?></a>
                <ul class="dropdown-menu">
                  <?php foreach ($subcats as $sub): ?>
                    <li>
                      <a class="dropdown-item" href="../browse.php?subcategory_id=<?= $sub['subcategory_id']; ?>">
                        <?= htmlspecialchars($sub['name']); ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php else: ?>
              <a class="dropdown-item" href="../browse.php?category_id=<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['name']); ?></a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </li>
      <?php if ($userObj->isAdmin()): ?>
      <li class="nav-item">
        <a class="nav-link font-weight-bold" href="../admin/manage_categories.php">Manage Categories</a>
      </li>
      <?php endif; ?>
      <li class="nav-item">
        <a class="nav-link font-weight-bold" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<style>
.dropdown-submenu {
  position: relative;
}
.dropdown-submenu > .dropdown-menu {
  top: 0;
  left: 100%;
  margin-top: -5px;
  display: none;
}
.dropdown-submenu:hover > .dropdown-menu {
  display: block;
}
.dropdown-menu {
  background-color: #5B52A3;
}
.dropdown-menu .dropdown-item {
  color: #fff !important;
}
.dropdown-menu .dropdown-item:hover {
  background-color: #3f3a75;
}
</style>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
