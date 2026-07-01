<?php
include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv = "refresh" content = "30; url=./" />
        <title>Cadas</title>
        <script src="js/jquery-min.js"></script>
    </head>
    <body>
        <div class="centered">
            <?php
            
            $categoria = $_POST["categoria"];
            $tipo = $_POST["tipo"];
            $nome = $_POST["nome"];
            $descricao = $_POST["descricao"];
            $preco = $_POST["preco"];
            $promocao = $_POST["promocao"];
            
            if($promocao == 1){
               header("Refresh: 1;url=cadastraPromocao.php");
            } else {

            //Verificar e inserir os dados nas variaveis
            if (isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST") {

                $prefix = date("Ymd") . "_" . round(microtime(true)); //Define o nome da imagem

                $new_src_name = ""; //Armazena o nome completo da imagem
                if (isset($_FILES["imagem"]) && !empty(trim($_FILES["imagem"]["name"]))) {
                    $new_src_name = upload($_FILES["imagem"], $prefix, "MaisVitrines");
                }
                $query = "INSERT INTO cadastroproduto(categoria, tipo, nome, descricao, preco, imagem, idUsuario) VALUES('" . $categoria . "','" . $tipo . "','" . $nome . "','" . $descricao . "','" . $preco . "','" . $new_src_name . "','" . $_SESSION['iduser'] . "');";
                
            }

            if ($CONEXAO->query($query) === TRUE) {
                header("Refresh: 1;url=logado-comercial.php");
                ?>
                <div class="alert alert-success">
                    <strong>Sucesso!</strong> Registro inserido.
                    
                </div>                      
                <?php
            } else {
                ?>
                <div class="alert alert-danger">
                    <strong>Erro!</strong><?= $CONEXAO->error;
                    header("Refresh: 1;url=logado-comercial.php");
                ?>
                    
                </div>                    
                <?php
            }
            }
            ?>
        </div>
    </body>
</html>