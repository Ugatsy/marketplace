<?php
// app/Views/items/my_listings.php
$title = $title ?? 'My Listings';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-box"></i> My Listings</h1>
        <p>Manage your items for sale</p>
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
    
    <div class="action-bar">
        <a href="/marketplace/public/marketplace/create" class="btn btn-success">
            <i class="fas fa-plus-circle"></i> List New Item
        </a>
        <a href="/marketplace/public/dashboard" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <?php if (!empty($items)): ?>
        <div class="items-grid">
            <?php foreach ($items as $item): ?>
                <div class="item-card">
                    <div class="item-header">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <span class="status-badge status-<?php echo $item['status']; ?>">
                            <?php echo ucfirst($item['status']); ?>
                        </span>
                    </div>
                    
                    <div class="item-description">
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                    
                    <div class="item-meta">
                        <div class="meta-item">
                            <span class="meta-label">Price:</span>
                            <span class="meta-value price">$<?php echo number_format($item['price'], 2); ?></span>
                        </div>
                        
                        <div class="meta-item">
                            <span class="meta-label">Collateral:</span>
                            <span class="meta-value collateral">$<?php echo number_format($item['required_collateral'], 2); ?></span>
                        </div>
                        
                        <?php if (!empty($item['category'])): ?>
                            <div class="meta-item">
                                <span class="meta-label">Category:</span>
                                <span class="meta-value category"><?php echo htmlspecialchars($item['category']); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="meta-item">
                            <span class="meta-label">Listed:</span>
                            <span class="meta-value date"><?php echo date('M d, Y', strtotime($item['created_at'])); ?></span>
                        </div>
                    </div>
                    
                    <?php if ($item['status'] == 'active'): ?>
                        <div class="item-actions">
                            <form method="POST" action="/marketplace/public/my-listings" 
                                  onsubmit="return confirm('Are you sure you want to remove this item? Your collateral will be released.');">
                                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                <input type="hidden" name="delete_item" value="1">
                                <button type="submit" class="btn btn-danger btn-block">
                                    <i class="fas fa-trash"></i> Remove Listing
                                </button>
                            </form>
                        </div>
                    <?php elseif ($item['status'] == 'pending'): ?>
                        <div class="item-info">
                            <p class="info-note">
                                <i class="fas fa-clock"></i> This item has a pending order.
                            </p>
                        </div>
                    <?php elseif ($item['status'] == 'sold'): ?>
                        <div class="item-info">
                            <p class="info-note success">
                                <i class="fas fa-check-circle"></i> This item has been sold.
                            </p>
                            <?php if (!empty($item['sold_at'])): ?>
                                <p class="info-date">
                                    Sold on: <?php echo date('M d, Y', strtotime($item['sold_at'])); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-box-open fa-4x"></i>
            </div>
            <h3>No Items Listed</h3>
            <p>You haven't listed any items for sale yet.</p>
            <p class="empty-subtitle">Start selling by creating your first listing!</p>
            <a href="/marketplace/public/marketplace/create" class="btn btn-success btn-lg">
                <i class="fas fa-plus-circle"></i> List Your First Item
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Items Grid Styles */
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .items-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }
    
    .item-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }
    
    .item-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    
    .item-header {
        padding: 20px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }
    
    .item-header h3 {
        margin: 0;
        font-size: 1.3rem;
        color: #1f2937;
        flex: 1;
        line-height: 1.4;
    }
    
    .item-description {
        padding: 20px;
        flex: 1;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .item-description p {
        margin: 0;
        color: #6b7280;
        line-height: 1.6;
        display: -webkit-box;
        display: -moz-box;
        display: box;
        -webkit-line-clamp: 3;
        -moz-line-clamp: 3;
        line-clamp: 3;
        -webkit-box-orient: vertical;
        -moz-box-orient: vertical;
        box-orient: vertical;
        overflow: hidden;
    }
    
    .item-meta {
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .meta-label {
        font-size: 0.85rem;
        color: #9ca3af;
        font-weight: 500;
    }
    
    .meta-value {
        font-weight: 600;
        color: #374151;
    }
    
    .meta-value.price {
        color: #10b981;
        font-size: 1.2rem;
    }
    
    .meta-value.collateral {
        color: #f59e0b;
    }
    
    .meta-value.category {
        color: #3b82f6;
    }
    
    .meta-value.date {
        color: #6b7280;
        font-size: 0.9rem;
    }
    
    .item-actions {
        padding: 20px;
    }
    
    .item-info {
        padding: 20px;
        text-align: center;
        background: #f9fafb;
    }
    
    .info-note {
        color: #6b7280;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .info-note.success {
        color: #10b981;
    }
    
    .info-date {
        font-size: 0.9rem;
        color: #9ca3af;
        margin-top: 5px;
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
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    
    .status-sold {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }
    
    .status-removed {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-top: 30px;
    }
    
    .empty-icon {
        margin-bottom: 25px;
        color: #d1d5db;
    }
    
    .empty-state h3 {
        color: #374151;
        font-size: 1.8rem;
        margin-bottom: 10px;
    }
    
    .empty-state p {
        color: #6b7280;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }
    
    .empty-subtitle {
        font-size: 0.95rem;
        margin-bottom: 30px !important;
    }
    
    .btn-lg {
        padding: 15px 30px;
        font-size: 1.1rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .items-grid {
            grid-template-columns: 1fr;
        }
        
        .item-meta {
            grid-template-columns: 1fr;
        }
        
        .action-bar {
            flex-direction: column;
            gap: 15px;
            align-items: stretch;
        }
        
        .action-bar .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<script>
    // Confirm deletion
    document.querySelectorAll('form[onsubmit]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to remove this item? Your collateral will be released.')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Expand description on click (for mobile)
    document.querySelectorAll('.item-description p').forEach(desc => {
        desc.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                if (this.style.webkitLineClamp) {
                    this.style.webkitLineClamp = '';
                } else {
                    this.style.webkitLineClamp = '3';
                }
            }
        });
    });
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>