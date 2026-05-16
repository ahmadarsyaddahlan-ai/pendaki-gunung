<?php

// Production Error Handling
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Secure Session Settings
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// Load Config
require_once '../app/Config/config.php';

// Autoload core classes
spl_autoload_register(function ($class) {

    // Fix for Linux case-sensitivity: map 'App\' namespace to 'app' folder
    if (strpos($class, 'App\\') === 0) {
        $class = 'app' . substr($class, 3);
    }

    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);

    $file = '..' . DIRECTORY_SEPARATOR . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Load Helpers
require_once '../app/Helpers/SessionHelper.php';
require_once '../app/Helpers/UrlHelper.php';

// Initialize App
$app = new \App\Core\App();
