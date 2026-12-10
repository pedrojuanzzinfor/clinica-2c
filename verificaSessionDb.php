<?php
if (session_status()=== PHP_SESSION_NONE){
    session_start();
}
$tempoSessao = 350;
if(isset($_SESSION['usuario'])){

    if(isset($_SESSION['ultima_atividade'])){


        $tempoInativo= time() - $_SESSION['ultima_atividade'];
        if ($tempoInativo>$tempoSessao){
        echo $_SESSION['ultima_atividade'];
            session_destroy();
            header('location:../index.php');
            exit;
        }
    }
    $_SESSION['ultima_atividade'] = time();


}