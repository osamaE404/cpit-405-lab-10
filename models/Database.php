<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
function database(): PDO {
    static $connection = null;
    if ($connection === null) {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'cpit405_labs';
        $connection = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", getenv('DB_USER') ?: 'cpit405', getenv('DB_PASSWORD') ?: 'local-labs-password', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    }
    return $connection;
}
function databaseNames(): array { return database()->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN); }
