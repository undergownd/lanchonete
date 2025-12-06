<?php 

include_once ('../ConectaBanco/ConectaBanco.php');

$texto = "";
$icon = "";
$titulo = "";
$path = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $nomeproduto = $_POST['nomeproduto'];
    $precoproduto = $_POST['precoproduto'];
    $precopromocional = $_POST['precopromocional'];
    $fichatecnica = $_POST['fichatecnica'];
    $fichatecnica = str_replace("'", "", $fichatecnica);

    $sql = "SELECT AUTO_INCREMENT
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = database()
            AND table_name = 'produto' ";

    $query = mysqli_query($conn, $sql);
    $rowreturn = mysqli_fetch_assoc($query);
    $proximoID = $rowreturn['AUTO_INCREMENT'];

    $pasta = "../imagem/produto/";
    $extensaoimagem = strtolower(pathinfo($_FILES["imagemproduto"]["name"], PATHINFO_EXTENSION));

    $nomeimagem = $proximoID . "." . $extensaoimagem;

    $caminhoimagem = $pasta . $nomeimagem;

    if(move_uploaded_file($_FILES["imagemproduto"]["tmp_name"], $caminhoimagem))
    {
     $caminhoSalvarNoBanco = "imagem/produto/" . $nomeimagem;

     $sql = "INSERT INTO PRODUTO (nomeproduto, imagemproduto, precoproduto, precopromocional, fichatecnica)
             VALUES ('$nomeproduto', '$caminhoSalvarNoBanco', '$precoproduto', '$precopromocional', '$fichatecnica')";

             if(mysqli_query($conn, $sql))
             { /*
                echo "<script>
                        alert('produto cadastrado com sucesso!');
                        window.location.href = 'cadastrar_produto.html';
                      </script>"; */ 

            $texto = "Produto alimentício cadastrado com sucesso! Você será redirecionado ao cardápio em 5 segundos...";
            $icon = "sucess";
            $titulo = "Tudo certo!";
            $path = "./produto/index.php";
            header("Location:../alert/mensagem.php?icon=$icon&titulo=$titulo&texto=$texto&path=$path");
            return;

             }
             else
             {
                echo "<script>
                        alert('Erro ao salvar no banco: " . mysqli_error($conn) . "');
                      </script>";  
             }

    } else {
        echo "<script>
        alert('Erro ao enviar a imagem do produto alimentício!');
        </script>";
    }

}

?>