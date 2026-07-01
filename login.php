<?php
session_start();
include 'config.php';

$formUser = $_POST["nomeLogin"];
$formPassword = $_POST["senhaLogin"];

//echo $formUser . "<br/>";
//echo $formPassword . "<br/>";
//die();

// TODO
// Recuperar o usuário e a senha do banco de dados para comparação
// com os dados fornecidos via formulário
/*$user = "admin";
$password = "123456";*/
$query = "SELECT * FROM usuarios WHERE login='". $formUser."' AND senha='". $formPassword."';";
$result= $CONEXAO->query($query);

// cria as variáveis de sessão caso os dados estejam corretos
if ($result->num_rows==1) {
    //die("Opa".$result->num_rows);
    $row = $result->fetch_assoc();
    $_SESSION["user"] = $row["login"];
    $_SESSION["password"] = $row["senha"];
    $_SESSION["iduser"] = $row["idUsuario"];
    
    
}
else {
    die("Não foi possivel realizar o login");
}
// verifica a existência das variáveis de sessão
if (isset($_SESSION["user"]) and isset($_SESSION["password"])) {
    // acesso permitido
    // vai para a seção restrita
    //die("veio aqui");
    header("location:logado-comercial.php");
} else {
    
    // acesso negado
    // volta ao formulário de login
    header("location:index.php");
}