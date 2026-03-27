<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login/login.php");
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
  
  <div class="logo">

    <a href="entrada.php">

    <img src="imagens/logo.png" alt="Red Bite Logo"/>

    </a>
  
  </div>

</header>

<h2 class="titulo">Escolha o Cardápio</h2>

<main>

    <div class="cards_pedido">

    <div class="card_pedido">
        
        <a href="cardapio/comida.php">
        <img src="imagens/prato.png">
        Comidas
    
    </a>
    </div>

    <div class="card_pedido">
        
        <a href="cardapio/bebidas.php">
        <img src="imagens/coquetel.png">
        Bebidas
    
    </a>
    </div>

    <div class="card_pedido">
        
        <a href="cardapio/sobremesa.php">
        <img src="imagens/bolinho.png">
        Sobremesas
    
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


</body>
</html>
