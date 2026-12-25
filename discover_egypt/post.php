<?php 
require_once 'config/database.php';
include 'includes/header.php'; 
include 'includes/navbar.php'; 


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT posts.*, categories.name AS cat_name FROM posts JOIN categories ON posts.category_id = categories.id WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post) {
    echo "<div class='container mt-5 pt-5 text-center'><h3 class='text-muted'>Place not found.</h3><a href='index.php' class='btn btn-outline-dark mt-3 rounded-0'>Go Back Home</a></div>";
    include 'includes/footer.php';
    exit;
}


$comments_stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? ORDER BY id DESC");
$comments_stmt->execute([$id]);
$comments = $comments_stmt->fetchAll();
?>

<div class="container mt-5 pt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
           
            <div class="text-center mb-4">
                <span class="text-uppercase fw-bold mb-2 d-block" style="color: var(--gold); letter-spacing: 2px; font-size: 0.9rem;">
                    <?= htmlspecialchars($post['cat_name']) ?>
                </span>
                <h1 class="display-4 fw-bold mb-3" style="color: var(--navy);"><?= htmlspecialchars($post['title']) ?></h1>
            </div>

            
            <div class="mb-5 shadow-sm">
                <img src="uploads/<?= !empty($post['image']) ? htmlspecialchars($post['image']) : 'default.jpg' ?>" 
                     class="img-fluid w-100" 
                     style="max-height: 500px; object-fit: cover; border-radius: 4px;" 
                     alt="<?= htmlspecialchars($post['title']) ?>">
            </div>

            
            <div class="post-content fs-5 text-secondary" style="line-height: 1.9; margin-bottom: 4rem;">
                <?= htmlspecialchars($post['content'])?>
                <br>
            </div>

            <hr class="my-5 text-muted opacity-25">

            <div class="comments-section">
                <h3 class="fw-bold mb-4" style="color: var(--navy);">
                    <i class="fa-regular fa-comments me-2"></i> Comments (<?= count($comments) ?>)
                </h3>
                
                <!--  view comments -->
                <?php if($comments): ?>
                    <?php foreach($comments as $c): ?>
                        <div class="card border-0 border-bottom rounded-0 mb-3 pb-3 bg-transparent">
                            <div class="card-body px-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0" style="color: var(--navy);">
                                        <i class="fa-solid fa-circle-user me-2 text-muted"></i><?= htmlspecialchars($c['name']) ?>
                                    </h6>
                                    <small class="text-muted" style="font-size: 0.8rem;"><?= date('F j, Y', strtotime($c['created_at'])) ?></small>
                                </div>
                                <p class="mb-0 text-secondary" style="font-size: 0.95rem;"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted mb-4">No comments yet. Be the first to share your thoughts!</p>
                <?php endif; ?>

                <!--  form to add comment -->
                <div class="card border border-light shadow-sm mt-5">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="fw-bold mb-4" style="color: var(--navy);">Leave a Comment</h5>
                        
                        <form action="add_comment.php" method="POST">
                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                            
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label text-muted small fw-bold">Name</label>
                                    <input type="text" name="name" class="form-control rounded-0" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small fw-bold">Email</label>
                                    <input type="email" name="email" class="form-control rounded-0" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">Comment</label>
                                <textarea name="comment" class="form-control rounded-0" rows="4" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-dark rounded-0 px-4 py-2" style="letter-spacing: 1px;">POST COMMENT</button>
                        </form>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>