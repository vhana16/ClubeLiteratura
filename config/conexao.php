<?php

$host = 'localhost';
$db   = 'dokiclube';
$user = 'root'; 
$pass = '';     

try {
    // uso do PDO com charset utf8mb4 para aceitar acentos e emojis
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    
    // configura o PDO para lançar exceções (erros claros) caso algo falhe no SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
