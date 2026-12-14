<?php
// Secret key check jate onno keu run korte na pare
if (($_GET['key'] ?? '') !== 'mithu808') {
    http_response_code(403);
    exit('Forbidden');
}

header('Content-Type: text/plain; charset=utf-8');

// PipraPay config load (jodi pp-config.php thake)
if (file_exists(__DIR__ . '/pp-config.php')) {
    require_once __DIR__ . '/pp-config.php';
}

$host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '');
$port = defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: '3306');
$name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: '');
$user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: '');
$pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');

// Host-er sathe port thakle alada kora
if (strpos($host, ':') !== false) {
    [$host, $port] = explode(':', $host, 2);
}

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
    ]);

    echo "Connected OK!\n\n";

    // Currency related tables khuje ber kora
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "All Tables:\n" . implode(', ', $tables) . "\n\n";

    foreach ($tables as $t) {
        if (stripos($t, 'curr') !== false || stripos($t, 'brand') !== false) {
            echo "=== Structure of {$t} ===\n";
            $cols = $pdo->query("DESCRIBE `{$t}`")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($cols as $c) {
                echo "{$c['Field']} | {$c['Type']} | Null:{$c['Null']} | Default:" . ($c['Default'] ?? 'NULL') . "\n";
            }
            $rows = $pdo->query("SELECT * FROM `{$t}` LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
            echo "Rows (" . count($rows) . "): " . json_encode($rows) . "\n\n";
        }
    }
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}
