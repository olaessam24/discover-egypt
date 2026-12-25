<?php 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<div class="container mt-5 pt-4 mb-5">
    <div class="row align-items-center">
        
        <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
            <h1 class="display-4 fw-bold mb-4" style="color: var(--navy);">Our Story</h1>
            <p class="lead text-muted mb-4">Discover the beauty and heritage of Egypt through our curated travel experiences.</p>
            <p class="text-secondary" style="line-height: 1.8;">
                Welcome to <strong>Discover Egypt</strong>, your ultimate gateway to the land of the Pharaohs. Our mission is to guide travelers through the mesmerizing landscapes, ancient historical wonders, and vibrant culture of Egypt. 
            </p>
            <p class="text-secondary" style="line-height: 1.8;">
                Whether you are looking to sail down the Nile, explore the bustling streets of Cairo, or relax on the pristine shores of the Red Sea, we provide you with the insights and inspiration you need for an unforgettable journey.
            </p>
            
            <div class="mt-5">
                <a href="categories.php" class="btn btn-outline-dark rounded-0 px-4 py-2" style="letter-spacing: 1px;">EXPLORE DESTINATIONS</a>
            </div>
        </div>
        
       
        <div class="col-lg-6">
           
            <img src="https://images.unsplash.com/photo-1539650116574-8efeb43e2750?q=80&w=1000&auto=format&fit=crop" 
                 class="img-fluid shadow-sm" 
                 style="border-radius: 4px; object-fit: cover; height: 500px; width: 100%;" 
                 alt="Egyptian History">
        </div>
    </div>
</div>


<div class="container mb-5 pb-5">
    <hr class="my-5 text-muted opacity-25">
    <div class="row text-center mt-4">
        <div class="col-md-4 mb-4">
            <i class="fa-solid fa-monument fa-2x mb-3" style="color: var(--gold);"></i>
            <h4 class="fw-bold" style="color: var(--navy);">Rich History</h4>
            <p class="text-muted small px-4">Explore over 7,000 years of history and ancient civilization.</p>
        </div>
        <div class="col-md-4 mb-4">
            <i class="fa-solid fa-umbrella-beach fa-2x mb-3" style="color: var(--gold);"></i>
            <h4 class="fw-bold" style="color: var(--navy);">Breathtaking Nature</h4>
            <p class="text-muted small px-4">From golden deserts to crystal clear blue waters.</p>
        </div>
        <div class="col-md-4 mb-4">
            <i class="fa-solid fa-camera-retro fa-2x mb-3" style="color: var(--gold);"></i>
            <h4 class="fw-bold" style="color: var(--navy);">Unforgettable Memories</h4>
            <p class="text-muted small px-4">Create moments that will last a lifetime.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>