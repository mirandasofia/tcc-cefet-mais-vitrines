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

            .height{height: 25vh; border: double}
            .linha{height: 0.5vh; margin-top: 3vh}
            #borda{width: 98.76vw; border: none; margin-left: -0vw}
            .preco{color: #f57c00}
            .cor{color: #cdcdcd}
            @media (max-width: 374px) 
            {

            }
            @media (max-width: 767px)
            {

            }
            @media (min-width: 768px) and (max-width: 1023px)
            {

            }
            @media (min-width: 1024px)
            {
                .alinhamento-menu{ margin-left: 5vw; margin-top: 3vh}
                .container-collapsible{margin-left: 5vw;}
                .width-collapsible{width: 18vw}
                .espaco-carousel2{width: 58vw; height: 30vh;}
                .container-collapsible{margin-top: 5vh}
                .alinhamento{margin-left: 5vw}
                .alinhamento-enviar{margin-left: 35vw}
                .paginacao{margin-left: 40vw;}
                main .row:nth-child(2){height: 115vh}
                main .row:nth-child(3){height: 10vh}
                .produto{background: #fff; width: 20vw; height: 50vh; margin-top: 5vh; margin-bottom: 5vh}
                .alinhamento-carousel-propaganda{margin-top: 10vh; width: 80vw; margin-left: 8vw}
                .distribuicao-produto{width: 70vw}
            }
            .borda{border: solid; margin-top: 10vh; }
        </style>
    </head>

    <body>
        <div class="black height col l12 hide-on-med-and-down">
            <header class="col s12 m12 l12">
                <div class="linha white"></div>
                <h1 class="center-align white-text"><a href="index.php">Mais Vitrines</a></h1>

                <div class="linha white"></div>
            </header>
        </div>

        <nav class="grey lighten-4" id="borda">
            <a href="#" data-activates="menu-mobile" class="button-collapse"><i class="material-icons white-text">menu</i></a>
            <div class="hide-on-med-and-down">
                <a class="hide-on-large-only fonte-header"  href="index.php">Mais Vitrines</a>
                <ul class="display hide-on-med-and-down">
                    <li><a class="dropdown-button" href="#!" data-activates="categorias">Categorias<i class="material-icons black-text" style="margin-top: -8.5vh; margin-left: 6vw">arrow_drop_down</i></a></li>
                    <li><a href="mais-visitados.php">Mais Visitados</a></li>
                    <li><a href="promocoes.php">Promoções</a></li>
                    <li><a href="index.html">Login</a></li>
                </ul>
            </div>
            <div class="nav-wrapper hide-on-large-only black">
                <a class="hide-on-large-only fonte-header"  href="index.php">Mais Vitrines</a>
                <ul class="display hide-on-med-and-down">
                    <li><a class="dropdown-button" href="#!" >Categorias<i class="material-icons black-text align">arrow_drop_down</i></a></li>
                    <li><a href="mais-visitados.php">Mais Visitados</a></li>
                    <li><a href="promocoes.php">Promoções</a></li>
                    <li><a href="index.html">Login</a></li>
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
                <li><a href="index.html" class="white-text">Login</a></li>
                <div class = "divider"></div>
                <h6 class="center-align follow-us white-text">Follow us
                    <div class="redes-sociais display">
                        <a href=""><img src="icons/fb-white.png" class="icone"></a>
                        <a href="https://www.instagram.com/maisvitrines/"><img src="icons/insta-white.png" class="icone"></a>
                        <a href=""><img src="icons/pin-white.png" class="icone"></a>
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

        <div class="fixed-action-btn toolbar hide-on-large-only hide-on-med-only">
            <a class="btn-floating btn-Tiny deep-orange darken-1"><i class="material-icons">arrow_drop_up</i></a>
            <ul class="show-on-small">
                <li class="waves-effect waves-light">
                    <!-- Modal Trigger -->
                    <a class="waves-effect waves-light btn modal-trigger" href="#modal1"><i class="show-on-large material-icons icons">group_add</i></a>

                    <!-- Modal Structure -->
                    <div id="modal1" class="modal">
                        <div class="modal-content">
                            <h4 class="center-align">Login</h4>

                            <div class="row">
                                <form class="col s12">
                                    <div class="row modal-form-row">
                                        <div class="input-field col s12">
                                            <input id="email" type="email" class="validate">
                                            <label for="email">Email</label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <input id="password" type="password" class="validate">
                                            <label for="password">Senha</label>
                                        </div>
                                    </div>
                                    <button class="btn waves-effect waves-light right " type="submit" name="action">Entrar
                                        <i class="material-icons right icons">send</i>
                                    </button>
                                    <a href=""><h6 class="">Cadastrar</h6></a>            
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a class=" modal-action modal-close waves-effect waves-green btn-flat">Fechar</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        <main>

            <div class="row">
                <div class="col s12 m12 l12">
                    <section class="col s12 m9 l12">
                        <div class="alinhamento-carousel-propaganda">
                            <div espaco-carousel2>
                                <div class="carousel carousel-slider center ">

                                    <div class="carousel-item red white-text" href="#one!" style="background-image: url(images/banner_categoria_feminino3.jpg)">
                                    </div>
                                    <div class="carousel-item amber white-text" href="#two!" style="background-image: url(images/banner_masculino3.jpg)">
                                    </div>
                                    <div class="carousel-item green white-text" href="#three!" style="background-image: url(images/banner_infantil_2.jpg)">
                                    </div>
                                    <div class="carousel-item blue white-text" href="#four!" style="background-image: url(images/banner_infanto-juvenil.jpg)">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <!--<div class="row">
                <div class="divider"></div>
                <section class="col s12 m12 l12">
                      
                </section>

            </div>-->

            <div class="row">
                <div class="divider"></div>
                <section class="col s12 m3 l3">
                    <ul class="collapsible container-collapsible">
                        <li>
                            <div class="collapsible-header width-collapsible">Categoria</div>
                            <div class="collapsible-body width-collapsible">
                                <form action="#">

                                    <label>
                                        <input type="checkbox" checked="checked" />
                                        <a href=""><span>Feminina</span></a>
                                    </label>



                                </form>
                            </div>
                        </li>
                        <li>
                            <div class="collapsible-header width-collapsible">Tamanho</div>
                            <div class="collapsible-body width-collapsible"><span>M</span></div>
                        </li>
                        <li>
                            <div class="collapsible-header width-collapsible">Preço</div>
                            <div class="collapsible-body width-collapsible">
                                <div id="test-slider">20-30</div>
                            </div>
                        </li>
                        <li>
                            <div class="collapsible-header width-collapsible">Cor</div>
                            <div class="collapsible-body width-collapsible"><span></span></div>
                        </li>
                        <li>
                            <div class="collapsible-header width-collapsible">Loja</div>
                            <div class="collapsible-body width-collapsible"><span>Fashion wall</span></div>
                        </li>
                    </ul>
                </section>
                <section class="col s12 m12 l9 display distribuicao-produto">
                    <!--<div class="produto">
                        <div class="container-img-responsiva">
                            <a target="_blank" href="$UPLOAD_DIRECTORY/"><img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='posicionamento-imagem-produto responsive-img'/> </a>
                        </div>
                    </div>-->
                    <?php
                    include 'config.php';
                    $categoria = $_GET["categoria"];
                    $tipo = $_GET["tipo"];
                    
                    
                    $sql = "SELECT * FROM cadastroproduto WHERE categoria = '" . $categoria. "' AND tipo ='". $tipo ."'";
                    // resposta da conexão de consulta ao banco
                    $result = $CONEXAO->query($sql);
                    //$str = " ";
                    if ($result->num_rows > 0) {
                        $loop = 6;
                        $i = 0;
                        //Controle de resultados
                        while ($row = $result->fetch_assoc()) {
                            if ($i < $loop) {
                                //                                $str .= "<div class='produto'>";
                                //                                $str .= "<div class='container-img-responsiva'><a target='_blank' href='$UPLOAD_DIRECTORY/" . $row['imagem'] . "'> <img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='posicionamento-imagem-produto responsive-img'/> </a></div>";
                                //                                $str .= "<h5>" . $row["nome"] . "</h5>";
                                //                                $str .= "<p>" . $row["descricao"] . "</p>";
                                //                                $str .= "<p class ='orange-text text-darken-4'>R$ " . $row["preco"] . "</p>";
                                //                                $str .= "</div>";
                                //                                //$str .= "<div style='heigth: 1vh'></div>";
                                //
                    //                                echo($str);
                                echo "<div class='produto'>
                        <div class='container-img-responsiva'><a target='_blank' href='$UPLOAD_DIRECTORY/" . $row['imagem'] . "'> <img src='$UPLOAD_DIRECTORY/" . $row['imagem'] . "' alt='" . $row['imagem'] . "' class='posicionamento-imagem-produto responsive-img'/> </a></div>
                        <h5>" . $row["nome"] . "</h5>
                        <p class ='orange-text text-darken-4'>R$ " . $row["preco"] . "</p>
                    </div>";
                            }
                            $i++;
                        }
                    }
                    ?>
                </section>
            </div>
            <div class="row">
                <div class="divider"></div>
                <section class="col s12 m12 l12">
                    <ul class="pagination paginacao">
                        <li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li>
                        <li class="active"><a href="#!">1</a></li>
                        <li class="waves-effect"><a href="#!">2</a></li>
                        <li class="waves-effect"><a href="#!">3</a></li>
                        <li class="waves-effect"><a href="#!">4</a></li>
                        <li class="waves-effect"><a href="#!">5</a></li>
                        <li class="waves-effect"><a href="#!"><i class="material-icons">chevron_right</i></a></li>
                    </ul>
                </section>
            </div>

            <footer class="row">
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

        <script>
            var slider = document.getElementById('test-slider');
            noUiSlider.create(slider, {
                start: [20, 80],
                connect: true,
                step: 1,
                orientation: 'horizontal', // 'horizontal' or 'vertical'
                range: {
                    'min': 0,
                    'max': 100
                },
                format: wNumb({
                    decimals: 0
                })
            });

        </script>
    </body>
</html>