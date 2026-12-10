<?php
$host = 'localhost';
$db   = 'cloudsong';
$user = 'root';
$pass = ''; // No XAMPP, o padrão é vazio

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}


try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} 
catch (PDOException $e) {
    die("Erro na ligação à base de dados: " . $e->getMessage());
}