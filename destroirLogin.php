<?php 
session_start();
session_destroy();
require_once 'db/conexao.php';
include 'verificaSession.php';
include 'verificaLogin.php';
