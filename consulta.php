<?php
session_start();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';
identificaLogin(3);

$stmt = $pdo->prepare('SELECT p.nome, p.email, t.* FROM pacientes p INNER JOIN triagens t ON t.paciente_id = p.id WHERE t.id = ?');
$stmt->execute([$_GET['id']]);
$dadosPaciente = $stmt->fetch();
$stmt = $pdo->prepare('SELECT * FROM historicos WHERE paciente_id = ?');
$stmt->execute([$dadosPaciente['id']]);
$dadosHistorico = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hórus</title>
    <link rel='stylesheet' href='horus.css'>
    <link rel="stylesheet" href="perfis.css">
    
</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Pacientes aguardando consulta</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='renderConsultas.php' aria-current='page'>Consultas</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <main class='app-main'>
        <div class='container '>
            <h3 style='margin: 1em'>Informações do paciente</h3>
            <div class='ficha'>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Nome:</span>
                    <span><?php echo $dadosPaciente['nome'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Email:</span>
                    <span><?php echo $dadosPaciente['email'] ?></span>
                    </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Pressão arterial:</span>
                    <span><?php echo $dadosPaciente['pressao_arterial'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Frequência cardíaca:</span>
                    <span><?php echo $dadosPaciente['frequencia_cardiaca'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Frequência respiratória:</span>
                    <span><?php echo $dadosPaciente['frequencia_respiratoria'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Temperatura:</span>
                    <span><?php echo $dadosPaciente['temperatura'] ?></span>
                </div>
            </div>
            <h3 style='margin: 1em'>Dados do histórico</h3>
            <div class='ficha'>
            <?php 
            $i = 1;
            if (count($dadosHistorico) > 0): ?>
                    <?php foreach ($dadosHistorico as $historico): ?>
                        <div class='ficha__linha'>
                        <h4 style="margin-top:1em">Histórico <?php echo $i; $i++?></h4>
                        </div>  
                        <div class='ficha__linha'>
                            <span class='ficha__rotulo'> Queixa principal:</span>
                            <span><?php echo $historico['queixa_principal'] ?></span>
                        </div>
                        <div class='ficha__linha'>
                            <span class='ficha__rotulo'> Relato de anamnese:</span>
                            <span><?php echo $historico['relato_de_anamnese'] ?></span>
                        </div>
                        <div class='ficha__linha'>
                            <span class='ficha__rotulo'> CID:</span>
                            <span><?php echo $historico['CID'] ?></span>
                        </div>
                        <div class='ficha__linha'>
                            <span class='ficha__rotulo'> Diagnóstico:</span>
                            <span><?php echo $historico['diagnostico'] ?></span>
                        </div>
                        <div class='ficha__linha'>
                            <span class='ficha__rotulo'> Relato do diagnóstico:</span>
                            <span><?php echo $historico['relato_do_diagnostico'] ?></span>
                        </div>
                        <div class='ficha__linha'>
                            <span class='ficha__rotulo'> Medicamentos para tratamento:</span>
                            <span><?php echo $historico['medicamento_para_tratamento'] ?></span>
                        </div>
                        <div class="ficha__linha">
                            <span class='ficha__rotulo'> Data:</span>
                            <span><?php echo $historico['data_atendimento'] ?></span>
                        </div>
                        <div class="ficha__linha">
                            <span class='ficha__rotulo'> Descrição:</span>
                            <span><?php echo $historico['diagnostico'] ?></span>
                        </div>
                    <?php endforeach;
                    else: ?>
                    <div class="ficha__linha">
                        <p>Nenhum histórico encontrado.</p>
                    </div>
                    <?php endif; ?>
                    </div>
            <h3 style='margin: 1em'>Dados da consulta</h3>
            <form class='grid-2' action='db/manterHistorico.php' method='POST'>
                <input type='hidden' name='id' value='<?php echo $dadosPaciente['id'] ?>'>
                <div class='field'>
                    <label for='descricao'>Queixa principal:</label>
                    <textarea maxlength='50' name='queixa_principal' required class='input'></textarea>
                </div>
                <div class='field'>
                    <label for='data'>Relato de anamnese:</label>
                    <textarea  maxlength   ='50' name='relato_de_anamnese' required class='input'></textarea>
                </div>
                <div class='field'>
                    <label for='data'>CID:</label>
                    <input type='text' maxlength='10' name='CID' required class='input'>
                </div>
                <div class='field'>
                    <label for='data'>Diagnóstico:</label>
                    <textarea  maxlength='50' name='diagnostico' required class='input'></textarea>
                </div>
                <div class='field'>
                    <label for='data'>Relato do diagnóstico:</label>
                    <textarea  maxlength='100' name='relato_do_diagnostico' required class='input'></textarea>
                </div>
                <div class='field'>
                    <label for='data'>Medicamentos para tratamento:</label>
                    <textarea  maxlength='200' name='medicamento_para_tratamento' required class='input'></textarea>
                </div>
                <button onclick='window.print()' class='btn btn--secondary'>Emitir resumo em PDF</button>
                <button type='submit' class='btn btn--primary'>Cadastrar histórico</button>
            </form>
                </div>
            </div>
    </main>

</body>

</html>