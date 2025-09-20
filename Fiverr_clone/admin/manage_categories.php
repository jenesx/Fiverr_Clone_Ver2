<?php
require_once __DIR__ . '/../client/classloader.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = new Database();
$conn = $db->getPdo();
$userObj = new User($db->getPdo());

if (!$userObj->isLoggedIn() || !$userObj->isAdmin()) {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        $_SESSION['message'] = "Category added successfully!";
    }
    header("Location: manage_categories.php");
    exit;
}

if (isset($_POST['add_subcategory'])) {
    $cat_id = $_POST['category_id'];
    $name = trim($_POST['subcategory_name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO subcategories (category_id, name) VALUES (?, ?)");
        $stmt->execute([$cat_id, $name]);
        $_SESSION['message'] = "Subcategory added successfully!";
    }
    header("Location: manage_categories.php");
    exit;
}

$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { 
            font-family: "Arial"; 
            background-color: #7A73D1; 
        }
        .card {
            background-color: #B5A8D5;
            border: none;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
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
        h2, h3 {
            color: white;
        }
    </style>
</head>
<body class="container mt-5">

    <h2 class="text-center mb-4">Manage Categories</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <input type="text" name="category_name" class="form-control" placeholder="Category Name" required>
            </div>
            <button type="submit" name="add_category" class="btn custom-btn">Add Category</button>
        </form>
    </div>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <input type="text" name="subcategory_name" class="form-control" placeholder="Subcategory Name" required>
            </div>
            <button type="submit" name="add_subcategory" class="btn custom-btn">Add Subcategory</button>
        </form>
    </div>

    <div class="card">
        <h3>Existing Categories</h3>
        <ul>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <strong><?= htmlspecialchars($cat['name']); ?></strong>
                    <ul>
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ?");
                        $stmt->execute([$cat['category_id']]);
                        $subcats = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($subcats as $sub): ?>
                            <li><?= htmlspecialchars($sub['name']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
