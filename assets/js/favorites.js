/**
 * ============================================
 * PAWSITIVE VIBES - FAVORITES PAGE SCRIPT
 * ============================================
 */

// =========================================
// DATA - Sample Products
// =========================================

const allProducts = [
    { id: 1, name: "Premium Dog Food", price: 34.99, icon: "fas fa-bone", category: "Dog Food", description: "Nutritionally balanced food for all dog breeds." },
    { id: 2, name: "Cat Scratching Post", price: 42.99, icon: "fas fa-cat", category: "Cat Food", description: "Durable scratching post to keep your cat's claws healthy." },
    { id: 3, name: "Pet Carrier", price: 59.99, icon: "fas fa-suitcase", category: "Accessories", description: "Comfortable and secure carrier for safe pet transportation." },
    { id: 4, name: "Interactive Toy", price: 18.99, icon: "fas fa-gamepad", category: "Toys", description: "Engaging toy that stimulates your pet's mind." },
    { id: 5, name: "Comfy Pet Bed", price: 49.99, icon: "fas fa-bed", category: "Beds", description: "Orthopedic pet bed with memory foam for ultimate comfort." },
    { id: 6, name: "Automatic Feeder", price: 64.99, icon: "fas fa-utensils", category: "Accessories", description: "Programmable automatic feeder with portion control." },
    { id: 7, name: "Pet GPS Tracker", price: 89.99, icon: "fas fa-map-marker-alt", category: "Accessories", description: "Real-time GPS tracking for your pet's safety." },
    { id: 8, name: "Organic Cat Treats", price: 12.99, icon: "fas fa-cookie", category: "Treats", description: "All-natural, grain-free treats that cats love." },
    { id: 9, name: "Dog Training Treats", price: 15.99, icon: "fas fa-cookie", category: "Treats", description: "Healthy training rewards for your dog." },
    { id: 10, name: "Pet Vitamins", price: 24.99, icon: "fas fa-pills", category: "Health Care", description: "Essential vitamins for your pet's health." }
];

// =========================================
// STATE VARIABLES
// =========================================

let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let allFavoriteProducts = [];
let filteredFavorites = [];
let isLoading = true;

// =========================================
// INITIALIZATION
// =========================================

document.addEventListener('DOMContentLoaded', function() {
    initializeFavorites();
    setupSearchFunctionality();
    setupScrollEffects();
    updateCartBadge();
    console.log('❤️ Favorites Page Loaded!');
});

function initializeFavorites() {
    // Simulate loading delay
    setTimeout(() => {
        isLoading = false;
        loadFavoriteProducts();
        renderFavorites();
    }, 500);
}

// =========================================
// LOAD & RENDER FUNCTIONS
// =========================================

function loadFavoriteProducts() {
    allFavoriteProducts = allProducts.filter(p => favorites.includes(p.id));
    filteredFavorites = [...allFavoriteProducts];
    updateFavoritesCount();
}

