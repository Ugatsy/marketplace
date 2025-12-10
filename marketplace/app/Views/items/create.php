<?php
// app/Views/items/create.php
$title = $title ?? 'List New Item';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-plus-circle"></i> List New Item</h1>
        <p>Create a new listing to start selling</p>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <div class="content-grid">
        <!-- Balance Info Card -->
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-wallet"></i> Available Balance</h3>
            </div>
            <div class="card-body">
                <div class="balance-display">
                    <div class="balance-amount">
                        <span class="balance-label">Available for Collateral:</span>
                        <span class="balance-value">$<?php echo number_format($availableDeposit, 2); ?></span>
                    </div>
                    <div class="balance-info">
                        <p><i class="fas fa-info-circle"></i> You need available collateral equal to the item price to list it.</p>
                        <p><i class="fas fa-shield-alt"></i> Collateral protects buyers and is refunded when the item sells or is removed.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Listing Form Card -->
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-edit"></i> Item Details</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="/marketplace/public/marketplace/create" class="listing-form">
                    <div class="form-group">
                        <label for="title">
                            <i class="fas fa-heading"></i> Item Title
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               required 
                               maxlength="255"
                               placeholder="Enter a descriptive title for your item"
                               value="<?php echo htmlspecialchars($formData['title'] ?? ''); ?>">
                        <small class="form-help">Be specific about what you're selling</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">
                            <i class="fas fa-align-left"></i> Description
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  required 
                                  rows="5"
                                  placeholder="Describe your item in detail (condition, features, specifications, etc.)"
                        ><?php echo htmlspecialchars($formData['description'] ?? ''); ?></textarea>
                        <small class="form-help">Detailed descriptions attract more buyers</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">
                            <i class="fas fa-tag"></i> Category (Optional)
                        </label>
                        <input type="text" 
                               id="category" 
                               name="category" 
                               maxlength="100"
                               placeholder="e.g., Electronics, Clothing, Books, etc."
                               value="<?php echo htmlspecialchars($formData['category'] ?? ''); ?>">
                        <small class="form-help">Helps buyers find your item</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">
                            <i class="fas fa-dollar-sign"></i> Price ($)
                        </label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               required 
                               min="0.01" 
                               step="0.01"
                               placeholder="e.g., 99.99"
                               value="<?php echo htmlspecialchars($formData['price'] ?? ''); ?>">
                        <small class="form-help">Enter the price you want to sell for</small>
                    </div>
                    
                    <!-- Collateral Information -->
                    <div class="info-box">
                        <h4><i class="fas fa-shield-alt"></i> Collateral Requirements</h4>
                        <div class="collateral-info">
                            <div class="collateral-item">
                                <span class="collateral-label">Item Price:</span>
                                <span class="collateral-value" id="itemPriceDisplay">$0.00</span>
                            </div>
                            <div class="collateral-item">
                                <span class="collateral-label">Required Collateral:</span>
                                <span class="collateral-value collateral-amount" id="collateralDisplay">$0.00</span>
                            </div>
                            <div class="collateral-item <?php echo $availableDeposit >= 0 ? 'available' : 'insufficient'; ?>">
                                <span class="collateral-label">Your Available Balance:</span>
                                <span class="collateral-value">$<?php echo number_format($availableDeposit, 2); ?></span>
                            </div>
                            <div class="collateral-status" id="collateralStatus">
                                <i class="fas fa-info-circle"></i> Enter a price to see collateral requirements
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="window.history.back();">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-success" id="submitBtn">
                            <i class="fas fa-plus-circle"></i> Create Listing
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Listing Form Styles */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 25px;
    }
    
    .balance-display {
        text-align: center;
        padding: 20px;
    }
    
    .balance-amount {
        margin-bottom: 20px;
    }
    
    .balance-label {
        display: block;
        font-size: 1rem;
        color: #6b7280;
        margin-bottom: 8px;
    }
    
    .balance-value {
        display: block;
        font-size: 2.2rem;
        font-weight: 700;
        color: #3b82f6;
        line-height: 1.2;
    }
    
    .balance-info {
        background: #f8fafc;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    
    .balance-info p {
        margin: 10px 0;
        font-size: 0.9rem;
        color: #64748b;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        text-align: left;
    }
    
    .balance-info i {
        color: #3b82f6;
        margin-top: 2px;
    }
    
    .listing-form {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-group label {
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-group input,
    .form-group textarea,
    .form-group select {
        padding: 12px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
        font-family: inherit;
    }
    
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-help {
        font-size: 0.85rem;
        color: #6b7280;
        font-style: italic;
    }
    
    .info-box {
        padding: 20px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-top: 10px;
    }
    
    .info-box h4 {
        color: #1f2937;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .collateral-info {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .collateral-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .collateral-item:last-child {
        border-bottom: none;
    }
    
    .collateral-item.available {
        background: #d1fae5;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #a7f3d0;
    }
    
    .collateral-item.insufficient {
        background: #fee2e2;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #fca5a5;
    }
    
    .collateral-label {
        font-weight: 500;
        color: #4b5563;
    }
    
    .collateral-value {
        font-weight: 600;
        color: #1f2937;
    }
    
    .collateral-value.collateral-amount {
        color: #f59e0b;
        font-size: 1.1rem;
    }
    
    .collateral-status {
        padding: 15px;
        border-radius: 6px;
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
    }
    
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }
    
    /* Responsive */
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .form-actions {
            flex-direction: column;
        }
        
        .form-actions button {
            width: 100%;
        }
    }
</style>

<script>
    // Calculate collateral in real-time
    const priceInput = document.getElementById('price');
    const itemPriceDisplay = document.getElementById('itemPriceDisplay');
    const collateralDisplay = document.getElementById('collateralDisplay');
    const collateralStatus = document.getElementById('collateralStatus');
    const submitBtn = document.getElementById('submitBtn');
    const availableBalance = <?php echo $availableDeposit; ?>;
    
    function calculateCollateral() {
        const price = parseFloat(priceInput.value) || 0;
        const collateral = price; // 100% collateral (same as price)
        
        // Update displays
        itemPriceDisplay.textContent = '$' + price.toFixed(2);
        collateralDisplay.textContent = '$' + collateral.toFixed(2);
        
        // Check if user has enough balance
        if (price > 0) {
            if (collateral <= availableBalance) {
                collateralStatus.innerHTML = '<i class="fas fa-check-circle"></i> You have sufficient collateral to list this item.';
                collateralStatus.style.background = '#d1fae5';
                collateralStatus.style.borderColor = '#a7f3d0';
                collateralStatus.style.color = '#065f46';
                submitBtn.disabled = false;
            } else {
                const needed = collateral - availableBalance;
                collateralStatus.innerHTML = `<i class="fas fa-exclamation-triangle"></i> You need $${needed.toFixed(2)} more collateral. <a href="/marketplace/public/deposit" style="color: #dc2626; font-weight: 600;">Add Funds</a>`;
                collateralStatus.style.background = '#fee2e2';
                collateralStatus.style.borderColor = '#fca5a5';
                collateralStatus.style.color = '#991b1b';
                submitBtn.disabled = true;
            }
        } else {
            collateralStatus.innerHTML = '<i class="fas fa-info-circle"></i> Enter a price to see collateral requirements';
            collateralStatus.style.background = '#fef3c7';
            collateralStatus.style.borderColor = '#fde68a';
            collateralStatus.style.color = '#92400e';
            submitBtn.disabled = false;
        }
    }
    
    // Initial calculation
    calculateCollateral();
    
    // Update on price change
    priceInput.addEventListener('input', calculateCollateral);
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const price = parseFloat(priceInput.value);
        const collateral = price; // 100% collateral
        
        if (price <= 0) {
            e.preventDefault();
            alert('Please enter a valid price greater than $0.');
            priceInput.focus();
            return false;
        }
        
        if (collateral > availableBalance) {
            e.preventDefault();
            alert('Insufficient collateral. Please add more funds or reduce the price.');
            priceInput.focus();
            return false;
        }
        
        // Confirm listing
        if (!confirm(`You will need $${collateral.toFixed(2)} collateral to list this item. Continue?`)) {
            e.preventDefault();
            return false;
        }
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>