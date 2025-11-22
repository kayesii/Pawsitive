<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

<div class="container">
    <!-- Favorites Header -->
    <div class="favorites-header">
        <div class="favorites-header-icon">
            <i class="fas fa-heart"></i>
        </div>
        <h1 class="favorites-title">Your Favorites</h1>
        <p class="favorites-subtitle">All your loved pet products in one place. Easy to find, easy to shop!</p>
        <div class="favorites-count" id="favoritesCount">
            <i class="fas fa-heart"></i>
            <span id="countText">0 favorites</span>
        </div>
    </div>

    <!-- Sticky Search Bar -->
    <div class="favorites-search-container" id="favoritesSearchContainer">
        <div class="favorites-search-wrapper">
            <div class="favorites-search-bar">
                <input 
                    type="text" 
                    class="favorites-search-input" 
                    id="favoritesSearchInput" 
                    placeholder="Search your favorite products..."
                >
                <button class="favorites-search-btn" id="favoritesSearchBtn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Favorites Content -->
    <div id="favoritesContent">
        <!-- Loading skeleton -->
        <div class="favorites-loading" id="loadingSkeleton">
            <div class="skeleton-card"></div>
            <div class="skeleton-card"></div>
            <div class="skeleton-card"></div>
        </div>
    </div>
</div>

<script src="../assets/js/favorites.js"></script>

<?php include('../includes/footer.php'); ?>