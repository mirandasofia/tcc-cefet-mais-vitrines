<?php
include 'config.php';
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <!--Import Google Icon Font-->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <!--Import materialize.css-->
        <link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/>

        <!--Let browser know website is optimized for mobile-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <link href="https://fonts.googleapis.com/css?family=Quicksand" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <meta charset="UTF-8">
        <link rel="shortcut icon" type="image/x-icon" href="images/icone.jpg" />
        <title>Mais Vitrines</title>
        <style>
            .height{height: 25vh; border: double}
            .linha{height: 0.5vh; margin-top: 3vh}
            #borda{width: 98.76vw; border: none; margin-left: -0vw}
            .addDepoimento{margin-left: 71vw}
            .alinhamento-itens{margin-left: 10vw}
            .fonte-header{font-size: 1.7em; font-weight: bold}

            .container-imagem-responsiva{height: 30vh; width: auto}




        </style>
    </head>

    <body>
        <div class="black height col l12 hide-on-med-and-down">
            <header class="col s12 m12 l12">
                <div class="linha white"></div>
                <h1 class="center-align white-text"><a href="home.php">Mais Vitrines</a></h1>

                <div class="linha white"></div>
            </header>
        </div>

        <nav class="grey lighten-4" id="borda">
            <a href="#" data-activates="menu-mobile" class="button-collapse"><i class="material-icons white-text">menu</i></a>
            <div class="hide-on-med-and-down">
                <a class="hide-on-large-only fonte-header">Mais Vitrines</a>
                <ul class="display hide-on-med-and-down">
                    <li><a class="dropdown-button" href="#!" data-activates="categorias">Categorias<i class="material-icons black-text" style="margin-top: -8.5vh; margin-left: 6vw">arrow_drop_down</i></a></li>
                    <li><a href="mais-visitados.php">Mais Visitados</a></li>
                    <li><a href="promocoes.php">Promoções</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>
            <div class="nav-wrapper hide-on-large-only black">
                <a class="hide-on-large-only fonte-header">Mais Vitrines</a>
                <ul class="display hide-on-med-and-down">
                    <li><a class="dropdown-button" href="#!" >Categorias<i class="material-icons black-text align">arrow_drop_down</i></a></li>
                    <li><a href="mais-visitados.php">Mais Visitados</a></li>
                    <li><a href="promocoes.php">Promoções</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>

            <ul class="side-nav black" id="menu-mobile">

                <li>
                    <ul class="collapsible container-collapsible black">
                        <li>
                            <div class="collapsible-header width-collapsible black">Categoria</div>
                            <div class="collapsible-body width-collapsible black">
                                <div class="alinhamento-itens">
                                    <a href="categoria-feminino.php" class="white-text">Moda Feminina</a>
                                    <a href="categoria-masculino.php" class="white-text">Moda Masculina</a>
                                    <a href="categoria-infantil.php" class="white-text">Moda Infantil</a>
                                    <a href="categoria-infanto-juvenil.php" class="white-text">Moda Infanto Juvenil</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </li>
                <div class = "divider"></div>
                <li><a href="mais-visitados.php" class="white-text">Mais Visitados</a></li>
                <div class = "divider"></div>
                <li><a href="promocoes.php" class="white-text">Promoções</a></li>
                <div class = "divider"></div>
                <li><a href="login.php" class="white-text">Login</a></li>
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
        <!-- Dropdown Structure -->
        <ul id="categorias" class="dropdown-content grey lighten-4">
            <li><a href="categoria-feminino.php" class="black-text">Moda Feminina</a></li>
            <li><a href="categoria-masculino.php" class="black-text">Moda Masculina</a></li>
            <li><a href="categoria-infantil.php" class="black-text">Moda Infantil</a></li>
            <li><a href="categoria-infanto-juvenil.php" class="black-text">Moda Infanto Juvenil</a></li>
        </ul>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                var elems = document.querySelectorAll('.dropdown-button');
                var instances = M.Dropdown.init(elems, options);
            });

            // Or with jQuery

            //$('.dropdown-button').dropdown();
        </script>

        <main>
            <div class="row">
                <div class="col s12 m12 l12">
                    <div class="col s12">
                        <section class="col s12 m12 l6 ">
                            <div class="espaço-carousel z-depth-2">
                                <div class="carousel carousel-slider">
                                    <a class = "carousel-item" href = "#one!"><img src = "images/banner/banner.jpg" class = "tamanho-imagem1 resposive-img"></a>
                                    <a class = "carousel-item" href = "#two!"><img src = "images/banner/banner_2.jpg" class = "tamanho-imagem1"></a>
                                    <a class = "carousel-item" href = "#three!"><img src = "images/banner/banner_3.jpg" class = "tamanho-imagem1 "></a>
                                </div>
                            </div>
                        </section>
                        <div class = "col s12 m12 l6">
                            <div class = "col s12 m12 l10 ">
                                <section class = "col s12 m12 l6">
                                    <div class = "titulo1 display" id = "alinhamento"><h5>LOJAS EM DESTAQUE</h5></div>
                                    <div class = "container-lojas">
                                        <a href = "" class = "waves-effect"><img src = "images/logo1.jpg" alt = "" class = "circle responsive-img destaques-lojas"></a>
                                        <a href = "" class = "waves-effect"><img src = "images/logo2.jpg" alt = "" class = "circle responsive-img destaques-lojas"></a>
                                        <a href = "" class = "waves-effect"><img src = "images/logo3.jpg" alt = "" class = "circle responsive-img destaques-lojas"></a>
                                        <br>
                                        <a href = "" class = "waves-effect"><img src = "images/logo4.jpg" alt = "" class = "circle responsive-img destaques-lojas"></a>
                                        <a href = "" class = "waves-effect"><img src = "images/logo5.jpg" alt = "" class = "circle responsive-img destaques-lojas"></a>
                                        <a href = "" class = "waves-effect"><img src = "images/logo6.jpg" alt = "" class = "circle responsive-img destaques-lojas"></a>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class = "row">
                <div class = "divider"></div>
                <section class = "col s12 m12 l12" id="destaques-semana">
                    <div class = "titulo centralizar"><h5 class = "center-align">DESTAQUES DA SEMANA</h5></div>
                    <h5 class = "center-align">Os produtos mais visitados da semana</h5>
                    <div class = "carousel-destaques">
                        <div class = "carousel style-carrousel" style = "">
                            <?php
                            // Seleciona da tabela Colaboradores e coloca em ordem decrescente
                            $sql = "SELECT * FROM cadastroproduto";
                            // resposta da conexão de consulta ao banco
                            $result = $CONEXAO->query($sql);

                            if ($result->num_rows > 0) {
                                $i = 0;
                                //Controle de resultados

                                while ($row = $result->fetch_assoc()) {

                                    $str = "";

                                    $str = "<a class='carousel-item' href='produto.php?id=" . $row['idProdutoCadastrado'] . "'>";
                                    $str .= "<div>";
                                    $str .= "<div class='container-imagem-responsiva'><img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo responsive-img'/></div>";
                                    $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                    $str .= "<p>" . $row["descricao"] . "</p>";
                                    $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                    $str .= "</div>";
                                    $str .= "</a>";

                                    /* $str .= "<a class='carousel-item' href='#two!'>";
                                      $str .= "<div>";
                                      $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo'/>";
                                      $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                      $str .= "<p>" . $row["descricao"] . "</p>";
                                      $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                      $str .= "</div>";
                                      $str .= "</a>";

                                      $str .= "<a class='carousel-item' href='#three!'>";
                                      $str .= "<div>";
                                      $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo'/>";
                                      $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                      $str .= "<p>" . $row["descricao"] . "</p>";
                                      $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                      $str .= "</div>";
                                      $str .= "</a>";

                                      $str .= "<a class='carousel-item' href='#four!'>";
                                      $str .= "<div>";
                                      $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo'/>";
                                      $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                      $str .= "<p>" . $row["descricao"] . "</p>";
                                      $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                      $str .= "</div>";
                                      $str .= "</a>";

                                      $str .= "<a class='carousel-item' href='#five!'>";
                                      $str .= "<div>";
                                      $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo'/>";
                                      $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                      $str .= "<p>" . $row["descricao"] . "</p>";
                                      $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                      $str .= "</div>";
                                      $str .= "</a>";

                                      $str .= "<a class='carousel-item' href='#six!'>";
                                      $str .= "<div>";
                                      $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo'/>";
                                      $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                      $str .= "<p>" . $row["descricao"] . "</p>";
                                      $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                      $str .= "</div>";
                                      $str .= "</a>";

                                      $str .= "<a class='carousel-item' href='#seven!'>";
                                      $str .= "<div>";
                                      $str .= "<img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo'/>";
                                      $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                      $str .= "<p>" . $row["descricao"] . "</p>";
                                      $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                      $str .= "</div>";
                                      $str .= "</a>"; */

                                    echo($str);
                                    $i++;
                                }
                            }
                            ?>
                        </div>

                    </div>   
                </section>
            </div>

            <div class="row">
                <div class="divider"></div>
                <section class="col s12 m12 l12">
                    <div class="centralizar titulo"><h5 class="center-align">DEPOIMENTOS</h5></div>
                    <h5 class="center-align">Confira o que os usuários dizem sobre a vitrine virtual</h5>
                    <div class="hide-on-small-only">
                        <div class="container display">
                            <a href="" class="waves-effect"><img src="images/avatar1.png" alt="" class="circle responsive-img depoimentos"></a>
                            <a href="" class="waves-effect"><img src="images/avatar2.jpg" alt="" class="circle responsive-img depoimentos"></a>
                            <a href="" class="waves-effect"><img src="images/avatar3.jpg" alt="" class="circle responsive-img depoimentos"></a>
                        </div>
                        <div class="container display container2">

                            <?php
                            $sql = "SELECT * FROM depoimentos ";
                        $result = $CONEXAO->query($sql);

                        if ($result->num_rows > 0) {
                            $i = 0;
                            //Controle de resultados

                            while ($row = $result->fetch_assoc()) {

                                $str = "";

                                
                                $str = "<div class='texto'>";                               
                                $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                $str .= "<p>" . $row["comentario"] . "</p>";
                                $str .= "</div>";                                
                                echo $str;
                                $i++;
                            }
                        }
                            ?>

                        </div>
                        <br><br><br>
                        <a class="modal-trigger addDepoimento orange-text text-darken-4" href="#modalDepoimento">Adicionar um depoimento</a>
                        <div id="modalDepoimento" class="modal">
                            <div class="modal-content">

                                <form class="col s12" method="post" action="cadastroDepoimento.php">
                                    <h4>Adicionar um depoimento</h4>
                                    <p>Conte a sua experiencia com o Mais Vitrines</p>
                                    <div class="row">
                                        <div class="input-field col s6">
                                            <input id="input_text" type="text" data-length="10" name="nome">
                                            <label for="input_text">Nome</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <textarea id="textarea2" class="materialize-textarea" data-length="270" name="depoimento"></textarea>
                                            <label for="textarea2">Depoimento</label>
                                        </div>
                                    </div>
                                    <input type="submit" value="Enviar" class="btn right waves-effect waves-light deep-orange">
                                </form>
                            </div>
                            <div class="modal-footer">
                                <a href="#!" class="modal-close waves-effect waves-green btn-flat">Fechar</a>
                            </div>
                        </div>
                    </div>

                    <div class="carousel show-on-small hide-on-large-only hide-on-med-only carousel-depoimentos">
                        <?php
                        $sql = "SELECT * FROM depoimentos ";
                        $result = $CONEXAO->query($sql);

                        if ($result->num_rows > 0) {
                            $i = 0;
                            //Controle de resultados

                            while ($row = $result->fetch_assoc()) {

                                $str = "";

                                
                                $str = "<a class='carousel-item' href='#one!'>";   
                                //$str .= "<img src='images/avatar1.png' alt='' class='circle responsive-img depoimentos'>";
                                $str .= "<h6 class = 'center-align'><strong>" . $row["nome"] . "</strong></h6>";
                                $str .= "<p class='center-align'>" . $row["comentario"] . "</p>";
                                $str .= "</a>";                                
                                echo $str;
                                $i++;
                            }
                        }
                        ?>
                        <!--<a class="carousel-item" href="#one!">
                            <div class="waves-effect"><img src="images/lojas.gif" alt="" class="circle responsive-img depoimentos depoimentos-carousel"></div>
                            <h6 class="center-align"><strong>Lorem Ipsum</strong></h6>
                            <p class="center-align">Lorem Ipsum é simplesmente um texto fofo da indústria de impressão e tipografia</p>
                        </a>
                        <a class="carousel-item" href="#two!">
                            <div href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle responsive-img depoimentos depoimentos-carousel"></div>
                            <h6 class="center-align"><strong>Lorem Ipsum</strong></h6>
                            <p class="center-align">Lorem Ipsum é simplesmente um texto fofo da indústria de impressão e tipografia</p>
                        </a>
                        <a class="carousel-item" href="#three!">
                            <div href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle responsive-img depoimentos depoimentos-carousel"></div>
                            <h6 class="center-align"><strong>Lorem Ipsum</strong></h6>
                            <p class="center-align">Lorem Ipsum é simplesmente um texto fofo da indústria de impressão e tipografia</p>
                        </a>-->
                    </div>

                </section>
            </div>

            <footer class="row grey lighten-4">
                <div class="divider"></div>
                <section class="col s12 m12 l12">
                    <h6 class="center-align follow-us">Follow us
                        <div class="redes-sociais">
                            <a href=""><img src="icons/fb.svg" class="icone"></a>
                            <a href="https://www.instagram.com/maisvitrines/"><img src="icons/instagram.svg" class="icone"></a>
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
                            </div>
                            <button class="btn waves-effect waves-light deep-orange darken-1 alinhamento-enviar right" type="submit" name="action">Enviar
                                <i class="material-icons right">send</i>
                            </button>
                        </form>
                    </div>
                    <div class="col s12 m12 l12">
                        <h6 class="center-align copyright"><i class="material-icons">copyright</i>MAIS VITRINES. Todos direitos reservados</h6>
                    </div>
                </section>            
            </footer>
        </main>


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
                $('.carousel').carousel({
                    dist: 0,
                    duration: 100,
                    padding: 180,
                    indicators: true,
                });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('.carousel.carousel-slider').carousel({
                    fullWidth: true,
                    indicators: true,
                });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('.collapsible').collapsible();
            });

        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $(".button-collapse").sideNav();
            })
        </script>

    </body>
</html>