<?php 
require_once 'auth.php'; 
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';


$totalPosts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalComments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
?>

<div class="row mt-4">
    
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100" style="background-color: #1a2b3c; color: white;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-white-50 mb-1 small text-uppercase" style="letter-spacing: 1px;">Total Posts</p>
                    <h2 class="display-4 fw-bold mb-0"><?= $totalPosts ?></h2>
                </div>
                <i class="fa-solid fa-map-location-dot fa-3x" style="color: #cda34f; opacity: 0.8;"></i>
            </div>
            <div class="card-footer border-0 bg-transparent pb-3">
                <a href="posts.php" class="text-white text-decoration-none small">Manage Posts <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    
    
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100" style="background-color: white;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small text-uppercase" style="letter-spacing: 1px;">Categories</p>
                    <h2 class="display-4 fw-bold mb-0" style="color: #1a2b3c;"><?= $totalCategories ?></h2>
                </div>
                <i class="fa-solid fa-list fa-3x text-muted opacity-25"></i>
            </div>
            <div class="card-footer border-0 bg-transparent pb-3">
                <a href="categories.php" class="text-muted text-decoration-none small">Manage Categories <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    
    <!-- كارت التعليقات -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm h-100" style="background-color: white;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small text-uppercase" style="letter-spacing: 1px;">Comments</p>
                    <h2 class="display-4 fw-bold mb-0" style="color: #1a2b3c;"><?= $totalComments ?></h2>
                </div>
                <i class="fa-solid fa-comments fa-3x text-muted opacity-25"></i>
            </div>
            <div class="card-footer border-0 bg-transparent pb-3">
                <a href="comments.php" class="text-muted text-decoration-none small">Manage Comments <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-3">
    <div class="card-body p-4 text-center">
        <h5 class="fw-bold mb-2" style="color: #1a2b3c;">Welcome to your Dashboard!</h5>
        <p class="text-muted small mb-0">From here you can manage all the content of your website, including posts, categories, and user comments.</p>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>