<?php
require_once "db/conexao.php";
include "verificaSession.php";
include 'verificaLogin.php';

identificaLogin(1);


if (isset($_GET['tipo'])) {
    $tipoForm = $_GET['tipo'];
    $$tipoForm = true;
}
if (isset($_GET['tabela'])) {
    $aux = true;
    $tabela = $_GET['tabela'];
    $nomeTabelaParaInput = $_GET['tabela'];
    $$tabela = true;
}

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
        </nav>
    </header>
    <div>
        <container>
            <main class='app-main'>
                <div class='container'>
                    <div class='patient'>
                        <form method='get' action='formCadastrosTabAuxEfuncio.php' style='margin:2em'>
                            
                            <div class='segmented' role='radiogroup' aria-label="Tipo de cadastro">
                                <?php
                        

                                ?>
                                    <label><input type='radio' onclick='this.form.submit()' name='tipo' value='aux' <?php if (isset($aux)) {
                                                                                                                        echo 'checked';
                                                                                                                    } ?>><span>Tabelas aux./Cargos</span></label>
                                    <label><input type='radio' onclick='this.form.submit()' name='tipo' value='fun' <?php if (isset($fun)) {
                                                                                                                        echo 'checked';
                                                                                                                    } ?>><span>Funcionários</span></label>


                            </div>
                        </form>


                        <?php
                        if (isset($aux)) {
                        ?>
                            <form method='get' action='formCadastrosTabAuxEfuncio.php'>
                                <div class='segmented' role='radiogroup'>
                                    <label><input type='radio' name='tabela' onclick='this.form.submit()' value='cargos' <?php if (isset($cargos)) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>><span>Cargos</span></label>
                                    <label><input type='radio' name='tabela' onclick='this.form.submit()' value='riscos' <?php if (isset($riscos)) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>><span>Riscos</span></label>
                                    <label><input type='radio' name='tabela' onclick='this.form.submit()' value='estado_civil' <?php if (isset($estado_civil)) {
                                                                                                                                    echo 'checked';
                                                                                                                                } ?>><span>Estado Civil</span></label>
                                    <label><input type='radio' name='tabela' onclick='this.form.submit()' value='cidade' <?php if (isset($cidade)) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>><span>Cidade</span></label>
                                    <label><input type='radio' name='tabela' onclick='this.form.submit()' value='estado' <?php if (isset($estado)) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>><span>Estado (UF)</span></label>

                                </div>
                            </form>
                    </div>
        </container>

        <form method='post' action='db/manterTabAux.php' style='margin:1em' class='grid-2'>

            <input type='hidden' name='tabela' value='<?php echo $nomeTabelaParaInput ?>'>
            <?php

                            if (isset($cidade)) {

                                $stmt = $pdo->prepare('SELECT * FROM estado ORDER BY nome ASC');
                                $stmt->execute();
                                $estados = $stmt->fetchAll();
                                echo '<div class="field">';
                                echo '<label class="label label--required" required for="estado_id"> Escolha a qual estado a cidade pertence:</label>';
                                echo '<select class="input" name="estado_id" required>';
                                foreach ($estados as $estado) {
                                    echo "<option value={$estado['id']}> {$estado['nome']}</option>";
                                }
                                echo '</select> </div>';
                            }

            ?>
            <div class='field'>
                <label for='nome' class='label label--required'>Nome:</label>
                <input type='text' class='input' required id='nome' required name='nome' placeholder='nome da nova linha da tabela'>
            </div>
            <?php

                            if (isset($riscos) || isset($estado_civil)) {
            ?>
                <div class='field'>
                    <label for='descricao' class='label label--required'>Descrição:</label>
                    <textarea class='textarea' required id='descricao' name='descricao' placeholder='nome da nova linha da tabela'></textarea>

                </div>
            <?php
                            }

                            if (isset($nomeTabelaParaInput)) {
            ?>
                <div class='actions'>
                    <button class='btn btn--primary' type='submit'>Salvar</button>
                </div>
            <?php }
                        } else if (isset($fun)) {
            ?>
    </div>
    </container>
    <form method="POST" action="db/manterFuncionarios.php">
                    <?php
            if (isset($_GET['erro']) && $_GET['erro'] == 'senha') {
                echo "<div class='alert alert--danger' role='alert'>Campos 'Senha' e 'Confirmar Senha' não coincidem</div>";
            }
            ?>
                <div class='grid-2'>
            <div class="field span-full">
                <label class="label label--required" name="nome" for="nome">Nome</label>
                <input required class="input" name="nome" id="nome" value='<?php  if(isset($_SESSION['post']['nome'])) echo $_SESSION['post']['nome'] ?>' type="text" placeholder="ex.: Andressa">
            </div>
            <div class="field span-full">
                <label class="label label--required" name="sobrenome" for="sobrenome">Sobrenome</label>
                <input required class="input" name="sobrenome" id="sobrenome" value='<?php if( isset($_SESSION['post']['sobrenome'])) echo  $_SESSION['post']['sobrenome'] ?>' type="text" placeholder="ex.: Costa">
            </div>
            <div class="field">
                <label class="label label--required" name="datadenascimento" for="nasc">Data de nascimento</label>
                <input required class="input" name="data_nasc" id="data_nasc" value='<?php if(isset($_SESSION['post']['datadenascimento'])) echo $_SESSION['post']['datadenascimento'] ?>' type="date" placeholder="ex.:DB/MM/AAAA">
            </div>
            <div class="field">
                <label class="label label--required" name="cns" for="nasc">Cartão Nacional de Saúde</label>
                <input required class="input" name="CNS" minlength="15" maxlength="15" id="nasc" value='<?php if(isset($_SESSION['post']['cns'])) echo $_SESSION['post']['cns'] ?>'   type="number" placeholder="ex.:123456789012344">
            </div>
            <div class="field">
                <label class="label label--required" name="cpf" for="identidade">CPF</label>
                <input required class="input" name="cpf" minlength="11" maxlength="11" id="identidade" value='<?php if(isset($_SESSION['post']['cpf'])) echo $_SESSION['post']['cpf'] ?>' type="number" placeholder="ex.:12345678910">
            </div>
            <div class="field">
                <label class="label label--required" name="CRM" for="CRM">CRM</label>
                <input required class="input" name="CRM" id="CRM" maxlength="5" minlength="5" value='<?php if(isset($_SESSION['post']['CRM'])) echo $_SESSION['post']['CRM'] ?>' type="number" placeholder="ex:12345">
            </div>
            <div class="field">
                <label class="label label--required" name="" for="telefone">Telefone</label>
                <input required class="input" name="celular" id="telefone" maxlength="11" minlength="11" value='<?php if(isset($_SESSION['post']['telefone'])) echo $_SESSION['post']['telefone'] ?>' type="number" placeholder="ex.:11 2345-6789">
            </div>
            <div class="field span-full">
                <label class="label label--required" name="email" for="email">E-mail</label>
                <input required class="input" name="email" id="email   " value='<?php if(isset($_SESSION['post']['email'])) echo $_SESSION['post']['email'] ?>' type="text" placeholder="exemplo@gmail.com">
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
<?php
                        } ?>
</form>
</div>
</main>

</div>
</body>

</html>