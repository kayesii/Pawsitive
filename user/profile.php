<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

<div class="profile-page">
    <div class="container">
        <h1 class="page-title">My Profile</h1>
        
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-icon">
                <i class="fas fa-user"></i>
            </div>
            <div class="profile-info">
                <h2 class="profile-name" id="profileName">Alex Johnson</h2>
                <p class="profile-email" id="profileEmail">alex.johnson@example.com</p>
                <button class="edit-profile-btn" id="editProfileBtn">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card" id="ordersCard">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-number" id="ordersCount">12</div>
                    <div class="stat-label">Orders Made</div>
                </div>
                <div class="stat-card" id="unclaimedCard">
                    <div class="stat-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="stat-number" id="unclaimedCount">2</div>
                    <div class="stat-label">Unclaimed</div>
                </div>
                <div class="stat-card" id="favoritesCard">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-number" id="favoritesCount">8</div>
                    <div class="stat-label">Favorites</div>
                </div>
            </div>
        </div>

        <!-- Profile List Section -->
        <div class="profile-list-section">
            <h2 class="section-title">Account Settings</h2>
            <div class="profile-list">
                <a href="unclaimed-orders.php" class="list-item" id="unclaimedOrdersItem">
                    <div class="list-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="list-content">
                        <div class="list-title">View Unclaimed Orders</div>
                        <div class="list-description">Check your pending orders and pickup status</div>
                    </div>
                    <div class="list-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="order-history.php" class="list-item" id="orderHistoryItem">
                    <div class="list-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="list-content">
                        <div class="list-title">View Order History</div>
                        <div class="list-description">See all your past purchases and order details</div>
                    </div>
                    <div class="list-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="my-reviews.php" class="list-item" id="reviewsItem">
                    <div class="list-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="list-content">
                        <div class="list-title">View Reviews</div>
                        <div class="list-description">See all reviews you've written for products</div>
                    </div>
                    <div class="list-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="#" class="list-item" id="changePasswordItem">
                    <div class="list-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="list-content">
                        <div class="list-title">Change Password</div>
                        <div class="list-description">Update your account password for security</div>
                    </div>
                    <div class="list-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="#" class="list-item danger" id="signOutItem">
                    <div class="list-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="list-content">
                        <div class="list-title">Sign Out</div>
                        <div class="list-description">Securely sign out of your account</div>
                    </div>
                    <div class="list-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal-overlay" id="editProfileModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Edit Profile</h3>
                <button class="close-modal" id="closeEditProfileModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="editName" class="form-control" value="Alex Johnson">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="editEmail" class="form-control" value="alex.johnson@example.com">
                </div>
                <button class="btn btn-primary btn-block" id="saveProfileBtn">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal-overlay" id="changePasswordModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Change Password</h3>
                <button class="close-modal" id="closePasswordModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" id="currentPassword" class="form-control" placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" id="newPassword" class="form-control" placeholder="Enter new password">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm new password">
                </div>
                <button class="btn btn-primary btn-block" id="savePasswordBtn">
                    <i class="fas fa-lock"></i> Update Password
                </button>
            </div>
        </div>
    </div>

    <!-- Sign Out Confirmation Modal -->
    <div class="modal-overlay" id="signOutModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Sign Out</h3>
                <button class="close-modal" id="closeSignOutModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" style="text-align: center;">
                <div style="font-size: 4rem; color: var(--primary-violet); margin-bottom: 20px;">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <p style="font-size: 1.1rem; color: var(--dark-gray); margin-bottom: 25px;">
                    Are you sure you want to sign out?
                </p>
                <div style="display: flex; gap: 15px;">
                    <button class="btn btn-secondary btn-block" id="cancelSignOut">Cancel</button>
                    <button class="btn btn-primary btn-block" id="confirmSignOut" style="background: #ff4757;">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>    

    <script>
        // =========================================
        // PROFILE PAGE SCRIPT
        // =========================================

        // Elements
        const editProfileBtn = document.getElementById('editProfileBtn');
        const editProfileModal = document.getElementById('editProfileModal');
        const closeEditProfileModal = document.getElementById('closeEditProfileModal');
        const saveProfileBtn = document.getElementById('saveProfileBtn');

        const changePasswordItem = document.getElementById('changePasswordItem');
        const changePasswordModal = document.getElementById('changePasswordModal');
        const closePasswordModal = document.getElementById('closePasswordModal');
        const savePasswordBtn = document.getElementById('savePasswordBtn');

        const signOutItem = document.getElementById('signOutItem');
        const signOutModal = document.getElementById('signOutModal');
        const closeSignOutModal = document.getElementById('closeSignOutModal');
        const cancelSignOut = document.getElementById('cancelSignOut');
        const confirmSignOut = document.getElementById('confirmSignOut');

        // Profile Data
        let profileData = {
            name: "Alex Johnson",
            email: "alex.johnson@example.com"
        };

        // Update favorites count from localStorage
        function updateFavoritesCount() {
            const favorites = JSON.parse(localStorage.getItem('favorites')) || [];
            const favoritesCount = document.getElementById('favoritesCount');
            if (favoritesCount) {
                favoritesCount.textContent = favorites.length;
            }
        }

        // Initialize counts
        updateFavoritesCount();

        // =========================================
        // EDIT PROFILE MODAL
        // =========================================
        editProfileBtn.addEventListener('click', () => {
            editProfileModal.classList.add('active');
            document.getElementById('editName').value = profileData.name;
            document.getElementById('editEmail').value = profileData.email;
        });

        closeEditProfileModal.addEventListener('click', () => {
            editProfileModal.classList.remove('active');
        });

        saveProfileBtn.addEventListener('click', function() {
            const newName = document.getElementById('editName').value.trim();
            const newEmail = document.getElementById('editEmail').value.trim();

            if (!newName || !newEmail) {
                showNotification('Please fill in all fields', 'error');
                return;
            }

            profileData.name = newName;
            profileData.email = newEmail;
            document.getElementById('profileName').textContent = profileData.name;
            document.getElementById('profileEmail').textContent = profileData.email;
            editProfileModal.classList.remove('active');
            showNotification('Profile updated successfully! ✓', 'success');
        });

        // =========================================
        // CHANGE PASSWORD MODAL
        // =========================================
        changePasswordItem.addEventListener('click', (e) => {
            e.preventDefault();
            changePasswordModal.classList.add('active');
        });

        closePasswordModal.addEventListener('click', () => {
            changePasswordModal.classList.remove('active');
            clearPasswordFields();
        });

        savePasswordBtn.addEventListener('click', function() {
            const currentPass = document.getElementById('currentPassword').value;
            const newPass = document.getElementById('newPassword').value;
            const confirmPass = document.getElementById('confirmPassword').value;

            if (!currentPass || !newPass || !confirmPass) {
                showNotification('Please fill in all fields', 'error');
                return;
            }

            if (newPass !== confirmPass) {
                showNotification('New passwords do not match', 'error');
                return;
            }

            if (newPass.length < 6) {
                showNotification('Password must be at least 6 characters', 'error');
                return;
            }

            // Here you would typically send to server
            changePasswordModal.classList.remove('active');
            clearPasswordFields();
            showNotification('Password updated successfully! 🔒', 'success');
        });

        function clearPasswordFields() {
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
        }

        // =========================================
        // SIGN OUT MODAL
        // =========================================
        signOutItem.addEventListener('click', (e) => {
            e.preventDefault();
            signOutModal.classList.add('active');
        });

        closeSignOutModal.addEventListener('click', () => {
            signOutModal.classList.remove('active');
        });

        cancelSignOut.addEventListener('click', () => {
            signOutModal.classList.remove('active');
        });

        confirmSignOut.addEventListener('click', () => {
            showNotification('Signing out...', 'success');
            setTimeout(() => {
                window.location.href = '../logout.php';
            }, 1000);
        });

        // =========================================
        // CLOSE MODALS ON OVERLAY CLICK
        // =========================================
        window.addEventListener('click', function(event) {
            if (event.target === editProfileModal) {
                editProfileModal.classList.remove('active');
            }
            if (event.target === changePasswordModal) {
                changePasswordModal.classList.remove('active');
                clearPasswordFields();
            }
            if (event.target === signOutModal) {
                signOutModal.classList.remove('active');
            }
        });

        // =========================================
        // STAT CARDS CLICK HANDLERS
        // =========================================
        document.getElementById('ordersCard').addEventListener('click', () => {
            window.location.href = 'order-history.php';
        });

        document.getElementById('unclaimedCard').addEventListener('click', () => {
            window.location.href = 'unclaimed-orders.php';
        });

        document.getElementById('favoritesCard').addEventListener('click', () => {
            window.location.href = 'favorites.php';
        });

        // Add cursor pointer to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.style.cursor = 'pointer';
        });

        // =========================================
        // NOTIFICATION FUNCTION
        // =========================================
        function showNotification(message, type = 'success') {
            // Remove existing notifications
            const existingNotif = document.querySelector('.profile-notification');
            if (existingNotif) existingNotif.remove();

            const notification = document.createElement('div');
            notification.className = 'profile-notification';
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 30px;
                padding: 16px 24px;
                border-radius: 50px;
                color: white;
                font-weight: 600;
                font-family: 'Poppins', sans-serif;
                z-index: 10000;
                animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                background: ${type === 'success' 
                    ? 'linear-gradient(135deg, #8a2be2, #7b68ee)' 
                    : 'linear-gradient(135deg, #ff4757, #ff6b7a)'};
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.4s ease forwards';
                setTimeout(() => notification.remove(), 400);
            }, 2500);
        }

        // Add animation keyframes if not already present
        if (!document.getElementById('profileAnimations')) {
            const style = document.createElement('style');
            style.id = 'profileAnimations';
            style.textContent = `
                @keyframes slideInRight {
                    from { opacity: 0; transform: translateX(100px); }
                    to { opacity: 1; transform: translateX(0); }
                }
                @keyframes slideOutRight {
                    from { opacity: 1; transform: translateX(0); }
                    to { opacity: 0; transform: translateX(100px); }
                }
            `;
            document.head.appendChild(style);
        }
    </script>

<?php include('../includes/footer.php'); ?>