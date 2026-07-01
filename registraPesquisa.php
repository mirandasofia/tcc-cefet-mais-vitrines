<?php
include 'config.php';
session_start();
$nome = "Usuario";

$desejo = $_POST["desejo"];
$endereco = $_POST["endereco"];

$query = "SELECT * FROM cadastroproduto JOIN pessoa_juridica WHERE '" . $desejo . "' = cadastroproduto.nome AND '" . $endereco . "' = pessoa_juridica.endereco";
$resultado = $CONEXAO->query($query);
?>

<!DOCTYPE html>
<html>
    <head>
        <!--Import Google Icon Font-->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <!--Import materialize.css-->
        <link type="text/css" rel="stylesheet" href="css/materialize.min_1.css"  media="screen,projection"/>

        <!--Let browser know website is optimized for mobile-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

        <link href="https://fonts.googleapis.com/css?family=Quicksand" rel="stylesheet">
        <link rel="shortcut icon" type="image/x-icon" href="images/icone.jpg" />
        <title>Mais Vitrines</title>

        <style>
            body{font-family: 'Quicksand', sans-serif;}
            footer {background: #fafafa}
            footer i {font-size: .5em;}

            footer h6:nth-child(1) {font-size: 1.2em}

            .redes-sociais{padding-top: 1.5vh}
            .display{display: flex;
                     flex-wrap: wrap;
                     justify-content: space-around;}

            .follow-us{margin-top: 5vh; margin-bottom: 5vh}
            p{color: #212121}
            h6{color: #212121}
            .cor{color: #212121}
            .card{background: #fafafa}
            .border{border-bottom: double black}
            

           

            @media (max-width: 374px) {
                .container-lojas{width: 80vw; margin-left: -20vw}
                .tamanho-carousel{height: 30vh}
                .alinhamento-enviar{margin-left: 25vw}
                .imagem-mercadoria{width: 78vw; height: 30vh; margin-top: -10vh}
                .alinhamento-status{ margin-left: 25vw; margin-bottom: 7vh}
                .alinhamento-nova-publicacao{margin-top: 5vh}
                .fonteLogo{font-size: 1.7em; margin-left: 28vw}
                .media-container{height: 80vh}
                .container-img-responsiva{width: 50vw; height: auto; margin-left: 15vw};
                .container-produtos{padding-left: 10vw}
            }
            @media (max-width: 767px){
                .destaques-lojas{width: 20vw;}
                .container-lojas{margin-left: 5vw}
                .icone{width: 7vw}
                .icons{margin-top: -1.8vh}
                .alinhamento-enviar{margin-left: 50vw}
                .tamanho-carousel{height: 30vh}
                .imagem-mercadoria{width: 78vw; height: 30vh; margin-top: -10vh}
                .alinhamento-status{ margin-left: 25vw; margin-bottom: 5vh}
                .alinhamento-nova-publicacao{margin-top: 2vh}
                .fonteLogo{font-size: 1.7em; margin-left: 33vw}
            }
            @media (min-width: 768px) and (max-width: 1023px){
                .destaques-lojas{width: 8vw; position: relative}
                .container-lojas{ width: 80vw}
                .icone{width: 6vw}
                .icons{margin-top: -1.9vh}
                .alinhamento-enviar{margin-left: 75vw}
                .tamanho-carousel{height: 30vh}
                .alinhamento-card{margin-top: -128vh;}
                .alinhamento-card2{margin-top: -101vh;}
                .imagem-mercadoria{width: 54vw; height: 30vh; margin-top: -10vh; margin-left: 2vw}
                .alinhamento-status{ margin-left: 22vw; margin-bottom: 4vh}
                .fonteLogo{font-size: 2em; margin-left: 2vw}

            }

            @media (min-width: 1024px){
                .destaques-lojas{width: 8vw; position: relative}
                .container-lojas{ margin-left: 2vw}

                .tamanho-carousel{width: 28vw; height: 40vh}
                .produtos-sugeridos{width: 5vw}

                footer{height: 55vh}
                .formulario{height: 15vh}
                .copyright{margin-top: 9vh}
                .icone{width: 2vw}
                .icons{margin-top: -1.9vh}
                .botao-enviar{font-size: 1.2em}
                .container-usuario{width: 90vw; height: 24vh; margin-left: 5vw;}
                .alinhamento-usuario{margin-left: 1vw}
                .topo:nth-child(1){margin-top: -50vh}
                .topo2{margin-top: -8vh}
                .alinhamento-enviar{margin-left: 35vw}
                .alinhamento-card{margin-top: -97vh}
                .alinhamento-card2{margin-top: -41vh;}
                .alinhamento-mercadoria{display: flex; flex-wrap: wrap; justify-content: space-between;}
                .descricao-mercadoria{margin-top: 5vh}
                .imagem-mercadoria{width: 23vw; height: 30vh; margin-top: 5vh}
                .alinhamento-status{margin-top: -15vh; margin-left: 2vw}
                .fonteOpcao{font-size: 0.4em}
                .alinhamento-nova-publicacao{margin-left: 55vw; margin-top: -28vh}
                .alinhamento-novo-cupom{margin-left: 67.85vw; margin-top: 3vh}
                .fonteLogo{font-size: 2em; margin-left: 2vw}
                .body-feed{width: 97vw; margin-left: 1vw}
                .container-produtos{margin: 3vw}
                .posicionamento-imagem-produto{float: right}
                .display-produtos{display: flex; flex-wrap: wrap; justify-content: space-between}
                .media-container{background: #fafafa; height: 45vh; width: 95vw}
                .alinhamento-texto{margin-top: 4vh}
                .container-img-responsiva{width: 15vw; height: auto};

            }
            nav{border-bottom: double white}
        </style>

    </head>
    <body>
        <nav class="black" id="borda">
            <a href="#" data-activates="menu-mobile" class="button-collapse"><i class="material-icons white-text">menu</i></a>
            <div class="hide-on-med-and-down">
                <a href="home.php" class="darken-3-grey-text fonteLogo" >Mais Vitrines</a>
                <ul class="hide-on-med-and-down right">
                    <li><a class="waves-effect waves-light modal-trigger" href="#modal1"><i class="material-icons">search</i></a></li>
                    <li><a href="sass.html" class="darken-3-grey-text"><i class="material-icons">notifications</i></a></li>
                    <li><a href="#" ><i class="material-icons">person</i></a></li>
                    <li><a href="collapsible.html" class="darken-3-grey-text"><i class="material-icons">settings</i></a></li>
                    <li><a href="sass.html" class="darken-3-grey-text"><i class="material-icons">dehaze</i></a></li>
                    <li><a href="logout.php">LogOut</a></li>
                </ul>
            </div>
            <div class="nav-wrapper hide-on-large-only black">
                <a class="hide-on-large-only fonte-header" href="home.php">Mais Vitrines</a>
            </div>

            <ul class="side-nav black" id="menu-mobile">
                <li><a class="waves-effect waves-light modal-trigger white-text" href="#modal1"><i class="material-icons white-text">search</i>Buscar desejo de compra</a></li>
                <div class = "divider"></div>
                <li><a href="sass.html" class="white-text"><i class="material-icons white-text">notifications</i>Notificações</a></li>
                <div class = "divider"></div>
                <li><a href="#" class="white-text"><i class="material-icons white-text">person</i>Meu perfil</a></li>
                <div class = "divider"></div>
                <li><a href="collapsible.html" class="white-text"><i class="material-icons white-text">settings</i>Configurações</a></li>
                <div class = "divider"></div>
                <li><a href="sass.html" class="white-text"><i class="material-icons white-text">dehaze</i>Opções</a></li>
                <div class = "divider"></div>
                <li><a href="logout.php" class="white-text">LogOut</a></li>
                <div class = "divider"></div>
                <h6 class="center-align follow-us white-text">Follow us
                    <div class="redes-sociais">
                        <a href=""><img src="icons/fb.svg" class="icone"></a>
                        <a href=""><img src="icons/instagram.svg" class="icone"></a>
                        <a href=""><img src="icons/pinterest.svg" class="icone"></a>
                    </div>
                </h6>
            </ul>


        </nav>


        <div id="modal1" class="modal">
            <div class="modal-content">
                <form style="margin-top: 4vh; margin-left: 15vw" method="post" action="registraPesquisa.php" id="formulario">
                    <h4>Buscar mercadoria desejada</h4>
                    <div class="input-field ">
                        <div class="row">
                            <div class="input-field">
                                <input  id="desejo" type="text" class="validate campo-formulario" name="desejo" style="width: 25vw">
                                <label for="desejo" class="active">O que você deseja comprar</label>
                            </div>
                        </div>
                        <div class="row">
                            <h6><b>Periodo de compra</b></h6>
                            <input type="date" name="data_inicio_validade" style="width: 25vw">
                            <input type="date" name="data_final_validade" style="width: 25vw">
                        </div>
                        <div class="row">
                            <div class="input-field">
                                <input  id="endereco" type="text" class="validate campo-formulario" name="endereco" style="width: 25vw">
                                <label for="endereco" class="active">Endereço de compra</label>
                            </div>
                        </div>
                    </div>
                    <button data-target="" class="btn modal-trigger deep-orange darken-1" id="enviar" name="action" type="submit">
                        Buscar <i class="material-icons right">search</i>
                    </button>
                </form>
            </div>
            <div class="modal-footer">
                <a href="#!" class="modal-close waves-effect waves-green btn-flat">Fechar</a>
            </div>
        </div>


        <div class="row z-depth-0">
            <div class="col s12 m12 l12">
                <div class="card z-depth-0">
                    <div class="card-content darken-3-grey-text">
                        <div class="container-usuario">
                            <a href="" class="waves-effect"><img src="images/avatar1.png" alt="" class="circle destaques-lojas responsive-img"></a>
                            <span class="card-title alinhamento-usuario"><?= $nome ?></span>
                            <span class="alinhamento-usuario"><?= $endereco ?></span>
                            <br><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        if ($resultado->num_rows > 0) {
            $i = 0;
            //Controle de resultados
            while ($row = $resultado->fetch_assoc()) {
                $str = "<div style= 'background: #fafafa;' class='container media-container'>";
                $str .= "<section class ='container s12 m12 l12' style='margin-top: 2vh'>";
                $str .= "<div class = 'container-produtos display-produtos'>";
                $str .= "<div class='alinhamento-texto'>";
                $str .= "<br>";
                $str .= "<h5>" . $row["nome"] . "</h5>";
                $str .= "<p>" . $row["descricao"] . "</p>";
                $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                $str .= "<div class='container-img-responsiva hide-on-large-only' style='margin-top: 4vh'><a target='_blank' href='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' > <img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='posicionamento-imagem-produto responsive-img'/> </a></div>";
                $str .= "<br>";
                $str .= "<a href='produto.php?id=" . $row['idProdutoCadastrado'] . "' class = 'btn  deep-orange darken-1' type = 'button'>Saiba mais<i class = 'material-icons right'>add</i>";
                $str .= "</a>";
                $str .= "</div>";
                $str .= "<div class='container-img-responsiva hide-on-med-and-down' style='margin-top: 4vh'><a target='_blank' href='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' > <img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='posicionamento-imagem-produto responsive-img'/> </a></div>";
                $str .= "</div>";
                $str .= "</section>";
                $str .= "<div style='heigth: 1vh'></div>";
                $str .= "</div>";


                echo($str);

                $i++;
            }
        }
        $CONEXAO->close();
        ?>

        <script type="text/javascript">

            // Or with jQuery

            $(document).ready(function () {
                $('.modal').modal();
            });
        </script>
        <script type="text/javascript">//<![CDATA[
            window.onload = function () {
                $(document).ready(function () {
                    $('select').material_select();
                });
            }//]]> 

        </script>
    </body>

</html>
