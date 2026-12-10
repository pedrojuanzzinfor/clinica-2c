<?php
session_start();

require_once "conexao.php";
include '../VerificaSessionDb.php';
include '../verificaLogin.php';
$p = $_POST;
extract($p);
try{
$query = 'INSERT INTO pacientes(
    nome, cns, data_nasc, genero, cpf, endereco, estado_civil_id, telefone, email, naturalidade, nome_da_mae
    ';
if (isset($nome_do_responsavel)){
    $query = $query.',nome_do_responsavel';
}
if (isset($escolaridade)){
    $query = $query.',escolaridade';
}
$numColunas = substr_count($query, ',')+1;
$query = $query.') VALUES(';
$i=0;
while ($i<$numColunas){
    if ($i==0) $query = $query.'?';
    else $query = $query.',?';
    $i++;
}
$query = $query.')';
$stmt = $pdo->prepare($query);
$params = '$stmt->execute([$nome, $cns, $data_de_nascimento, $genero, $cpf, $endereco, $estado_civil_id, $celular, $email, $naturalidade, $nome_da_mae';
if (isset($nome_do_responsavel)){
    $params = $params.',$nome_do_responsavel';
}
if (isset($escolaridade)){
    $params = $params.',$escolaridade';
}
$params = $params.']);';
eval($params);
Header('location:../renderPacientes.php');
exit;
}
catch(Error $erro){
    echo $erro;
}