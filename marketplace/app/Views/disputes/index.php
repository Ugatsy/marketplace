<?php
$title = 'Disputes';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-exclamation-triangle"></i> Disputes</h1>
        <p>Manage and resolve transaction disputes</p>
    </div>
    
    <div class="content-grid">
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-clock"></i> Active Disputes</h3>
                <span class="badge badge-warning">0</span>
            </div>
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-exclamation-triangle fa-3x"></i>
                    <h3>No Active Disputes</h3>
                    <p>You don't have any active disputes at the moment.</p>
                </div>
            </div>
        </div>
        
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-history"></i> Dispute History</h3>
            </div>
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-history fa-3x"></i>
                    <h3>No Past Disputes</h3>
                    <p>You haven't been involved in any disputes yet.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-header">
            <h3><i class="fas fa-question-circle"></i> About Disputes</h3>
        </div>
        <div class="card-body">
            <div class="info-section">
                <h4><i class="fas fa-shield-alt text-success"></i> How Disputes Work</h4>
                <ul>
                    <li>Disputes can be opened when there's an issue with a transaction</li>
                    <li>Both buyers and sellers can open disputes within 7 days of purchase</li>
                    <li>A middleman will be assigned to review the case</li>
                    <li>Resolution typically takes 2-5 business days</li>
                </ul>
                
                <h4><i class="fas fa-exclamation-circle text-danger"></i> When to Open a Dispute</h4>
                <ul>
                    <li>Item not received</li>
                    <li>Item significantly different from description</li>
                    <li>Damaged or defective item</li>
                    <li>Seller not responding</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>