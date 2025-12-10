<?php
// app/Views/marketplace/index.php
$title = $title ?? 'Marketplace';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-store"></i> Marketplace</h1>
        <p>Browse items for sale</p>
    </div>
    
    <!-- Search and Filter -->
    <div class="search-container">
        <form method="GET" action="/marketplace/public/marketplace" class="search-form">
            <div class="search-box">
                <input type="text" 
                       name="search" 
                       placeholder="Search items..." 
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
            
            <div class="filter-options">
                <select name="category">
                    <option value="">All Categories</option>
                    <option value="electronics" <?php echo ($_GET['category'] ?? '') == 'electronics' ? 'selected' : ''; ?>>Electronics</option>
                    <option value="clothing" <?php echo ($_GET['category'] ?? '') == 'clothing' ? 'selected' : ''; ?>>Clothing</option>
                    <option value="books" <?php echo ($_GET['category'] ?? '') == 'books' ? 'selected' : ''; ?>>Books</option>
                    <option value="other" <?php echo ($_GET['category'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                </select>
                
                <div class="price-range">
                    <input type="number" 
                           name="min_price" 
                           placeholder="Min $" 
                           value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                    <span>to</span>
                    <input type="number" 
                           name="max_price" 
                           placeholder="Max $" 
                           value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                </div>
            </div>
        </form>
    </div>
    
    <!-- Items Grid -->
    <div class="marketplace-grid">
        <?php if (!empty($items)): ?>
            <?php foreach ($items as $item): ?>
                <div class="marketplace-item">
                    <div class="item-image">
                        <div class="image-placeholder">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    <div class="item-content">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p class="item-description"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</p>
                        
                        <div class="item-meta">
                            <div class="item-price">$<?php echo number_format($item['price'], 2); ?></div>
                            <div class="item-seller">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($item['seller_username']); ?>
                                <span class="trust-score"><?php echo $item['trust_score']; ?>%</span>
                            </div>
                        </div>
                        
                        <div class="item-actions">
                            <a href="/marketplace/public/item/<?php echo $item['id']; ?>" class="btn btn-primary btn-block">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-search fa-3x"></i>
                <h3>No Items Found</h3>
                <p>Try adjusting your search filters or check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Marketplace Styles */
    .search-container {
        margin-bottom: 30px;
    }
    
    .search-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .search-box {
        display: flex;
        gap: 10px;
    }
    
    .search-box input {
        flex: 1;
        padding: 12px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
    }
    
    .filter-options {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .filter-options select {
        padding: 10px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: white;
    }
    
    .price-range {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .price-range input {
        width: 100px;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
    }
    
    .marketplace-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }
    
    .marketplace-item {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s;
    }
    
    .marketplace-item:hover {
        transform: translateY(-5px);
    }
    
    .item-image {
        height: 180px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .image-placeholder {
        color: #9ca3af;
        font-size: 3rem;
    }
    
    .item-content {
        padding: 20px;
    }
    
    .item-content h3 {
        margin: 0 0 10px 0;
        color: #1f2937;
        font-size: 1.2rem;
        line-height: 1.4;
    }
    
    .item-description {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 15px;
        line-height: 1.5;
    }
    
    .item-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding: 15px 0;
        border-top: 1px solid #f3f4f6;
    }
    
    .item-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #10b981;
    }
    
    .item-seller {
        font-size: 0.9rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .trust-score {
        background: #d1fae5;
        color: #065f46;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    @media (max-width: 768px) {
        .marketplace-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-options {
            flex-direction: column;
            align-items: stretch;
        }
        
        .price-range input {
            width: 100%;
        }
    }
</style>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>