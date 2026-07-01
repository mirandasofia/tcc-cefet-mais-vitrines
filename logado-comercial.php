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
            



            @media (max-width: 374px) {
                .container-lojas{width: 80vw; margin-left: -20vw}
                .tamanho-carousel{height: 30vh}
                .alinhamento-enviar{margin-left: 25vw}
                .imagem-mercadoria{width: 78vw; height: 30vh; margin-top: -10vh}
                .alinhamento-status{ margin-left: 25vw; margin-bottom: 7vh}
                .alinhamento-nova-publicacao{margin-top: 5vh}
                .fonteLogo{font-size: 1.7em; margin-left: 28vw}
                .media-container{height: 80vh}
                .container-img-responsiva{width: 45vw; height: auto; margin-left: 15vw};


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
                .alinhamento-nova-publicacao{margin-left: 65vw; margin-top: -18vh}
                .alinhamento-novo-cupom{margin-left: 67.85vw; margin-top: 3vh}
                .fonteLogo{font-size: 2em; margin-left: 2vw}
                .body-feed{width: 97vw; margin-left: 1vw}
                .container-produtos{margin: 3vw}
                .posicionamento-imagem-produto{float: right}
                .display-produtos{display: flex; flex-wrap: wrap; justify-content: space-between}
                .media-container-feed{margin-top: -18vh}
                .container-right{}
                .alinhamento-sugestoes{display: flex; flex-direction: column;}
                .container-img-responsiva{width: 15vw; height: auto};
                .alinhamento-texto{margin-top: 4vh}
                .media-container{background: #fafafa; height: 45vh; width: 95vw}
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
                    <li><a href="sass.html" class="darken-3-grey-text"><i class="material-icons">notifications</i></a></li>
                    <li><a href="#" ><i class="material-icons">person</i></a></li>
                    <li><a href="collapsible.html" class="darken-3-grey-text"><i class="material-icons">settings</i></a></li>
                    <li><a href="sass.html" class="darken-3-grey-text"><i class="material-icons">dehaze</i></a></li>
                    <li><a href="logout.php">LogOut</a></li>
                </ul>
            </div>
            <div class="nav-wrapper hide-on-large-only black">
                <a class="hide-on-large-only fonte-header" href="home.php">Mais Vitrines</a>
                <
            </div>

            <ul class="side-nav black" id="menu-mobile">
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

        <!-- 
         <div class="navbar-fixed">
             <nav class="white border">
                 <div class="nav-wrapper black">
                     <a href="home.php" class="darken-3-grey-text fonteLogo" >Mais Vitrines</a>
                     <ul id="nav-mobile" class="right hide-on-med-and-down">
                         <li><a href="sass.html" class="darken-3-grey-text"><i class="material-icons">notifications</i></a></li>
                         <li><a href="#" ><i class="material-icons">person</i></a></li>
                         <li><a href="collapsible.html" class="darken-3-grey-text"><i class="material-icons">settings</i></a></li>
                         <li><a href="sass.html" class="darken-3-grey-text"><i class="material-icons">dehaze</i></a></li>
                         <li><a href="logout.php">LogOut</a></li>
                     </ul>
 
                     <ul id='dropdown1' class='dropdown-content'>
                         <li><a href="logout.php">LogOut</a></li>
                         <li><a href="#!"><i class="material-icons">view_module</i>four</a></li>
                         <li><a href="#!"><i class="material-icons">cloud</i>five</a></li>
                     </ul>
                 </div>
             </nav>
         </div>-->
        <div class="row z-depth-0">
            <div class="col s12 m12 l12">
                <div class="card z-depth-0">
                    <div class="card-content darken-3-grey-text">
                        <div class="container-usuario">
                            <a href="" class="waves-effect"><img src="images/avatar1.png" alt="" class="circle destaques-lojas responsive-img"></a>
                            <span class="card-title alinhamento-usuario"><?= $nome ?></span>
                            <span class="alinhamento-usuario"><?= $endereco ?></span>
                            <br><br>
                            <div class="alinhamento-nova-publicacao">
                                <button data-target="modal1" class="btn modal-trigger deep-orange darken-1" type="button">
                                    Nova Publicação <i class="material-icons right">add</i>
                                </button>
                            </div>
                            <!-- Modal Structure -->
                            <div id="modal1" class="modal modal-fixed-footer">
                                <div class="modal-content">
                                    <form action="cadastroProdutos.php" method="post" enctype="multipart/form-data">
                                        <h3>Nova Publicação</h3>


                                        <div id="conteudo-normal">
                                            <table>
                                                <tr>
                                                    <th><label>Categoria</label></th>
                                                    <th><label>Tipo:</label></th>
                                                    <th><label>Nome: </label></th>
                                                    <th><label>Descricao: </label></th>
                                                    <th><label>Imagem: </label></th>
                                                    <th><label>Preço:</label></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>


                                                <tr>
                                                    <td>
                                                        <select  name="categoria">
                                                            <option value="" disabled selected class="fonteOpcao">Opção</option>
                                                            <option value="C1" class="fonteOpcao">Categoria Feminina</option>
                                                            <option value="C2" class="fonteOpcao">Categoria Masculina</option>
                                                            <option value="C3" class="fonteOpcao">Categoria Infanto-Juvenil</option>
                                                            <option value="C4" class="fonteOpcao">Categoria Infantil</option>
                                                        </select>
                                                    </td>


                                                    <td>
                                                        <select name="tipo">
                                                            <option value="" disabled selected class="fonteOpcao">Opção</option>
                                                            <option value="T1" class="fonteOpcao">Roupas</option>
                                                            <option value="T2" class="fonteOpcao">Calçados</option>
                                                            <option value="T3" class="fonteOpcao">Acessorios</option>
                                                        </select>
                                                    </td>

                                                    <td>
                                                        <input type="text" name="nome">
                                                    </td>

                                                    <td>
                                                        <input type="text" name="descricao">
                                                    </td>
                                                    <td>
                                                        <div class="file-field input-field">
                                                            <div>
                                                                <i class="material-icons right" style="margin-top: 2.4vh; margin-left: -3vw">search</i>
                                                                <input type="file" name="imagem"> 
                                                            </div>
                                                            <div class="file-path-wrapper" style="margin-top: -2.4vh">
                                                                <input class="file-path validate" type="text">
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <input type="text" name="preco">
                                                    </td>
                                                    <td>
                                                        <input type="reset" value="Limpar">
                                                    </td>

                                                    <td>
                                                        <input type="submit" value="Enviar">
                                                    </td>
                                                </tr> 
                                            </table>
                                        </div>



                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <a href="#!" class="modal-close waves-effect waves-green btn-flat">Fechar</a>
                                </div>
                            </div>









                            <div class="alinhamento-novo-cupom botao-novo-cupom">
                                <button data-target="modal2" class="btn modal-trigger deep-orange darken-1" type="button" style="margin-top: 1vh">
                                    Novo Cupom <i class="material-icons right">add</i>
                                </button>
                            </div>
                            <!-- Modal Structure -->
                            <div id="modal2" class="modal modal-fixed-footer">
                                <div class="modal-content" >
                                    <form action="cadastroCupom.php" method="post">
                                        <h3>Novo Cupom</h3>
                                        <table>
                                            <tr>
                                                <th><label>Categoria</label></th>
                                                <th><label>Tipo:</label></th>
                                                <th><label>Nome: </label></th>
                                                <th><label>Data de inicio: </label>
                                                <th><label>Data de Fim: </label>
                                                <th><label>Valor - %</label></th>
                                                <th></th>
                                                <th></th>
                                            </tr>


                                            <tr>
                                                <td>
                                                    <select  name="categoria">
                                                        <option value="" disabled selected class="fonteOpcao">Opção</option>
                                                        <option value="C1" class="fonteOpcao">Categoria Feminina</option>
                                                        <option value="C2" class="fonteOpcao">Categoria Masculina</option>
                                                        <option value="C3" class="fonteOpcao">Categoria Infanto-Juvenil</option>
                                                        <option value="C4" class="fonteOpcao">Categoria Infantil</option>
                                                    </select>
                                                </td>


                                                <td>
                                                    <select name="tipo">
                                                        <option value="" disabled selected class="fonteOpcao">Opção</option>
                                                        <option value="T1" class="fonteOpcao">Roupas</option>
                                                        <option value="T2" class="fonteOpcao">Calçados</option>
                                                        <option value="T3" class="fonteOpcao">Acessorios</option>
                                                    </select>
                                                </td>

                                                <td>
                                                    <input type="text" name="nome">
                                                </td>

                                                <td>
                                                    <input type="date" name="data_inicio_validade">
                                                </td>

                                                <td>
                                                    <input type="date" name="data_final_validade">
                                                </td>
                                                <td>
                                                    <input type="text" name="valor">
                                                </td>
                                                <td>
                                                    <input type="reset" value="Limpar">
                                                </td>

                                                <td>
                                                    <input type="submit" value="Enviar">
                                                </td>
                                            </tr> 
                                        </table>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <a href="#!" class="modal-close waves-effect waves-green btn-flat">Fechar</a>
                                </div>
                            </div>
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
                    $sql = "SELECT * FROM cadastroproduto WHERE idUsuario=" . $_SESSION['iduser'] . " ORDER BY idProdutoCadastrado DESC";

                    $result = $CONEXAO->query($sql);

                    if ($result->num_rows > 0) {
                        $i = 0;

                        while ($row = $result->fetch_assoc()) {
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
                    } else {
                        $str = "<div>";
                        $str .= "<section class ='col s12 m8 l8'>";
                        $str .= "<div class = 'col s12 m8 l12 grey lighten-5 left'>";
                        $str .= "<div class = 'container-produtos display-produtos' >";
                        $str .= "<div>";
                        $str .= "<h5>Você ainda não possui nenhum produto cadastrado</h5><p><i class='material-icons'>add_to_photos</i> Adicione algum produto ou cupom de desconto</p>";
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
                                    <h5 class="">Produtos com mais interação</h5>
                                    <div class="container-lojas">

                                        <a href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle destaques-lojas responsive-img"></a>
                                        <a href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle destaques-lojas responsive-img"></a>
                                        <a href="" class="waves-effect"><img src="images/lojas.gif" alt="" class="circle destaques-lojas responsive-img"></a>
                                    </div>
                                </div>
                            </section>
                            <section class="col s12 m12 l12 grey lighten-5" style="margin-top: 5vh;">   
                                <div style="width: 30vw; ">
                                    <h5 class="">Sugestões para promoção</h5>
                                    <div class="carousel tamanho-carousel">


                    <?php
                    /* if ($result->num_rows > 0) {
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
                      } */
                    ?>



                    <!-- <a class="carousel-item" href="#one!">
                         <img src="images/destaques.gif" class="responsive-img produtos-sugeridos">
                         <p class="center-align">Lorem Ipsun</p>
                     </a>
                     <a class="carousel-item" href="#two!">
                         <img src="images/destaques2.gif" class="responsive-img produtos-sugeridos">
                         <p class="center-align">Lorem Ipsun</p>
                     </a>
                     <a class="carousel-item" href="#three!">
                         <img src="images/destaques3.gif" class="responsive-img produtos-sugeridos">
                         <p class="center-align">Lorem Ipsun</p>
                     </a>
                     <a class="carousel-item" href="#four!">
                         <img src="images/destaques4.gif" class="responsive-img produtos-sugeridos">
                         <p class="center-align">Lorem Ipsun</p>
                     </a>
                     <a class="carousel-item" href="#five!">
                         <img src="images/destaques5.gif" class="responsive-img produtos-sugeridos">
                         <p class="center-align">Lorem Ipsun</p>
                     </a>
                </div>
            </div>
        </section>
    </div>
</div>>-->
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