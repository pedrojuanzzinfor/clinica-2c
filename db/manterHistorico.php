<?php 
session_start();

require_once "conexao.php";
include '../VerificaSessionDb.php';
include '../verificaLogin.php';
$query = 'INSERT INTO historicos (paciente_id, queixa_principal, relato_de_anamnese, CID, diagnostico, relato_do_diagnostico, medicamento_para_tratamento) VALUES (?, ?, ?, ?, ?, ?, ?)';
$p = $_POST;
$stmt = $pdo->prepare('SELECT paciente_id FROM triagens WHERE id = ?');
$stmt->execute([$p['id']]);
$result = $stmt->fetch();
$p['paciente_id'] = $result['paciente_id'];
$stmt = $pdo->prepare($query);
$stmt->execute([
    $p['paciente_id'],
    $p['queixa_principal'],
    $p['relato_de_anamnese'],
    $p['CID'],
    $p['diagnostico'],
    $p['relato_do_diagnostico'],
    $p['medicamento_para_tratamento']
]);
$stmt = $pdo->prepare('DELETE FROM triagens WHERE id = ?');
$stmt->execute([$p['id']]);
Header('location:../renderConsultas.php');
exit;
?>