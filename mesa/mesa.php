<?php
include_once('../conexao.php');

$sql = "SELECT * FROM mesas ORDER BY numero";
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Mesas</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<header class="header_cardapio">
    <a href="../entrada.php">⬅</a>
    <h2>Mesas</h2>
    <div></div>
</header>

<main class="container">

<div class="topo">
    <a class="btn" href="cadastrar_mesa.php">Nova Mesa</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Número</th>
    <th>Status</th>
    <th>Ações</th>
</tr>

<?php while($mesa = mysqli_fetch_assoc($query)){ ?>
<tr>
    <td><?php echo $mesa['id_mesa']; ?></td>
    <td><?php echo $mesa['numero']; ?></td>
    <td><?php echo $mesa['status']; ?></td>
    <td>
        <a class="editar" href="editar_mesa.php?id=<?php echo $mesa['id_mesa']; ?>">Editar</a> |
        <a class="editar" href="excluir_mesa.php?id=<?php echo $mesa['id_mesa']; ?>" onclick="return confirm('Deseja excluir esta mesa?')">Excluir</a>
    </td>
</tr>
<?php } ?>

</table>

</main>

</body>
</html>