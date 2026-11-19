<?php
session_start();
require_once 'conexao.php';
include 'verificaSession.php';

if (!isset($_SESSION['usuario'])) {
    header('location:index.php');
    exit;
}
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
            if ($_SESSION['usuario']['cargo_id']==1 || $_SESSION['usuario']['cargo_id']==2):
                ?>
            
            <a class='nav__link' href='cadastros.php'>Cadastros</a>
            <?php endif;?>
            <a class='nav__link' href='consultorias.php'>Consultorias</a>
        </nav>
    </header>
    <main class='app-main'>
        <div class='container'>
        <img src='assets/centro-especialidades-horus.png' style='border-radius:10%'   width=1000" >
        </div>
    </main>
</body>

</html>