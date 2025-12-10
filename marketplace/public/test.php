<?php
echo "<h1>Testing MVC Setup</h1>";

// Check paths
echo "<h2>Checking Paths:</h2>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current Dir: " . __DIR__ . "<br>";

// Check if AuthController exists
$authControllerPath = dirname(__DIR__) . '/app/Controllers/AuthController.php';
echo "AuthController path: $authControllerPath<br>";
echo "Exists: " . (file_exists($authControllerPath) ? 'YES' : 'NO') . "<br>";

if (file_exists($authControllerPath)) {
    require_once $authControllerPath;
    echo "Class exists: " . (class_exists('AuthController') ? 'YES' : 'NO') . "<br>";
}

// Check all controllers
echo "<h2>All Controllers:</h2>";
$controllers = ['AuthController', 'DashboardController', 'ItemController', 'OrderController'];
foreach ($controllers as $controller) {
    $path = dirname(__DIR__) . "/app/Controllers/$controller.php";
    echo "$controller: " . (file_exists($path) ? 'EXISTS' : 'MISSING') . "<br>";
}
?>