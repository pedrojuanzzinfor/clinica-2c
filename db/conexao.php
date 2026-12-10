<?php
$host = '127.0.0.1';
$banco = 'clinica';
$usuario = 'root';
$senha = '';
$dsn = "mysql:host=$host; dbname=$banco;charset=utf8mb4";
$opcoes = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false,];
try {
    $pdo = new PDO($dsn, $usuario, $senha, $opcoes);
} catch (PDOException $e) {
    echo $e->getMessage();
    error_log("Erro na conexão:" . $e->getMessage());
    die(" Falha ao conectar ao banco de dados");
}
