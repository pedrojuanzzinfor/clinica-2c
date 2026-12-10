 <?php
session_start();

require_once "conexao.php";
include '../VerificaSessionDb.php';
include '../verificaLoginDb.php';
$p = $_POST;
$stmt = $pdo->prepare('SELECT id_paciente FROM atendimentos_em_aberto WHERE id=?');
$stmt->execute([$p['atendimento_id']]);
$paciente_id = $stmt->fetch()['id_paciente'];
$stmt = $pdo->prepare('DELETE FROM atendimentos_em_aberto WHERE id=?');
$stmt->execute([$p['atendimento_id']]);
$temperatura = $p['temperatura'];
$pressao_arterial = $p['pressao_arterial'];
$frequencia_cardiaca =  $p['frequencia_cardiaca'];
$frequencia_respiratoria = $p['frequencia_respiratoria'];
$teste_de_glicemia = intval($p['teste_de_glicemia']);
$peso = intval($p['peso']);
$altura =  intval($p['altura']);
$IMC = intval($p['IMC']);
$alergias = intval($p['alergias']);
$comorbidades = intval($p['comorbidades']);
$observacoes = $p['observacoes'];
$grau_de_risco = $p['risco'];
try {
    $stmt = $pdo->prepare('INSERT INTO triagens(paciente_id,temperatura,pressao_arterial,frequencia_cardiaca,frequencia_respiratoria,teste_de_glicemia,peso,altura,IMC,alergias,comorbidades,observacoes,grau_de_risco) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$paciente_id,$temperatura, $pressao_arterial, $frequencia_cardiaca, $frequencia_respiratoria, $teste_de_glicemia, $peso, $altura, $IMC, $alergias, $comorbidades, $observacoes, $grau_de_risco]);
    header('location:../renderAtendimentosAbertos.php');
} catch (Error $erro) {

    var_dump($erro);
}
