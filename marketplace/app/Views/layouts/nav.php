<?php
require_once __DIR__ . '/../../Models/AuthManager.php';
$authManager = new AuthManager();
$user = $authManager->getUserData($_SESSION['user_id']);
?>
<nav class="navbar">
    <div class="nav-brand">
        <h1><i class="fas fa-shield-alt"></i> Secure Marketplace</h1>
    </div>
    <div class="nav-links">
        <a href="/marketplace/public/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="/marketplace/public/marketplace"><i class="fas fa-store"></i> Marketplace</a>
        <a href="/marketplace/public/my-listings"><i class="fas fa-box"></i> My Listings</a>
        <a href="/marketplace/public/my-purchases"><i class="fas fa-shopping-basket"></i> Purchases</a>
        <a href="/marketplace/public/my-sales"><i class="fas fa-receipt"></i> Sales</a>
        <?php if ($user['is_admin']): ?>
            <a href="/marketplace/public/admin" class="admin-link"><i class="fas fa-user-shield"></i> Admin</a>
        <?php endif; ?>
        <div class="user-dropdown">
            <button class="user-btn">
                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user['username']); ?>
            </button>
            <div class="dropdown-content">
                <a href="/marketplace/public/settings"><i class="fas fa-cog"></i> Settings</a>
                <a href="/marketplace/public/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>