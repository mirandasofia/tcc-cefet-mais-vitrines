<?php
include 'config.php';
session_start();
$nome = "Usuario";
$endereco = "Localização";
//$id = $_GET["idUsuario"];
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
            .container-img-responsiva{width: 15vw; height: auto};



            @media (max-width: 374px) {
                .container-lojas{width: 80vw; margin-left: -20vw}
                .tamanho-carousel{height: 30vh}
                .alinhamento-enviar{margin-left: 25vw}
                .imagem-mercadoria{width: 78vw; height: 30vh; margin-top: -10vh}
                .alinhamento-status{ margin-left: 25vw; margin-bottom: 7vh}
                .alinhamento-nova-publicacao{margin-top: 5vh}
                .fonteLogo{font-size: 1.7em; margin-left: 28vw}
                .media-container-feed{margin-top: 40vh}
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
                .alinhamento-sugestoes{display: flex; flex-direction: column;}
                .media-container-feed{margin-top: -18vh}

            }
            nav{border-bottom: double white}
        </style>

    </head>

    <body class="lighten cinza-5">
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

        <div class="body-feed">
            <div class="row">
                
                <div class="alinhamento-sugestoes">
                    <div class="col s12 m4 l4 grey lighten-5 right container-right" >
                        <h5>Produtos com mais interação</h5>
                    </div>
                    <div class="col s12 m4 l4 grey lighten-5 right container-right" style="margin-top: 2vh; margin-bottom: 2vh">
                        <h5>Sugestão para promoção</h5>
                    </div>
                </div>
                
                <div class="col s12 m12 l12 media-container-feed">
                    <?php
                    // Seleciona da tabela Colaboradores e coloca em ordem decrescente
                    $sql = "SELECT * FROM cadastroproduto JOIN deseja WHERE cadastroproduto.idUsuario = deseja.idUsuario AND cadastroproduto.idUsuario =" . $_SESSION['iduser'] . " ORDER BY idProdutoCadastrado DESC";
                    // resposta da conexão de consulta ao banco
                    $result = $CONEXAO->query($sql);

                    if ($result->num_rows > 0) {
                        $i = 0;
                        //Controle de resultados
                        while ($row = $result->fetch_assoc()) {
                            $str = "<div class='col s12'>";
                            $str .= "<section class ='col s12 m8 l8' style='margin-top: 2vh'>";
                            $str .= "<div class = 'col s12 m8 l12 grey lighten-5 left' style='margin-left: -2.5vw'>";
                            $str .= "<div class = 'container-produtos display-produtos' >";
                            $str .= "<div>";
                            $str .= "<h5>" . $row["nome"] . "</h5>";
                            $str .= "<p>" . $row["descricao"] . "</p>";
                            $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                            $str .= "<br>";
                            $str .= "<button data-target = 'modal2' class = 'btn modal-trigger deep-orange darken-1' type = 'button'>Status<i class = 'material-icons right'>add</i>";
                            $str .= "</button>";
                            $str .= "</div>";
                            $str .= "<div class='container-img-responsiva'><a target='_blank' href='$UPLOAD_DIRECTORY/" . $row['imagem'] . "'> <img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='posicionamento-imagem-produto responsive-img'/> </a></div>";
                            $str .= "</div>";
                            $str .= "</div>";
                            $str .= "</section>";
                            $str .= "<div style='heigth: 1vh'></div>";
                            $str .= "</div>";


                            echo($str);

                            $i++;
                        }
                    } else {
                        $str = "<div>";
                        $str .= "<section class ='col s12 m8 l8'>";
                        $str .= "<div class = 'col s12 m8 l12 grey lighten-5 left'>";
                        $str .= "<div class = 'container-produtos display-produtos' >";
                        $str .= "<div>";
                        $str .= "<h5>Você ainda não possui nenhum desejo cadastrado</h5><p><i class='material-icons'>add_to_photos</i> Adicione algo que deseja comprar</p>";
                        $str .= "</div>";
                        $str .= "</div>";
                        $str .= "</div>";
                        $str .= "</section>";
                        echo ($str);
                    }

                    $CONEXAO->close();
                    ?> 
                    <!--<div class="col s12 m12 l4" >
                        <div class="col s12 m12 l12" style="/*margin-top: -296vh; margin-left: 65vw*/">
                            <section class="col s12 m12 l12 grey lighten-5" style="margin-top: 2vh">
                                <div class="" style="width: 30vw">
                                    <h5 class="">Lojas com mais interação</h5>
                                    <div class="container-lojas">

                                        <a href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle destaques-lojas responsive-img"></a>
                                        <a href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle destaques-lojas responsive-img"></a>
                                        <a href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle destaques-lojas responsive-img"></a>
                                    </div>
                                </div>
                            </section>
                            <section class="col s12 m12 l12 grey lighten-5" style="margin-top: 5vh;">   
                                <div style="width: 30vw; ">
                                    <h5 class="">Sugestões de compra</h5>
                                    <div class="carousel tamanho-carousel">


                                        <?php
                                      /*  if ($result->num_rows > 0) {
                                            $i = 0;
                                            //Controle de resultados
                                            while ($row = $result->fetch_assoc()) {


                                                $str = "<a class='carousel-item' href='#one!'>";
                                                $str .= "<div>";
                                                $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='responsive-img produtos-sugeridos'/>";
                                                $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                                $str .= "<p>" . $row["descricao"] . "</p>";
                                                $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                                $str .= "</div>";
                                                $str .= "</a>";

                                                $str .= "<a class='carousel-item' href='#two!'>";
                                                $str .= "<div>";
                                                $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='responsive-img produtos-sugeridos'/>";
                                                $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                                $str .= "<p>" . $row["descricao"] . "</p>";
                                                $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                                $str .= "</div>";
                                                $str .= "</a>";

                                                $str .= "<a class='carousel-item' href='#three!'>";
                                                $str .= "<div>";
                                                $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='responsive-img produtos-sugeridos'/>";
                                                $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                                $str .= "<p>" . $row["descricao"] . "</p>";
                                                $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                                $str .= "</div>";
                                                $str .= "</a>";

                                                $str .= "<a class='carousel-item' href='#four!'>";
                                                $str .= "<div>";
                                                $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='responsive-img produtos-sugeridos'/>";
                                                $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                                $str .= "<p>" . $row["descricao"] . "</p>";
                                                $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                                $str .= "</div>";
                                                $str .= "</a>";

                                                $str .= "<a class='carousel-item' href='#five!'>";
                                                $str .= "<div>";
                                                $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='responsive-img produtos-sugeridos'/>";
                                                $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                                $str .= "<p>" . $row["descricao"] . "</p>";
                                                $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                                $str .= "</div>";
                                                $str .= "</a>";
                                                echo($str);
                                                $i++;
                                            }
                                        }*/
                                        ?>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>-->
                </div>


            </div>
        </div>

        <footer class="row">
            <div class="divider"></div>
            <section class="col s12 m12 l12">
                <h6 class="center-align follow-us">Follow us
                    <div class="redes-sociais">
                        <a href=""><img src="icons/fb.svg" class="icone"></a>
                        <a href=""><img src="icons/instagram.svg" class="icone"></a>
                        <a href=""><img src="icons/pinterest.svg" class="icone"></a>
                    </div>
                </h6>
                <div class="col s12 m12 l6">
                    <div class="container-ul display">
                        <ul>
                            <li><strong>INSTITUCIONAL</strong></li>
                            <li><a href="">Quem Somos</a></li>
                        </ul>
                        <ul>
                            <li><strong>AJUDA E SUPORTE</strong></li>
                            <li><a href="">FAQ</a></li>
                            <li><a href="">Entre em Contato</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col s12 m12 l6">
                    <form class="formulario">
                        <h6>Receba as novidades</h6>
                        <div class="input-field col s12">
                            <input id="email" type="email" class="validate">
                            <label for="email" data-error="wrong" data-success="right">Email</label>
                            <button class="btn waves-effect waves-light deep-orange darken-1 alinhamento-enviar" type="submit" name="action">Enviar
                                <i class="material-icons right">send</i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col s12 m12 l12">
                    <h6 class="center-align copyright"><i class="material-icons">copyright</i>MAIS VITRINES. Todos direitos reservados</h6>
                </div>
            </section>            
        </footer>


        <!--Import jQuery before materialize.js-->
        <script type="text/javascript" src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
        <script type="text/javascript" src="js/materialize.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {
                $(".button-collapse").sideNav();
            })
        </script>

        <script type="text/javascript">
            $(document).ready(function () {
                // the "href" attribute of the modal trigger must specify the modal ID that wants to be triggered
                $('.modal').modal();
            });
        </script>
<script type="text/javascript">
            $(document).ready(function () {
                $(".button-collapse").sideNav();
            })
        </script>

        <script type="text/javascript">
            $(document).ready(function () {
                // the "href" attribute of the modal trigger must specify the modal ID that wants to be triggered
                $('.modal').modal();
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('.carousel').carousel({
                    dist: 0,
                    duration: 100,
                    padding: 10

                });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('.carousel.carousel-slider').carousel({fullWidth: true});
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('.collapsible').collapsible();
            });

        </script>
        <script type="text/javascript">

            // Or with jQuery

            $(document).ready(function () {
                $('.modal').modal();
            });



            // Or with jQuery

            $('.dropdown-trigger').dropdown();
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