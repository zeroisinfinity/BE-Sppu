<?php
declare(strict_types=1);

// Local development defaults. Override these environment variables if needed.
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'covidcare_db';
const DB_USER = 'root';
const DB_PASSWORD = 'Root@123';

function database(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('COVIDCARE_DB_HOST') ?: DB_HOST;
    $port = getenv('COVIDCARE_DB_PORT') ?: DB_PORT;
    $name = getenv('COVIDCARE_DB_NAME') ?: DB_NAME;
    $user = getenv('COVIDCARE_DB_USER') ?: DB_USER;
    $password = getenv('COVIDCARE_DB_PASSWORD');
    if ($password === false) {
        $password = DB_PASSWORD;
    }

    try {
        $pdo = new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        // Do not expose credentials, SQL, or server internals in the browser.
        error_log('COVIDCare database connection failed: ' . $exception->getMessage());
        throw new RuntimeException('The database is unavailable. Check MySQL is running and review config/database.php.');
    }
    return $pdo;
}
