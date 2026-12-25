<?php 
// get this page to be active
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<nav class="navbar navbar-expand-lg bg-white custom-navbar">
    <div class="container">
        <a class="navbar-brand brand-text" href="index.php">
            <i class="fa-solid fa-earth-africa me-2"></i>DISCOVER<span>EGYPT</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'categories.php' || $current_page == 'category.php') ? 'active' : '' ?>" href="categories.php">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>
                
                <!-- Search (Hidden on Mobile) -->
                <li class="nav-item ms-lg-4 mt-3 mt-lg-0 d-none d-lg-flex align-items-center">
                    <form action="search.php" method="GET" class="d-flex">
                        <input type="text" name="q" class="nav-search-input me-2" placeholder="Search..." required>
                        <button type="submit" class="nav-search-btn btn-sm" title="Search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </li>
                
            </ul>
        </div>
    </div>
</nav>