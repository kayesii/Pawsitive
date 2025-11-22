<!-- Main Footer -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <img src="../assets/icons/logo.png" alt="Pawsitive Vibes Logo" class="footer-logo-img">
                <span>Pawsitive Vibes</span>
            </div>
            <ul class="footer-links">
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Shipping Policy</a></li>
                <li><a href="#">Returns</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
            <p class="copyright">© 2023 Pawsitive Vibes. All rights reserved.</p>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Visible only on small screens) -->
    <?php 
    // Re-check active page for the mobile menu
    $activePage = basename($_SERVER['PHP_SELF']); 
    ?>
    <div class="mobile-bottom-nav">
        <a href="home.php" class="mobile-nav-item <?= ($activePage == 'home.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="favorites.php" class="mobile-nav-item <?= ($activePage == 'favorites.php') ? 'active' : ''; ?>">
            <i class="fas fa-heart"></i>
            <span>Favorites</span>
        </a>
        <a href="donation.php" class="mobile-nav-item <?= ($activePage == 'donation.php') ? 'active' : ''; ?>">
            <i class="fas fa-hand-holding-usd"></i>
            <span>Donate</span>
        </a>
        <a href="cart.php" class="mobile-nav-item <?= ($activePage == 'cart.php') ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>Cart</span>
        </a>
        <a href="profile.php" class="mobile-nav-item <?= ($activePage == 'profile.php') ? 'active' : ''; ?>">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
    </div>

    <!-- Link to Global JavaScript -->
    <script src="../assets/js/script.js"></script>

</body>
</html>