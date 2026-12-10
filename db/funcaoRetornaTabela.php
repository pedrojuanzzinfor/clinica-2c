<?php

function retornaTabela(string $tabela, PDO $pdo, string $nomeTabela , $b = null){
if ($b!==null){
    $stmt= $pdo->prepare('SELECT * FROM '.$tabela.' WHERE nome LIKE ?');
    $stmt->execute(['%'.$b.'%']);
}
else{
$stmt = $pdo->prepare('SELECT * FROM '.$tabela);
$stmt->execute();
}
$tabela = $stmt->fetchAll();

foreach ($tabela as $linha) {
    echo "<a class='card card--select'>
                    <span>
                                <strong>" . $linha['nome'] . "</strong><br>
                                <span class='text-muted text-sm num'>".$nomeTabela."</span>
                                </span>
                                </a>";
}
}