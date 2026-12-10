<?php
session_start();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';
identificaLogin(1);


if (isset($_POST['id'])) {
    if (isset($_POST['status'])) {
        $stmt = $pdo->prepare("UPDATE usuarios SET status = 'Ativo' WHERE id = ?");
    }
    else{
        $stmt = $pdo->prepare("UPDATE usuarios SET status = 'Inativo' WHERE id = ?");
    }

    $stmt->execute([intval($_POST['id'])]);
}
$stmt = $pdo->prepare('SELECT u.nome, u.email, u.cns, u.sobrenome, u.celular, u.crm, u.cpf, u.genero, u.data_nasc, u.status, c.nome AS cargo FROM usuarios as u INNER JOIN cargos as c ON c.id = u.cargo_id WHERE u.id = ? ');
$stmt->execute([$_GET['id']]);
$usuario = $stmt->fetch();

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hórus</title>
    <link rel="stylesheet" href="horus.css">
    <link rel="stylesheet" href="perfis.css">

</head>

<body>
    <header class="app-header">
        <img src="assets/logoHorus.svg" alt="Logo da empresa" height="70" class="app-logo">
        <h1 class="app-header__title">Funcionário(a)</h1>
        <nav class="nav" aria-label="menu principal">
            <a class='nav__link' href='sistemaHorus.php'>Home</a>
            <a class='nav__link' href='renderTabAux.php'>Tab. Aux./Cargos</a>
            <a class='nav__link' href='renderFuncionarios.php' aria-current='page'>Funcionários</a>
            <a class='nav__link' style='color:black; border:1px black solid; border-radius:20%; padding:1em' href='destroirLogin.php'>Sair</a>

        </nav>
    </header>
    <main class="app-main">
        <div class="container stack--lg">
            <div class='ficha'>

                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Nome:</span>
                    <span><?php echo $usuario['nome'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Sobrenome:</span>
                    <span><?php echo $usuario['sobrenome'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> E-mail:</span>
                    <span><?php echo $usuario['email'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> CNS:</span>
                    <span><?php echo $usuario['cns'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Celular:</span>
                    <span><?php echo $usuario['celular'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> CRM:</span>
                    <span><?php echo $usuario['crm'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> CPF:</span>
                    <span><?php echo $usuario['cpf'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Gênero:</span>
                    <span><?php echo $usuario['genero'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Data de nascimento:</span>
                    <span><?php echo $usuario['data_nasc'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Cargo:</span>
                    <span><?php echo $usuario['cargo'] ?></span>
                </div>
                <div class="ficha__linha">
                    <span class='ficha__rotulo'> Status:</span>
                    <form method='post' action='renderFuncionarioPeloId.php?id=<?php echo $_GET['id'] ?>'><input type='hidden' value='<?php echo $_GET['id'] ?>' name='id'> <input type='checkbox' name='status' <?php if ($usuario['status'] == 'Ativo') echo 'checked' ?>> Funcionário ativo <button type='submit' class='btn btn--secondary'>⟲ sistema</button></form>
                </div>
    </main>
</body>

</html>