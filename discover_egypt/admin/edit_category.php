<?php 
require_once 'auth.php';
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if(!$category) {
    echo "<div class='alert alert-danger rounded-0'>Category not found.</div>";
    include 'includes/admin_footer.php';
    exit;
}

$msg = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if(!empty($name)) {
        $updateStmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        if($updateStmt->execute([$name, $description, $id])) {
            $msg = "<div class='alert alert-success rounded-0 border-0 shadow-sm'>Category updated successfully!</div>";
            // update for data that in form
            $category['name'] = $name;
            $category['description'] = $description;
        }
    } else {
        $msg = "<div class='alert alert-danger rounded-0 border-0 shadow-sm'>Category name is required.</div>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #1a2b3c;">Edit Category</h4>
    <a href="categories.php" class="btn btn-outline-dark rounded-0 px-4 py-2"><i class="fa-solid fa-arrow-left me-2"></i> BACK</a>
</div>

<?= $msg ?>

<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Category Name</label>
                        <input type="text" name="name" class="form-control rounded-0" value="<?= htmlspecialchars($category['name']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Description</label>
                        <textarea name="description" class="form-control rounded-0" rows="3"><?= htmlspecialchars($category['description']) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark rounded-0 w-100 py-2" style="background-color: #1a2b3c; letter-spacing: 1px;">UPDATE CATEGORY</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>