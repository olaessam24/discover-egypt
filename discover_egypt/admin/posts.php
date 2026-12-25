<?php 
require_once 'auth.php';
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';


$query = "SELECT posts.*, categories.name AS cat_name FROM posts JOIN categories ON posts.category_id = categories.id ORDER BY posts.id DESC";
$stmt = $pdo->query($query);
$posts = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #1a2b3c;">Manage Posts</h4>
    <a href="add_post.php" class="btn btn-dark rounded-0 px-4 py-2" style="background-color: #1a2b3c; letter-spacing: 1px;">
        <i class="fa-solid fa-plus me-2"></i> ADD NEW POST
    </a>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success rounded-0 border-0 shadow-sm">Post deleted successfully!</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="py-3 px-4 text-muted small text-uppercase">Image</th>
                        <th class="py-3 text-muted small text-uppercase">Title</th>
                        <th class="py-3 text-muted small text-uppercase">Category</th>
                        <th class="py-3 text-muted small text-uppercase">Date</th>
                        <th class="py-3 text-muted small text-uppercase text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($posts): ?>
                        <?php foreach($posts as $post): ?>
                            <tr>
                                <td class="py-3 px-4">
                                    <img src="../uploads/<?= !empty($post['image']) ? htmlspecialchars($post['image']) : 'default.jpg' ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;" alt="img">
                                </td>
                                <td class="py-3 fw-bold" style="color: #1a2b3c;"><?= htmlspecialchars($post['title']) ?></td>
                                <td class="py-3"><span class="badge" style="background-color: #cda34f; color: white;"><?= htmlspecialchars($post['cat_name']) ?></span></td>
                                <td class="py-3 text-muted small"><?= date('M d, Y', strtotime($post['created_at'])) ?></td>
                                <td class="py-3 text-end px-4">
                                    <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-dark rounded-0 me-2">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="delete_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger rounded-0" onclick="return confirm('Are you sure you want to delete this post?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No posts found. Add your first post!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>