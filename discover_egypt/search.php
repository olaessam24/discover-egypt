<?php 
require_once 'config/database.php';
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// take search word
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// work searching for word
$posts = [];
if(!empty($q)) {
    $stmt = $pdo->prepare("SELECT posts.*, categories.name AS cat_name FROM posts JOIN categories ON posts.category_id = categories.id WHERE posts.title LIKE ? OR posts.content LIKE ? ORDER BY posts.id DESC");
    $stmt->execute(["%$q%", "%$q%"]);
    $posts = $stmt->fetchAll();
}
?>

<div class="container mt-5 pt-4 mb-5">
    <div class="text-center mb-5 pb-3">
        <h1 class="display-5 fw-bold" style="color: var(--navy);">Search Results</h1>
        <?php if(!empty($q)): ?>
            <p class="lead text-muted mt-2">Showing results for: "<strong><?= htmlspecialchars($q) ?></strong>"</p>
        <?php endif; ?>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <!-- form to work too search to modify for search word-->
            <form action="search.php" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control rounded-0 me-2" value="<?= htmlspecialchars($q) ?>" placeholder="Search destinations..." required>
                <button type="submit" class="btn btn-dark rounded-0 px-4">SEARCH</button>
            </form>
        </div>
    </div>

    <div class="row">
        <?php if($posts): ?>
            <?php foreach($posts as $post): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border border-light shadow-sm">
                        <img src="uploads/<?= !empty($post['image']) ? htmlspecialchars($post['image']) : 'default.jpg' ?>" class="card-img-top" style="height: 220px; object-fit: cover;" alt="<?= htmlspecialchars($post['title']) ?>">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="text-uppercase fw-bold mb-2" style="color: var(--gold); font-size: 0.8rem; letter-spacing: 1px;">
                                <?= htmlspecialchars($post['cat_name']) ?>
                            </span>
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
            <?php if(!empty($q)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-magnifying-glass fa-3x text-muted mb-3 opacity-50"></i>
                    <h4 class="text-muted">No results found for "<?= htmlspecialchars($q) ?>".</h4>
                    <p class="text-muted">Try searching with different keywords.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>