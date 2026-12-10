<?php
require_once "db/conexao.php";
include "verificaSession.php";
include 'verificaLogin.php';
identificaLogin(4);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hórus</title>
    <link rel='stylesheet' href='horus.css'>

</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Cadastro</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='formCadastroPacientes.php' aria-current='page'>Pacientes</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>

</body>
<main class='app-main'>
    <div class='container'>
        <form class='grid-2' method='post' action='db/manterPacientes.php'>
            <div class='field'>
                <label class="label label--required" for='nome'>Nome:</label>
                <input required type='text' name='nome' class='input' placeholder="digite...">
            </div>
            <div class='field'>
                <label class="label label--required" for='cns'>Cartão Nacional de Saúde (CNS):</label>
                <input required type='number' name='cns' class='input' placeholder="digite...">
            </div>
            <div class='field'>
                <label class="label label--required" for='genero'>Data de nascimento:</label>
                <input required type='date' name='data_de_nascimento' class='input'>
            </div>
            <div class='field'>
                <label class="label label--required" for='genero'>Gênero:</label>
                <select required class="input" name="genero" id="genero">
                    <option value='masculino'>Masculino</option>
                    <option value='feminino'>Feminino</option>
                    <option value='nao-binario'>Não-binário</option>
                    <option value='outro'>Outro</option>
                </select>
            </div>
            <div class='field'>
                <label class="label label--required" for='CPF'>CPF:</label>
                <input required type='number' name='cpf' class='input' placeholder="digite...">
            </div>
            <div class='field'>
                <label for='endereco' class="label label--required">Endereço:</label>
                <input required type='text' name='endereco' class='input' placeholder="digite...">
            </div>

            <div class='field'>
                <label for='estado_civil_id' class="label label--required">Estado Civil:</label>
                <select required class="input" name="estado_civil_id" id="estado_civil_id">
                    <?php
                    $stmt = $pdo->query('SELECT * FROM estado_civil');
                    $stmt->execute();
                    $estado_civis = $stmt->fetchAll();
                    foreach ($estado_civis as $estado_civil) {
                        echo "<option value={$estado_civil['id']}>{$estado_civil['nome']}</option>";
                    };
                    ?>
                </select>
            </div>
            <div class="field">
                <label class="label label--required" name="telefone" for="telefone">Telefone:</label>
                <input required class="input" name="celular" id="telefone" maxlength="11" minlength="11"  type="number" placeholder="ex.:11 2345-6789">
            </div>
            <div class="field">
                <label class="label label--required" name="email" for="telefone">Email para contato:</label>
                <input required class="input" name="email" id="telefone" maxlength="30" type="text" placeholder="digite...">
            </div>
            <div class="field">
                <label class="label label--required" name="naturalidade" for="naturalidade">Naturalidade:</label>
                <input required class="input" name="naturalidade" id="naturalidade"  type="text" placeholder="digite...">
            </div>
            <div class='field'>
                <label for='mae' class="label label--required">Nome da mãe:</label>
                <input required type='text' id='mae' name='nome_da_mae' class='input' placeholder="digite...">
            </div>
            <div class='field'>
                <label for='endereco' class="label">Escolaridade:</label>
                <input type='text' name='escolaridade' class='input' placeholder="digite...">
            </div>
            <div class='field'>
                <label for='endereco' class="label">Nome do responsável:</label>
                <input type='text' name='nome_do_responsavel' class='input' placeholder="digite...">
            </div>
            <button class=" field span-full btn btn--primary btn--lg btn--block" type="submit">Cadastrar</button>


        </form>
    </div>
</main>

</html>