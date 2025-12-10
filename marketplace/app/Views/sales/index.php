<?php
// app/Views/sales/index.php
$title = $title ?? 'My Sales';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-cash-register"></i> My Sales</h1>
        <p>Manage your sold items and track payments</p>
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
    
    <?php if (!empty($sales)): ?>
        <div class="sales-grid">
            <?php foreach ($sales as $sale): 
                $statusClass = str_replace('_', '-', $sale['status']);
                $statusText = ucfirst(str_replace('_', ' ', $sale['status']));
                if ($sale['status'] == 'pending' && ($sale['buyer_confirmed'] ?? false)) {
                    $statusText = 'Buyer Confirmed';
                }
            ?>
                <div class="sale-card status-<?php echo $sale['status']; ?>">
                    <div class="sale-header">
                        <div class="sale-title">
                            <h3><?php echo htmlspecialchars($sale['item_title']); ?></h3>
                            <span class="order-number">Order #<?php echo $sale['id']; ?></span>
                        </div>
                        <span class="status-badge status-<?php echo $statusClass; ?>">
                            <?php echo $statusText; ?>
                        </span>
                    </div>
                    
                    <div class="sale-details">
                        <div class="buyer-info">
                            <div class="info-label">Buyer:</div>
                            <div class="info-value">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($sale['buyer_username']); ?>
                            </div>
                        </div>
                        
                        <div class="sale-meta">
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-dollar-sign"></i> Sale Price:
                                </span>
                                <span class="meta-value price">$<?php echo number_format($sale['amount'], 2); ?></span>
                            </div>
                            
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-calendar-alt"></i> Order Date:
                                </span>
                                <span class="meta-value date"><?php echo date('M d, Y', strtotime($sale['created_at'])); ?></span>
                            </div>
                            
                            <?php if ($sale['status'] == 'completed' && !empty($sale['completed_at'])): ?>
                                <div class="meta-item">
                                    <span class="meta-label">
                                        <i class="fas fa-check-circle"></i> Completed:
                                    </span>
                                    <span class="meta-value date"><?php echo date('M d, Y', strtotime($sale['completed_at'])); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($sale['status'] == 'pending'): ?>
                        <div class="sale-actions">
                            <div class="proof-section">
                                <h4><i class="fas fa-file-upload"></i> Proof of Delivery</h4>
                                
                                <?php if (!empty($sale['proof_file'])): ?>
                                    <div class="proof-uploaded">
                                        <div class="proof-success">
                                            <i class="fas fa-check-circle"></i> Proof uploaded on 
                                            <?php echo date('M d, Y', strtotime($sale['proof_uploaded_at'])); ?>
                                        </div>
                                        <a href="/marketplace/public/uploads/proofs/<?php echo htmlspecialchars($sale['proof_file']); ?>" 
                                           target="_blank" 
                                           class="btn btn-outline btn-sm">
                                            <i class="fas fa-eye"></i> View Proof
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <form method="POST" action="/marketplace/public/my-sales" 
                                          enctype="multipart/form-data" 
                                          class="upload-form">
                                        <input type="hidden" name="order_id" value="<?php echo $sale['id']; ?>">
                                        <input type="hidden" name="action" value="upload_proof">
                                        
                                        <div class="upload-container">
                                            <div class="file-input">
                                                <input type="file" 
                                                       name="proof_file" 
                                                       id="proof_<?php echo $sale['id']; ?>"
                                                       accept=".jpg,.jpeg,.png,.pdf"
                                                       required>
                                                <label for="proof_<?php echo $sale['id']; ?>" class="file-label">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <span>Choose file</span>
                                                </label>
                                            </div>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-upload"></i> Upload
                                            </button>
                                        </div>
                                        <small class="form-help">Accepted: JPG, PNG, PDF (Max: 5MB)</small>
                                    </form>
                                <?php endif; ?>
                            </div>
                            
                            <div class="inactivity-section">
                                <?php if (!empty($sale['seller_reported_at'])): ?>
                                    <div class="reported-status">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>You reported buyer inactivity on <?php echo date('M d, Y', strtotime($sale['seller_reported_at'])); ?></span>
                                    </div>
                                <?php else: ?>
                                    <form method="POST" action="/marketplace/public/my-sales" class="inactivity-form">
                                        <input type="hidden" name="order_id" value="<?php echo $sale['id']; ?>">
                                        <input type="hidden" name="action" value="report_buyer_inactivity">
                                        <button type="submit" 
                                                class="btn btn-warning btn-sm"
                                                onclick="return confirm('Report buyer inactivity? This will alert admins to review the order.');">
                                            <i class="fas fa-gavel"></i> Report Buyer Inactivity
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php elseif ($sale['status'] == 'completed'): ?>
                        <div class="sale-completed">
                            <div class="completion-details">
                                <i class="fas fa-check-circle"></i>
                                <div class="completion-text">
                                    <strong>Transaction Completed</strong>
                                    <span>Payment has been released to your account</span>
                                </div>
                            </div>
                            <div class="completion-amount">
                                +$<?php echo number_format($sale['amount'], 2); ?>
                            </div>
                        </div>
                    <?php elseif ($sale['status'] == 'disputed'): ?>
                        <div class="sale-disputed">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>This order has an active dispute.</span>
                            <a href="/marketplace/public/disputes?order=<?php echo $sale['id']; ?>" class="btn-link">View Dispute</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-cash-register fa-4x"></i>
            </div>
            <h3>No Sales Yet</h3>
            <p>Your sales will appear here once someone buys your items.</p>
            <p class="empty-subtitle">List items to start selling on the marketplace.</p>
            <div class="empty-actions">
                <a href="/marketplace/public/my-listings" class="btn btn-outline">
                    <i class="fas fa-box"></i> My Listings
                </a>
                <a href="/marketplace/public/marketplace/create" class="btn btn-success">
                    <i class="fas fa-plus-circle"></i> List New Item
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Sales Styles */
    .sales-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .sale-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 25px;
        transition: transform 0.3s, box-shadow 0.3s;
        border-left: 5px solid #10b981;
    }
    
    .sale-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    
    .sale-card.status-pending {
        border-left-color: #f59e0b;
        background: linear-gradient(to right, rgba(254, 243, 199, 0.1), white);
    }
    
    .sale-card.status-completed {
        border-left-color: #10b981;
        background: linear-gradient(to right, rgba(209, 250, 229, 0.1), white);
    }
    
    .sale-card.status-disputed {
        border-left-color: #ef4444;
        background: linear-gradient(to right, rgba(254, 226, 226, 0.1), white);
    }
    
    .sale-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .sale-title {
        flex: 1;
    }
    
    .sale-title h3 {
        margin: 0 0 8px 0;
        color: #1f2937;
        font-size: 1.4rem;
        line-height: 1.4;
    }
    
    .sale-details {
        margin-bottom: 20px;
    }
    
    .buyer-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    
    .sale-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .sale-actions {
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .proof-section h4 {
        margin: 0 0 15px 0;
        color: #1f2937;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .proof-uploaded {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
        background: #d1fae5;
        border-radius: 8px;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    
    .proof-success {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }
    
    .upload-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .upload-container {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .file-input {
        flex: 1;
        position: relative;
    }
    
    .file-input input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

        .file-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        background: white;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        color: #6b7280;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .file-label:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }
    
    .form-help {
        color: #6b7280;
        font-size: 0.875rem;
        margin-top: 4px;
    }
    
    .inactivity-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .reported-status {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 8px;
        color: #92400e;
        font-size: 0.95rem;
    }
    
    .sale-completed {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        background: #d1fae5;
        border-radius: 8px;
        border: 1px solid #a7f3d0;
        color: #065f46;
        margin-top: 20px;
    }
    
    .completion-details {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .completion-text {
        display: flex;
        flex-direction: column;
    }
    
    .completion-text strong {
        font-size: 1.1rem;
    }
    
    .completion-text span {
        font-size: 0.95rem;
        opacity: 0.9;
    }
    
    .completion-amount {
        font-size: 1.8rem;
        font-weight: bold;
        color: #059669;
    }
    
    .sale-disputed {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px;
        background: #fee2e2;
        border-radius: 8px;
        border: 1px solid #fecaca;
        color: #991b1b;
        margin-top: 20px;
        font-size: 1rem;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-badge.status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    
    .status-badge.status-completed {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    
    .status-badge.status-disputed {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    
    .order-number {
        font-size: 0.875rem;
        color: #6b7280;
        background: #f3f4f6;
        padding: 4px 8px;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
    }
    
    .price {
        font-weight: bold;
        color: #059669;
        font-size: 1.1rem;
    }
    
    .date {
        color: #6b7280;
        font-size: 0.95rem;
    }
    
    .meta-label {
        color: #4b5563;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .meta-value {
        font-weight: 500;
        margin-left: 4px;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 6px;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .empty-icon {
        margin-bottom: 24px;
        color: #d1d5db;
    }
    
    .empty-state h3 {
        margin: 0 0 12px 0;
        color: #1f2937;
        font-size: 1.5rem;
    }
    
    .empty-state p {
        color: #6b7280;
        margin: 0 0 8px 0;
        font-size: 1.1rem;
    }
    
    .empty-subtitle {
        font-size: 1rem !important;
        opacity: 0.8;
    }
    
    .empty-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
    }
    
    .btn-outline {
        background: transparent;
        border: 2px solid #3b82f6;
        color: #3b82f6;
    }
    
    .btn-outline:hover {
        background: #3b82f6;
        color: white;
    }
    
    .btn-warning {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }
    
    .btn-warning:hover {
        background: #d97706;
        border-color: #d97706;
    }
    
    .btn-sm {
        padding: 8px 16px;
        font-size: 0.875rem;
    }
    
    .btn-link {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
        margin-left: auto;
    }
    
    .btn-link:hover {
        text-decoration: underline;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .sale-header {
            flex-direction: column;
            gap: 15px;
        }
        
        .status-badge {
            align-self: flex-start;
        }
        
        .sale-meta {
            grid-template-columns: 1fr;
        }
        
        .sale-actions {
            flex-direction: column;
        }
        
        .upload-container {
            flex-direction: column;
        }
        
        .file-input {
            width: 100%;
        }
        
        .sale-completed {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .empty-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .sale-card {
            padding: 20px;
        }
        
        .buyer-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
    }
    
    @media (max-width: 480px) {
        .sale-title h3 {
            font-size: 1.2rem;
        }
        
        .completion-details {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .completion-amount {
            font-size: 1.5rem;
        }
        
        .proof-success {
            flex-direction: column;
            text-align: center;
            gap: 5px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File input styling
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const label = this.nextElementSibling;
            const fileName = this.files[0]?.name || 'Choose file';
            label.querySelector('span').textContent = fileName;
            
            // Add visual feedback
            label.style.borderColor = '#10b981';
            label.style.backgroundColor = '#f0fdf4';
        });
    });
    
    // Form submission confirmation
    document.querySelectorAll('.inactivity-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to report buyer inactivity? This will alert administrators to review the order.')) {
                e.preventDefault();
            }
        });
    });
    
    // File size validation
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes
            const file = this.files[0];
            
            if (file && file.size > maxSize) {
                alert('File size exceeds 5MB limit. Please choose a smaller file.');
                this.value = '';
                const label = this.nextElementSibling;
                label.querySelector('span').textContent = 'Choose file';
                label.style.borderColor = '#d1d5db';
                label.style.backgroundColor = 'white';
            }
        });
    });
});
</script>