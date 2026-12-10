<?php 
   function funcaoRetornaConsultas( PDO $pdo){
    $stmt = $pdo->prepare('SELECT p.nome, p.cpf, t.id FROM pacientes p INNER JOIN triagens t ON p.id = t.paciente_id');
    $stmt->execute();
 
    $pacientes = $stmt->fetchAll();
if (count($pacientes) === 0){
        echo "<div class='card card--select'>
        <span>
                    Não há pacientes aguardando consulta<br>
                </span>
                   
                    </div>";
    } else {
    foreach ($pacientes as $paciente){
                echo "<div class='card card--select'>
                    <span>
                                <strong>" . $paciente['nome'] . "</strong><br>
                                <span class='text-muted text-sm num'>" . $paciente['cpf'] . "</span>
                                </span>
                                <a href='Consulta.php?id=".$paciente['id']."' class='btn btn--primary'>Iniciar Consulta</a>
                                </div>";
    }
    }
   }