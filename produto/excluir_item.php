<?php
include_once('../conexao.php');

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $sql = "DELETE FROM cardapio_itens WHERE id_item = $id";

    if(mysqli_query($conn, $sql)){
        echo "<script>
            alert('Item excluído com sucesso!');
            window.location.href='listar_itens.php';
        </script>";
    } else {
        echo "Erro ao excluir: " . mysqli_error($conn);
    }

} else {
    echo "ID não informado!";
}
?>