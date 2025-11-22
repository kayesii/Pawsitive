<?php
// Get the current file name (e.g., 'home.php') to set the active class
$activePage = basename($_SERVER['PHP_SELF']);
?>

<nav class="glass-navbar">
    <!-- Logo Section -->
    <div class="nav-logo">
        <img src="../assets/icons/logo.png" alt="Pawsitive Vibes Logo" class="logo-img">
        <span>Pawsitive Vibes</span>
    </div>
    
    <!-- Desktop Navigation Links -->
    <ul class="nav-links">
        <li>
            <a href="home.php" class="<?= ($activePage == 'home.php') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> <span>Home</span>
            </a>
        </li>
        <li>
            <a href="favorites.php" class="<?= ($activePage == 'favorites.php') ? 'active' : ''; ?>">
                <i class="fas fa-heart"></i> <span>Favorites</span>
            </a>
        </li>
        <li>
            <a href="donation.php" class="<?= ($activePage == 'donation.php') ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-usd"></i> <span>Donate</span>
            </a>
        </li>
        <li>
            <a href="cart.php" class="<?= ($activePage == 'cart.php') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> <span>Cart</span>
            </a>
        </li>
        <li>
            <a href="profile.php" class="<?= ($activePage == 'profile.php') ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> <span>Profile</span>
            </a>
        </li>
    </ul>
</nav>