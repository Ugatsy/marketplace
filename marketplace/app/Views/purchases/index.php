<?php
// app/Views/purchases/index.php
$title = $title ?? 'My Purchases';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-shopping-cart"></i> My Purchases</h1>
        <p>View and manage your purchased items</p>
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
    
    <?php if (!empty($purchases)): ?>
        <div class="purchases-grid">
            <?php foreach ($purchases as $purchase): 
                $statusClass = str_replace('_', '-', $purchase['status']);
                $statusText = ucfirst(str_replace('_', ' ', $purchase['status']));
            ?>
                <div class="purchase-card status-<?php echo $purchase['status']; ?>">
                    <div class="purchase-header">
                        <div class="purchase-title">
                            <h3><?php echo htmlspecialchars($purchase['item_title']); ?></h3>
                            <span class="order-number">Order #<?php echo $purchase['id']; ?></span>
                        </div>
                        <span class="status-badge status-<?php echo $statusClass; ?>">
                            <?php echo $statusText; ?>
                        </span>
                    </div>
                    
                    <div class="purchase-details">
                        <div class="seller-info">
                            <div class="info-label">Seller:</div>
                            <div class="info-value">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($purchase['seller_name'] ?? $purchase['seller_username']); ?>
                                <?php if (isset($purchase['seller_trust_score'])): ?>
                                    <span class="trust-badge">Trust: <?php echo $purchase['seller_trust_score']; ?>%</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="purchase-meta">
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-dollar-sign"></i> Price:
                                </span>
                                <span class="meta-value price">$<?php echo number_format($purchase['amount'], 2); ?></span>
                            </div>
                            
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-calendar-alt"></i> Date:
                                </span>
                                <span class="meta-value date"><?php echo date('M d, Y', strtotime($purchase['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($purchase['status'] == 'pending'): ?>
                        <div class="purchase-actions">
                            <form method="POST" action="/marketplace/public/my-purchases" 
                                  onsubmit="return confirm('Have you received the item and want to complete the transaction?');">
                                <input type="hidden" name="order_id" value="<?php echo $purchase['id']; ?>">
                                <input type="hidden" name="action" value="confirm_delivery">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Confirm Delivery
                                </button>
                            </form>
                            
                            <a href="/marketplace/public/disputes?order=<?php echo $purchase['id']; ?>" class="btn btn-outline btn-danger">
                                <i class="fas fa-exclamation-triangle"></i> Open Dispute
                            </a>
                            
                            <form method="POST" action="/marketplace/public/my-purchases" style="margin-top: 10px;">
                                <input type="hidden" name="order_id" value="<?php echo $purchase['id']; ?>">
                                <input type="hidden" name="action" value="report_seller_inactivity">
                                <button type="submit" class="btn btn-warning btn-sm" 
                                        onclick="return confirm('Report seller inactivity? This will alert admins.');">
                                    <i class="fas fa-gavel"></i> Report Seller Inactivity
                                </button>
                            </form>
                        </div>
                    <?php elseif ($purchase['status'] == 'completed'): ?>
                        <div class="purchase-completed">
                            <i class="fas fa-check-circle"></i>
                            <span>Transaction completed on <?php echo date('M d, Y', strtotime($purchase['completed_at'] ?? $purchase['updated_at'])); ?></span>
                        </div>
                    <?php elseif ($purchase['status'] == 'disputed'): ?>
                        <div class="purchase-disputed">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>This order has an active dispute.</span>
                            <a href="/marketplace/public/disputes?order=<?php echo $purchase['id']; ?>" class="btn-link">View Dispute</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-shopping-cart fa-4x"></i>
            </div>
            <h3>No Purchases Yet</h3>
            <p>Items you buy will appear here.</p>
            <p class="empty-subtitle">Browse the marketplace to find items you want to purchase.</p>
            <a href="/marketplace/public/marketplace" class="btn btn-primary btn-lg">
                <i class="fas fa-store"></i> Browse Marketplace
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Purchases Styles */
    .purchases-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .purchase-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 25px;
        transition: transform 0.3s, box-shadow 0.3s;
        border-left: 5px solid #3b82f6;
    }
    
    .purchase-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    
    .purchase-card.status-completed {
        border-left-color: #10b981;
        background: linear-gradient(to right, rgba(209, 250, 229, 0.1), white);
    }
    
    .purchase-card.status-pending {
        border-left-color: #f59e0b;
        background: linear-gradient(to right, rgba(254, 243, 199, 0.1), white);
    }
    
    .purchase-card.status-disputed,
    .purchase-card.status-dispute {
        border-left-color: #ef4444;
        background: linear-gradient(to right, rgba(254, 226, 226, 0.1), white);
    }
    
    .purchase-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .purchase-title {
        flex: 1;
    }
    
    .purchase-title h3 {
        margin: 0 0 8px 0;
        color: #1f2937;
        font-size: 1.4rem;
        line-height: 1.4;
    }
    
    .order-number {
        font-size: 0.9rem;
        color: #6b7280;
        font-family: monospace;
        background: #f9fafb;
        padding: 3px 8px;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
    }
    
    .purchase-details {
        margin-bottom: 20px;
    }
    
    .seller-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    
    .info-label {
        font-weight: 600;
        color: #4b5563;
        min-width: 60px;
    }
    
    .info-value {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #374151;
    }
    
    .trust-badge {
        background: #d1fae5;
        color: #065f46;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid #a7f3d0;
    }
    
    .purchase-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: #f9fafb;
        border-radius: 8px;
    }
    
    .meta-label {
        color: #6b7280;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .meta-value {
        font-weight: 600;
        color: #1f2937;
    }
    
    .meta-value.price {
        color: #10b981;
        font-size: 1.2rem;
    }
    
    .meta-value.date {
        color: #6b7280;
    }
    
    .purchase-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
    }
    
    .purchase-actions form {
        display: inline-block;
    }
    
    .purchase-completed,
    .purchase-disputed {
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
    }
    
    .purchase-completed {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    
    .purchase-disputed {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }
    
    .btn-link {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 600;
        margin-left: auto;
    }
    
    .btn-link:hover {
        text-decoration: underline;
    }
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
    }
    
    /* Status Badges */
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    
    .status-completed {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    
    .status-disputed,
    .status-dispute {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }
    
    .status-cancelled {
        background: #e5e7eb;
        color: #6b7280;
        border: 1px solid #d1d5db;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .purchase-header {
            flex-direction: column;
            gap: 10px;
        }
        
        .purchase-meta {
            grid-template-columns: 1fr;
        }
        
        .purchase-actions {
            flex-direction: column;
        }
        
        .purchase-actions .btn {
            width: 100%;
            text-align: center;
        }
        
        .seller-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
    }
</style>

<script>
    // Confirmation for actions
    document.addEventListener('DOMContentLoaded', function() {
        // Confirm delivery
        const confirmForms = document.querySelectorAll('form[onsubmit*="confirm"]');
        confirmForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Have you received the item and want to complete the transaction?')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
        
        // Report inactivity
        const reportForms = document.querySelectorAll('form[onsubmit*="report"]');
        reportForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Report inactivity? This will alert admins to review the order.')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>