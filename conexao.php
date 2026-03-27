<?php

$host = "localhost";
$user = "root";
$senha = "";
$banco = "restcontrol";

$conn = mysqli_connect($host,$user,$senha,$banco);

if(!$conn){
    die("Erro de conexão: " . mysqli_connect_error());
}

?>