<?php
require_once "conexao.php";
include '../VerificaSessionDb.php';
include '../verificaLoginDb.php';
$id_paciente = $_GET['id'];
if ($_GET['acao']=='inserir'){
    $query = 'INSERT INTO atendimentos_em_aberto(id_paciente) VALUES(?)';
}
else{
    $query = 'DELETE FROM atendimentos_em_aberto WHERE id_paciente = ?';
}
$stmt = $pdo->prepare($query);
echo $id_paciente;
$stmt->execute([$id_paciente]);
Header('location:../renderPacientePeloId.php?id='.$id_paciente  );
exit;