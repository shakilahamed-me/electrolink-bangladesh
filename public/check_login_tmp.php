<?php
// Check LoginController and fix the actual login
$basePath = dirname(__DIR__);

// 1. Read LoginController
echo "<h2>Admin LoginController:</h2><pre>";
$loginCtrl = $basePath . '/app/Http/Controllers/Admin/LoginController.php';
if (file_exists($loginCtrl)) {
    echo htmlspecialchars(file_get_contents($loginCtrl));
}
echo "</pre>";

// 2. Check auth.php config for admin guard
echo "<h2>config/auth.php:</h2><pre>";
echo htmlspecialchars(file_get_contents($basePath . '/config/auth.php'));
echo "</pre>";

// 3. Check current admin in DB
$db_host = 'localhost';
$db_name = 'uniqtahg_web';
$db_user = 'uniqtahg_web';
$db_pass = 'F&7b%oI-LdbT';
$pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "<h2>Current admin data:</h2><pre>";
$a = $pdo->query("SELECT id, first_name, last_name, email, phone, status, role_id, deleted_at FROM admins WHERE id=1")->fetch(PDO::FETCH_ASSOC);
print_r($a);
echo "</pre>";

// 4. Check if login uses email or username field
// Try a manual auth test
echo "<h2>Manual auth test:</h2><pre>";
define('LARAVEL_START', microtime(true));
require $basePath . '/vendor/autoload.php';
$app = require_once $basePath . '/bootstrap/app.php';

$auth = $app->make('auth');
$guard = $auth->guard('admin');

// Try to retrieve user by credentials
$provider = $guard->getProvider();
$admin = $provider->retrieveByCredentials(['email' => 'admin@gmail.com']);
if ($admin) {
    echo "✅ User found: {$admin->email} | Status: {$admin->status}\n";
    $valid = $provider->validateCredentials($admin, ['password' => 'huYKgGJD7GHsEIgf']);
    echo "Password valid: " . ($valid ? "✅ YES" : "❌ NO") . "\n";
} else {
    echo "❌ User NOT found with email admin@gmail.com\n";
    // Try other fields
    $byId = $provider->retrieveById(1);
    if ($byId) {
        echo "But found by ID=1: {$byId->email} | Status: {$byId->status}\n";
        $valid = $provider->validateCredentials($byId, ['password' => 'huYKgGJD7GHsEIgf']);
        echo "Password valid: " . ($valid ? "✅ YES" : "❌ NO") . "\n";
    }
}
echo "</pre>";

@unlink(__FILE__);
echo "<p style='color:orange'><em>Script self-deleted.</em></p>";
?>
