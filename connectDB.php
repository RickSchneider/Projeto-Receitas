<?php 

$usuario = 'root';
$senha = '87369512430';
$database = 'projeto#1';
$host = 'localhost';

$mysqli = new mysqli($host, $usuario, $senha, $database);

//se der erro de conexão no banco, vai avisar
if($mysqli->error){
    die ("Falha ao conectar ao banco de dados: " . $mysqli->error);
}