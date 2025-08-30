<?php
declare(strict_types=1);

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/test_errors.log');

// Load configuration and dependencies
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/User.php';
require __DIR__ . '/../app/Controllers/AuthController.php';

use App\Core\Database;
use App\Models\User;
use App\Controllers\AuthController;

// Test user data
$testUser = [
    'name' => 'Test User',
    'email' => 'test_' . time() . '@example.com',
    'password' => 'Test@1234',
    'password_confirmation' => 'Test@1234',
    'terms' => '1',
    '_token' => bin2hex(random_bytes(32)) // Simulate CSRF token
];

// Initialize database and auth controller
$db = Database::getConnection();
$authController = new AuthController();

// Function to simulate POST request
function simulatePostRequest(array $data) {
    $_POST = $data;
    $_SERVER['REQUEST_METHOD'] = 'POST';
    
    // Start output buffering
    ob_start();
    
    // Call the register method
    $authController = new App\Controllers\AuthController();
    $authController->register();
    
    // Get the output
    $output = ob_get_clean();
    
    return $output;
}

try {
    echo "=== Starting Registration Test ===\n";
    
    // 1. Check database connection
    echo "1. Testing database connection... ";
    $db->query('SELECT 1');
    echo "OK\n";
    
    // 2. Check if users table exists
    echo "2. Checking users table... ";
    $tableExists = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetchColumn();
    if (!$tableExists) {
        throw new Exception("Users table does not exist");
    }
    echo "OK\n";
    
    // 3. Check if test email already exists
    echo "3. Checking for existing test user... ";
    $userModel = new User();
    if ($userModel->findByEmail($testUser['email'])) {
        echo "Test user already exists, using different email... ";
        $testUser['email'] = 'test_' . time() . '_' . rand(1000, 9999) . '@example.com';
    }
    echo "OK\n";
    
    // 4. Simulate registration
    echo "4. Simulating registration...\n";
    $output = simulatePostRequest($testUser);
    
    // 5. Check if user was created
    echo "5. Verifying user creation... ";
    $user = $userModel->findByEmail($testUser['email']);
    if (!$user) {
        throw new Exception("User was not created in the database");
    }
    echo "OK\n";
    
    // 6. Verify user data
    echo "6. Verifying user data... ";
    if ($user['name'] !== $testUser['name'] || $user['email'] !== $testUser['email']) {
        throw new Exception("User data does not match");
    }
    echo "OK\n";
    
    // 7. Verify password hash
    echo "7. Verifying password hash... ";
    if (!password_verify($testUser['password'], $user['password'])) {
        throw new Exception("Password hash verification failed");
    }
    echo "OK\n";
    
    // 8. Clean up (remove test user)
    echo "8. Cleaning up... ";
    $db->prepare("DELETE FROM users WHERE email = ?")->execute([$testUser['email']]);
    echo "OK\n";
    
    echo "\n=== Registration Test Completed Successfully ===\n";
    echo "Test user email: " . $testUser['email'] . "\n";
    
} catch (Exception $e) {
    echo "\n=== TEST FAILED ===\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    
    // Check session for errors
    if (session_status() === PHP_SESSION_ACTIVE) {
        $sessionErrors = session_get('errors', []);
        if (!empty($sessionErrors)) {
            echo "\nSession errors:\n";
            print_r($sessionErrors);
        }
    }
    
    // Check database errors
    if (isset($db) && $db->errorCode() !== '00000') {
        $errorInfo = $db->errorInfo();
        echo "\nDatabase error: " . ($errorInfo[2] ?? 'Unknown error') . "\n";
    }
    
    exit(1);
}

// Helper function to get session data
function session_get($key, $default = null) {
    return $_SESSION['flash'][$key] ?? $default;
}
