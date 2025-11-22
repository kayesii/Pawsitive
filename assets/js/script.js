/**
 * ============================================
 * PAWSITIVE VIBES - ENHANCED HOME PAGE SCRIPT
 * ============================================
 */

// =========================================
// DATA - Categories & Products
// =========================================

const categories = [
    { id: 'all', name: "All Products", icon: "fas fa-th-large", count: 0 },
    { id: 1, name: "Dog Food", icon: "fas fa-bone", count: 0 },
    { id: 2, name: "Cat Food", icon: "fas fa-fish", count: 0 },
    { id: 3, name: "Toys", icon: "fas fa-paw", count: 0 },
    { id: 4, name: "Accessories", icon: "fas fa-vest", count: 0 },
    { id: 5, name: "Health Care", icon: "fas fa-shield-alt", count: 0 },
    { id: 6, name: "Beds", icon: "fas fa-bed", count: 0 },
    { id: 7, name: "Treats", icon: "fas fa-cookie", count: 0 }
];

const products = [
    { id: 1, name: "Premium Dog Food", price: 34.99, icon: "fas fa-bone", badge: "Popular", category: "Dog Food", description: "Nutritionally balanced food for all dog breeds.", rating: 4.8 },
    { id: 2, name: "Cat Scratching Post", price: 42.99, icon: "fas fa-cat", category: "Cat Food", description: "Durable scratching post to keep your cat's claws healthy.", rating: 4.5 },
    { id: 3, name: "Pet Carrier", price: 59.99, icon: "fas fa-suitcase", badge: "New", category: "Accessories", description: "Comfortable and secure carrier for safe pet transportation.", rating: 4.7 },
    { id: 4, name: "Interactive Toy", price: 18.99, icon: "fas fa-gamepad", category: "Toys", description: "Engaging toy that stimulates your pet's mind.", rating: 4.6 },
    { id: 5, name: "Comfy Pet Bed", price: 49.99, icon: "fas fa-bed", badge: "Sale", category: "Beds", description: "Orthopedic pet bed with memory foam for ultimate comfort.", rating: 4.9 },
    { id: 6, name: "Automatic Feeder", price: 64.99, icon: "fas fa-utensils", category: "Accessories", description: "Programmable automatic feeder with portion control.", rating: 4.4 },
    { id: 7, name: "Pet GPS Tracker", price: 89.99, icon: "fas fa-map-marker-alt", badge: "Popular", category: "Accessories", description: "Real-time GPS tracking for your pet's safety.", rating: 4.8 },
    { id: 8, name: "Organic Cat Treats", price: 12.99, icon: "fas fa-cookie", category: "Treats", description: "All-natural, grain-free treats that cats love.", rating: 4.7 },
    { id: 9, name: "Dog Training Treats", price: 15.99, icon: "fas fa-cookie", category: "Treats", description: "Healthy training rewards for your dog.", rating: 4.6 },
    { id: 10, name: "Pet Vitamins", price: 24.99, icon: "fas fa-pills", category: "Health Care", description: "Essential vitamins for your pet's health.", rating: 4.5 },
    { id: 11, name: "Dental Care Kit", price: 19.99, icon: "fas fa-tooth", category: "Health Care", description: "Complete dental care solution for pets.", rating: 4.4 },
    { id: 12, name: "Cat Food Bowl Set", price: 29.99, icon: "fas fa-fish", category: "Cat Food", description: "Elevated stainless steel bowl set.", rating: 4.6 },
    { id: 13, name: "Dog Chew Toys", price: 16.99, icon: "fas fa-paw", category: "Toys", description: "Durable chew toys for aggressive chewers.", rating: 4.7 },
    { id: 14, name: "Puppy Food", price: 28.99, icon: "fas fa-bone", category: "Dog Food", description: "Specially formulated for growing puppies.", rating: 4.8 }
];

// =========================================
// STATE VARIABLES
// =========================================

