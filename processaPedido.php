<?php

include 'config.php';

$id = "1";
$data_inicio = $_POST["data_inicio_validade"];
$data_final = $_POST["data_final_validade"];

/* include "config.php";
  //Executar consulta de inserção no BD
  $sql = "INSERT INTO deseja(idProduto, data_inicio_validade, data_final_validade) VALUES('" . $id . "' ,'" . $data_inicio . "','" . $data_final . "');";
  //die($query);
  $resultado = $CONEXAO->query($sql);

  $CONEXAO->close();


  echo 'Processando...';

  if ($resultado) {
  header("Refresh: 2;url=produto.php");
  } else {
  //Imprimir mensagem de erro
  die("Deu errado!");
  } */


//Executar consulta de inserção no BD
$query = "INSERT INTO deseja(idProduto,data_inicio_validade,data_final_validade) VALUES('" . $id . "','" . $data_inicio . "','" . $data_final . "');";
//die($query);
$resultado = $CONEXAO->query($query);

//fechar a conexão
$CONEXAO->close();

if ($resultado) {
    header("Refresh: 1;url=logado-usuario.php");
} else {
//Imprimir mensagem de erro
    echo("Deu errado!");
    header("Refresh: 1;url=logado-usuario.php");
}
