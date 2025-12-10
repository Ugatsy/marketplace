<?php
// app/Views/wallet/withdraw.php
$title = $title ?? 'Withdraw Funds';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-minus-circle"></i> Withdraw Funds</h1>
        <p>Withdraw money from your marketplace wallet</p>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <div class="content-grid">
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-wallet"></i> Account Balance</h3>
            </div>
            <div class="card-body">
                <div class="balance-info">
                    <div class="balance-amount">
                        <span class="balance-label">Available Balance:</span>
                        <span class="balance-value">$<?php echo number_format($availableDeposit, 2); ?></span>
                    </div>
                    <p class="balance-description">
                        <i class="fas fa-info-circle"></i> 
                        This is the amount available for withdrawal (after deducting frozen collateral).
                    </p>
                </div>
            </div>
        </div>
        
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-minus-circle"></i> Withdraw Funds</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="/marketplace/public/withdraw" class="wallet-form">
                    <div class="form-group">
                        <label for="amount">
                            <i class="fas fa-dollar-sign"></i> Amount ($)
                        </label>
                        <input type="number" 
                               id="amount" 
                               name="amount" 
                               required 
                               min="10" 
                               step="10"
                               max="<?php echo $availableDeposit; ?>"
                               placeholder="Maximum $<?php echo number_format($availableDeposit, 2); ?>"
                               value="<?php echo $_POST['amount'] ?? ''; ?>">
                        <small class="form-help">
                            Minimum withdrawal: $10. Maximum: $<?php echo number_format($availableDeposit, 2); ?>
                        </small>
                        <div class="balance-slider">
                            <input type="range" 
                                   id="amount-slider" 
                                   min="10" 
                                   max="<?php echo max(100, $availableDeposit); ?>" 
                                   step="10"
                                   value="10"
                                   style="width: 100%;">
                            <div class="slider-labels">
                                <span>$10</span>
                                <span>$<?php echo number_format(max(100, $availableDeposit) / 2, 0); ?></span>
                                <span>$<?php echo number_format(max(100, $availableDeposit), 0); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="withdrawal_method">
                            <i class="fas fa-university"></i> Withdrawal Method
                        </label>
                        <select id="withdrawal_method" name="withdrawal_method" required>
                            <option value="bank_transfer" <?php echo ($_POST['withdrawal_method'] ?? '') == 'bank_transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                            <option value="crypto" <?php echo ($_POST['withdrawal_method'] ?? '') == 'crypto' ? 'selected' : ''; ?>>Cryptocurrency</option>
                            <option value="paypal" <?php echo ($_POST['withdrawal_method'] ?? '') == 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                        </select>
                    </div>
                    
                    <!-- Bank Transfer Details -->
                    <div class="payment-info" id="bank_withdrawal_info" style="display: <?php echo ($_POST['withdrawal_method'] ?? 'bank_transfer') == 'bank_transfer' ? 'block' : 'none'; ?>;">
                        <div class="info-box">
                            <h4><i class="fas fa-university"></i> Bank Account Details</h4>
                            <div class="form-group">
                                <label for="account_name">Account Holder Name</label>
                                <input type="text" 
                                       id="account_name" 
                                       name="account_name"
                                       placeholder="Enter account holder name"
                                       value="<?php echo $_POST['account_name'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="account_number">Account Number</label>
                                <input type="text" 
                                       id="account_number" 
                                       name="account_number"
                                       placeholder="Enter account number"
                                       value="<?php echo $_POST['account_number'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="bank_name">Bank Name</label>
                                <input type="text" 
                                       id="bank_name" 
                                       name="bank_name"
                                       placeholder="Enter bank name"
                                       value="<?php echo $_POST['bank_name'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Crypto Details -->
                    <div class="payment-info" id="crypto_withdrawal_info" style="display: <?php echo ($_POST['withdrawal_method'] ?? '') == 'crypto' ? 'block' : 'none'; ?>;">
                        <div class="info-box">
                            <h4><i class="fas fa-bitcoin"></i> Cryptocurrency Details</h4>
                            <div class="form-group">
                                <label for="crypto_currency">Currency</label>
                                <select id="crypto_currency" name="crypto_currency">
                                    <option value="btc">Bitcoin (BTC)</option>
                                    <option value="eth">Ethereum (ETH)</option>
                                    <option value="usdt">USDT (ERC20)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="crypto_address">Wallet Address</label>
                                <input type="text" 
                                       id="crypto_address" 
                                       name="crypto_address"
                                       placeholder="Enter your wallet address"
                                       value="<?php echo $_POST['crypto_address'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- PayPal Details -->
                    <div class="payment-info" id="paypal_withdrawal_info" style="display: <?php echo ($_POST['withdrawal_method'] ?? '') == 'paypal' ? 'block' : 'none'; ?>;">
                        <div class="info-box">
                            <h4><i class="fab fa-paypal"></i> PayPal Details</h4>
                            <div class="form-group">
                                <label for="paypal_email">PayPal Email</label>
                                <input type="email" 
                                       id="paypal_email" 
                                       name="paypal_email"
                                       placeholder="Enter your PayPal email"
                                       value="<?php echo $_POST['paypal_email'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="withdrawal-notice">
                        <div class="notice-box">
                            <h4><i class="fas fa-clock"></i> Processing Time</h4>
                            <p>Withdrawals are processed within 1-3 business days.</p>
                            <p><strong>Note:</strong> A 1% processing fee applies to all withdrawals.</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Request Withdrawal
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Withdrawal History -->
    <div class="content-card">
        <div class="card-header">
            <h3><i class="fas fa-history"></i> Withdrawal History</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($withdrawals)): ?>
                <div class="transaction-table">
                    <table class="wallet-table">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Request Date</th>
                                <th>Processed Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($withdrawals as $trans): ?>
                                <tr>
                                    <td class="amount negative">
                                        -$<?php echo number_format($trans['amount'], 2); ?>
                                    </td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $trans['payment_method'] ?? 'N/A')); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $trans['status']; ?>">
                                            <?php echo ucfirst($trans['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y H:i', strtotime($trans['created_at'])); ?></td>
                                    <td>
                                        <?php if (!empty($trans['processed_at']) && $trans['processed_at'] != '0000-00-00 00:00:00'): ?>
                                            <?php echo date('M d, Y H:i', strtotime($trans['processed_at'])); ?>
                                        <?php else: ?>
                                            <em>Pending</em>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-history fa-3x"></i>
                    <h3>No Withdrawal History</h3>
                    <p>You haven't made any withdrawal requests yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Additional Withdraw Styles */
    .balance-slider {
        margin-top: 20px;
        padding: 10px 0;
    }
    
    .slider-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
        font-size: 0.85rem;
        color: #6b7280;
    }
    
    #amount-slider {
        -webkit-appearance: none;
        appearance: none; /* Add standard property */
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        outline: none;
    }
    
    #amount-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        background: #3b82f6;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .withdrawal-notice {
        margin: 20px 0;
        padding: 20px;
        background: #fef3c7;
        border: 1px solid #f59e0b;
        border-radius: 8px;
    }
    
    .notice-box h4 {
        color: #92400e;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notice-box p {
        color: #92400e;
        margin: 5px 0;
        font-size: 0.95rem;
    }
    
    .amount.negative {
        color: #ef4444;
        font-weight: 600;
    }
