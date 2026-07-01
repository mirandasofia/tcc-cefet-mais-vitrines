<?php
include 'config.php';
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
            $nome = $_POST["nome"];
            $depoimento = $_POST["depoimento"];
            

            //Verificar e inserir os dados nas variaveis
            if (isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST") {
                $query = "INSERT INTO depoimentos(nome, comentario) VALUES('" . $nome . "','" . $depoimento . "');";               
            }

            if ($CONEXAO->query($query) === TRUE) {
                header("Refresh: 1;url=home.php");
                ?>
                <div class="alert alert-success">
                    <strong>Sucesso!</strong> Registro inserido.
                    
                </div>                      
                <?php
            } else {
                ?>
                <div class="alert alert-danger">
                    <strong>Erro!</strong><?= $CONEXAO->error;
                    header("Refresh: 1;url=home.php");
                ?>
                    
                </div>                    
                <?php
            }
            ?>
        </div>
    </body>
</html>