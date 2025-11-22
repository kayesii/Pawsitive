<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

<div class="container">
    <h1 class="page-title">Support Animal Welfare</h1>
    <p class="page-subtitle">Make a meaningful difference in the lives of animals. Choose how you'd like to contribute.</p>
    
    <!-- Donation Options Section -->
    <section class="donation-options-section">
        <div class="donation-options-container">
            <div class="donation-option active" data-option="product">
                <div class="donation-option-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <h3 class="donation-option-title">Donate Products</h3>
                <p class="donation-option-description">
                    Share pet supplies, food, and essentials that help animals in need find comfort and care.
                </p>
                <div class="donation-option-badge">Most Helpful</div>
            </div>

            <div class="donation-option" data-option="cash">
                <div class="donation-option-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3 class="donation-option-title">Cash Donation</h3>
                <p class="donation-option-description">
                    Contribute funds directly via GCash to support medical care, rescue operations, and shelter needs.
                </p>
                <div class="donation-option-badge">Flexible</div>
            </div>
        </div>
    </section>

    <!-- Product Donation Form -->
    <section class="donation-form-section active" id="productFormSection">
        <div class="donation-form-wrapper">
            <div class="form-header">
                <h2 class="form-title">
                    <i class="fas fa-box-open"></i> Donate Products to Animal Shelters
                </h2>
                <p class="form-subtitle">Help us provide essential items to animals in need</p>
            </div>

            <!-- Browse Products Button -->
            <div class="browse-products-container">
                <button class="btn-browse-products" onclick="openProductBrowser()">
                    <i class="fas fa-search"></i>
                    <span>Browse Products to Donate</span>
                    <i class="fas fa-chevron-right"></i>
                </button>
                <div class="selected-products-display" id="selectedProductsDisplay"></div>
            </div>

            <!-- Product Donation Form -->
            <form class="donation-form product-donation-form" id="productForm">
                <!-- Personal Information -->
                <div class="form-section">
                    <h3 class="section-title">Your Information</h3>
                    
                    <div class="form-group">
                        <label for="productName" class="form-label">
                            <span class="required">*</span> Full Name
                        </label>
                        <input 
                            type="text" 
                            id="productName"
                            class="form-control" 
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="productEmail" class="form-label">
                                <span class="required">*</span> Email Address
                            </label>
                            <input 
                                type="email" 
                                id="productEmail"
                                class="form-control" 
                                placeholder="your@email.com"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="productPhone" class="form-label">
                                <span class="required">*</span> Phone Number
                            </label>
                            <input 
                                type="tel" 
                                id="productPhone"
                                class="form-control" 
                                placeholder="+63 (9XX) XXX-XXXX"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- Receipt Upload -->
                <div class="form-section">
                    <h3 class="section-title">Receipt Upload</h3>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <span class="required">*</span> Upload Receipt/Proof
                        </label>
                        <div class="upload-area" id="productUploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h4 class="upload-title">Drag or click to upload</h4>
                            <p class="upload-subtitle">
                                Please upload a receipt, invoice, or photo of products you're donating
                            </p>
                            <input 
                                type="file" 
                                id="productReceipt" 
                                class="upload-input"
                                accept="image/*,.pdf"
                                required
                            >
                            <div class="upload-info">Supported: JPG, PNG, PDF (Max 5MB)</div>
                            <div class="file-preview" id="productFilePreview" style="display: none;">
                                <i class="fas fa-check-circle"></i>
                                <span id="productFileName"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Section -->
                <div class="form-section">
                    <h3 class="section-title">Message (Optional)</h3>
                    
                    <div class="form-group">
                        <label for="productMessage" class="form-label">
                            Message to Shelter
                        </label>
                        <textarea 
                            id="productMessage"
                            class="form-control form-textarea" 
                            placeholder="Share why you're donating or any special instructions..."
                            rows="4"
                        ></textarea>
                        <span class="char-count"><span id="productCharCount">0</span>/200</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit btn-product-submit">
                    <i class="fas fa-check-circle"></i>
                    Complete Product Donation
                </button>
            </form>
        </div>
    </section>

    <!-- Cash Donation Form -->
    <section class="donation-form-section" id="cashFormSection">
        <div class="donation-form-wrapper">
            <div class="form-header">
                <h2 class="form-title">
                    <i class="fas fa-piggy-bank"></i> GCash Donation
                </h2>
                <p class="form-subtitle">Secure and easy donation via GCash</p>
            </div>

            <!-- GCash Account Details -->
            <div class="gcash-account-card">
                <div class="gcash-header">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>GCash Account Details</h3>
                </div>
                <div class="gcash-details">
                    <div class="gcash-item">
                        <label>Account Number</label>
                        <div class="gcash-value">
                            <code>0917 123 4567</code>
                            <button type="button" class="btn-copy" onclick="copyToClipboard('0917 123 4567')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <div class="gcash-item">
                        <label>Account Name</label>
                        <div class="gcash-value">
                            <code>Pawsitive Vibes Foundation</code>
                            <button type="button" class="btn-copy" onclick="copyToClipboard('Pawsitive Vibes Foundation')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <div class="gcash-info-box">
                        <i class="fas fa-info-circle"></i>
                        <p>Send your GCash transfer to the account above, then fill out the form below with proof of transaction.</p>
                    </div>
                </div>
            </div>

            <!-- Cash Donation Form -->
            <form class="donation-form cash-donation-form" id="cashForm">
                <!-- Donation Amount -->
                <div class="form-section">
                    <h3 class="section-title">Donation Amount</h3>
                    
                    <div class="form-group">
                        <label for="cashAmount" class="form-label">
                            <span class="required">*</span> Amount (PHP)
                        </label>
                        <div class="amount-input-wrapper">
                            <span class="currency-symbol">₱</span>
                            <input 
                                type="number" 
                                id="cashAmount"
                                class="form-control amount-input" 
                                placeholder="0.00"
                                min="50"
                                step="50"
                                required
                            >
                        </div>
                        <div class="amount-suggestions">
                            <button type="button" class="suggestion-btn" onclick="setAmount(100)">₱100</button>
                            <button type="button" class="suggestion-btn" onclick="setAmount(500)">₱500</button>
                            <button type="button" class="suggestion-btn" onclick="setAmount(1000)">₱1,000</button>
                            <button type="button" class="suggestion-btn" onclick="setAmount(5000)">₱5,000</button>
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="form-section">
                    <h3 class="section-title">Your Information</h3>
                    
                    <div class="form-group">
                        <label for="cashName" class="form-label">
                            <span class="required">*</span> Full Name
                        </label>
                        <input 
                            type="text" 
                            id="cashName"
                            class="form-control" 
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="cashEmail" class="form-label">
                                <span class="required">*</span> Email Address
                            </label>
                            <input 
                                type="email" 
                                id="cashEmail"
                                class="form-control" 
                                placeholder="your@email.com"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="cashPhone" class="form-label">
                                <span class="required">*</span> Phone Number
                            </label>
                            <input 
                                type="tel" 
                                id="cashPhone"
                                class="form-control" 
                                placeholder="+63 (9XX) XXX-XXXX"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- GCash Receipt Upload -->
                <div class="form-section">
                    <h3 class="section-title">Receipt Upload</h3>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <span class="required">*</span> Upload GCash Receipt
                        </label>
                        <div class="upload-area" id="cashUploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h4 class="upload-title">Drag or click to upload</h4>
                            <p class="upload-subtitle">
                                Please upload a screenshot of your GCash transfer confirmation
                            </p>
                            <input 
                                type="file" 
                                id="cashReceipt" 
                                class="upload-input"
                                accept="image/*,.pdf"
                                required
                            >
                            <div class="upload-info">Supported: JPG, PNG, PDF (Max 5MB)</div>
                            <div class="file-preview" id="cashFilePreview" style="display: none;">
                                <i class="fas fa-check-circle"></i>
                                <span id="cashFileName"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Section -->
                <div class="form-section">
                    <h3 class="section-title">Message (Optional)</h3>
                    
                    <div class="form-group">
                        <label for="cashMessage" class="form-label">
                            Message
                        </label>
                        <textarea 
                            id="cashMessage"
                            class="form-control form-textarea" 
                            placeholder="Any message or feedback for us?"
                            rows="4"
                        ></textarea>
                        <span class="char-count"><span id="cashCharCount">0</span>/200</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit btn-cash-submit">
                    <i class="fas fa-check-circle"></i>
                    Submit Cash Donation
                </button>
            </form>
        </div>
    </section>
