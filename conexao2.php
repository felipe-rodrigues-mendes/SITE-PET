<?php

$host = 'localhost';
$dbname = 'arruda';
$username = 'root';
$password = '';

//Cria conexão com banco de dados
$conexao = new mysqli($host, $username, $password, $dbname);

//Verifica se houce erro na conexao
if($conexao->connect_error){
    die (" Errod ao conectar ao banco de dados:". $conexao->connect_error);
}

?>