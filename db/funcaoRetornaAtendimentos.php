<?php

function retornaAtendimentos( PDO $pdo, $b = null)
{
    $query = 'SELECT p.*, ab.id AS atendimento_id FROM atendimentos_em_aberto AS ab INNER JOIN pacientes AS p ON ab.id_paciente = p.id ';
    if ($b !== null ) {
        $query = $query. 'WHERE p.nome LIKE ?';
        $stmt = $pdo->prepare($query);
        $stmt->execute(['%'.$b.'%']);
    } else {
        $stmt = $pdo->prepare($query);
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
        echo "<a href='formCadastroTriagem.php?id=".$linha['atendimento_id']."'class='card card--select'>
                    <span>
                                <strong>" . $linha['nome'] . "</strong><br>
                                <span class='text-muted text-sm num'>" . $linha['cpf'] . "</span>
                                </span>
                                </a>";
    }
}
}
