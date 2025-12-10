<?php
// app/Views/dashboard/index.php

// Set title if not already set
if (!isset($title)) {
    $title = 'Dashboard - Secure Marketplace';
}

// Include header
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <p>Welcome back, <?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?>!</p>
    </div>
    
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card stat-success">
            <div class="stat-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-content">
                <h3>Total Deposit</h3>
                <p class="stat-value">$<?php echo number_format($user['security_deposit'] ?? 0, 2); ?></p>
            </div>
        </div>
        
        <div class="stat-card stat-warning">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-content">
                <h3>Available Funds</h3>
                <p class="stat-value">$<?php echo number_format($availableDeposit ?? 0, 2); ?></p>
            </div>
        </div>
        
        <div class="stat-card stat-info">
            <div class="stat-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-content">
                <h3>Active Listings</h3>
                <p class="stat-value"><?php echo $itemsCount ?? 0; ?></p>
                <a href="/marketplace/public/my-listings" class="stat-link">View Listings</a>
            </div>
        </div>
        
        <div class="stat-card stat-danger">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3>Pending Orders</h3>
                <p class="stat-value"><?php echo $pendingCount ?? 0; ?></p>
                <a href="/marketplace/public/my-purchases" class="stat-link">View Orders</a>
            </div>
        </div>
    </div>
    
    <!-- Main Content Area -->
    <div class="content-grid">
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-history"></i> Recent Activity (Orders)</h3>
                <a href="/marketplace/public/my-purchases" class="btn-link">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($orders)): ?>
                    <div class="activity-list">
                        <?php foreach ($orders as $order): 
                            $isBuyer = isset($order['buyer_username']) && $order['buyer_username'] === $user['username'];
                            $transactionText = $isBuyer ? 'Purchased' : 'Sold';
                            $otherUser = $isBuyer ? ($order['seller_username'] ?? 'Unknown') : ($order['buyer_username'] ?? 'Unknown');
                            $statusClass = 'status-' . ($order['status'] ?? 'unknown');
                        ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-<?php echo $isBuyer ? 'shopping-cart' : 'dollar-sign'; ?>"></i>
                                </div>
                                <div class="activity-details">
                                    <h4><?php echo htmlspecialchars($order['item_title'] ?? 'Unknown Item'); ?></h4>
                                    <p>
                                        <?php echo $transactionText; ?> 
                                        <span class="text-muted">with</span> 
                                        <?php echo htmlspecialchars($otherUser); ?>
                                    </p>
                                </div>
                                <div class="activity-meta">
                                    <span class="activity-amount <?php echo $isBuyer ? 'text-danger' : 'text-success'; ?>">
                                        <?php echo $isBuyer ? '-' : '+'; ?>$<?php echo number_format($order['amount'] ?? 0, 2); ?>
                                    </span>
                                    <span class="activity-status <?php echo $statusClass; ?>">
                                        <?php echo ucfirst($order['status'] ?? 'unknown'); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-history fa-3x"></i>
                        <h3>No recent transactions</h3>
                        <p>Start buying or selling to see activity here.</p>
                        <a href="/marketplace/public/marketplace" class="btn btn-outline">
                            <i class="fas fa-store"></i> Browse Marketplace
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-user-circle"></i> Account Overview</h3>
                <a href="/marketplace/public/settings" class="btn-link">Edit Profile</a>
            </div>
            <div class="card-body">
                <div class="account-info">
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['username']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Full Name:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['full_name'] ?? 'Not set'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Trust Score:</span>
                        <span class="info-value trust-score">
                            <i class="fas fa-shield-alt"></i> <?php echo $user['trust_score'] ?? 50; ?> / 100
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Account Status:</span>
                        <span class="info-value status-active">
                            <i class="fas fa-check-circle"></i> <?php echo ucfirst($user['account_status'] ?? 'active'); ?>
                        </span>
                    </div>
                </div>
                
                <div class="account-actions">
                    <a href="/marketplace/public/deposit" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add Funds
                    </a>
                    <a href="/marketplace/public/withdraw" class="btn btn-outline">
                        <i class="fas fa-minus"></i> Withdraw Funds
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="content-card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="/marketplace/public/marketplace/create" class="quick-action">
                    <i class="fas fa-plus-circle"></i>
                    <span>Create Listing</span>
                </a>
                <a href="/marketplace/public/marketplace" class="quick-action">
                    <i class="fas fa-search"></i>
                    <span>Browse Items</span>
                </a>
                <a href="/marketplace/public/deposit" class="quick-action">
                    <i class="fas fa-wallet"></i>
                    <span>Add Funds</span>
                </a>
                <a href="/marketplace/public/settings" class="quick-action">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 25px 20px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        text-decoration: none;
        color: #475569;
        transition: all 0.3s;
        text-align: center;
    }
    
    .quick-action:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .quick-action i {
        font-size: 2rem;
        margin-bottom: 15px;
        color: #3b82f6;
    }
    
    .quick-action span {
        font-weight: 600;
        font-size: 1rem;
    }
    
    /* Status colors */
    .status-pending { color: #f59e0b; }
    .status-completed { color: #10b981; }
    .status-disputed { color: #ef4444; }
    .status-cancelled { color: #6b7280; }
    .status-unknown { color: #9ca3af; }
</style>

<?php 
// Include footer
require_once dirname(__DIR__) . '/layouts/footer.php'; 
?>