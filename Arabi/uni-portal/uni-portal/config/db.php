<?php
// XAMPP MySQL connection. The database and starter tables are created
// automatically the first time the project is opened, if the database is absent.
define('DB_HOST', 'localhost');
define('DB_NAME', 'uni_portal');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Connect without selecting a database so we can create it if necessary.
    $server = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $check = $server->prepare(
        "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?"
    );
    $check->execute([DB_NAME]);
    $databaseExists = (bool) $check->fetchColumn();

    if (!$databaseExists) {
        $server->exec(
            "CREATE DATABASE `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
    }

    // Connect to the project database.
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    // If this is a brand-new database, import the supplied schema once.
    if (!$databaseExists) {
        $schemaPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database'
            . DIRECTORY_SEPARATOR . 'schema.sql';

        if (!is_file($schemaPath)) {
            throw new RuntimeException('Database schema file not found: ' . $schemaPath);
        }

        $schema = file_get_contents($schemaPath);
        if ($schema === false) {
            throw new RuntimeException('Could not read the database schema file.');
        }

        // The schema file contains CREATE DATABASE / USE statements.
        // The database is already selected, so execute its remaining statements.
        $statements = preg_split('/;\s*(?:\r?\n|$)/', $schema);
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if ($statement === '') {
                continue;
            }
            if (preg_match('/^(?:CREATE\s+DATABASE|USE)\b/i', $statement)) {
                continue;
            }
            $pdo->exec($statement);
        }
    }
} catch (Throwable $e) {
    http_response_code(500);
    die('Database setup/connection error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
