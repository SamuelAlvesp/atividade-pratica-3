<?php
session_start();
$host = 'localhost';
$user = 'admin';
$pass = 'senha123';
$db = 'rede_social';
$con = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($con, 'utf8');
if (!$con) {
    die('Erro de conexão: ' . mysqli_connect_error());
}
?>