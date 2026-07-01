<?php
include 'config.php';


$categoria = $_POST["categoria"];
$tipo = $_POST["tipo"];
$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$preco = $_POST["preco"];
$imagem =  $_FILES["imagem"];


$query = "INSERT INTO cadastroproduto(categoria, tipo, nome, descricao, preco, imagem) VALUES('" . $categoria . "','" . $tipo . "','" . $nome . "','" . $descricao . "','" . $preco . "','" . $imagem . "');";
$resultado = $CONEXAO->query($query);



echo 'Processando...';

if ($resultado) {
    echo 'La vai';
    header("Refresh: 3;url=crud.php");
} else {
    //Imprimir mensagem de erro
    die("Ainda não");
    header("Refresh: 1;url=crud.php");
}

//fechar a conexão
$CONEXAO->close();