</style>

<script>
    // Slider functionality
    const amountInput = document.getElementById('amount');
    const amountSlider = document.getElementById('amount-slider');
    
    amountSlider.addEventListener('input', function() {
        amountInput.value = this.value;
    });
    
    amountInput.addEventListener('input', function() {
        amountSlider.value = this.value;
    });
    
    // Set max value for slider
    amountSlider.max = <?php echo max(100, $availableDeposit); ?>;
    
    // Show/hide withdrawal method details
    document.getElementById('withdrawal_method').addEventListener('change', function() {
        const method = this.value;
        
        // Hide all info boxes
        document.querySelectorAll('.payment-info').forEach(box => {
            box.style.display = 'none';
        });
        
        // Show selected info box
        if (method === 'bank_transfer') {
            document.getElementById('bank_withdrawal_info').style.display = 'block';
        } else if (method === 'crypto') {
            document.getElementById('crypto_withdrawal_info').style.display = 'block';
        } else if (method === 'paypal') {
            document.getElementById('paypal_withdrawal_info').style.display = 'block';
        }
    });
    
    // Trigger change on page load
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('withdrawal_method').dispatchEvent(new Event('change'));
    });
    
    // Amount validation for withdrawal
    document.querySelector('form').addEventListener('submit', function(e) {
        const amount = parseFloat(amountInput.value);
        const available = parseFloat(<?php echo $availableDeposit; ?>);
        
        if (amount < 10) {
            e.preventDefault();
            alert('Minimum withdrawal amount is $10');
            amountInput.focus();
            return false;
        }
        
        if (amount > available) {
            e.preventDefault();
            alert('Insufficient available balance for withdrawal.');
            amountInput.focus();
            return false;
        }
        
        if (amount % 10 !== 0) {
            e.preventDefault();
            alert('Please enter amount in increments of $10');
            amountInput.focus();
            return false;
        }
        
        // Validate required fields based on method
        const method = document.getElementById('withdrawal_method').value;
        
        if (method === 'bank_transfer') {
            const accountName = document.getElementById('account_name').value.trim();
            const accountNumber = document.getElementById('account_number').value.trim();
            const bankName = document.getElementById('bank_name').value.trim();
            
            if (!accountName || !accountNumber || !bankName) {
                e.preventDefault();
                alert('Please fill in all bank account details.');
                return false;
            }
        } else if (method === 'crypto') {
            const cryptoAddress = document.getElementById('crypto_address').value.trim();
            if (!cryptoAddress) {
                e.preventDefault();
                alert('Please enter your wallet address.');
                return false;
            }
        } else if (method === 'paypal') {
            const paypalEmail = document.getElementById('paypal_email').value.trim();
            if (!paypalEmail) {
                e.preventDefault();
                alert('Please enter your PayPal email.');
                return false;
            }
        }
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>