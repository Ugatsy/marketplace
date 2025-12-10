<?php
$title = 'Admin Dashboard';
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1>
        <p>System administration and management</p>
    </div>
    
    <!-- Admin Stats -->
    <div class="stats-grid">
        <div class="stat-card stat-info">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>Total Users</h3>
                <p class="stat-value">0</p>
            </div>
        </div>
        
        <div class="stat-card stat-warning">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-content">
                <h3>Pending Disputes</h3>
                <p class="stat-value">0</p>
            </div>
        </div>
        
        <div class="stat-card stat-success">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <h3>Today's Revenue</h3>
                <p class="stat-value">$0.00</p>
            </div>
        </div>
        
        <div class="stat-card stat-danger">
            <div class="stat-icon">
                <i class="fas fa-ban"></i>
            </div>
            <div class="stat-content">
                <h3>Suspended Accounts</h3>
                <p class="stat-value">0</p>
            </div>
        </div>
    </div>
    
    <!-- Admin Actions -->
    <div class="content-grid">
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-tools"></i> Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="action-grid">
                    <a href="#" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Add User</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>View Transactions</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-gavel"></i>
                        <span>Resolve Disputes</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-cog"></i>
                        <span>System Settings</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-chart-bar"></i>
                        <span>View Reports</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-bell"></i>
                        <span>Notifications</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-pie"></i> System Overview</h3>
            </div>
            <div class="card-body">
                <div class="system-stats">
                    <div class="stat-item">
                        <span class="stat-label">Platform Balance:</span>
                        <span class="stat-value">$0.00</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total Listings:</span>
                        <span class="stat-value">0</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Active Orders:</span>
                        <span class="stat-value">0</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Completed Today:</span>
                        <span class="stat-value">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="content-card">
        <div class="card-header">
            <h3><i class="fas fa-history"></i> Recent System Activity</h3>
        </div>
        <div class="card-body">
            <div class="empty-state">
                <i class="fas fa-info-circle fa-3x"></i>
                <h3>No Recent Activity</h3>
                <p>System activity will appear here.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px 15px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        text-decoration: none;
        color: #475569;
        transition: all 0.3s;
        text-align: center;
    }
    
    .action-btn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }
    
    .action-btn i {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: #3b82f6;
    }
    
    .action-btn span {
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    .system-stats {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .stat-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .stat-label {
        color: #64748b;
    }
    
    .stat-value {
        font-weight: 600;
        color: #1e293b;
    }
</style>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>