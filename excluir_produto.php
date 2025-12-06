<?php

$id = $_GET["id";]

$sql = "DELETE FROM produto WHERE idproduto = '$id'";
$query = mysqli_query ($conn, $sql);

if($query)
{
    echo ('<script>
    alert("Produto deletado com sucesso!");
    window.location.href = "listar_produto.php";
    </script>');
}else {
    echo ('<script>
    alert("Erro ao deletar o produto");
    </script>');
}


?>