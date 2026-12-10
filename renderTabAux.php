<?php
session_start();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';
include 'db/funcaoRetornaTabela.php';
$b = null;
$t = null;
if (isset($_GET['busca'])) $b = $_GET['busca'];
if (isset($_GET['t'])) $t = $_GET['t'];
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
            <a class='nav__link' href='renderTabAux.php' aria-current='page'>Tab. Aux./Cargos</a>
            <a class='nav__link' href='renderFuncionarios.php'>Funcionários</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <main class='app-main'>
        <div class='patient'>
            <form method='get' action='renderTabAux.php' style='margin:2em'>

                <div class='segmented' role='radiogroup' aria-label="Tipo de cadastro">
                    <?php


                    ?>
                    <label><input type='radio' name='t' value='cargos' <?php if($t=='cargos') echo 'checked';?>><span>Cargos</span></label>
                    <label><input type='radio' name='t' value='riscos'<?php if($t=='riscos') echo 'checked';?>><span>Graus de risco</span></label>
                    <label><input type='radio' name='t' value='estado_civil' <?php if($t=='estado_civil') echo 'checked';?>><span>Estados Civis</span></label>
                    <label><input type='radio' name='t' value='estado' <?php if($t=='estado') echo 'checked';?>><span>Estados</span></label>
                    <label><input type='radio' name='t' value='cidade' <?php if($t=='cidade') echo 'checked';?>><span>Cidades</span></label>


                </div>
                <a class='btn btn--secondary' href='renderTabAux.php'>Limpar</a>


        </div>
        <div class='container stack--lg'>
            <div class="search" role="search">
                <label class="sr-only" for="busca">Buscar paciente</label>
                <input class="input" value='<?php echo $b?>'id="busca" name="busca" type="search"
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
                <a class='card card--select' href='formCadastrosTabAux.php'>
                    <span>
                        <strong>Adicionar +</strong>
                    </span>
                </a>
                <?php
                if (isset($_GET['t'])) {

                    if ($_GET['t'] == 'cargos') $nomeTabela = 'Cargo';
                    else if ($_GET['t'] == 'estado_civil') $nomeTabela = 'Estado Civil';
                    else if ($_GET['t'] == 'cidade') $nomeTabela = 'Cidade';
                    else if ($_GET['t'] == 'riscos') $nomeTabela = 'Grau de risco';
                    else $nomeTabela = 'Estado';
                    retornaTabela($t, $pdo, $nomeTabela, $b);
                } else {
                    retornaTabela('cargos', $pdo, 'Cargo', $b);
                    retornaTabela('estado_civil', $pdo, 'Estado civil', $b);
                    retornaTabela('riscos', $pdo, 'Grau de risco', $b);
                    retornaTabela('cidade', $pdo, 'Cidade', $b);
                    retornaTabela('estado', $pdo, 'Estado', $b);
                }
                ?>
            </div>
        </div>
    </main>
</body>

</html>