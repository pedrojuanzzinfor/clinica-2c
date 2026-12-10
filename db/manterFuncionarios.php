<?php
session_start();

require_once "conexao.php";
include '../VerificaSessionDb.php';
include '../verificaLoginDb.php';
$p = $_POST;
$_POST= [];
$nome = $p['nome'];
$sobrenome = $p['sobrenome'];
$data_nasc =  $p['data_nasc'];
$genero = $p['genero'];
$cpf = intval($p['cpf']);
$cargo_id = intval($p['cargo_id']);
$crm =  intval($p['CRM']);
$cns = intval($p['CNS']);
$celular = intval($p['celular']);
$email = $p['email'];
$senha = $p['senha'];
$senhaComfirmar = $p['senhaConfirmar'];
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {

    header('location:../formCadastroFuncio.php?erro=email');
    exit;
}
if ($senha !== $senhaComfirmar) {

    header('location:../formCadastroFuncio.php?erro=senha');
    exit;
}

try {
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO usuarios(nome,sobrenome,data_nasc,genero,cpf,cargo_id,CRM,CNS,celular,email,senha_hash) VALUES(?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$nome, $sobrenome, $data_nasc, $genero, $cpf, $cargo_id, $crm, $cns, $celular, $email, $senha_hash]);
    header('location:../renderFuncionarios.php');
} catch (Error $erro) {
    var_dump($erro);
}