const featuredProducts = products.slice(0, 4);
let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let activeCategory = 'all';
let isAnimating = false;

// =========================================
// INITIALIZATION
// =========================================

document.addEventListener('DOMContentLoaded', function() {
    calculateCategoryCounts();
    renderCategories();
    renderFeaturedProducts();
    renderProducts(products, 'productsGrid');
    setupSearchFunctionality();
    setupScrollEffects();
    createFloatingParticles();
    setupTouchSupport();
    updateCartBadge();
    console.log('🐾 Pawsitive Vibes Loaded!');
});

// =========================================
// CATEGORY FUNCTIONS
// =========================================

function calculateCategoryCounts() {
    categories.forEach(cat => {
        if (cat.id === 'all') {
            cat.count = products.length;
        } else {
            cat.count = products.filter(p => p.category === cat.name).length;
        }
    });
}

function renderCategories() {
    const grid = document.getElementById('categoriesGrid');
    if (!grid) return;
    
    grid.innerHTML = '';
    
    categories.forEach((cat, index) => {
        const isActive = (activeCategory === 'all' && cat.id === 'all') || activeCategory === cat.name;
        
        const card = document.createElement('div');
        card.className = `category-card${isActive ? ' active' : ''}`;
        card.setAttribute('data-category', cat.id === 'all' ? 'all' : cat.name);
        card.style.animationDelay = `${index * 0.08}s`;
        
        card.innerHTML = `
            <i class="${cat.icon} category-icon"></i>
            <h3>${cat.name}</h3>
            <span class="category-count">${cat.count}</span>
            <div class="selection-indicator"></div>
        `;
        
        card.addEventListener('click', function(e) {
            if (isAnimating) return;
            
            const clickedCategory = this.getAttribute('data-category');
            
            // Ripple effect
            createRipple(e, this);
            
            // Filter products
            filterProductsByCategory(clickedCategory);
            
            // Update active state
            document.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            
            // Icon animation
            const icon = this.querySelector('.category-icon');
            icon.style.animation = 'none';
            requestAnimationFrame(() => {
                icon.style.animation = 'iconWiggle 0.6s ease';
            });
        });
        
        grid.appendChild(card);
    });
}

function filterProductsByCategory(category) {
    if (isAnimating) return;
    isAnimating = true;
    activeCategory = category;
    
    const productsGrid = document.getElementById('productsGrid');
    const featuredGrid = document.getElementById('featuredProductsGrid');
    
    // Fade out
    if (productsGrid) {
        productsGrid.style.opacity = '0';
        productsGrid.style.transform = 'translateY(20px)';
    }
    if (featuredGrid) {
        featuredGrid.style.opacity = '0';
        featuredGrid.style.transform = 'translateY(20px)';
    }
    
    setTimeout(() => {
        if (category === 'all') {
            renderFeaturedProducts();
            renderProducts(products, 'productsGrid');
        } else {
            const filtered = products.filter(p => p.category === category);
            const filteredFeatured = featuredProducts.filter(p => p.category === category);
            
            if (filteredFeatured.length > 0) {
                renderFeaturedProducts(filteredFeatured);
            } else {
                renderFeaturedProducts([]);
            }
            renderProducts(filtered, 'productsGrid');
        }
        
        // Fade in
        setTimeout(() => {
            if (productsGrid) {
                productsGrid.style.opacity = '1';
                productsGrid.style.transform = 'translateY(0)';
            }
            if (featuredGrid) {
                featuredGrid.style.opacity = '1';
                featuredGrid.style.transform = 'translateY(0)';
            }
            isAnimating = false;
        }, 50);
    }, 250);
}

// =========================================
// PRODUCT RENDERING FUNCTIONS
// =========================================

