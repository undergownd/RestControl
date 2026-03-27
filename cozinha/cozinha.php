<?php
include_once('../conexao.php');

$sql = "SELECT p.id_pedido, p.status, p.criado_em, m.numero AS mesa
        FROM pedidos p
        JOIN comandas c ON p.id_comanda = c.id_comanda
        JOIN mesas m ON c.id_mesa = m.id_mesa
        WHERE p.status = 'pendente'
        ORDER BY p.criado_em ASC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cozinha - Pedidos Pendentes</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<header class="header_cardapio">
    <a href="../entrada.php">⬅</a>
    <h2>Cozinha</h2>
    <div></div>
</header>

<main class="container">

<h2>Pedidos Pendentes</h2>

<?php while($pedido = mysqli_fetch_assoc($query)){ ?>

<div class="pedido-card">

    <h3>Mesa: <?php echo $pedido['mesa']; ?></h3>
    <p><strong>Pedido:</strong> #<?php echo $pedido['id_pedido']; ?></p>
    <p><strong>Hora:</strong> <?php echo $pedido['criado_em']; ?></p>

    <h4>Itens:</h4>

    <ul>
    <?php
        $id_pedido = $pedido['id_pedido'];

        $sqlItens = "SELECT i.nome, ip.quantidade
                    FROM itens_pedido ip
                    JOIN cardapio_itens i ON ip.id_item = i.id_item
                    WHERE ip.id_pedido = $id_pedido";

        $queryItens = mysqli_query($conn, $sqlItens);

        while($item = mysqli_fetch_assoc($queryItens)){
            echo "<li>{$item['quantidade']}x - {$item['nome']}</li>";
        }
    ?>
    </ul>

    <form action="finalizar_pedido.php" method="POST">
        <input type="hidden" name="id_pedido" value="<?php echo $pedido['id_pedido']; ?>">
        <button class="btn" type="submit">Marcar como Finalizado</button>
    </form>

</div>

<?php } ?>

</main>

</body>
</html>