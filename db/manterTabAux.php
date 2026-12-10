<?php
session_start();

require_once "conexao.php";
include 'VerificaSessionDb.php';
include 'verificaLoginDb.php';

    $tabela = $_POST['tabela'];
    $nome = $_POST['nome'];
    if ($tabela == 'cargos' || $tabela == 'estado') {
        $stmt = $pdo->prepare('INSERT INTO ' . $tabela . '(nome) VALUES(?)');
        $stmt->execute([$nome]);
    header('location:../renderTabAux.php');
    exit;
    } elseif ($tabela == 'cidade') {
        $estado_id = $_POST['estado_id'];
        $stmt = $pdo->prepare('INSERT INTO cidade(nome,id_estado) VALUES(?, ?)');
        $stmt->execute([$nome, $estado_id]);
        header('location:../renderTabAux.php');

    exit;
    } else {
        $descricao = $_POST['descricao'];
        if ($tabela == 'riscos') $stmt = $pdo->prepare('INSERT INTO ' . $tabela . '(nome, descricao_do_risco) VALUES(?,?)');
        if ($tabela == 'estado_civil') $stmt = $pdo->prepare('INSERT INTO ' . $tabela . '(nome, descricao_estadocivil) VALUES(?,?)');
        $stmt->execute([$nome, $descricao]);
        header('location:../renderTabAux.php');

    exit;
    }
