<?php
if (!isset($_SESSION['usuario'])) {
    header('location:index.php');
    exit;
}
function identificaLogin(int $cargoId){
if (isset($_SESSION['usuario'])){
if($_SESSION['usuario']['cargo_id']!=$cargoId){
    header('location:sistemaHorus.php');
    exit;
}
}
}