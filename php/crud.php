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

        <title>Vitrine Virtual</title>
    </head>
    <body>
        <form action="cadastroProdutos.php" method="post">
            <table>
                <tr>
                    <th><label>Categoria</label></th>
                    <th><label>Tipo:</label></th>
                    <th><label>Nome: </label></th>
                    <th><label>Descricao: </label>
                    <th>Preco</th>
                    <th>Upload imagem</th>
                    <th></th>
                    <th></th>
                </tr>


                <tr>
                    <td>
                        <select class="black-text" name="categoria">
                            <option value="" disabled selected>Opção</option>
                            <option value="C1">Categoria Feminina</option>
                            <option value="C2">Categoria Masculina</option>
                            <option value="C3">Categoria Infanto-Juvenil</option>
                            <option value="C4">Categoria Infantil</option>
                        </select>
                    </td>


                    <td>
                        <select name="tipo">
                            <option value="" disabled selected>Opção</option>
                            <option value="T1">Roupas</option>
                            <option value="T2">Calçados</option>
                            <option value="T3">Acessorios</option>
                        </select>
                    </td>

                    <td>
                        <input type="text" name="nome">
                    </td>

                    <td>
                        <input type="text" name="descricao">
                    </td>

                    <td>
                        <input type="text" name="preco">
                    </td>
                    
                    <td>
                        <input name="imagem" type="file"/>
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


    </body>
</html>