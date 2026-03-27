<?php
include_once('../conexao.php');

if(!isset($_POST['id_pedido'])){
    die("Pedido não informado");
}

$id = intval($_POST['id_pedido']);

$sql = "UPDATE pedidos SET status = 'finalizado' WHERE id_pedido = $id";

if(mysqli_query($conn, $sql)){
    header("Location: cozinha.php");
    exit();
}else{
    echo "Erro: " . mysqli_error($conn);
}
?>