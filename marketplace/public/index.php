<?php
/**
 * Marketplace - Front Controller
 * Handles all requests and routes them to appropriate controllers
 */

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONTROLLERS_PATH', APP_PATH . '/Controllers');
define('MODELS_PATH', APP_PATH . '/Models');
define('VIEWS_PATH', APP_PATH . '/Views');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Set to 0 for production

// Autoloader for Controllers and Models
spl_autoload_register(function ($className) {
    $paths = [
        CONTROLLERS_PATH . '/' . $className . '.php',
        MODELS_PATH . '/' . $className . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return true;
        }
    }
    
    return false;
});

// Load database configuration
require_once BASE_PATH . '/config/database.php';

/**
 * Simple Router Function
 */
function routeRequest() {
    // Get request URI and remove query string
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    
    // Remove script path from request URI
    $path = substr($requestUri, strlen($scriptPath));
    $path = trim($path, '/');
    
    // Default route
    if (empty($path)) {
        $path = 'login';
    }
    
    // Route definitions
    $routes = [
        // navbar | controllers | views
        'login' => ['AuthController', 'login'],
        'register' => ['AuthController', 'register'],
        'logout' => ['AuthController', 'logout'],
        'dashboard' => ['DashboardController', 'index'],
        'marketplace' => ['ItemController', 'index'],
        'my-listings' => ['ItemController', 'myListings'],
        'my-purchases' => ['PurchaseController', 'index'],
        'my-sales' => ['SaleController', 'index'],
        'disputes' => ['DisputeController', 'index'],
        'admin' => ['AdminController', 'index'],
        'settings' => ['SettingsController', 'index'],
        'deposit' => ['DepositController', 'index'],
        'withdraw' => ['WithdrawController', 'index'],
        'marketplace/create' => ['ItemController', 'create'],
    ];
    
    // Check if route exists
    if (!isset($routes[$path])) {
        show404();
        return;
    }
    
    list($controllerName, $method) = $routes[$path];
    
    // Load and execute controller
    loadController($controllerName, $method);
}

/**
 * Load Controller and Execute Method
 */
function loadController($controllerName, $method) {
    $controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';
    
    if (!file_exists($controllerFile)) {
        show404();
        return;
    }
    
    require_once $controllerFile;
    
    if (!class_exists($controllerName)) {
        show500("Controller class '$controllerName' not found.");
        return;
    }
    
    try {
        $controller = new $controllerName();
        
        if (!method_exists($controller, $method)) {
            show500("Method '$method' not found in $controllerName.");
            return;
        }
        
        $controller->$method();
    } catch (Exception $e) {
        show500($e->getMessage());
    }
}

/**
 * Show 404 Error Page
 */
function show404() {
    header("HTTP/1.0 404 Not Found");
    
    // Check if custom 404 page exists
    $errorPage = VIEWS_PATH . '/errors/404.php';
    if (file_exists($errorPage)) {
        include $errorPage;
    } else {
        echo '<h1>404 - Page Not Found</h1>';
        echo '<p>The page you requested could not be found.</p>';
    }
    exit();
}

/**
 * Show 500 Error Page
 */
function show500($message = '') {
    header("HTTP/1.0 500 Internal Server Error");
    
    // Log error for debugging
    error_log("500 Error: " . $message);
    
    // In production, show generic error
    if (ini_get('display_errors')) {
        echo '<h1>500 - Internal Server Error</h1>';
        echo '<p>' . htmlspecialchars($message) . '</p>';
    } else {
        echo '<h1>500 - Internal Server Error</h1>';
        echo '<p>Something went wrong. Please try again later.</p>';
    }
    exit();
}

// Start routing
routeRequest();
?>