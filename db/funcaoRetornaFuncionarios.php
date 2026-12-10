<?php

function retornaFuncionarios($cargo = null, PDO $pdo, $b = null)
{
    if ($b !== null && $cargo !== null) {
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE cargo_id = ? AND nome LIKE ?');
        $stmt->execute([ $cargo , '%' . $b . '%']);
    } else if ($b !== null) {
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE  nome LIKE ?');
        $stmt->execute(['%' . $b . '%']);
    } else if ($cargo !== null) {
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE cargo_id = ? ');
        $stmt->execute([ $cargo]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM usuarios');
        $stmt->execute();
    }
    $tabela = $stmt->fetchAll();
    if (count($tabela) === 0){
        echo "<div class='card card--select'>
        <span>
                    Sem funcionários encontrados<br>
                </span>
                   
                    </div>";
    } else {
    foreach ($tabela as $linha) {
        $stmt = $pdo->prepare('SELECT nome FROM cargos WHERE id = ?');
        $stmt->execute([$linha['cargo_id']]);
        $nomeCargo = $stmt->fetch()['nome'];
        echo "<a href='renderFuncionarioPeloId.php?id=".$linha['id']."'class='card card--select'>
                    <span>
                                <strong>" . $linha['nome'] . "</strong><br>
                                <span class='text-muted text-sm num'>" . $nomeCargo . "</span>
                                </span>
                                </a>";
    }
}
}

