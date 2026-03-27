<?php

//error_reporting(E_ALL);
// ini_set('display_errors',1);

session_start();
include_once('../conexao.php');

$codigo_usuario = $_POST['codigo_usuario'] ?? '';
$senha = $_POST['senha'] ?? '';
$nome = $_POST['nome'] ?? '';
$acao = $_POST['acao'] ?? '';

switch($acao){

case "cadastrar":

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

$codigo = $_POST['codigo_usuario'];

$verifica = "SELECT * FROM usuarios WHERE codigo_usuario = '$codigo'";
$resultado = mysqli_query($conn, $verifica);

if(mysqli_num_rows($resultado) > 0){
    echo "<script>
        alert('Usuário já cadastrado!');
        window.location.href='index.php';
    </script>";
    exit();
}

$sql = "INSERT INTO usuarios (nome, codigo_usuario, senha_hash, cargo)
VALUES ('$nome','$codigo_usuario','$senha_hash','funcionario')";

$query = mysqli_query($conn,$sql);

if($query){
header("Location: ../entrada.php");
exit();
}else{
echo "Erro ao cadastrar";
}

break;


case "logar":

$sql = "SELECT * FROM usuarios 
        WHERE codigo_usuario='$codigo_usuario'
        AND ativo=1";

$query = mysqli_query($conn,$sql);

if(mysqli_num_rows($query)>0){

$usuario = mysqli_fetch_assoc($query);

if(password_verify($senha,$usuario['senha_hash'])){

$_SESSION['usuario']=$usuario['nome'];
$_SESSION['cargo']=$usuario['cargo'];

header("Location: ../entrada.php");
exit();

}else{
echo "Senha incorreta";
}

}else{
echo "Usuário não encontrado";
}

break;

}
?>