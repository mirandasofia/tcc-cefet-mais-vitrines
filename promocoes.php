<?php
    include 'config.php';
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

        <link rel="shortcut icon" type="image/x-icon" href="images/icone.jpg" />
        <title>Mais Vitrines</title>
        <style>
            .preco{color: #f57c00}
            
            .container-imagem-responsiva{height: 30vh; width: auto}
            @media (max-width: 374px) 
            {
                .alinhamento-carousel-propaganda{ margin-top: 3vh; margin-right: 5vw; margin-left: 5vw}
            }
            @media (max-width: 767px)
            {
                .alinhamento-carousel-propaganda{ margin-top: 3vh; margin-right: 5vw; margin-left: 5vw}
            }
            @media (min-width: 768px) and (max-width: 1023px)
            {
                .alinhamento-carousel-propaganda{ margin-top: 3vh; margin-right: 5vw; margin-left: 5vw}
            }
            @media (min-width: 1024px)
            {
                .alinhamento-menu{ margin-left: 5vw; margin-top: 3vh}
                .alinhamento-carousel-propaganda{ margin-top: 3vh; margin-right: 5vw; margin-left: 5vw}
                .espaco-carousel2{width: 58vw; height: 30vh;}
                .collapsible-widh{width: 25.5vw}
                .alinhamento{margin-left: 5vw}
                main .row:nth-child(2){margin-bottom: 10vh}
                main .row:nth-child(3){margin-bottom: 30vh}
                main .row:nth-child(4){margin-bottom: 30vh}
                main .row:nth-child(5){margin-bottom: 30vh}
                .alinhamento-enviar{margin-left: 35vw}
                .height{height: 25vh; border: double}
                .linha{height: 0.5vh; margin-top: 3vh}
                #borda{width: 98.76vw; border: none; margin-left: -0vw}
            }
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
                    <section class="col s12 m12 l12">
                        <div class="alinhamento-carousel-propaganda">
                            <div espaco-carousel2>
                                <div class="carousel carousel-slider center ">

                                    <div class="carousel-item red white-text" href="#one!" style="background-image: url(images/banner_categoria_feminino3.jpg)">
                                        <!--<h2>First Panel</h2>
                                        <p class="white-text">This is your first panel</p>-->
                                    </div>
                                    <div class="carousel-item red white-text" href="#one!" style="background-image: url(images/banner_masculino1.jpg)">
                                        
                                    </div>
                                    <div class="carousel-item red white-text" href="#one!" style="background-image: url(images/banner_infantil_2.jpg)">
                                        <!--<h2>Second Panel</h2>
                                        <p class="white-text">This is your second panel</p>-->
                                    </div>
                                    <div class="carousel-item red white-text" href="#one!" style="background-image: url(images/banner_infanto-juvenil2.jpg)">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <div class="row">
                <div class="divider"></div>
                <section class="col s12 m12 l12">
                    <div class="titulo centralizar"><a href=""><h5 class="center-align">FEMININO</h5></a></div>
                    <h5 class="center-align">Os produtos em promoção mais visitados da semana</h5>
                    <div class="carousel-destaques">   
                        <div class="carousel">
                            <?php
                            // Seleciona da tabela Colaboradores e coloca em ordem decrescente
                            $sql = "SELECT * FROM cadastroproduto WHERE categoria='C1'";
                            // resposta da conexão de consulta ao banco
                            $result = $CONEXAO->query($sql);

                            if ($result->num_rows > 0) {
                                $i = 0;
                                //Controle de resultados

                                while ($row = $result->fetch_assoc()) {

                                    $str = "";

                                    $str = "<a class='carousel-item' href=''>";
                                    $str .= "<div>";
                                    $str .= "<div class='container-imagem-responsiva'><img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo responsive-img'/></div>";
                                    $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                    $str .= "<p>" . $row["descricao"] . "</p>";
                                    $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                    $str .= "</div>";
                                    $str .= "</a>";

                                    $i++;
                                    echo($str);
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
                    <div class="titulo centralizar"><a href=""><h5 class="center-align">MASCULINO</h5></a></div>
                    <h5 class="center-align">Os produtos em promoção mais visitados da semana</h5>
                    <div class="carousel-destaques">   
                        <div class="carousel">
                            <?php
                            // Seleciona da tabela Colaboradores e coloca em ordem decrescente
                            $sql = "SELECT * FROM cadastroproduto WHERE categoria='C2'";
                            // resposta da conexão de consulta ao banco
                            $result = $CONEXAO->query($sql);

                            if ($result->num_rows > 0) {
                                $i = 0;
                                //Controle de resultados

                                while ($row = $result->fetch_assoc()) {

                                    $str = "";

                                    $str = "<a class='carousel-item' href=''>";
                                    $str .= "<div>";
                                    $str .= "<div class='container-imagem-responsiva'><img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo responsive-img'/></div>";
                                    $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                    $str .= "<p>" . $row["descricao"] . "</p>";
                                    $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                    $str .= "</div>";
                                    $str .= "</a>";

                                    $i++;
                                    echo($str);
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
                    <div class="titulo centralizar"><a href=""><h5 class="center-align">INFANTO JUVENIL</h5></a></div>
                    <h5 class="center-align">Os produtos em promoção mais visitados da semana</h5>
                    <div class="carousel-destaques">   
                        <div class="carousel">
                            <?php
                            // Seleciona da tabela Colaboradores e coloca em ordem decrescente
                            $sql = "SELECT * FROM cadastroproduto WHERE categoria='C3'";
                            // resposta da conexão de consulta ao banco
                            $result = $CONEXAO->query($sql);

                            if ($result->num_rows > 0) {
                                $i = 0;
                                //Controle de resultados

                                while ($row = $result->fetch_assoc()) {

                                    $str = "";

                                    $str = "<a class='carousel-item' href=''>";
                                    $str .= "<div>";
                                    $str .= "<div class='container-imagem-responsiva'><img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo responsive-img'/></div>";
                                    $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                    $str .= "<p>" . $row["descricao"] . "</p>";
                                    $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                    $str .= "</div>";
                                    $str .= "</a>";

                                    $i++;
                                    echo($str);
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
                    <div class="titulo centralizar"><a href=""><h5 class="center-align">INFANTIL</h5></a></div>
                    <h5 class="center-align">Os produtos em promoção mais visitados da semana</h5>
                    <div class="carousel-destaques">   
                        <div class="carousel">
                            <?php
                            // Seleciona da tabela Colaboradores e coloca em ordem decrescente
                            $sql = "SELECT * FROM cadastroproduto WHERE categoria='C4'";
                            // resposta da conexão de consulta ao banco
                            $result = $CONEXAO->query($sql);

                            if ($result->num_rows > 0) {
                                $i = 0;
                                //Controle de resultados

                                while ($row = $result->fetch_assoc()) {

                                    $str = "";

                                    $str = "<a class='carousel-item' href=''>";
                                    $str .= "<div>";
                                    $str .= "<div class='container-imagem-responsiva'><img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='tamanho-imagem destaques-responsivo responsive-img'/></div>";
                                    $str .= "<h6 class = 'h6-destaques'><strong>" . $row["nome"] . "</strong></h6>";
                                    $str .= "<p>" . $row["descricao"] . "</p>";
                                    $str .= "<p class ='orange-text text-darken-4'>R$" . $row["preco"] . "</p>";
                                    $str .= "</div>";
                                    $str .= "</a>";

                                    $i++;
                                    echo($str);
                                }
                            }
                            ?>
                        </div>

                    </div>   
                </section>
            </div>

            <footer class="row grey lighten-4">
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
                        <h6 class="center-align copyright"><i class="material-icons">copyright</i>VITRINE VIRTUAL. Todos direitos reservados</h6>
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
                    padding: 180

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
            $('.carousel.carousel-slider').carousel({
                fullWidth: true,
                indicators: true,

            });
        </script>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                var elems = document.querySelectorAll('.collapsible');
                var instances = M.Collapsible.init(elems, options);
            });

            // Or with jQuery

            $(document).ready(function () {
                $('.collapsible').collapsible();
            });
        </script>
    </body>
</html>