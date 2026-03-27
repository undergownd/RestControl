<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('../conexao.php');

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $categoria = $_POST['id_categoria'];
    $destino = $_POST['destino'];

    $sql = "INSERT INTO cardapio_itens 
    (id_categoria, nome, preco, destino)
    VALUES ('$categoria', '$nome', '$preco', '$destino')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
            alert('Item cadastrado!');
            window.location.href='listar_itens.php';
        </script>";
    } else {
        die("Erro SQL: " . mysqli_error($conn));
    }
}
?>