<?php

$config = parse_ini_file(__DIR__ . '/../.env');

if ($config === false) {
    die("Arquivo de configuração não encontrado.");
}

$host = $config['DB_HOST'];
$banco = $config['DB_NAME'];
$usuario = $config['DB_USER'];
$senha = $config['DB_PASS'];

try {
    $conexao = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $conexao->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $conexao->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados.");
}