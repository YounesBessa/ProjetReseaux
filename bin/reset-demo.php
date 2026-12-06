<?php
/**
 * Wipes the database and reloads the schema + demo data (sql/schema.sql, sql/seed.sql).
 * Also used for a first install on a local MySQL.
 *
 *   php bin/reset-demo.php
 *   docker compose -f compose.demo.yaml exec app php bin/reset-demo.php   (e.g. nightly from cron)
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../inc/pdo.php';

$tables = ['ort_rate_limit', 'ort_trams', 'ort_message', 'ort_users'];
foreach ($tables as $table) {
    $pdo->exec('DROP TABLE IF EXISTS `' . $table . '`');
}

foreach (['schema.sql', 'seed.sql'] as $file) {
    $sql = file_get_contents(__DIR__ . '/../sql/' . $file);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }
    echo "Loaded sql/$file\n";
}

echo "Demo database reset. Login: demo@example.com / demo-password\n";
