<?php
include("config.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv = "refresh" content = "30; url=./" />
        <title>UPLOAD</title>
        <script src="js/jquery-min.js"></script>
    </head>
    <body>
        <div class="centered">
            <?php
            //Verificar e inserir os dados nas variaveis
            if (isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST") {
                $type = $_POST["imagem_type"];//Select do tipo de imagem
                $enable = 0;
                
                $prefix = date("Ymd") . "_" . round(microtime(true)); //Define o nome da imagem

                $new_src_name = ""; //Armazena o nome completo da imagem
                if (isset($_FILES["imagem_src"]) && !empty(trim($_FILES["imagem_src"]["name"]))) {
                    $new_src_name = upload($_FILES["imagem_src"], $prefix);
                }

                $sql = "INSERT INTO images (src) VALUES('$new_src_name')";
            }

            if ($CONNECTION->query($sql) === TRUE) {
                ?>
                <div class="alert alert-success">
                    <strong>Sucesso!</strong> Registro inserido.
                </div>                      
                <?php
            } else {
                ?>
                <div class="alert alert-danger">
                    <strong>Erro!</strong><?= $CONNECTION->error; ?>
                </div>                    
                <?php
            }
            $CONNECTION->close();
            ?>
        </div>
    </body>
</html>