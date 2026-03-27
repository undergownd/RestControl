<?php
include_once('../conexao.php');

$data = json_decode(file_get_contents("php://input"), true);

$mesaNumero = $data['mesa'];
$itens = $data['itens'];

// buscar id da mesa
$sqlMesa = "SELECT id_mesa FROM mesas WHERE numero = '$mesaNumero'";
$resMesa = mysqli_query($conn, $sqlMesa);
$mesa = mysqli_fetch_assoc($resMesa);

if(!$mesa){
    die("Mesa não encontrada");
}

$id_mesa = $mesa['id_mesa'];

// criar comanda
mysqli_query($conn, "
    INSERT INTO comandas (id_mesa, status) 
    VALUES ($id_mesa, 'aberta')
");

$id_comanda = mysqli_insert_id($conn);

// criar pedido
mysqli_query($conn, "
    INSERT INTO pedidos (id_comanda, status) 
    VALUES ($id_comanda, 'pendente')
");

$id_pedido = mysqli_insert_id($conn);

// inserir itens
foreach($itens as $item){

    $id_item = $item['id'];

    mysqli_query($conn, "
        INSERT INTO itens_pedido (id_pedido, id_item, quantidade)
        VALUES ($id_pedido, $id_item, 1)
    );
}

echo "ok";