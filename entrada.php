<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8"/>
<title>RestControl</title>

<!-- CSS corrigido -->
<link rel="stylesheet" href="style.css">

<!-- Favicon -->
<link rel="shortcut icon" href="imagens/logo-redonda.png" type="image/x-icon">

</head>

<body>

<header>

    <!-- BOTÃO MENU -->
    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <!-- MENU LATERAL -->
    <nav id="menu" class="menu">
        <a href="produto/cadastrar_item.php">Cadastrar Item</a>
        <a href="produto/listar_itens.php">Editar Item</a>
        <a href="mesa/mesa.php">Mesas</a>
        <a href="login/logout.php">Sair</a>
    </nav>

</header>
<main>

<div class="cards">

    <div class="card">
        <a href="novo_pedido.php">
            <img src="imagens/nota.png" alt="Novo Pedido">
            <p>Novo Pedido</p>
        </a>
    </div>

    <div class="card">
        <a href="cozinha/cozinha.php">
            <img src="imagens/chef-hat.png" alt="Pedido Pendente">
            <p>Pedido Pendente</p>
        </a>
    </div>

</div>

</main>

<footer>

<div class="footer_index">

<p>Red Bite - Todos os direitos reservados</p>

<div class="footer-item">
    <img src="imagens/phone-ringing.png" alt="Email">
    <span>redbite@gmail.com</span>
</div>

<div class="footer-item">
    <img src="imagens/letter.png" alt="Telefone">
    <span>(11) 99999-9999</span>
</div>

</div>

</footer>

<script>
function toggleMenu() {
    const menu = document.getElementById("menu");
    menu.classList.toggle("ativo");
}
</script>

</body>
</html>