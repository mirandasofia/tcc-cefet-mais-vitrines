<?php

$nome = $_POST["nome"];
$login = $_POST["login"];
$senha = $_POST["senha"];
$tipoUsuario = $_POST["tipoUsuario"];


$telefone = $_POST["telefone"];
$endereco = $_POST["endereco"];

$interesse = $_POST["interesse"];
$clienteTelefone = $_POST["clienteTelefone"];


// conexão c/ banco de dados
include "config.php";
//Executar consulta de inserção no BD
$query = "INSERT INTO usuarios(nome,login,senha,tipoUsuario) VALUES('" . $nome . "','" . $login . "','" . $senha . "'," . $tipoUsuario . ");";
//die($query);
$resultado = $CONEXAO->query($query);

if ($tipoUsuario == 1) {
    $query2 = "INSERT INTO pessoa_juridica(telefone,endereco) VALUES('" . $telefone . "','" . $endereco . "');";
    $resultado2 = $CONEXAO->query($query2);
    
} else {
    $query2 = "INSERT INTO pessoa_fisica(interesse,clienteTelefone) VALUES('" . $interesse . "','" . $clienteTelefone . "');";
    $resultado2 = $CONEXAO->query($query2);
}

//fechar a conexão
$CONEXAO->close();

echo 'Processando...';

if ($resultado) {
    if ($tipoUsuario == 1){
        header("Refresh: 1;url=logado-comercial.php");
    } else {
        header("Refresh: 1;url=logado-usuario.php");
    }
        
    
} else {
    //Imprimir mensagem de erro
    die("Deu errado!");
}


