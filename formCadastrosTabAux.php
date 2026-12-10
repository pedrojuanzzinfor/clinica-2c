<?php
require_once "db/conexao.php";
include "verificaSession.php";
include 'verificaLogin.php';

identificaLogin(1);



if (isset($_GET['tabela'])) {
 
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
            <a class='nav__link' href='renderTabAux.php' aria-current='page'> Tab. Aux./Cargos</a>
            <a class='nav__link' href='renderFuncionarios.php'> Funcionários</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <div>
        
            <main class='app-main'>
                <div class='container'>
                    <div class='patient'>
                            <form method='get' action='formCadastrosTabAux.php'>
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
                        
            ?>
   
</form>
</div>
</main>

</div>
</body>

</html>