<?php 
require_once 'config/database.php';
include 'includes/header.php'; 
include 'includes/navbar.php'; 


$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();
?>

<div class="container mt-5 pt-4 mb-5">
    <div class="text-center mb-5 pb-3">
        <h1 class="display-4 fw-bold" style="color: var(--navy);">Explore Categories</h1>
        <p class="lead text-muted mt-3">Choose your adventure and discover the beauty of Egypt.</p>
    </div>

    <div class="row">
        <?php if($categories): ?>
            <?php foreach($categories as $cat): ?>
                <div class="col-md-6 mb-4">
                    
                    <div class="card h-100 border border-light shadow-sm p-4 text-center">
                        
                        <div class="mb-3">
                            <i class="fa-solid fa-map-location-dot fa-3x" style="color: var(--gold);"></i>
                        </div>
                        
                        <h3 class="fw-bold mb-3" style="color: var(--navy);">
                            <?= htmlspecialchars($cat['name']) ?>
                        </h3>
                        
                        <p class="text-muted mb-4 px-md-4">
                            <?= htmlspecialchars($cat['description']) ?>
                        </p>
                        
                       
                        <div class="mt-auto">
                            <a href="category.php?id=<?= $cat['id'] ?>" class="btn btn-outline-dark rounded-0 px-4 py-2" style="font-size: 0.9rem; letter-spacing: 1px;">VIEW PLACES</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No categories available right now.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>