function renderFavorites(productsToRender = filteredFavorites) {
    const content = document.getElementById('favoritesContent');
    const loadingSkeleton = document.getElementById('loadingSkeleton');
    
    if (loadingSkeleton) {
        loadingSkeleton.style.display = 'none';
    }
    
    if (productsToRender.length === 0) {
        if (allFavoriteProducts.length === 0) {
            // No favorites at all
            content.innerHTML = `
                <div class="empty-favorites">
                    <div class="empty-favorites-icon">
                        <i class="fas fa-heart-broken"></i>
                    </div>
                    <h3>No Favorites Yet</h3>
                    <p>Start adding products to your favorites and they'll appear here!</p>
                    <a href="home.php" class="btn-start-shopping">
                        <i class="fas fa-shopping-bag"></i>
                        Start Shopping
                    </a>
                </div>
            `;
        } else {
            // Search returned no results
            content.innerHTML = `
                <div class="empty-favorites">
                    <div class="empty-favorites-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>No Results Found</h3>
                    <p>Try searching with different keywords</p>
                </div>
            `;
        }
        return;
    }
    
    let html = '<div class="favorites-grid">';
    productsToRender.forEach((product, index) => {
        html += `
            <div class="favorite-product-card" style="animation-delay: ${index * 0.05}s">
                <div class="favorite-badge">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="favorite-product-image">
                    <i class="${product.icon}"></i>
                </div>
                <div class="favorite-product-info">
                    <h3 class="favorite-product-name">${product.name}</h3>
                    <span class="favorite-product-category">${product.category}</span>
                    <div class="favorite-product-price">$${product.price.toFixed(2)}</div>
                    <div class="favorite-actions">
                        <button class="btn-add-to-cart" onclick="addToCart(${product.id})">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                        <button class="btn-remove-favorite" onclick="removeFavorite(${product.id})" title="Remove from favorites">
                            <i class="fas fa-heart-broken"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    html += '</div>';
    
    content.innerHTML = html;
}

// =========================================
// FAVORITES MANAGEMENT
// =========================================

function removeFavorite(productId) {
    const product = allProducts.find(p => p.id === productId);
    
    favorites = favorites.filter(id => id !== productId);
    localStorage.setItem('favorites', JSON.stringify(favorites));
    
    loadFavoriteProducts();
    renderFavorites();
    
    showNotification(`${product.name} removed from favorites`, 'warning');
}

function updateFavoritesCount() {
    const countText = document.getElementById('countText');
    const count = allFavoriteProducts.length;
    
    if (countText) {
        countText.textContent = count === 1 ? '1 favorite' : `${count} favorites`;
    }
}

// =========================================
// CART FUNCTIONS
// =========================================

function addToCart(productId) {
    const product = allProducts.find(p => p.id === productId);
    if (!product) return;
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity = (existingItem.quantity || 1) + 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
    showNotification(`${product.name} added to cart! 🛒`, 'success');
}

function updateCartBadge() {
    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    
    const cartBadge = document.getElementById('cartBadge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
    
    const mobileCartBadge = document.getElementById('mobileCartBadge');
    if (mobileCartBadge) {
        mobileCartBadge.textContent = totalItems;
        mobileCartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
}

// =========================================
// SEARCH FUNCTIONALITY
// =========================================

function setupSearchFunctionality() {
    const searchInput = document.getElementById('favoritesSearchInput');
    const searchBtn = document.getElementById('favoritesSearchBtn');
    
    if (!searchInput || !searchBtn) return;
    
    const performSearch = () => {
        const query = searchInput.value.toLowerCase().trim();
        
        if (!query) {
            filteredFavorites = [...allFavoriteProducts];
        } else {
            filteredFavorites = allFavoriteProducts.filter(product =>
                product.name.toLowerCase().includes(query) ||
                product.description.toLowerCase().includes(query) ||
                product.category.toLowerCase().includes(query)
            );
        }
        
        renderFavorites(filteredFavorites);
    };
    
    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') performSearch();
    });
    searchInput.addEventListener('input', debounce(performSearch, 300));
}

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

// =========================================
// SCROLL EFFECTS
// =========================================

function setupScrollEffects() {
    const searchContainer = document.getElementById('favoritesSearchContainer');
    let ticking = false;
    
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                const scrolled = window.scrollY > 50;
                if (searchContainer) {
                    searchContainer.classList.toggle('scrolled', scrolled);
                }
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
}

// =========================================
// UI HELPER FUNCTIONS
// =========================================

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        ${message}
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.4s ease forwards';
        setTimeout(() => notification.remove(), 400);
    }, 2500);
}

// =========================================
// ANIMATION STYLES
// =========================================

const styleSheet = document.createElement('style');
styleSheet.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100px);
        }
    }
    
    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }
        100% {
            background-position: 1000px 0;
        }
    }
    
    .skeleton-card {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 1000px 100%;
        animation: shimmer 2s infinite;
    }
    
    .notification {
        position: fixed;
        top: 100px;
        right: 30px;
        background: linear-gradient(135deg, var(--primary-violet), var(--vibrant-violet));
        color: white;
        padding: 16px 24px;
        border-radius: 50px;
        box-shadow: 0 10px 30px rgba(138, 43, 226, 0.4);
        z-index: 10000;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notification i {
        font-size: 1.2rem;
    }
    
    .notification-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }
    
    .notification-warning {
        background: linear-gradient(135deg, #f39c12, #f1c40f);
    }
    
    .favorite-product-card {
        animation: fadeInUp 0.4s ease forwards;
        opacity: 0;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(styleSheet);

