<?php
include_once('../conexao.php');

$id = $_POST['id_mesa'];
$numero = $_POST['numero'];
$status = $_POST['status'];

$sql = "UPDATE mesas SET numero='$numero', status='$status' WHERE id_mesa=$id";

if(mysqli_query($conn, $sql)){
    header("Location: mesas.php");
    exit();
}else{
    echo "Erro: " . mysqli_error($conn);
}
?>