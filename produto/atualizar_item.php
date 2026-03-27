<?php
include_once('../conexao.php');

if(!isset($_POST['id_item'])){
    die("ID não informado");
}

$id = intval($_POST['id_item']);
$nome = $_POST['nome'];
$preco = $_POST['preco'];

// verifica se enviou imagem nova
if(!empty($_FILES['imagem']['name'])){

    $imagem = $_FILES['imagem']['name'];
    $tmp = $_FILES['imagem']['tmp_name'];

    $nomeImagem = uniqid() . "_" . $imagem;
    move_uploaded_file($tmp, "../imagens/" . $nomeImagem);

    $sql = "UPDATE cardapio_itens 
            SET nome='$nome', preco='$preco'
            WHERE id_item=$id";

} else {

    $sql = "UPDATE cardapio_itens 
            SET nome='$nome', preco='$preco'
            WHERE id_item=$id";
}

if(mysqli_query($conn, $sql)){
    echo "<script>
        alert('Item atualizado!');
        window.location.href='listar_itens.php';
    </script>";
} else {
    echo "Erro: " . mysqli_error($conn);
}
?>