<?php

// Default XAMPP local configuration
$config = [
    'host'     => getenv('DB_HOST') ?: 'localhost',
    'port'     => getenv('DB_PORT') ?: '3306',
    'dbname'   => getenv('DB_NAME') ?: 'laptop_inventory_db',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
];

// Optional local/production override (gitignored; generated during deploy or created on server)
$localConfigPath = __DIR__ . '/database.local.php';
if (file_exists($localConfigPath)) {
    $localConfig = require $localConfigPath;
    if (is_array($localConfig)) {
        $config = array_merge($config, $localConfig);
    }
}

$host     = trim((string) $config['host']);
$port     = trim((string) $config['port']);
$dbname   = trim((string) $config['dbname']);
$username = trim((string) $config['username']);
$password = (string) $config['password'];

try {
    // Create PDO Connection
    $dsn = "mysql:host=$host;" . ($port !== '' ? "port=$port;" : '') . "dbname=$dbname;charset=utf8";
    $conn = new PDO(
        $dsn,
        $username,
        $password
    );

    // Enable Error Reporting
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Database Connection Failed: " . $e->getMessage());
    $configHint = file_exists($localConfigPath) ? '' : ' (config/database.local.php not found; using defaults)';
    die("Database Connection Failed" . $configHint . ": " . htmlspecialchars($e->getMessage()));
}
