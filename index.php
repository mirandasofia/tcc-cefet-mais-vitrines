<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <!--Import materialize.css-->
        <link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/>


        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <link href="https://fonts.googleapis.com/css?family=Quicksand" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="css/style.css">
        <style>
            .height{height: 25vh; border: double}

            .footer{height: 2vh;}
            .campo-formulario{width: 25vw}
            .formularios{margin-left: 12vw;}
            .login{margin-left: -5vw}
            .linha{height: 0.5vh; margin-top: 3vh}
            .checkbox{margin-bottom: 3vh}
            .titulo-cadastro{margin-left: -7vw}
            /*.container-tipo-usuario{width: 30vw}
            .campo-collapse{width: 30vw}*/
            /*pre{width: 70vw; margin-left: 10vw; margin-top: 25vh;display: flex; justify-content: space-around}*/
        </style>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <!--Import jQuery before materialize.js-->

        <script type="text/javascript" src="js/materialize.min.js"></script>


    </head>
    <body>
        <div class="black height">
            <header class="col s12 m12 l12">
                <div class="linha white"></div>
                <h1 class="center-align white-text"><a href="home.php">Mais Vitrines</a></h1>

                <div class="linha white"></div>
            </header>
        </div>
        <div class="row display formularios">
            <div class="display">
                <h3 class="titulo-cadastro">Cadastrar</h3>
                <form class="col s12 m12 l12" method="post" action="inserir_processa.php" id="formulario">
                    <div class="row">
                        <div class="input-field">
                            <input  id="first_name" type="text" class="validate campo-formulario" name="nome" required="required" style="width: 25vw">
                            <label for="first_name" class="active">Nome</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="input-field">
                            <input id="cadastroEmail" type="email" class="validate campo-formulario" name="login" required="required" style="width: 25vw">
                            <label for="cadastroEmail" class="active">Email</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="input-field ">
                            <input id="cadastroPassword" type="password" class="validate campo-formulario" name="senha" required="required" style="width: 25vw">
                            <label for="cadastroPassword" class="active">Senha</label>
                        </div>
                    </div>

                    <p>Tipo de usuario</p>
                    <p>
                        <input name="tipoUsuario" type="radio" id="loja" value="1" />
                        <label for="loja">Loja</label>

                        <input name="tipoUsuario" type="radio" id="cliente" value="2" />
                        <label for="cliente">Cliente</label>
                    </p>
                    <script type="text/javascript">
                        $(document).ready(function () {
                            $("#conteudo-cliente").hide();
                            $("#conteudo-loja").hide();
                        });
                        
                        $("#loja").click(function(){
                            $("#conteudo-loja").show();
                            $("#conteudo-cliente").hide();
                        });
                        
                        $("#cliente").click(function(){
                            $("#conteudo-cliente").show();
                            $("#conteudo-loja").hide();
                        });
                        
                        $("#enviar").click(function(){
                           $("#formulario").submit(); 
                        });
                        
                     

                    </script>


                    <div id="retorno">
                        <div id="conteudo-loja">
                            
                            <div class="row">
                                <div class="input-field">
                                    <input  id="telefone" type="tel" class="validate campo-formulario" name="telefone" style="width: 25vw">
                                    <label for="telefone" class="active">Telefone</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input-field">
                                    <input  id="endereco" type="text" class="validate campo-formulario" name="endereco" style="width: 25vw">
                                    <label for="endereco" class="active">Endereço</label>
                                </div>
                            </div>
                        </div>

                        <div id="conteudo-cliente">
                            
                            <div class="row">
                                <div class="input-field">
                                    <input  id="interesse" type="text" class="validate campo-formulario" name="interesse" style="width: 25vw">
                                    <label for="interesse" class="active">Interesse</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input-field">
                                    <input  id="cpf" type="text" class="validate campo-formulario" name="clienteTelefone" style="width: 25vw">
                                    <label for="cpf" class="active">Telefone</label>
                                </div>
                            </div>
                        </div>
                    </div>


                    <br>
                    <button class="btn waves-effect waves-light deep-orange darken-1 alinhamento-enviar" id="enviar" name="action">Enviar
                        <i class="material-icons right">send</i>
                    </button>
                </form>
            </div>

            <div class="display">
                <h3 class="login ">Login</h3>
                <form method="post" class="col s12 m12 l12 posicaoLogin" action="login.php">
                    <div class="row">
                        <div class="input-field campo-formulario">
                            <input id="loginEmail" type="email" class="validate campo-formulario" name="nomeLogin" required="required">
                            <label for="loginEmail" class="active">Email</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="input-field campo-formulario">
                            <input id="loginPassword" type="password" class="validate campo-formulario" name="senhaLogin" required="required">
                            <label for="loginPassword" class="active">Senha</label>
                        </div>
                    </div>
                    <button class="btn waves-effect waves-light deep-orange darken-1 alinhamento-enviar" type="submit" name="action">Enviar
                        <i class="material-icons right">send</i>
                    </button>
                </form>
            </div>
        </div>
        <div class="col s12 m12 l12 footer grey lighten-5"></div>

    </body>

</html>

