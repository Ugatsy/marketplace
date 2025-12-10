<?php
// app/Views/layouts/header.php
require_once dirname(__DIR__, 2) . '/Models/AuthManager.php';

$authManager = new AuthManager();
$user = $authManager->getUserData($_SESSION['user_id']);

// Get current page for active state
$currentUri = $_SERVER['REQUEST_URI'];
$basePath = '/marketplace/public/';

// Remove base path to get current page
$currentPage = str_replace($basePath, '', $currentUri);
$currentPage = explode('?', $currentPage)[0]; // Remove query string
$currentPage = trim($currentPage, '/');

// Default to dashboard if empty
if (empty($currentPage)) {
    $currentPage = 'dashboard';
}

// Get first segment for parent active state (e.g., 'my-purchases' → 'my-purchases')
$pageSegments = explode('/', $currentPage);
$mainPage = $pageSegments[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Secure Marketplace'; ?></title>
    <link rel="stylesheet" href="/marketplace/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Navigation Styles */
        .navbar {
            background: white;
            padding: 0 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            position: sticky;
            top: 10px;
            z-index: 1000;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-brand h1 {
            color: #3b82f6;
            font-size: 1.5rem;
            margin: 0;
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .nav-link {
            text-decoration: none;
            color: #4b5563;
            padding: 15px 12px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            position: relative;
        }
        
        .nav-link:hover {
            background: #f3f4f6;
            color: #3b82f6;
        }
        
        .nav-link.active {
            background: #e0e7ff;
            color: #3b82f6;
            font-weight: 600;
        }
        
        .nav-link.active:after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 12px;
            right: 12px;
            height: 3px;
            background: #3b82f6;
            border-radius: 3px 3px 0 0;
        }
        
        .nav-link.admin-link {
            color: #ef4444;
        }
        
        .nav-link.admin-link:hover {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .nav-link.admin-link.active {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .nav-link.admin-link.active:after {
            background: #dc2626;
        }
        
        .nav-link.logout-link {
            color: #ef4444;
        }
        
        .nav-link.logout-link:hover {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            background: #f9fafb;
            border-radius: 8px;
            margin-left: 15px;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: #3b82f6;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .username {
            font-weight: 500;
            color: #1f2937;
        }
        
        .trust-badge {
            display: inline-block;
            padding: 2px 8px;
            background: #d1fae5;
            color: #065f46;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 5px;
        }
        
        /* Mobile menu toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
            padding: 10px;
        }
        
        /* Overlay for mobile */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 18px;
            height: 18px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .nav-menu {
                gap: 3px;
            }
            
            .nav-link {
                padding: 12px 8px;
                font-size: 0.9rem;
            }
            
            .nav-link span {
                display: none;
            }
            
            .nav-link i {
                font-size: 1.1rem;
            }
            
            .user-info .username {
                display: none;
            }
            
            .trust-badge {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 0 15px;
                border-radius: 8px;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .nav-menu {
                position: fixed;
                top: 0;
                right: -300px;
                width: 280px;
                height: 100vh;
                background: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: -5px 0 15px rgba(0,0,0,0.1);
                transition: right 0.3s ease;
                z-index: 1001;
                gap: 5px;
                align-items: stretch;
                overflow-y: auto;
            }
            
            .nav-menu.active {
                right: 0;
            }
            
            .nav-link {
                width: 100%;
                padding: 15px;
                justify-content: flex-start;
                border-radius: 8px;
                margin-bottom: 5px;
            }
            
            .nav-link span {
                display: inline;
            }
            
            .nav-link.active:after {
                display: none;
            }
            
            .nav-link.active {
                border-left: 4px solid #3b82f6;
                border-radius: 8px 0 0 8px;
            }
            
            .nav-link.admin-link.active {
                border-left-color: #dc2626;
            }
            
            .user-info {
                margin: 20px 0 0 0;
                width: 100%;
                justify-content: center;
                padding: 15px;
            }
            
            .user-info .username {
                display: block;
            }
            
            .trust-badge {
                display: inline-block;
            }
            
            .overlay.active {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-shield-alt fa-lg" style="color: #3b82f6;"></i>
                <h1>Secure Marketplace</h1>
            </div>
            
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="nav-menu" id="navMenu">
                <!-- Dashboard -->
                <a href="/marketplace/public/dashboard" 
                   class="nav-link <?php echo ($mainPage == 'dashboard' || $currentPage == 'dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Marketplace -->
                <a href="/marketplace/public/marketplace" 
                   class="nav-link <?php echo ($mainPage == 'marketplace' || $currentPage == 'marketplace') ? 'active' : ''; ?>">
                    <i class="fas fa-store"></i>
                    <span>Marketplace</span>
                </a>
                
                <!-- My Listings -->
                <a href="/marketplace/public/my-listings" 
                   class="nav-link <?php echo ($mainPage == 'my-listings' || $currentPage == 'my-listings') ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>My Listings</span>
                </a>
                
                <!-- Purchases -->
                <a href="/marketplace/public/my-purchases" 
                   class="nav-link <?php echo ($mainPage == 'my-purchases' || $currentPage == 'my-purchases') ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Purchases</span>
                    <span class="notification-badge">0</span>
                </a>
                
                <!-- Sales -->
                <a href="/marketplace/public/my-sales" 
                   class="nav-link <?php echo ($mainPage == 'my-sales' || $currentPage == 'my-sales') ? 'active' : ''; ?>">
                    <i class="fas fa-receipt"></i>
                    <span>Sales</span>
                    <span class="notification-badge">0</span>
                </a>
                
                <!-- Disputes -->
                <a href="/marketplace/public/disputes" 
                   class="nav-link <?php echo ($mainPage == 'disputes' || $currentPage == 'disputes') ? 'active' : ''; ?>">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Disputes</span>
                    <span class="notification-badge">0</span>
                </a>
                
                <!-- Admin (only for admin users) -->
                <?php if ($user['is_admin']): ?>
                    <a href="/marketplace/public/admin" 
                       class="nav-link admin-link <?php echo ($mainPage == 'admin' || $currentPage == 'admin') ? 'active' : ''; ?>">
                        <i class="fas fa-user-shield"></i>
                        <span>Admin</span>
                        <span class="notification-badge">3</span>
                    </a>
                <?php endif; ?>
                
                <!-- Settings -->
                <a href="/marketplace/public/settings" 
                   class="nav-link <?php echo ($mainPage == 'settings' || $currentPage == 'settings') ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                
                <!-- Logout -->
                <a href="/marketplace/public/logout" class="nav-link logout-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                
                <!-- User Info -->
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <div>
                        <div class="username"><?php echo htmlspecialchars($user['username']); ?></div>
                        <div class="trust-badge">Trust: <?php echo $user['trust_score']; ?>%</div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="overlay" id="overlay"></div>
    
    <!-- Main Content Container -->
    <div class="container">