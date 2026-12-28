<?php
$dsn = 'mysql:host=db;dbname=skillnest_db;charset=utf8mb4';
$username = 'root';
$password = 'root';

$options = [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $erreur) {
    exit('La base de données est indisponible.');
}
