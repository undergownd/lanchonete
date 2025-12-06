<?php 

include_once ('../ConectaBanco/ConectaBanco.php');

$idProduto = "";

if(isset($_GET['id']))
{
    $idProduto = $_GET[id];
}
$sql = "SELECT * FROM PRODUTO WHERE idProduto = '$idProduto'";

$query = mysqli_query($conn, $sql);
$dados = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Produto</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 30px;
        background-color: #f4f6f8;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
        color: #222;
    }

    .container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        padding: 25px;
        max-width: 1100px;
        margin: auto;
    }

    form {
        flex: 1 1 400px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    label {
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }

    input[type="text"],
    input[type="number"],
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
        min-height: 150px;
    }

    input[type="file"] {
        margin-top: 5px;
    }

    button {
        padding: 8px;
        background: #007bff;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        transition: 0.3s;
        width: 98%;
    }
    .botoes{
        display: flex;
    }
    .botaoCadastrar{
        width: 100%;
    }
    .botaoListar{
        text-align: end;
        width: 100%;
    }
    .botaoListar button{
        background-color: #28a745; 
    }
     .botaoListar button:hover{
        background-color: #218838; 
    }
    button:hover {
        background: #0056b3;
    }

    .preview {
        flex: 5 1 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border: 2px dashed #ccc;
        border-radius: 10px;
        background-color: #f9f9f9;
        max-height: 500px;
        overflow: hidden;
    }

    #img-cadastrada, #img-nova{
        width: 200px;
        height: 200px;
        object-fit: contain;
        max-height: 300px;
        border-radius: 10px;
        text-align: center;
    }
    .img-old, .img-new{
        display: flex;
        flex-direction: column;
        width: 90%;
        align-items: center;
    }

    /* Responsividade */
    @media (width: 300px) {
        .container {
            flex-direction: column;
            align-items: center;
        }
        .preview {
            width: 100%;
            max-width: 500px;
        }
    }
 
</style>
</head>
<body>

<h1>Editar Produto</h1>

<div class="container">
    <form action="./validar_editar_produto.php" method="POST" enctype="multipart/form-data">
        <!-- Criado input do tipo hidden somente para passar o id via post -->
        <input type="hidden" name="idproduto" value="<?php echo $dados['idproduto'];  ?>">
        <div>
            <label>Nome do produto:</label>
            <input type="text" name="nomeproduto" value="<?php echo $dados['nomeproduto'];  ?>" required>
        </div>

        <div>
            <label>Preço:</label>
            <input type="number" step="0.01" name="precoproduto" value="<?php echo $dados['precoproduto'];  ?>" required>
        </div>

        <div>
            <label>Preço promocional:</label>
            <input type="number" step="0.01" name="precopromocional" value="<?php echo $dados['precopromocional'];  ?>">
        </div>

        <div>
            <label>Ficha técnica:</label>
            <textarea name="fichatecnica" value=""><?php echo $dados['fichatecnica'];  ?></textarea>
        </div>

        <div>
            <!--Visualizador de imagem-->
            <label>Imagem do produto:</label>
            <input type="file" accept="image/*" name="imagemproduto"
            onchange="document.getElementById('img-nova').src = window.URL.createObjectURL(this.files[0])">
            <!-- src = window.URL.createObjectURL(this.files[0] transforma em uma URL local temporario,
            files é um array de arquivos e pegamos o primeiro dessa lista [0] -->
        </div>
        <div class="botoes">
            <div class="botaoCadastrar">
                <button type="submit" name="btn-editar">OK</button>
            </div>
             <div class="botaoListar">
                <a href="./listar_produto.php"><button type="button">Listar</button></a>
            </div>
        </div>
    </form>
    <div class="preview">

       <div class="img-old">
            <label>Imagem Cadastrada</label>
            <img id="img-cadastrada" src="<?php echo "../".$dados['imagemproduto']?>">
       </div>
    
        <div class="img-new">
            <label>Imagem Nova:</label>
            <img id="img-nova" >  
        </div>

    </div>
</div>

</body>
</html>