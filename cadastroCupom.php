<?php
include 'config.php';


$categoria = $_POST["categoria"];
$tipo = $_POST["tipo"];
$nome = $_POST["nome"];
$data_inicio_validade = $_POST["data_inicio_validade"];
$data_final_validade = $_POST["data_final_validade"];
$valor = $_POST["valor"];
//nome	data	data_final_validade

$query = "INSERT INTO cupom(categoria, tipo, nome, data_inicio_validade, data_final_validade, valor) VALUES('" . $categoria . "','" . $tipo . "','" . $nome . "','" . $data_inicio_validade . "','" . $data_final_validade . "','" . $valor . "');";
$resultado = $CONEXAO->query($query);



echo 'Processando...';

if ($resultado) {
    echo 'La vai';
    header("Refresh: 2;url=logado-comercial.php");
} else {
    //Imprimir mensagem de erro
    die("Ainda não");
    header("Refresh: 2;url=logado-comercial.php");
}

//fechar a conexão
$CONEXAO->close();
