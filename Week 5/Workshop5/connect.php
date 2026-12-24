<?php

if (!file_exists(__DIR__ . '/config.php')) {
    exit('config.php is missing. Upload it to the same folder as index.php.');
}
require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());                      
    exit('Something went wrong. Please try again.');  
}
