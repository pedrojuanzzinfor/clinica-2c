<?php
session_start();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';
include 'db/funcaoRetornaFuncionarios.php';
$b = null;
$c = null;
if (isset($_GET['busca'])) $b = $_GET['busca'];
if (isset($_GET['c'])) $c = $_GET['c'];
identificaLogin(1);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hórus</title>
    <link rel="stylesheet" href="horus.css">

</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Busca</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='renderTabAux.php'>Tab. Aux./Cargos</a>
            <a class='nav__link' href='renderFuncionarios.php' aria-current='page'>Funcionários</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <main class='app-main'>
        <div class='patient'>
            <form method='get' action='renderFuncionarios.php' style='margin:2em'>

                <div class='segmented' role='radiogroup' aria-label="Tipo de cadastro">
                    <?php


                    ?>
                    <label><input type='radio' name='c' <?php if($c=='1') echo 'checked';?> value='1'><span>Administrador(a)</span></label>
                    <label><input type='radio' name='c' value='4' <?php if($c=='4') echo 'checked';?>><span>Recepcionista</span></label>
                    <label><input type='radio' name='c' value='3' <?php if($c=='3') echo 'checked';?>><span>Médico(a)</span></label>
                    <label><input type='radio' name='c' value='2' <?php if($c=='2') echo 'checked';?>><span>Enfermeiro(a)</span></label>
                </div>
                <a class='btn btn--secondary' href= 'renderFuncionarios.php'">Limpar</a   >
        </div>
        <div class='container stack--lg'>
            <div class="search" role="search">
                <label class="sr-only" for="busca">Buscar paciente</label>
                <input class="input" value='<?php echo $b?>' id="busca" name="busca" type="search"
                    placeholder="Digite o nome">
                <button class="search__btn" type="submit">
                    <span class="sr-only">Buscar</span>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
                    </svg>
            </div>

            </form>
            <div class='grid-2'>
                <a class='card card--select' href='formCadastroFuncio.php'>
                    <span>
                        <strong>Adicionar +</strong>
                    </span>
                </a>
                <?php
                retornaFuncionarios($c,$pdo,$b);
                ?>
            </div>
        </div>
    </main>
</body>

</html>