<?php
include_once('../conexao.php');

$id = $_GET['id'];

$sql = "DELETE FROM mesas WHERE id_mesa = $id";

if(mysqli_query($conn, $sql)){
    header("Location: mesas.php");
    exit();
}else{
    echo "Erro: " . mysqli_error($conn);
}
?>