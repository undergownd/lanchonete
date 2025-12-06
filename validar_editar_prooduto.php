<?php

include_once('../ConectaBanco/ConectaBanco.php');

if($_SERVER['request_method'] == 'POST')
{
    $idproduto = $_POST['idproduto'];
    $nomeproduto = $_POST['nomeproduto'];
    $precoproduto = $_POST['precoproduto'];
    $precopromocional = $_POST['precopromocional'];
    $fichatecnica = $_POST['fichatecnica'];
    $fichatecnica = str_replace("'", "", $fichatecnica);

    $pasta = "../imagem/produto/";
    $extensaoimagem = strtolower(pathinfo($_FILES["imagemproduto"]["name"], PATHINFO_EXTENSION));

    $nomeimagem = $idproduto . "." . $extensaoimagem;

    $caminhoimagem = $pasta . $nomeimagem;

    if(move_uploaded_file($_FILES["imagemproduto"]["tmp_name"], $caminhoimagem))
    {
     $caminhoSalvarNoBanco = "imagem/produto/" . $nomeimagem;

     $sql = "UPDATE produto set nomeproduto = '$nomeproduto', imagemproduto = '$caminhoSalvarNoBanco', precoproduto = '$precoproduto', precopromocional = '$precopromocional', fichatecnica = '$fichatecnica' WHERE idproduto = '$idproduto' WHERE idproduto = 'idproduto'";


             if(mysqli_query($conn, $sql))
             { /*
                echo "<script>
                        alert('produto cadastrado com sucesso!');
                        window.location.href = 'cadastrar_produto.html';
                      </script>"; */ 
                      /*

            $texto = "produto cadastrado com sucesso!, você será redirecionado em 5 segundos...";
            $icon = "sucess";
            $titulo = "Tudo certo!";
            $path = "./produto/index.php";
            header("Location:../alert/mensagem.php?icon=$icon&titulo=$titulo&texto=$texto&path=$path");
            return;
            */
                echo "<script>
                        alert('produto atualizado com sucesso!');
                        window.location.href = 'listar_produto.php
                      </script>";
             }
             else
             {
                echo "<script>
                        alert('erro ao salvar no banco : " . mysqli_error($conn) . "');
                      </script>";  
             }

    } else {
        echo "<script>
        alert('Erro ao enviar a imagem!');
        </script>";
    }

}

?>