function renderFeaturedProducts(arr = featuredProducts) {
    const grid = document.getElementById('featuredProductsGrid');
    if (!grid) return;
    
    if (!arr || arr.length === 0) {
        grid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-gray);">
                <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.4;"></i>
                <h3>No featured products in this category</h3>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = arr.map((product, index) => `
        <div class="featured-product-card" style="animation-delay: ${index * 0.1}s">
            ${product.badge ? `<div class="featured-badge">${product.badge}</div>` : ''}
            <div class="featured-product-image">
                <i class="${product.icon}"></i>
            </div>
            <div class="featured-product-info">
                <h3 class="featured-product-name">${product.name}</h3>
                <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 12px;">${product.description}</p>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span style="color: var(--yellow); font-size: 0.9rem;">${'★'.repeat(Math.floor(product.rating))}${'☆'.repeat(5 - Math.floor(product.rating))}</span>
                    <span style="color: var(--text-gray); font-size: 0.85rem;">(${product.rating})</span>
                </div>
                <div class="featured-product-price">$${product.price.toFixed(2)}</div>
                <div class="featured-product-actions" style="display: flex; gap: 10px; margin-top: 15px;">
                    <button class="featured-action-btn" onclick="addToCart(${product.id})">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button class="action-btn favorite-btn ${favorites.includes(product.id) ? 'active' : ''}" onclick="toggleFavorite(${product.id}, event)">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function renderProducts(arr, gridId) {
    const grid = document.getElementById(gridId);
    if (!grid) return;
    
    if (!arr || arr.length === 0) {
        grid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px; color: var(--text-gray);">
                <i class="fas fa-box-open" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.3;"></i>
                <h3>No products found</h3>
                <p style="margin-top: 10px;">Try a different category</p>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = arr.map((product, index) => `
        <div class="product-card" style="animation-delay: ${index * 0.05}s">
            ${product.badge ? `<div class="highlight-badge">${product.badge}</div>` : ''}
            <div class="product-image">
                <i class="${product.icon}"></i>
            </div>
            <div class="product-info">
                <h3 class="product-name">${product.name}</h3>
                <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                    <span style="color: var(--yellow); font-size: 0.8rem;">${'★'.repeat(Math.floor(product.rating))}${'☆'.repeat(5 - Math.floor(product.rating))}</span>
                    <span style="color: var(--text-gray); font-size: 0.75rem;">(${product.rating})</span>
                </div>
                <div class="product-price">$${product.price.toFixed(2)}</div>
                <div class="product-actions">
                    <button class="action-btn favorite-btn ${favorites.includes(product.id) ? 'active' : ''}" onclick="toggleFavorite(${product.id}, event)">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button class="action-btn cart-btn ${cart.some(item => item.id === product.id) ? 'active' : ''}" onclick="addToCart(${product.id})">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// =========================================
// CART & FAVORITES FUNCTIONS
// =========================================

function toggleFavorite(productId, event) {
    event.stopPropagation();
    const button = event.currentTarget;
    
    if (favorites.includes(productId)) {
        favorites = favorites.filter(id => id !== productId);
        button.classList.remove('active');
    } else {
        favorites.push(productId);
        button.classList.add('active');
        button.style.animation = 'none';
        requestAnimationFrame(() => {
            button.style.animation = 'heartBeat 0.6s ease';
        });
    }
    
    localStorage.setItem('favorites', JSON.stringify(favorites));
}

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity = (existingItem.quantity || 1) + 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
    showNotification(`${product.name} added to cart! 🛒`);
    
    // Update cart button states
    document.querySelectorAll('.cart-btn').forEach(btn => {
        const onclickAttr = btn.getAttribute('onclick');
        if (onclickAttr && onclickAttr.includes(productId)) {
            btn.classList.add('active');
        }
    });
}

function updateCartBadge() {
    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    
    // Desktop badge
    const cartBadge = document.getElementById('cartBadge');
    if (cartBadge) {
        if (totalItems > 99) {
            cartBadge.textContent = '99+';
        } else {
            cartBadge.textContent = totalItems;
        }
        cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
    
    // Mobile badge
    const mobileCartBadge = document.getElementById('mobileCartBadge');
    if (mobileCartBadge) {
        if (totalItems > 99) {
            mobileCartBadge.textContent = '99+';
        } else {
            mobileCartBadge.textContent = totalItems;
        }
        mobileCartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
}

// =========================================
// UI HELPER FUNCTIONS
// =========================================

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.4s ease forwards';
        setTimeout(() => notification.remove(), 400);
    }, 2500);
}

