<?php
include_once('../conexao.php');

$sql = "SELECT * FROM cardapio_itens 
        WHERE id_categoria = 3 AND ativo = 1";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Comidas</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<header class="header_cardapio">
    <a href="../novo_pedido.php">⬅</a>
    <h2>Sobremesa</h2>
    <div></div>
</header>

<main>

<div class="cards_cardapio">

<?php while($item = mysqli_fetch_assoc($query)){ ?>

<div class="card_cardapio">

    <h3><?php echo $item['nome']; ?></h3>

    <p class="preco">
        R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?>
    </p>

    <button class="btn" onclick="addCarrinho(
        '<?php echo $item['id_item']; ?>',
        '<?php echo $item['nome']; ?>',
        '<?php echo $item['preco']; ?>'
    )">
        Adicionar
    </button>

</div>

<?php } ?>

</div>

</main>

<div id="overlay" class="overlay" onclick="fecharCarrinho()"></div>

<!-- 🛒 CARRINHO -->
<div id="carrinho" class="carrinho">

    <h2>Seu Pedido</h2>

    <div id="lista-carrinho"></div>

    <p id="total">Total: R$ 0,00</p>

    <button onclick="finalizarPedido()" class="btn">
        Finalizar
    </button>

</div>

<!-- JS -->
<script>
let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];

/* ABRIR */
function abrirCarrinho(){
    document.getElementById("carrinho").classList.add("ativo");
    document.getElementById("overlay").classList.add("ativo");
}

/* FECHAR */
function fecharCarrinho(){
    document.getElementById("carrinho").classList.remove("ativo");
    document.getElementById("overlay").classList.remove("ativo");
}

/* ADICIONAR */
function addCarrinho(id, nome, preco){

    carrinho.push({
        id: id,
        nome: nome,
        preco: parseFloat(preco)
    });

    localStorage.setItem("carrinho", JSON.stringify(carrinho));

    atualizarCarrinho();
    abrirCarrinho();
}

/* REMOVER (AGORA FUNCIONA) */
function removerItem(index){

    carrinho.splice(index, 1);

    localStorage.setItem("carrinho", JSON.stringify(carrinho));

    atualizarCarrinho();
}

/* ATUALIZAR */
function atualizarCarrinho(){

    let lista = document.getElementById("lista-carrinho");
    let total = 0;

    lista.innerHTML = "";

    carrinho.forEach((item, index) => {

        total += item.preco;

        lista.innerHTML += `
            <div class="item-carrinho">
                <span>${item.nome}</span>
                <span>R$ ${item.preco.toFixed(2)}</span>
                <button class="remover" onclick="removerItem(${index})">✖</button>
            </div>
        `;
    });

    document.getElementById("total").innerText =
        "Total: R$ " + total.toFixed(2);
}

/* FINALIZAR */
function finalizarPedido(){

    let mesa = prompt("Número da mesa:");

    if(!mesa){
        alert("Informe a mesa!");
        return;
    }

    fetch('../produto/salvar_pedido.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            mesa: mesa,
            itens: carrinho
        })
    })
    .then(res => res.text())
    .then(res => {

        alert("Pedido enviado!");

        carrinho = [];
        localStorage.removeItem("carrinho");

        atualizarCarrinho();
        fecharCarrinho();
    });
}

/* CARREGAR AO ABRIR PÁGINA */
window.onload = function(){
    atualizarCarrinho();
}
</script>
</body>
</html>