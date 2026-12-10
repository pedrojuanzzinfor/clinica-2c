<?php
require_once "db/conexao.php";
include "verificaSession.php";
include 'verificaLogin.php';
identificaLogin(2);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horús</title>
    <link rel='stylesheet' href='horus.css'>
</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Triagem</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='renderAtendimentosAbertos.php' aria-current='page'>Triagens</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>





        </nav>
    </header>
    <main class='app-main'>
        <div class='container'>
            <h2 style="margin:0.3em">Calculadora IMC</h2>
            <form class='grid-2' method='post' action='formCadastroTriagem.php?id=<?php echo $_GET['id'] ?>'>
                <div class='field'>
                    <label for='peso'>Peso</label>
                    <div class='input-wrap'>
                        <input type='text' name='peso' step="any" required class='input'>
                        <span class='input-wrap__unit'>kg</span>
                    </div>

                </div>
                <div class='field'>

                    <label for='altura'>Altura</label>
                    <div class='input-wrap'>
                        <input type='number' name='altura' required class='input'>
                        <span class='input-wrap__unit'>cm</span>
                    </div>
                </div>
                <button type='submit' class='btn btn--primary'>Calcular</button>
                <div class='field'>
                    <?php
                    if (isset($_POST['altura'])):
                        $altura = intval($_POST['altura']);
                        $peso = floatval($_POST['peso']);
                        $IMC = $peso / (($altura / 100) * ($altura / 100));

                    ?>

                        <h1 style='text-align: center; border: 3px solid #7d1527; border-radius: 10%; padding: 0.3em; width: fit-content;'> <?php echo round($IMC, 2); ?></h1>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </main>
    <main class='app-main'>

        <div class='container'>
            <h2 style="margin:0.3em">Cadastro Triagem</h2>

            <form method="POST" class='grid-2' action="db/mantertriagemclinica.php">
                <input type='hidden' name='atendimento_id' value='<?php echo $_GET['id'] ?>'>
                <?php
                if (isset($_GET['erro']) && $_GET['erro'] == 'senha') {
                    echo "<div class='alert alert--danger' role='alert'>Campos 'Senha' e 'Confirmar Senha' não coincidem</div>";
                }
                ?>
                <div class="field">
                    <label class="label label--required" for="temperatura">Temperatura</label>
                    <div class='input-wrap'>
                        <input required class="input" step="any" name="temperatura" id="temperatura" value='<?php if (isset($_SESSION['post']['temperatura'])) echo $_SESSION['post']['temperatura'] ?>' type="number" placeholder="ex.: 36">
                        <span class='input-wrap__unit'>°C</span>
                    </div>
                </div>
                <div class="field">
                    <label class="label label--required" for="pressao_arterial">Pressao arterial</label>
                    <div class='input-wrap'>
                        <input required class="input" name="pressao_arterial" id="pressao_arterial" value='<?php if (isset($_SESSION['post']['pressao_arterial'])) echo  $_SESSION['post']['pressao_arterial'] ?>' type="text" placeholder="ex.: 120 / 80">
                        <span class='input-wrap__unit'>mmHg</span>
                    </div>

                </div>
                <div class="field">
                    <label class="label label--required" for="nasc">Frequencia cardiaca</label>
                    <div class='input-wrap'>
                        <input required class="input" name="frequencia_cardiaca" id="frequencia_cardiaca" value='<?php if (isset($_SESSION['post']['frequencia_cardiaca'])) echo $_SESSION['post']['frequencia_cardiaca'] ?>' type='text' placeholder="60-100">
                        <span class='input-wrap__unit'>bpm</span>
                    </div>
                </div>
                <div class="field">
                    <label class="label label--required" name="frequencia_respiratoria" for="fr">Frequência respiratória</label>
                    <div class='input-wrap'>
                        <input required class="input" name="frequencia_respiratoria" id="fr" value='<?php if (isset($_SESSION['post']['frequencia_respiratoria'])) echo $_SESSION['post']['frequencia_respiratoria'] ?>' type="text" placeholder="12-20">
                        <span class='input-wrap__unit'>irpm</span>
                    </div>

                </div>
                <div class="field">
                    <label class="label label--required" name="teste_de_glicemia" for='gl'>Teste de glicemia:</label>
                    <div class='input-wrap'>
                        <input required class="input" name="teste_de_glicemia" id='gl' value='<?php if (isset($_SESSION['post']['teste_de_glicemia'])) echo $_SESSION['post']['teste_de_glicemia'] ?>' type="number" placeholder="85">
                        <span class='input-wrap__unit'>mg/dL</span>
                    </div>
                </div>

                <div class="field">
                    <label class="label label--required" name="peso" for='peso'>Peso:</label>
                    <div class='input-wrap'>
                        <input required class="input" name="peso" id='peso ' value='<?php if (isset($_SESSION['post']['peso'])) echo $_SESSION['post']['peso'] ?>' type="number" placeholder="ex:120">
                        <span class='input-wrap__unit'>Kg</span>
                    </div>
                </div>
                <div class="field">
                    <label class="label label--required" name="altura">Altura:</label>
                    <div class='input-wrap'>
                        <input required class="input" name="altura" value='<?php if (isset($_SESSION['post']['altura'])) echo $_SESSION['post']['altura'] ?>' type="number" placeholder="170">
                        <span class='input-wrap__unit'>cm</span>
                    </div>
                </div>
                <div class="field">
                    <label class="label label--required" name="IMC" for="telefone">IMC:</label>
                    <input required class="input" name="IMC" id="telefone" value='<?php if (isset($_SESSION['post']['IMC'])) echo $_SESSION['post']['IMC'] ?>' type="number">
                </div>
                <div class="field">
                    <label class="label label--required" name="alergias" for="alergias">Alergias:</label>
                    <input required class="input" name="alergias" id="alergias" value='<?php if (isset($_SESSION['post']['alergias'])) echo $_SESSION['post']['alergias']; ?>' type="text" placeholder='digite'>
                </div>
                <div class="field">
                    <label class="label label--required" name="comorbidades" for="comorbidades">Comorbidades:</label>
                    <input required class="input" name="comorbidades" id="comorbidades" value='<?php if (isset($_SESSION['post']['comorbidades'])) echo $_SESSION['post']['comorbidades']; ?>' type="text" placeholder='digite'>
                </div>
                <div class="field">
                    <label class="label label--required" name="observacoes" for="obs">Observações:</label>
                    <textarea required class="input" name="observacoes" id="obs" value='<?php if (isset($_SESSION['post']['obsvercacoes'])) echo $_SESSION['post']['observacoes']; ?>' placeholder='digite' > </textarea>
                </div>
                <div class='field'>
                    <label class='label label--required' id='risco'>Grau de risco:</label>
                    <select class='input' name='risco'>
                        <?php
                        $stmt = $pdo->prepare('SELECT * FROM riscos');
                        $stmt->execute();
                        $riscos = $stmt->fetchAll();
                        foreach ($riscos as $risco){
                            echo '<option value='.$risco['id'].'>'.$risco['nome'].'</option>';
                        }
                        ?>
                    </select>
                </div>


                <button class=" field span-full btn btn--primary btn--lg btn--block" type="submit">Cadastrar</button>
            </form>
        </div>
    </main>
</body>