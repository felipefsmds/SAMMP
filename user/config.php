<?php
session_start();

$dbHost = 'Localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'realeza';

$conexao = new mysqli($dbHost,$dbUsername,$dbPassword,$dbName);

//if($conexao->connect_errno){
//    echo "erro";
//}
//else{
//    echo "conecao top";
//}
?>