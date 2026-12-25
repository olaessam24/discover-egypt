<?php 
require_once 'config/database.php';
include 'includes/header.php'; 
include 'includes/navbar.php'; 

$stmt = $pdo->query("SELECT posts.*, categories.name AS cat_name FROM posts JOIN categories ON posts.category_id = categories.id ORDER BY posts.id DESC LIMIT 3");
$posts = $stmt->fetchAll();
?>

<!-- 1. Hero Section -->
<div class="hero-section d-flex align-items-center justify-content-center text-center">
    <div class="container" style="position: relative; z-index: 2;">
        <h1 class="display-3 fw-bold text-white mb-3" style="font-family: 'Playfair Display', serif;">Welcome to Discover Egypt</h1>
        <p class="lead text-white-50 mb-4" style="font-size: 1.2rem;">Explore the timeless wonders and hidden treasures of the land of the Pharaohs.</p>
        <a href="categories.php" class="btn btn-outline-light rounded-0 px-5 py-2 mt-2" style="letter-spacing: 1px;">EXPLORE DESTINATIONS</a>
    </div>
</div>

<!-- 2. Top Destinations Section -->
<div class="container mt-5 pt-4 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--navy); font-family: 'Playfair Display', serif; font-size: 2.5rem;">Top Destinations</h2>
        <div style="width: 60px; height: 3px; background-color: var(--gold); margin: 15px auto;"></div>
    </div>

    <div class="row g-4">
        <?php if($posts): ?>
            <?php foreach($posts as $post): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div style="height: 250px; overflow: hidden;">
                            <img src="uploads/<?= !empty($post['image']) ? htmlspecialchars($post['image']) : 'default.jpg' ?>" class="card-img-top w-100 h-100" style="object-fit: cover; transition: transform 0.4s;" alt="<?= htmlspecialchars($post['title']) ?>">
                        </div>
                        <div class="card-body text-center p-4 d-flex flex-column bg-white">
                            <small class="text-uppercase fw-bold mb-2" style="color: var(--gold); letter-spacing: 1px; font-size: 0.75rem;">
                                <?= htmlspecialchars($post['cat_name']) ?>
                            </small>
                            <h4 class="card-title fw-bold mb-3" style="font-size: 1.3rem; color: var(--navy);">
                                <?= htmlspecialchars($post['title']) ?>
                            </h4>
                            <p class="card-text text-muted small flex-grow-1" style="line-height: 1.6;">
                                <?= htmlspecialchars(substr($post['content'], 0, 80)) ?>...
                            </p>
                            <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-outline-dark mt-3 rounded-0 px-4 py-2" style="font-size: 0.8rem; letter-spacing: 1px;">READ MORE</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5"><p class="text-muted">No destinations available yet.</p></div>
        <?php endif; ?>
    </div>
</div>

<!-- 3. Why Choose Us Section -->
<div class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-map-location-dot fa-3x mb-3" style="color: var(--gold);"></i>
                <h4 class="fw-bold" style="color: var(--navy);">Expert Guides</h4>
                <p class="text-muted small px-4">Our local experts provide deep insights into Egypt's rich history and culture.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-shield-halved fa-3x mb-3" style="color: var(--gold);"></i>
                <h4 class="fw-bold" style="color: var(--navy);">Safe & Secure</h4>
                <p class="text-muted small px-4">We prioritize your safety with trusted partners and well-planned itineraries.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fa-solid fa-heart fa-3x mb-3" style="color: var(--gold);"></i>
                <h4 class="fw-bold" style="color: var(--navy);">Memorable Experiences</h4>
                <p class="text-muted small px-4">From the Pyramids to the Red Sea, we create memories that last a lifetime.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. Testimonials Section -->
<div class="container py-5 mt-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: var(--navy); font-family: 'Playfair Display', serif; font-size: 2.5rem;">What Our Visitors Say</h2>
        <div style="width: 60px; height: 3px; background-color: var(--gold); margin: 15px auto;"></div>
    </div>
    
    <div class="row g-4 justify-content-center">
       <!-- testimonial 1 -->
        <div class="col-md-5">
            <div class="card border border-light shadow-sm p-4 h-100" style="border-radius: 8px;">
                <div class="mb-3" style="color: var(--gold);">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-muted fst-italic mb-4">"An absolutely breathtaking experience! The Pyramids were stunning, and our guide made history come alive."</p>
                <div class="d-flex align-items-center mt-auto">
                    <i class="fa-solid fa-circle-user fa-2x text-muted me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-0" style="color: var(--navy);">Sarah Johnson</h6>
                        <small class="text-muted">Tourist from USA</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- testimonial 2 -->
        <div class="col-md-5">
            <div class="card border border-light shadow-sm p-4 h-100" style="border-radius: 8px;">
                <div class="mb-3" style="color: var(--gold);">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-muted fst-italic mb-4">"The Red Sea diving was out of this world! This portal helped me discover amazing coastal spots I never knew existed."</p>
                <div class="d-flex align-items-center mt-auto">
                    <i class="fa-solid fa-circle-user fa-2x text-muted me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-0" style="color: var(--navy);">Liam Smith</h6>
                        <small class="text-muted">Tourist from UK</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>