<?php 
require_once 'auth.php';
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';


$query = "SELECT comments.*, posts.title AS post_title 
          FROM comments 
          JOIN posts ON comments.post_id = posts.id 
          ORDER BY comments.id DESC";
$stmt = $pdo->query($query);
$comments = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #1a2b3c;">Manage Comments</h4>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success rounded-0 border-0 shadow-sm">Comment deleted successfully!</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="py-3 px-4 text-muted small text-uppercase">Name</th>
                        <th class="py-3 text-muted small text-uppercase">Comment</th>
                        <th class="py-3 text-muted small text-uppercase">Post</th>
                        <th class="py-3 text-muted small text-uppercase">Date</th>
                        <th class="py-3 text-muted small text-uppercase text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($comments): ?>
                        <?php foreach($comments as $c): ?>
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="fw-bold" style="color: #1a2b3c;"><?= htmlspecialchars($c['name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($c['email']) ?></div>
                                </td>
                                <td class="py-3" style="max-width: 300px;">
                                    <p class="mb-0 text-muted small"><?= htmlspecialchars($c['comment']) ?></p>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-secondary rounded-0"><?= htmlspecialchars($c['post_title']) ?></span>
                                </td>
                                <td class="py-3 text-muted small"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                                <td class="py-3 text-end px-4">
                                    <a href="delete_comment.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger rounded-0" onclick="return confirm('Are you sure you want to delete this comment?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No comments found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>