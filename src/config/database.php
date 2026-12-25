<?php
$dsn = "mysql:host=db;dbname=skillnest_db;charset=utf8mb4";
$username = "root";
$password = "root";
try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $erreur) {
    exit('Service indisponible, réessayez plus tard.');
}