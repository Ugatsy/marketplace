<?php
// app/Views/wallet/deposit.php
$title = $title ?? 'Add Deposit';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-plus-circle"></i> Add Funds</h1>
        <p>Add money to your marketplace wallet</p>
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
                        This is the amount available for withdrawals and item collateral.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-plus-circle"></i> Add Funds</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="/marketplace/public/deposit" class="wallet-form">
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
                               placeholder="Minimum $10"
                               value="<?php echo $_POST['amount'] ?? ''; ?>">
                        <small class="form-help">Minimum deposit: $10. Increments of $10.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">
                            <i class="fas fa-credit-card"></i> Payment Method
                        </label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="crypto" <?php echo ($_POST['payment_method'] ?? '') == 'crypto' ? 'selected' : ''; ?>>Cryptocurrency (BTC/ETH)</option>
                            <option value="bank_transfer" <?php echo ($_POST['payment_method'] ?? '') == 'bank_transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                            <option value="manual" <?php echo ($_POST['payment_method'] ?? '') == 'manual' ? 'selected' : ''; ?>>Manual Deposit (Admin Processed)</option>
                        </select>
                    </div>
                    
                    <div class="payment-info" id="crypto_info" style="display: none;">
                        <div class="info-box">
                            <h4><i class="fas fa-bitcoin"></i> Cryptocurrency Payment</h4>
                            <p>Send your payment to one of these addresses:</p>
                            <div class="crypto-address">
                                <strong>Bitcoin (BTC):</strong>
                                <code>bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh</code>
                            </div>
                            <div class="crypto-address">
                                <strong>Ethereum (ETH):</strong>
                                <code>0x742d35Cc6634C0532925a3b844Bc9e100e90b1c0</code>
                            </div>
                            <p class="note">Please include your user ID (<?php echo $user['id']; ?>) in the transaction memo.</p>
                        </div>
                    </div>
                    
                    <div class="payment-info" id="bank_info" style="display: none;">
                        <div class="info-box">
                            <h4><i class="fas fa-university"></i> Bank Transfer Details</h4>
                            <p>Transfer funds to our bank account:</p>
                            <div class="bank-details">
                                <p><strong>Bank:</strong> Secure Marketplace Bank</p>
                                <p><strong>Account Name:</strong> Secure Marketplace Escrow</p>
                                <p><strong>Account Number:</strong> 1234567890</p>
                                <p><strong>SWIFT/BIC:</strong> SMBKUS33</p>
                            </div>
                            <p class="note">Include your user ID (<?php echo $user['id']; ?>) as the reference.</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-wallet"></i> Process Deposit
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Deposit History -->
    <div class="content-card">
        <div class="card-header">
            <h3><i class="fas fa-history"></i> Deposit History</h3>
        </div>
        <div class="card-body">
            <?php if ($depositHistoryRows > 0): ?>
                <div class="transaction-table">
                    <table class="wallet-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($depositHistory as $trans): ?>
                                    <tr>
                                        <td>
                                            <span class="transaction-type <?php echo $trans['type']; ?>">
                                                <i class="fas fa-<?php echo $trans['type'] == 'deposit' ? 'arrow-down' : 'arrow-up'; ?>"></i>
                                                <?php echo ucfirst($trans['type']); ?>
                                            </span>
                                        </td>
                                        <td class="amount <?php echo $trans['type'] == 'deposit' ? 'positive' : 'negative'; ?>">
                                            <?php echo $trans['type'] == 'deposit' ? '+' : '-'; ?>
                                            $<?php echo number_format($trans['amount'], 2); ?>
                                        </td>
                                        <td><?php echo ucfirst(str_replace('_', ' ', $trans['payment_method'] ?? 'N/A')); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $trans['status']; ?>">
                                                <?php echo ucfirst($trans['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y H:i', strtotime($trans['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-history fa-3x"></i>
                        <h3>No Deposit History</h3>
                        <p>You haven't made any deposits yet.</p>
                    </div>
                <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Wallet Specific Styles */
    .balance-info {
        text-align: center;
        padding: 30px;
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        color: white;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .balance-amount {
        margin-bottom: 15px;
    }
    
    .balance-label {
        display: block;
        font-size: 1rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    
    .balance-value {
        font-size: 2.5rem;
        font-weight: 700;
    }
    
    .balance-description {
        font-size: 0.9rem;
        opacity: 0.8;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .wallet-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-group label {
        font-weight: 500;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-group input,
    .form-group select {
        padding: 12px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-help {
        font-size: 0.85rem;
        color: #6b7280;
    }
    
    .payment-info {
        padding: 20px;
        background: #f9fafb;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }
    
    .info-box h4 {
        color: #1f2937;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .crypto-address,
    .bank-details {
        margin: 15px 0;
        padding: 15px;
        background: white;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
    }
    
    .crypto-address code {
        display: block;
        margin-top: 5px;
        padding: 8px;
        background: #f3f4f6;
        border-radius: 4px;
        font-family: monospace;
        font-size: 0.9rem;
        word-break: break-all;
    }
    
    .note {
        font-size: 0.85rem;
        color: #6b7280;
        font-style: italic;
        margin-top: 15px;
    }
    
    /* Transaction Table */
    .wallet-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .wallet-table th,
    .wallet-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .wallet-table th {
        background: #f9fafb;
        font-weight: 600;
        color: #4b5563;
    }
    
    .wallet-table tr:hover {
        background: #f9fafb;
    }
    
    .transaction-type {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }
    
    .transaction-type.deposit {
        color: #10b981;
    }
    
    .transaction-type.withdrawal {
        color: #ef4444;
    }
    
    .amount.positive {
        color: #10b981;
        font-weight: 600;
    }
    
    .amount.negative {
        color: #ef4444;
        font-weight: 600;
    }
    
    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }
    
    /* Alerts */
    .alert {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    
    .alert-error {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fca5a5;
    }
</style>

<script>
    // Show/hide payment method details
    document.getElementById('payment_method').addEventListener('change', function() {
        const method = this.value;
        
        // Hide all info boxes
        document.querySelectorAll('.payment-info').forEach(box => {
            box.style.display = 'none';
        });
        
        // Show selected info box
        if (method === 'crypto') {
            document.getElementById('crypto_info').style.display = 'block';
        } else if (method === 'bank_transfer') {
            document.getElementById('bank_info').style.display = 'block';
        }
    });
    
    // Trigger change on page load
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('payment_method').dispatchEvent(new Event('change'));
    });
    
    // Amount validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const amountInput = document.getElementById('amount');
        const amount = parseFloat(amountInput.value);
        
        if (amount < 10) {
            e.preventDefault();
            alert('Minimum deposit amount is $10');
            amountInput.focus();
            return false;
        }
        
        if (amount % 10 !== 0) {
            e.preventDefault();
            alert('Please enter amount in increments of $10');
            amountInput.focus();
            return false;
        }
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>