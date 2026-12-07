<?php

declare(strict_types=1);

/**
 * Applies migrations/migrate_db.php (raw SQL) to the database configured
 * in config/db.php. Safe to run multiple times: existing columns and
 * initial data are skipped.
 *
 * Optionally creates a CMS administrator when ADMIN_PASSWORD is set.
 */

$root = dirname(__DIR__, 2);

/** @var array{class: string, dsn: string, username: string, password: string} $dbConfig */
$dbConfig = require $root . '/config/db.php';

echo "Connecting to {$dbConfig['dsn']} as {$dbConfig['username']}...\n";

try {
    $pdo = new PDO($dbConfig['dsn'], $dbConfig['username'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, "Database connection failed: {$e->getMessage()}\n");
    exit(1);
}

function tableHasRows(PDO $pdo, string $table): bool
{
    try {
        return (int) $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn() > 0;
    } catch (PDOException $e) {
        return false;
    }
}

/** @var array<string, string> $statements */
$statements = require $root . '/migrations/migrate_db.php';

foreach ($statements as $name => $sql) {
    // The only INSERT seeds the initial app_config row.
    if (stripos(ltrim($sql), 'INSERT') === 0 && tableHasRows($pdo, 'app_config')) {
        echo "[skip] {$name} (initial data already exists)\n";
        continue;
    }

    try {
        $pdo->exec($sql);
        echo "[ok]   {$name}\n";
    } catch (PDOException $e) {
        // Re-running ALTERs is expected to fail with "duplicate column".
        echo "[skip] {$name}: {$e->getMessage()}\n";
    }
}

$adminPassword = getenv('ADMIN_PASSWORD');

if (is_string($adminPassword) && $adminPassword !== '') {
    $username = getenv('ADMIN_USERNAME') ?: 'admin';

    $stmt = $pdo->prepare(
        'INSERT INTO `admin` (`username`, `password`, `first_name`)
         VALUES (:username, :password, :firstName)
         ON DUPLICATE KEY UPDATE `password` = VALUES(`password`), `updated_at` = NOW()'
    );

    $stmt->execute([
        ':username' => $username,
        ':password' => password_hash($adminPassword, PASSWORD_BCRYPT),
        ':firstName' => 'Administrator',
    ]);

    echo "[ok]   admin user \"{$username}\" created/updated\n";
}

echo "Done.\n";
