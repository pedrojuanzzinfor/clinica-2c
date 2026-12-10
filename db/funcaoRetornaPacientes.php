<?php

function retornaPacientes( PDO $pdo, $b = null)
{
    if ($b !== null ) {
        $stmt = $pdo->prepare('SELECT * FROM pacientes WHERE nome LIKE ?');
        $stmt->execute(['%'.$b.'%']);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM pacientes');
        $stmt->execute();
    }
    $tabela = $stmt->fetchAll();
    if (count($tabela) === 0){
        echo "<div class='card card--select'>
        <span>
                    Sem pacientes encontrados<br>
                </span>
                   
                    </div>";
    } else {
    foreach ($tabela as $linha) {
        echo "<a href='renderPacientePeloId.php?id=".$linha['id']."'class='card card--select'>
                    <span>
                                <strong>" . $linha['nome'] . "</strong><br>
                                <span class='text-muted text-sm num'>" . $linha['cpf'] . "</span>
                                </span>
                                </a>";
    }
}
}
