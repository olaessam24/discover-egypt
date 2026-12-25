<?php 
require_once 'config/database.php';
include 'includes/header.php'; 
include 'includes/navbar.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$cat_stmt->execute([$id]);
$category = $cat_stmt->fetch();


if(!$category) {
    echo "<div class='container mt-5 pt-5 text-center'><h3 class='text-muted'>Category not found.</h3><a href='categories.php' class='btn btn-outline-dark mt-3 rounded-0'>Go Back</a></div>";
    include 'includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE category_id = ? ORDER BY id DESC");
$stmt->execute([$id]);
$posts = $stmt->fetchAll();
?>

<div class="container mt-5 pt-4 mb-5">
   
    <div class="text-center mb-5 pb-3">
        <h1 class="display-4 fw-bold" style="color: var(--navy);"><?= htmlspecialchars($category['name']) ?></h1>
        <p class="lead text-muted mt-3"><?= htmlspecialchars($category['description']) ?></p>
        <hr class="w-25 mx-auto text-muted opacity-25">
    </div>

   
    <div class="row">
        <?php if($posts): ?>
            <?php foreach($posts as $post): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border border-light shadow-sm">
                        <img src="uploads/<?= !empty($post['image']) ? htmlspecialchars($post['image']) : 'default.jpg' ?>" class="card-img-top" style="height: 220px; object-fit: cover;" alt="<?= htmlspecialchars($post['title']) ?>">
                        <div class="card-body p-4 d-flex flex-column">
                            <h4 class="card-title fw-bold mb-3" style="font-size: 1.3rem; color: var(--navy);">
                                <?= htmlspecialchars($post['title']) ?>
                            </h4>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= htmlspecialchars(substr($post['content'], 0, 80)) ?>...
                            </p>
                            <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-outline-dark mt-3 rounded-0 px-4 py-2" style="font-size: 0.85rem; letter-spacing: 1px;">READ MORE</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h4 class="text-muted mb-4">No places added to this category yet.</h4>
                <a href="categories.php" class="btn btn-outline-dark rounded-0">Browse Other Categories</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>