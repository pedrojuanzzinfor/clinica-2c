<?php
require_once "db/conexao.php";
session_start();
if (isset($_SESSION['usuario'])){
    Header('location:sistemaHorus.php');
    exit;
}
if (isset($_POST['email']) && isset($_POST['senha'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email= ? AND status = 'Ativo'");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario == false) {

        if (password_verify($senha, $usuario['senha_hash'])) {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email= ? AND status = 'Ativo'");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            $logado = true;
            $_SESSION['usuario'] = $usuario;
            header('location:sistemaHorus.php');

            exit;
        }
    }
    $logado = 'erro';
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
        <h1 class="app-header__title">Login</h1>
    </header>
    <main class="app-main app-main--center">
        <div class="container container--narrow stack--lg">
            <div class="text-center">
                <h2>Entrar</h2>
                <p class="text-muted">preencha suas informações para realizar login</p>
            </div>

            <form class="card card--lg stack--lg" method="POST" action="index.php">
                <div class="field">
                    <label class="label" name="email" for="nome">Email</label>
                    <input class="input" name="email" id="nome" type="text" placeholder="exemplo@gmail.com">
                </div>
                <div class="field">
                    <label class="label" for="nome">Senha</label>
                    <input class="input" id="nome" name="senha" type="password">
                </div>
                <button class="btn btn--primary btn--lg btn--block" type="submit">Próximo</button>
            </form>
            <?php
            if (isset($logado) && $logado == 'erro') {
                echo '<div class="alert alert--danger" role="alert">credenciais inválidas</div>';
            }
            ?>
        </div>
    </main>

</body>

</html>