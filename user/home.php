<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

    <!-- Search Bar (Now Sticky) -->
    <div class="search-container" id="searchContainer">
        <div class="search-bar">
            <input type="text" class="search-input" placeholder="Search for pet products, toys, food..." id="searchInput">
            <button class="search-btn" id="searchBtn">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <h1 class="page-title">Welcome to Pawsitive Vibes</h1>
        <p class="page-subtitle">Discover premium pet products that bring joy to your furry friends and create pawsitive moments every day.</p>
        
        <!-- Categories Section -->
        <section class="categories-section">
            <h2 class="section-title">Shop by Category</h2>
            <div class="categories-container">
                <div class="categories-grid" id="categoriesGrid">
                    <!-- Categories will be dynamically added by JS -->
                </div>
            </div>
        </section>
        
        <!-- Enhanced Donation Banner -->
        <section class="donation-section">
            <div class="donation-icon">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <div class="donation-content">
                <h3>Support Animal Welfare</h3>
                <p>Help us provide care and shelter for abandoned and rescued animals. Your donation makes a difference.</p>
                <button class="btn-donate" onclick="window.location.href='donation.php'">
                    <i class="fas fa-heart"></i> Donate Now
                </button>
            </div>
        </section>
        
        <!-- Featured Products Section -->
        <section class="featured-section">
            <h2 class="section-title">Featured Products</h2>
            <div class="featured-products" id="featuredProductsGrid">
                <!-- Featured products will be dynamically added by JS -->
            </div>
        </section>
        
        <!-- All Products Section -->
        <section class="all-products-section">
            <h2 class="section-title">All Products</h2>
            <div class="products-grid" id="productsGrid">
                <!-- All products will be dynamically added by JS -->
            </div>
        </section>
    </div>

    <!-- Link to your external JS file -->
    <script src="js/script.js"></script>

<?php include('../includes/footer.php'); ?>