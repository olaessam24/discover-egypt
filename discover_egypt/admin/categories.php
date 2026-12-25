<?php 
require_once 'auth.php';
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';


$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #1a2b3c;">Manage Categories</h4>
    <a href="add_category.php" class="btn btn-dark rounded-0 px-4 py-2" style="background-color: #1a2b3c; letter-spacing: 1px;">
        <i class="fa-solid fa-plus me-2"></i> ADD CATEGORY
    </a>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success rounded-0 border-0 shadow-sm">Category deleted successfully!</div>
<?php endif; ?>
<?php if(isset($_GET['msg']) && $_GET['msg'] == 'error'): ?>
    <div class="alert alert-danger rounded-0 border-0 shadow-sm">Cannot delete category because it has posts. Delete the posts first!</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="py-3 px-4 text-muted small text-uppercase" style="letter-spacing: 1px;">ID</th>
                        <th class="py-3 text-muted small text-uppercase" style="letter-spacing: 1px;">Category Name</th>
                        <th class="py-3 text-muted small text-uppercase" style="letter-spacing: 1px;">Description</th>
                        <th class="py-3 text-muted small text-uppercase text-end px-4" style="letter-spacing: 1px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($categories): ?>
                        <?php foreach($categories as $cat): ?>
                            <tr>
                                <td class="py-3 px-4 fw-bold text-muted">#<?= $cat['id'] ?></td>
                                <td class="py-3 fw-bold" style="color: #1a2b3c;"><?= htmlspecialchars($cat['name']) ?></td>
                                <td class="py-3 text-muted small"><?= htmlspecialchars($cat['description']) ?></td>
                                <td class="py-3 text-end px-4">
    
    <div class="d-flex justify-content-end gap-2">
        <a href="edit_category.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-dark rounded-0" title="Edit">
            <i class="fa-solid fa-pen"></i>
        </a>
        <a href="delete_category.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger rounded-0" onclick="return confirm('Are you sure you want to delete this category?');" title="Delete">
            <i class="fa-solid fa-trash"></i>
        </a>
    </div>
</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No categories found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>