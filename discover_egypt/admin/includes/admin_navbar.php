<div class="sidebar">
    <a href="index.php" class="sidebar-brand">
        DISCOVER<span style="color: #cda34f;">EGYPT</span>
    </a>
    <div class="mt-3">
        <a href="index.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
        <a href="categories.php"><i class="fa-solid fa-list me-2"></i> Manage Categories</a>
        <a href="posts.php"><i class="fa-solid fa-map-location-dot me-2"></i> Manage Posts</a>
        <a href="comments.php"><i class="fa-solid fa-comments me-2"></i> Manage Comments</a>
        <hr class="border-secondary mx-3 my-3">
        <a href="../index.php" target="_blank"><i class="fa-solid fa-globe me-2"></i> View Website</a>
        <a href="logout.php" style="color: #ff6b6b;"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="top-bar">
        <h5 class="mb-0 fw-bold" style="color: #1a2b3c;">Dashboard</h5>
        <div class="d-flex align-items-center">
            <span class="me-3 text-muted small">Welcome, <strong><?= $_SESSION['admin_username'] ?? 'Admin' ?></strong></span>
            <i class="fa-solid fa-circle-user fa-2x" style="color: #cda34f;"></i>
        </div>
    </div>