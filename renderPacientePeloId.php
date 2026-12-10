<?php
session_start();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';
$stmt= $pdo->prepare('SELECT * FROM atendimentos_em_aberto WHERE id_paciente= ?');
$stmt->execute([$_GET['id']]);
$atendimentos = $stmt->fetch();
identificaLogin(4);

$botaoAbrirAtendimento = false;
if ($atendimentos==false) $botaoAbrirAtendimento = true;
$stmt = $pdo->prepare('SELECT * FROM pacientes WHERE id = ?');
$stmt->execute([$_GET['id']]);
$paciente = $stmt->fetch();
$stmt = $pdo->prepare('SELECT nome FROM estado_civil WHERE id = ?');
$stmt->execute([$paciente['estado_civil_id']]);
$estado_civil = $stmt->fetch();

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hórus</title>
    <link rel="stylesheet" href="horus.css">
    <link rel="stylesheet" href="perfis.css">

</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Paciente Selecionado</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='renderPacientes.php' aria-current='page'>Pacientes</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <main class="app-main">
        <div class="container stack--lg">
            <div class='ficha'>

                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Nome:</span>
                    <span><?php echo $paciente['nome'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> E-mail:</span>
                    <span><?php echo $paciente['email'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> CNS:</span>
                    <span><?php echo $paciente['CNS'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Celular:</span>
                    <span><?php echo $paciente['telefone'] ?></span>
                </div>

                <div class="ficha__linha">
                    <span class='ficha__rotulo'> CPF:</span>
                    <span><?php echo $paciente['cpf'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Gênero:</span>
                    <span><?php echo $paciente['genero'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Data de nascimento:</span>
                    <span><?php echo $paciente['data_nasc'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Estado Civil:</span>
                    <span><?php echo $estado_civil['nome'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Nome da mãe::</span>
                    <span><?php echo $paciente['nome_da_mae'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Naturalidade:</span>
                    <span><?php echo $paciente['naturalidade'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Endereço:</span>
                    <span><?php echo $paciente['endereco'] ?></span>
                </div>
                <?php
                
                if (($paciente['escolaridade'])!=''):
                ?>
                    <div class="ficha__linha">
                        <span class='ficha__rotulo'> Escolaridade:</span>
                        <span><?php echo $paciente['escolaridade'] ?></span>
                    </div>
                <?php
                endif;
                if ($paciente['nome_do_responsavel']!=''):
                ?>
                    <div class="ficha__linha">
                        <span class='ficha__rotulo'> Nome do Responsável:</span>
                        <span><?php echo $paciente['nome_do_responsavel'] ?></span>
                    </div>
                <?php endif; ?>
                <div class="ficha__linha">


                        <?php if ($botaoAbrirAtendimento): ?>
                            <a href='db/manterAtendimento.php?acao=inserir&id=<?php echo $_GET['id'] ?> ' class='btn btn--primary'>Abrir atendimento</a>

                <?php
                        else:
                ?>
                    <a href='db/manterAtendimento.php?acao=deletar&id=<?php echo $_GET['id'] ?> ' class='btn btn--secondary'>Fechar atendimento</a>

                    <?php endif; ?>
                </div>
    </main>
</body>

</html>