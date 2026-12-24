<?php
// Runs every file in migrations/ that has not run yet.
// Usage: php migrate.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once(__DIR__ . '/config.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->query("CREATE TABLE IF NOT EXISTS migrations (
        name VARCHAR(255) PRIMARY KEY,
        ran_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $done = array_column($conn->query("SELECT name FROM migrations")->fetch_all(), 0);

    foreach (glob(__DIR__ . '/migrations/*.sql') as $file) {
        $name = basename($file);
        if (in_array($name, $done, true)) {
            echo "skip  $name\n";
            continue;
        }
        $conn->multi_query(file_get_contents($file));
        while ($conn->more_results()) {
            $conn->next_result(); // throws if a later statement fails
        }
        $stmt = $conn->prepare("INSERT INTO migrations (name) VALUES (?)");
        $stmt->bind_param('s', $name);
        $stmt->execute();
        echo "done  $name\n";
    }
} catch (mysqli_sql_exception $e) {
    fwrite(STDERR, "Migration failed: " . $e->getMessage() . "\n");
    exit(1);
}
