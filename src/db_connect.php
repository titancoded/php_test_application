<?php

// Load local database credentials
$config = require __DIR__ . '/config.php';

// Build Data Source Name (DSN) without dbname, because the database does not exist yet
$dsn = "mysql:host={$config['db_host']};charset={$config['db_charset']}";

// Define strict PDO security and error handling options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Establish connection to the MySQL server
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], $options);
} catch (PDOException $e) {
    // Stop execution safely without exposing sensitive credentials
    die("Database connection failed: " . $e->getMessage());
}
