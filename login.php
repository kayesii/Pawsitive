
<?php
session_start();

// LOGIC: If user is already logged in, send them to Home immediately.
if(isset($_SESSION['auth'])) {
    header("Location: user/home.php");
    exit(0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawsitive Vibes | Pet Shop Login</title>
    <!-- FIX: Relative path to assets -->
    <link rel="icon" type="image/png" href="assets/icons/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FIX: Linked to your main style.css -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation Bar (Simplified for Login) -->
    <nav class="glass-navbar">
        <div class="nav-logo">
            <img src="assets/icons/logo.png" alt="Pawsitive Vibes Logo" class="logo-img">
            <span>Pawsitive Vibes</span>
        </div>
    </nav>
    
    <!-- Background Animations -->
    <div class="floating-pet" style="top: 10%; left: 5%; font-size: 40px; color: var(--primary-violet);"><i class="fas fa-paw"></i></div>
    <div class="floating-pet" style="top: 70%; right: 8%; font-size: 35px; color: var(--yellow); animation-delay: 3s;"><i class="fas fa-dog"></i></div>
    <div class="floating-pet" style="bottom: 20%; left: 15%; font-size: 30px; color: var(--light-violet); animation-delay: 6s;"><i class="fas fa-cat"></i></div>
    <div class="floating-pet" style="top: 20%; right: 15%; font-size: 45px; color: var(--primary-violet); animation-delay: 9s;"><i class="fas fa-bone"></i></div>
    
    <div class="particles" id="particles"></div>
    
    <div class="main-content login-layout">
        <div class="login-container">
            <div class="logo">
                <h1>Pawsitive Vibes</h1>
                <p>Your Pet's Happy Place</p>
            </div>
            
            <div class="pet-icons">
                <div class="pet-icon" data-pet="paw"><i class="fas fa-paw"></i></div>
                <div class="pet-icon" data-pet="dog"><i class="fas fa-dog"></i></div>
                <div class="pet-icon" data-pet="cat"><i class="fas fa-cat"></i></div>
                <div class="pet-icon" data-pet="bone"><i class="fas fa-bone"></i></div>
            </div>
            
            <!-- FIX: Pointing to the actions folder -->
            <form id="loginForm" action="actions/login_code.php" method="POST">
                <div class="input-group">
                    <input type="text" id="username" name="username" class="input-field" placeholder=" " required>
                    <label for="username" class="input-label">Username</label>
                </div>
                
                <div class="input-group">
                    <input type="password" id="password" name="password" class="input-field" placeholder=" " required>
                    <label for="password" class="input-label">Password</label>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
                
                <div class="options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>
                
                <button type="submit" name="login_btn" class="login-btn">Login</button>
            </form>
            
            <div class="divider">or continue with</div>
            
            <div class="social-login">
                <div class="social-btn google">
                    <i class="fab fa-google"></i>
                </div>
            </div>
            
            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign up now</a>
            </div>
        </div>
    </div>

    <!-- Footer HTML Hardcoded here because path is different than includes/footer.php -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <img src="assets/icons/logo.png" alt="Pawsitive Vibes Logo" class="footer-logo-img">
                <span>Pawsitive Vibes</span>
            </div>
            <p class="copyright">© 2023 Pawsitive Vibes. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Javascript specific to Login
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const petIcons = document.querySelectorAll('.pet-icon');
            
            createParticles();
            
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
            
            petIcons.forEach(icon => {
                icon.addEventListener('click', function() {
                    this.classList.toggle('active');
                });
            });
            
            function createParticles() {
                const particlesContainer = document.getElementById('particles');
                const particleCount = 20;
                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.classList.add('particle');
                    if (Math.random() > 0.7) {
                        particle.classList.add('yellow-particle');
                        particle.style.backgroundColor = 'rgba(249, 223, 113, 0.6)';
                    } else {
                        particle.style.backgroundColor = 'rgba(138, 43, 226, 0.4)';
                    }
                    particle.style.width = Math.random() * 6 + 2 + 'px';
                    particle.style.height = particle.style.width;
                    particle.style.left = Math.random() * 100 + '%';
                    particle.style.animationDuration = Math.random() * 10 + 5 + 's';
                    particle.style.animationDelay = Math.random() * 5 + 's';
                    particlesContainer.appendChild(particle);
                }
            }
        });
    </script>
</body>
</html>