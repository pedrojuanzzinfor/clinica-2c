<?php
require_once "conexao.php";
include "verificaSession.php";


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
            <a class='nav__link' href='cadastros.php' aria-current='page'>Cadastros</a>
            <a class='nav__link' href='consultorias.php'>Consultorias</a>
        </nav>
    </header>
    <div>
        <container>
            <main class='app-main'>
                <div class='container'>
                    <div class='patient'>
                        <form method='get' action='cadastros.php' style='margin:2em'>
                            <div class='segmented' role='radiogroup' aria-label="Tipo de cadastro">
                                <?php
                                if ($_SESSION['usuario']['cargo_id'] == 1) {

                                ?>
                                    <label><input type='radio' onclick='this.form.submit()' name='tipo' value='aux' <?php if (isset($aux)) {
                                                                                                                        echo 'checked';
                                                                                                                    } ?>><span>Tabelas aux./Cargos</span></label>
                                    <label><input type='radio' onclick='this.form.submit()' name='tipo' value='fun' <?php if (isset($fun)) {
                                                                                                                        echo 'checked';
                                                                                                                    } ?>><span>Funcionários</span></label>
                                <?php
                                } else {
                                ?>

                                    <label><input type='radio' onclick='this.form.submit()' name='tipo'><span>Pacientes</span></label>
                                <?php
                                }
                                ?>


                            </div>
                        </form>


                        <?php
                        if (isset($aux)) {
                        ?>
                            <form method='get' action='cadastros.php'>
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

        <form method='post' action='salvarBanco.php' style='margin:1em' class='grid-2'>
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
    <form method="POST" action="cadastros.php">
        <div class='grid-2'>
            <div class="field span-full">
                <label class="label label--required" name="nome" for="nome">Nome</label>
                <input required class="input" name="nome" id="nome" type="text" placeholder="ex.: Andressa">
            </div>
            <div class="field span-full">
                <label class="label label--required" name="sobrenome" for="sobrenome">Sobrenome</label>
                <input required class="input" name="sobrenome" id="sobrenome" type="text" placeholder="ex.: Costa">
            </div>
            <div class="field">
                <label class="label label--required" name="datadenascimento" for="nasc">Data de nascimento</label>
                <input required class="input" name="datadenascimento" id="nasc" type="date" placeholder="ex.:DB/MM/AAAA">
            </div>
            <div class="field">
                <label class="label label--required" name="cns" for="nasc">Cartão Nacional de Saúde</label>
                <input required class="input" name="cns" id="nasc" type="number" placeholder="ex.:123.4567.8901.2344">
            </div>
            <div class="field">
                <label class="label label--required" name="cpf" for="identidade">CPF</label>
                <input required class="input" name="cpf" id="identidade" type="number" placeholder="ex.:123.456.789-10">
            </div>
            <div class="field">
                <label class="label label--required" name="CRM" for="CRM">CRM</label>
                <input required class="input" name="CRM" id="CRM" type="number" placeholder="ex:12345">
            </div>
            <div class="field">
                <label class="label label--required" name="numconselho" for="numconselho">Número de Conselho</label>
                <input required class="input" name="numconselho" id="numconselho" type="number" placeholder="ex.: 12345">
            </div>
            <div class="field">
                <label class="label label--required" name="" for="telefone">Telefone</label>
                <input required class="input" name="cpf" id="telefone" type="number" placeholder="ex.:11 2345-6789">
            </div>
            <div class="field">
                <label class="label label--required" name="email" for="nome">E-mail</label>
                <input required class="input" name="email" id="nome" type="text" placeholder="exemplo@gmail.com">
            </div>

            <div class="field">
                <label class="label" name="genero" for="genero">Gênero</label>
                <select class="input" name="genero" id="genero">
                    <option value='masculino'>Masculino</option>
                    <option value='masculino'>Feminino</option>
                    <option value='masculino'>Não-binário</option>
                    <option value='masculino'>Outro</option>
                </select>
            </div>
            <div class="field">
                <label class="label" name="cargo" for="cargo">Cargo:</label>
                <select class="input" name="cargo" id="cargo">
                    <?php 
                    $stmt = $pdo->query('SELECT * FROM cargos');
                    $stmt->execute();
                    $cargos = $stmt->fetchAll();
                        foreach($cargos as $cargo){
                            echo "<option value={$cargo['id']}>{$cargo['nome']}</option>";
                        };
                            ?>
                </select>
            </div>
            <div class="field">
                <label class="label" for="senha">Senha</label>
                <input class="input" id="senha" name="senha" type="password">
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