function createRipple(event, element) {
    const ripple = document.createElement('div');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.style.position = 'absolute';
    ripple.style.borderRadius = '50%';
    ripple.style.background = 'rgba(138, 43, 226, 0.3)';
    ripple.style.transform = 'scale(0)';
    ripple.style.animation = 'ripple 0.6s ease-out';
    ripple.style.pointerEvents = 'none';
    
    element.style.position = 'relative';
    element.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

// =========================================
// SEARCH FUNCTIONALITY
// =========================================

function setupSearchFunctionality() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    if (!searchInput || !searchBtn) return;
    
    const performSearch = () => {
        const query = searchInput.value.toLowerCase().trim();
        
        if (!query) {
            filterProductsByCategory(activeCategory);
            updateSectionTitle('All Products');
            return;
        }
        
        const searchResults = products.filter(product =>
            product.name.toLowerCase().includes(query) ||
            product.description.toLowerCase().includes(query) ||
            product.category.toLowerCase().includes(query)
        );
        
        renderProducts(searchResults, 'productsGrid');
        updateSectionTitle(searchResults.length > 0 ? `Search Results (${searchResults.length})` : 'No Results Found');
    };
    
    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') performSearch();
    });
    searchInput.addEventListener('input', debounce(performSearch, 300));
}

function updateSectionTitle(text) {
    const title = document.querySelector('.all-products-section .section-title');
    if (title) title.textContent = text;
}

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

// =========================================
// SCROLL & VISUAL EFFECTS
// =========================================

function setupScrollEffects() {
    const navbar = document.querySelector('.glass-navbar');
    const searchContainer = document.querySelector('.search-container');
    let ticking = false;
    
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                const scrolled = window.scrollY > 50;
                
                if (navbar) {
                    navbar.classList.toggle('scrolled', scrolled);
                }
                if (searchContainer) {
                    searchContainer.classList.toggle('scrolled', scrolled);
                }
                
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
}

function setupTouchSupport() {
    if ('ontouchstart' in window) {
        document.querySelectorAll('.category-card, .product-card').forEach(el => {
            el.addEventListener('touchstart', function() {
                this.style.transform = 'scale(0.97)';
            }, { passive: true });
            
            el.addEventListener('touchend', function() {
                this.style.transform = '';
            }, { passive: true });
        });
    }
}

function createFloatingParticles() {
    const container = document.createElement('div');
    container.className = 'floating-particles';
    document.body.appendChild(container);
    
    for (let i = 0; i < 12; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.width = particle.style.height = (Math.random() * 8 + 4) + 'px';
        particle.style.animationDuration = (Math.random() * 15 + 20) + 's';
        particle.style.animationDelay = Math.random() * 10 + 's';
        container.appendChild(particle);
    }
}

// =========================================
// CSS ANIMATIONS (Dynamic)
// =========================================

const styleSheet = document.createElement('style');
styleSheet.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    @keyframes heartBeat {
        0%, 100% { transform: scale(1); }
        15%, 45% { transform: scale(1.25); }
        30% { transform: scale(0.95); }
    }
    
    @keyframes iconWiggle {
        0%, 100% { transform: rotate(0deg) scale(1.2); }
        25% { transform: rotate(-12deg) scale(1.25); }
        75% { transform: rotate(12deg) scale(1.25); }
    }
    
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
    }
`;
document.head.appendChild(styleSheet);