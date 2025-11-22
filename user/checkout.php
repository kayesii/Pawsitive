<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

    <div class="container">
        <h1 class="page-title">Checkout</h1>
        
        <div class="checkout-container">
            <!-- Order Summary -->
            <div class="order-summary">
                <h2 class="section-title"><i class="fas fa-shopping-bag"></i> Order Summary</h2>
                <div class="order-id-container">
                    <div class="order-id-label">Order ID:</div>
                    <div class="order-id-value">PV-2023-5876</div>
                </div>
                <div class="order-total">
                    <div class="total-row">
                        <span>Total</span>
                        <span>$96.97</span>
                    </div>
                </div>
            </div>
            
            <!-- Payment Section -->
            <div class="payment-section">
                <h2 class="section-title"><i class="fas fa-credit-card"></i> Payment & Pickup</h2>
                
                <div class="payment-method">
                    <div class="payment-option active">
                        <input type="radio" name="payment" checked> 
                        <div class="payment-details"><div class="payment-name">GCash</div></div>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="payment"> 
                        <div class="payment-details"><div class="payment-name">In-Store Payment</div></div>
                    </div>
                </div>

                <div class="upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Upload Payment Receipt</p>
                </div>
                
                <button class="submit-order" onclick="alert('Order Submitted!')">
                    <i class="fas fa-check-circle"></i> Submit Order
                </button>
            </div>
        </div>
    </div>

    <script>
        // Basic selection logic
        document.querySelectorAll('.payment-option').forEach(opt => {
            opt.addEventListener('click', function() {
                document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
                this.classList.add('active');
                this.querySelector('input').checked = true;
            });
        });
    </script>

<?php include('../includes/footer.php'); ?>