<?php
require_once "db/conexao.php";
include "verificaSession.php";
include 'verificaLogin.php';

identificaLogin(1);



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
        <h1 class="app-header__title">Cadastros</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='renderTabAux.php' >Tab. Aux./Cargos</a>
            <a class='nav__link' href='renderFuncionarios.php' aria-current='page'>Funcionários</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <div>

            <main class='app-main'>
                <div class='container'>
                  
                     


                        
    
    
    <form method="POST" action="db/manterFuncionarios.php">
                    <?php
            if (isset($_GET['erro']) && $_GET['erro'] == 'senha') {
                echo "<div class='alert alert--danger' role='alert'>Campos 'Senha' e 'Confirmar Senha' não coincidem</div>";
            }
            if (isset($_GET['erro']) && $_GET['erro'] == 'email') {
                echo "<div class='alert alert--danger' role='alert'>E-mail já cadastrado</div>";
            }
            ?>
                <div class='grid-2'>
            <div class="field span-full">
                <label class="label label--required" name="nome" for="nome">Nome</label>
                <input required class="input" maxlength="50" name="nome" id="nome" value='<?php  if(isset($_SESSION['post']['nome'])) echo $_SESSION['post']['nome'] ?>' type="text" placeholder="ex.: Andressa">
            </div>
            <div class="field span-full">
                <label class="label label--required" name="sobrenome" for="sobrenome">Sobrenome</label>
                <input required class="input" name="sobrenome" maxlength="50" id="sobrenome" value='<?php if( isset($_SESSION['post']['sobrenome'])) echo  $_SESSION['post']['sobrenome'] ?>' type="text" placeholder="ex.: Costa">
            </div>
            <div class="field">
                <label class="label label--required" name="datadenascimento" for="nasc">Data de nascimento</label>
                <input required class="input" name="data_nasc" id="data_nasc" value='<?php if(isset($_SESSION['post']['data_nasc'])) echo $_SESSION['post']['data_nasc'] ?>' type="date" placeholder="ex.:DB/MM/AAAA">
            </div>
            <div class="field">
                <label class="label label--required" name="cns" for="nasc">Cartão Nacional de Saúde</label>
                <input required class="input" name="CNS"  maxlength="15" id="nasc" value='<?php if(isset($_SESSION['post']['CNS'])) echo $_SESSION['post']['CNS'] ?>'   type="number" placeholder="ex.:123456789012344">
            </div>
            <div class="field">
                <label class="label label--required" name="cpf" for="identidade">CPF</label>
                <input required class="input" name="cpf" id="identidade" value='<?php if(isset($_SESSION['post']['cpf'])) echo $_SESSION['post']['cpf'] ?>' type="number" placeholder="ex.:12345678910">
            </div>
            <div class="field">
                <label class="label label--required" name="CRM" for="CRM">CRM</label>
                <input required class="input" name="CRM" id="CRM" maxlength="5" minlength="5" value='<?php if(isset($_SESSION['post']['CRM'])) echo $_SESSION['post']['CRM'] ?>' type="number" placeholder="ex:12345">
            </div>
            <div class="field">
                <label class="label label--required" name="" for="telefone">Telefone</label>
                <input required class="input" name="celular" id="telefone"    value='<?php if(isset($_SESSION['post']['celular'])) echo $_SESSION['post']['celular'] ?>' type="text" placeholder="ex.:11 2345-6789">
            </div>
            <div class="field">
                <label class="label label--required" name="email" for="email">E-mail</label>
                <input required class="input" name="email" id="email   "  maxlength="30" value='<?php if(isset($_SESSION['post']['email'])) echo $_SESSION['post']['email'] ?>' type="text" placeholder="exemplo@gmail.com">
            </div>

            <div class="field">
                <label class="label label--required" name="genero" for="genero">Gênero</label>
                <select class="input" name="genero" id="genero">
                    <option value='masculino'>Masculino</option>
                    <option value='feminino'>Feminino</option>
                    <option value='nao-binario'>Não-binário</option>
                    <option value='outro'>Outro</option>
                </select>
            </div>
            <div class="field">
                <label class="label label--required" name="cargo" for="cargo">Cargo:</label>
                <select class="input" name="cargo_id" id="cargo_id">
                    <?php
                            $stmt = $pdo->query('SELECT * FROM cargos');
                            $stmt->execute();
                            $cargos = $stmt->fetchAll();
                            foreach ($cargos as $cargo) {
                                echo "<option value={$cargo['id']}>{$cargo['nome']}</option>";
                            };
                    ?>
                </select>
            </div>
            <div class="field">
                <label class="label label--required" for="senha">Senha</label>
                <input class="input" id="senha" name="senha" required type="password">
            </div>
            <div class="field">
                <label class="label label--required" for="senha">Confirmar Senha</label>
                <input class="input" id="senha" name="senhaConfirmar" required  type="password">
            </div>
            <button class=" field span-full btn btn--primary btn--lg btn--block" type="submit">Cadastrar</button>
        </div>
    </form>
</form>
</div>
</main>

</div>
</body>

</html>