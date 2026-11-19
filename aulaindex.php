<?php require_once 'conexao.php';
$mensagem = '';
$idExcluir = '';
$usuarioEdicao = null; //Guardara os dados do usuario quando clicarmos em 'Editar' //
// 1.PROCESSA O ENVIO DE FORMULARIO(METODO POST:SALVAR OU EXCLUIR);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'excluir') {
        $idExcuir = (int) ($_POST['id'] ?? 0);
        if ($idExcluir > 0) {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$idExcluir]);
            $mensagem = "Usuário #$idExcluir excluído com sucesso!";
        }
    }
    if ($acao === 'salvar') {
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        echo "ID: $id, Nome: $nome, Email: $email"; //DEBUG
        if ($nome !== '' && $email !== '') {
            try {
                if ($id > 0) { // tem ID preenchido -> ATUALIZA registro existente (UPDATE)
                    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
                    $stmt->execute([$nome, $email, $id]);
                    $mensagem = "Usuário #$id atualizado com sucesso!";
                } else { //IDvazio (0) -> INSERE novo registro (INSERT) 
                    $stmt = $pdo->prepare("INSERT INTO usuarios(nome, email) VALUES (?, ?)");
                    $stmt->execute([$nome, $email]);
                    $mensagem = "Usuário cadastrado com sucesso sob o ID #" . $pdo->lastInsertId();
                }
            } catch (PDOException $e) {
                $mensagem = "Erro ao salvar: verifique se este email já está cadastrado.";
            }
        }
    }
}
// SE CLICOU EM EDITAR NA TABELA, BUSCA OS DADOS DO USUÁRIO PELO ID NA URL (?editar_id=X)]
if (isset($_GET['editar_id'])) {
    $idEditar = (int) $_GET['editar_id'];
    if ($idEditar > 0) {
        $stmtBusca = $pdo->prepare("SELECT id, nome, email FROM usuarios WHERE id =?");
        $stmtBusca->execute([$idEditar]);
        $usuarioEdicao = $stmtBusca->fetch();
        // PREENCHE $usuarioEdicao com ['id','nome','email']
    }
}
// 3. BUSCA TODOS OS USUÁRIOS PARA EXIBIR NA TABELA ABAIXO
$stmtLista= $pdo->query("SELECT id, nome, email, criado_em FROM usuarios ORDER BY nome ASC");
$usuarios =  $stmtLista->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
    <h1>PHP+SQL</h1>
    <?php
    if ($mensagem !== ''):
    ?>
    <p><strong><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif;?>
    <!--  O TITULO MUDA SOZINHO SE $usuarioEdicao ESTIVER PREENCHIDO -->
    <h2><?= $usuarioEdicao ?    'Editar Usuario #'. (int)$usuarioEdicao['id'] : 'Novo Usuário' ?></h2>
<form method = "POST" action = "index.php" > <input type = "hidden" name="acao" value="salvar" > <!-- Campo oculto que decide entre INSERT(vazio) e UPDATE(com ID) --> 
<input type = "hidden" name="id" value="<?=  $usuarioEdicao ? (int) $usuarioEdicao ['id'] : '' ?>"> 
<label> Nome: <input type = "text" name="nome" required value="<?= $usuarioEdicao ? htmlspecialchars($usuarioEdicao['nome'], ENT_QUOTES, 'UTF-8') : '' ?>"> 
<label> Nome: <input type = "text" name="email" required value="<?= $usuarioEdicao ? htmlspecialchars($usuarioEdicao['email'], ENT_QUOTES, 'UTF-8') : '' ?>"> 
</label> 
<button type= "submit">
    <?= $usuarioEdicao ? 'Atualizar Dados' : 'Cadastrar no Mysql' ?>
</button> 
    <?php if ($usuarioEdicao) : ?>
    <a href="index.php">Cancelar Edição</a> 
    <?php endif; ?>
</form>
<h2>Usuários Cadastros</h2> 
<table border="1" cellpadding="6">
    <thead> 
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
            foreach ($usuarios as $u):
        ?>
        <tr> 
            <td><?=  (int) $u['id'] ?></td>
            <td><?=  htmlspecialchars($u['nome'], ENT_QUOTES,'UTF-8')?></td>
            <td><?=  htmlspecialchars($u['email'], ENT_QUOTES,'UTF-8')?></td>
            <td><?=  htmlspecialchars($u['criado_em'], ENT_QUOTES,'UTF-8')?></td>
            <td> <a href="index.php?editar_id=<?= (int) $u['id'] ?>">Editar</a> |
            <form method="POST" action="index.php" style="display:inline;" onsubmit="return confirm('Deseja realmente excluir este usuário?');">
                <input type="hidden" name='acao' value="excluir" >
                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                <button type="submit">excluir</button>
            </form>
            </td>
        </tr>
        <?php endforeach;?>

    </tbody>
</table>
</body>
</html>