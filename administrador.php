<?php
require_once "conexao.php";
session_start();
if (isset($_POST['email']) && isset($_POST['senha'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    try{
    $stmt = $pdo->prepare("SELECT senha_hash FROM usuarios WHERE email= ?");
    $stmt->execute([$email]);
    $senhaReal = $stmt->fetch();
    if (password_verify($senha, $senhaReal['senha_hash'])) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email= ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        $logado = true;
        $_SESSION['usuario'] = $usuario;
        header('location:sistemaHorus.php');

        exit;
    }
    else{
        $logado='erro';
    }
    }
    catch( PDOException $error){
        var_dump($error);

    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horus:login</title>
    <link rel="stylesheet" href="horus.css">
</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Cadastros</h1>
    </header>
    <main class="app-main app-main--center">
        <div class="container container--narrow stack--lg">
            <div class="text-center">
                <h2>Administrador</h2>
                <p class="text-muted">Gerencie o cadastro de funcionários</p>
            </div>

            <form class="card card--lg stack--lg" method="POST" action="index.php">
                <div class="field">
                    <label class="label" name="nome" for="nome">Nome</label>
                    <input class="input" name="nome" id="nome" type="text" placeholder="ex.: Andressa">
                </div>
                <div class="field">
                    <label class="label" name="sobrenome" for="nome">Sobrenome</label>
                    <input class="input" name="sobrenome" id="nome" type="text" placeholder="ex.: Costa">
                </div>
                <div class="field">
                    <label class="label" name="datadenascimento" for="nome">Data de nascimento</label>
                    <input class="input" name="datadenascimento" id="nome" type="date" placeholder="ex.:DB/MM/AAAA">
                </div>
                <div class="field">
                    <label class="label" for="nome">Senha</label>
                    <input class="input" id="nome" name="senha" type="password">
                </div>
                <button class="btn btn--primary btn--lg btn--block" type="submit">Cadastrar</button>
            </form>
            <?php
            if (isset($logado)&& $logado=='erro') {
            echo '<div class="alert alert--danger" role="alert">credenciais inválidas</div>';
            }
            ?>
        </div>
    </main>

</body>

</html>