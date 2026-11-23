<?php
declare(strict_types=1);


function databaseConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: 'localhost';
    $database = getenv('DB_NAME') ?: 'mcsr_portal';
    $username = getenv('DB_USER');
    $password = getenv('DB_PASS');

    if ($username === false || $password === false) {
        throw new RuntimeException('Database credentials are not configured.');
    }

    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $pdo;
}

/** Accept the two table spellings mentioned/used in the project. */
function userTableName(PDO $pdo): string
{
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach (['Bruker', 'Bruer'] as $candidate) {
        foreach ($tables as $table) {
            if (strcasecmp((string) $table, $candidate) === 0) {
                return (string) $table;
            }
        }
    }

    throw new RuntimeException('Could not find a Bruker or Bruer table.');
}
