<?php
session_start();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horus</title>
    <link rel="stylesheet" href="horus.css">
</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Home</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php' aria-current='page'>Home</a>
            <?php
            if ($_SESSION['usuario']['cargo_id'] == 1):
            ?>

                <a class='nav__link' href='renderTabAux.php'>Tab. aux/cargos</a>
                <a class='nav__link' href='renderFuncionarios.php'>Funcionários</a>
            <?php endif;
            if ($_SESSION['usuario']['cargo_id'] == 2):
            ?>
                <a class='nav__link' href='renderAtendimentosAbertos.php'>Triagens</a>
            <?php endif; ?>
            <?php if ($_SESSION['usuario']['cargo_id'] == 4):
            ?>
                <a class='nav__link' href='renderPacientes.php'>Pacientes</a>
            <?php endif; ?>
            <?php if ($_SESSION['usuario']['cargo_id'] == 3):
            ?>
                <a class='nav__link' href='renderConsultas.php'>Consultas</a>
            <?php endif; ?>
                <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <main class='app-main'>
        <div class='container'>
            <img src='assets/centro-especialidades-horus.png' style='border-radius:10%' width=1000">
        </div>
    </main>
</body>

</html>