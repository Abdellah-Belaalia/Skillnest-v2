<?php
$dsn = "mysql:host=db;dbname=skillnest_db;charset=utf8mb4";
$username = "root";
$password = "root";
$option = [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $username, $password, $option);
} catch (PDOException $erreur) {
    exit('Service indisponible, réessayez plus tard.');
}
