<?php
include 'config.php';

$id = $_GET["id"];

$sql = "SELECT cadastroproduto.*, usuarios.nome AS uNome FROM cadastroproduto INNER JOIN usuarios ON cadastroproduto.idUsuario = usuarios.idUsuario WHERE idProdutoCadastrado=" . $id;
$result = $CONEXAO->query($sql);

$foto = "";
$nome = "";
$loja = "";
$preco = "";
$descricao = "";

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $foto = $row["imagem"];
    $nome = $row["nome"];
    $loja = $row["uNome"];
    $preco = $row["preco"];
    $descricao = $row["descricao"];
}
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
            
            .container-imagem-responsive{width: 30vw; height: auto}

            @media (max-width: 374px) 
            {
                .slide{margin-top: 5vh; height: 30vh}
            }
            @media (max-width: 767px)
            {
                .slide{margin-top: 5vh; height: 30vh}   
            }
            @media (min-width: 768px) and (max-width: 1023px)
            {
                .slide{margin-top: 5vh; height: 30vh}
            }
            @media (min-width: 1024px)
            {
                .alinhamento-menu{ margin-left: 5vw; margin-top: 3vh}
                .alinhamento-carousel-propaganda{ margin-top: 3vh; margin-right: 5vw; margin-left: 5vw}
                .espaco-carousel2{width: 58vw; height: 30vh;}
                .collapsible-widh{width: 25.5vw}
                .alinhamento{margin-left: 5vw}
                .alinhamento-enviar{margin-left: 35vw}
                .slide{margin-left: 5vw; margin-top: 5vh}
                .container-descricao{width: 30vw; margin-left: 10vw; margin-top: 10vh}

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
                <div class="col s12 m12 l12 ">
                    <section class="col s12 m12 l6 ">
                        <div class="slider slide white">
                            <ul class="slides white">
                                <li>
                                    <div class="container-imagem-responsive">
                                        <img src="<?= $UPLOAD_DIRECTORY . $row['imagem'] ?>" class="responsive-img right"> <!-- random image -->
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </section>
                    <section class="col s12 m12 l6 ">
                        <div class="container-descricao">
                            <h4><?= ($nome) ?></h4>
                            <h6><?= $loja ?></h6>
                            <p><?= $descricao ?></p>
                            <h6 class="preco">R$ <?= $preco ?></h6>
                            <br><br><br>
                            <button data-target="modal1" class="btn waves-effect waves-light deep-orange darken-1 modal-trigger" id="enviar" name="action">Quero
                                <i class="material-icons right">check</i>
                            </button>

                            <div id="modal1" class="modal">
                                <div class="modal-content">
                                    <h4>Em qual periodo você deseja comprar esse produto?</h4>
                                    <form method="post" action="processaPedido.php">
                                        <input type="date" name="data_inicio_validade">
                                        <input type="date" name="data_final_validade">
                                        <button  class="btn waves-effect waves-light deep-orange darken-1" id="enviar" name="action">Salvar
                                            <i class="material-icons right">check</i>
                                        </button>
                                    </form>

                                </div>

                                <div class="modal-footer">
                                    <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cancelar</a>
                                </div>
                            </div>

                        </div>
                    </section>
                </div>
            </div>


            <footer class="row grey lighten-4" style="height: 57vh">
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
                            </div>
                            <button class="btn waves-effect waves-light deep-orange darken-1 alinhamento-enviar right" type="submit" name="action">Enviar
                                <i class="material-icons right">send</i>
                            </button>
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
            document.addEventListener('DOMContentLoaded', function () {
                var elems = document.querySelectorAll('.slider');
                var instances = M.Slider.init(elems, options);
            });

            // Or with jQuery

            $(document).ready(function () {
                $('.slider').slider();
            });

        </script>
    </body>
</html>