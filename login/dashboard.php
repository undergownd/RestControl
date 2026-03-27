<?php
session_start();

if(!isset($_SESSION['usuario'])){
header("Location: index.php");
}
?>

<h1>Bem vindo <?php echo $_SESSION['usuario']; ?></h1>

<p>Cargo: <?php echo $_SESSION['cargo']; ?></p>

<a href="logout.php">Sair</a>