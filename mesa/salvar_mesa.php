<?php
// Ativa a exibição de erros para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('../conexao.php');

// Recebe os dados do formulário
$numero = $_POST['numero'];
$status = $_POST['status'];

// 1. Verificamos se o número da mesa já existe
// Note que mudei de 'id' para 'id_mesa' conforme o seu .sql
$check = mysqli_query($conn, "SELECT id_mesa FROM mesas WHERE numero = '$numero'");

if(mysqli_num_rows($check) > 0){
    // Se a mesa já existe, exibe um alerta e volta para a página anterior
    echo "<script>
            alert('Erro: A mesa número $numero já está cadastrada!');
            window.history.back();
          </script>";
} else {
    // 2. Se não existir, fazemos o INSERT
    $sql = "INSERT INTO mesas (numero, status) VALUES ('$numero', '$status')";
    
    if(mysqli_query($conn, $sql)){
        header("Location: mesas.php");
        exit();
    } else {
        echo "Erro ao inserir no banco: " . mysqli_error($conn);
    }
}
?>