</div>

<!-- Product Browser Modal -->
<div class="modal-overlay" id="productBrowserModal">
    <div class="modal product-browser-modal">
        <div class="modal-header">
            <h2 class="modal-title">Select Products to Donate</h2>
            <button type="button" class="close-modal" onclick="closeProductBrowser()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="product-search">
                <input 
                    type="text" 
                    id="productSearchInput" 
                    class="product-search-input"
                    placeholder="Search products..."
                >
            </div>
            <div class="product-list" id="productList"></div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal-overlay" id="successModal">
    <div class="modal success-modal">
        <div class="success-content">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="success-title" id="successTitle">Donation Submitted!</h2>
            <p class="success-message" id="successMessage">
                Thank you for your generous donation. We will verify and process it shortly.
            </p>
            <button type="button" class="btn-close-success" onclick="closeSuccessModal()">
                <i class="fas fa-home"></i> Back to Home
            </button>
        </div>
    </div>
</div>

<script>
    // =========================================
    // DONATION STATE & DATA
    // =========================================
    
    const donationState = {
        selectedProducts: [],
        currentForm: 'product'
    };

    const availableProducts = [
        { id: 1, name: "Pet Food (Dog)", icon: "fas fa-bone", category: "Food" },
        { id: 2, name: "Pet Food (Cat)", icon: "fas fa-fish", category: "Food" },
        { id: 3, name: "Dog Toys", icon: "fas fa-paw", category: "Toys" },
        { id: 4, name: "Cat Toys", icon: "fas fa-heart", category: "Toys" },
        { id: 5, name: "Pet Beds", icon: "fas fa-bed", category: "Bedding" },
        { id: 6, name: "Food Bowls", icon: "fas fa-bowl-food", category: "Accessories" },
        { id: 7, name: "Leashes & Collars", icon: "fas fa-link", category: "Accessories" },
        { id: 8, name: "Pet Carrier", icon: "fas fa-cube", category: "Accessories" },
        { id: 9, name: "Pet Treats", icon: "fas fa-cookie", category: "Food" },
        { id: 10, name: "Grooming Supplies", icon: "fas fa-spray-can", category: "Care" }
    ];

    // =========================================
    // DONATION OPTION SWITCHING
    // =========================================
    
    document.querySelectorAll('.donation-option').forEach(option => {
        option.addEventListener('click', function() {
            const optionType = this.getAttribute('data-option');
            switchDonationType(optionType);
        });
    });

    function switchDonationType(type) {
        donationState.currentForm = type;

        // Update active option
        document.querySelectorAll('.donation-option').forEach(o => o.classList.remove('active'));
        document.querySelector(`[data-option="${type}"]`).classList.add('active');

        // Update active form section
        document.querySelectorAll('.donation-form-section').forEach(s => s.classList.remove('active'));
        document.getElementById(`${type}FormSection`).classList.add('active');

        // Smooth scroll to form
        setTimeout(() => {
            document.querySelector('.donation-form-section.active').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }, 100);
    }

    // =========================================
    // PRODUCT BROWSER
    // =========================================
    
    function openProductBrowser() {
        const modal = document.getElementById('productBrowserModal');
        renderProductList(availableProducts);
        modal.classList.add('active');
    }

    function closeProductBrowser() {
        document.getElementById('productBrowserModal').classList.remove('active');
    }

    function renderProductList(products) {
        const productList = document.getElementById('productList');
        productList.innerHTML = products.map(product => `
            <div class="product-item ${donationState.selectedProducts.includes(product.id) ? 'selected' : ''}">
                <input 
                    type="checkbox" 
                    class="product-checkbox" 
                    value="${product.id}"
                    ${donationState.selectedProducts.includes(product.id) ? 'checked' : ''}
                    onchange="toggleProductSelection(${product.id}, this.checked)"
                >
                <div class="product-item-icon">
                    <i class="${product.icon}"></i>
                </div>
                <div class="product-item-info">
                    <h4 class="product-item-name">${product.name}</h4>
                    <span class="product-item-category">${product.category}</span>
                </div>
                <div class="product-item-checkmark">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        `).join('');
    }

    function toggleProductSelection(productId, isChecked) {
        if (isChecked) {
            if (!donationState.selectedProducts.includes(productId)) {
                donationState.selectedProducts.push(productId);
            }
        } else {
            donationState.selectedProducts = donationState.selectedProducts.filter(id => id !== productId);
        }
        updateSelectedProductsDisplay();
    }

    function updateSelectedProductsDisplay() {
        const display = document.getElementById('selectedProductsDisplay');
        const count = donationState.selectedProducts.length;
        
        if (count > 0) {
            display.innerHTML = `
                <div class="selected-products-badge">
                    <i class="fas fa-check"></i>
                    <span>${count} product(s) selected</span>
                </div>
            `;
        } else {
            display.innerHTML = '';
        }
    }

    // =========================================
    // FILE UPLOAD HANDLING
    // =========================================
    
    function setupFileUploadHandlers(uploadAreaId, inputId, previewId, fileNameId) {
        const uploadArea = document.getElementById(uploadAreaId);
        const fileInput = document.getElementById(inputId);
        const filePreview = document.getElementById(previewId);
        const fileName = document.getElementById(fileNameId);

        if (!uploadArea) return;

        // Drag and drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('drag-over');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('drag-over');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelect(fileInput, filePreview, fileName);
            }
        });

        // Click to upload
        uploadArea.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => handleFileSelect(fileInput, filePreview, fileName));
    }

    function handleFileSelect(input, previewEl, fileNameEl) {
        const file = input.files[0];
        if (file) {
            fileNameEl.textContent = file.name;
            previewEl.style.display = 'flex';
        }
    }

    // Setup file handlers on load
    document.addEventListener('DOMContentLoaded', function() {
        setupFileUploadHandlers('productUploadArea', 'productReceipt', 'productFilePreview', 'productFileName');
        setupFileUploadHandlers('cashUploadArea', 'cashReceipt', 'cashFilePreview', 'cashFileName');
    });

    // =========================================
    // CHARACTER COUNT
    // =========================================
    
    const messageInputs = [
        { input: 'productMessage', counter: 'productCharCount' },
        { input: 'cashMessage', counter: 'cashCharCount' }
    ];

    messageInputs.forEach(({ input, counter }) => {
        const element = document.getElementById(input);
        if (element) {
            element.addEventListener('input', function() {
                document.getElementById(counter).textContent = this.value.length;
            });
        }
    });

    // =========================================
    // FORM SUBMISSION
    // =========================================
    
    document.getElementById('productForm').addEventListener('submit', handleProductDonation);
    document.getElementById('cashForm').addEventListener('submit', handleCashDonation);

    function handleProductDonation(e) {
        e.preventDefault();
        if (donationState.selectedProducts.length === 0) {
            showNotification('Please select at least one product to donate', 'warning');
            return;
        }
        showSuccessModal('Product Donation', 'Your product donation has been submitted successfully! Thank you for helping animals in need.');
        this.reset();
        donationState.selectedProducts = [];
        updateSelectedProductsDisplay();
    }

    function handleCashDonation(e) {
        e.preventDefault();
        const amount = document.getElementById('cashAmount').value;
        showSuccessModal('Cash Donation', `Your donation of ₱${parseFloat(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 })} has been submitted! Thank you for your generosity.`);
        this.reset();
    }

    // =========================================
    // HELPER FUNCTIONS
    // =========================================
    
    function setAmount(amount) {
        document.getElementById('cashAmount').value = amount;
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text);
        showNotification('Copied to clipboard!', 'success');
    }

    function showSuccessModal(title, message) {
        document.getElementById('successTitle').textContent = title;
        document.getElementById('successMessage').textContent = message;
        document.getElementById('successModal').classList.add('active');
    }

    function closeSuccessModal() {
        document.getElementById('successModal').classList.remove('active');
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.4s ease forwards';
            setTimeout(() => notification.remove(), 400);
        }, 3000);
    }

    console.log('✨ Enhanced Donation System Loaded!');
</script>

<?php include('../includes/footer.php'); ?>