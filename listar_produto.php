<?php

include_once('../ConectaBanco/ConectaBanco.php');

//pesquisa

$pesquisaProduto = "";

if (isset($_GET['busca']))
{
    $pesquisaProduto = $_GET['busca'];
    $sql = "SELECT * FROM produto WHERE nomeproduto like '%$pesquisaProduto%' ORDER BY idproduto";

}else {
    $sql = "SELECT * FROM produto ORDER BY idproduto";
}
$query = mysqli_query($conn,$sql);


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lista de Produtos</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    h2 {
        text-align: center;
        font-size: 40px;
    }

    .topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 20px;
        gap: 10px;
    }

    .topo input[type="text"] {
        padding: 8px;
        width: 250px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .topo button {
        padding: 8px 15px;
        border: none;
        background: #007bff;
        color: white;
        border-radius: 5px;
        cursor: pointer;
    }

    .topo button:hover {
        background: #0056b3;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    th {
        background: #007bff;
        color: #fff;
    }

    tr:nth-child(even) {
        background-color: #f3f2f2ff;
        /*nth-child permite aplicar estilos em um elemento especifico
        [even] vem de "even number" (número par), aplicasse em todos os numeros pares desse elemento
        [odd] para impar
        [2] para pegar o segundo elemento
        [3n] para multiplos de 3 (3,6,9...)
        */
    }

    img {
        width: 80px;
        height: 80px;
        object-fit: cover; /* faz a imagem ficar somente dentro do espaço definido sem distorcer */
        border-radius: 5px;
    }

    .acoes button {
        padding: 8px 20px;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        margin:5px;
    }

    .editar { background-color: #28a745; }
    .editar:hover { background-color: #218838; }

    .excluir { background-color: #dc3545;}
    .excluir:hover { background-color: #c82333; }

    /* Responsividade */
    @media (max-width: 700px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }
        thead{
            display: none;
        }
        tr {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
        }
        td {
            display: flex;
            justify-content: space-between;
            border: none;
        }
        td::before {
            content: attr(data-label);
            font-weight: bold;
        }
    }
</style>
</head>
<body>

<h2>Lista de Produtos</h2>

<div class="topo">
    <form method="GET" action="">
        <input type="text" name="busca" placeholder="Pesquisar produto..." value="<?php echo htmlspecialchars($pesquisaProduto); ?>">
        <!-- htmlspecialchars, serve para mostrar o conteúdo de forma literal, ou seja o navegador
         não vai interpretar como HTML, se alguém colocar um script(js) malicioso na pesquisa esse script será executado
         como texto e não será compilado pelo navegador --> 
        
        <button type="submit">Pesquisar</button>
    </form>
    <a href="cadastrar_produto.html"><button>Novo Produto</button></a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Promocional</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
<?php while ($dados = mysqli_fetch_assoc($query)) { ?>

<tr>
    <td data-label="ID">
        <?php echo $dados['idproduto']; ?>
    </td>

    <td data-label="Imagem">
        <img src="<?php echo '../' . $dados['imagemproduto']; ?>" alt="img_produto">
    </td>

    <td data-label="Nome">
        <?php echo htmlspecialchars($dados['nomeproduto']); ?>
    </td>

    <td data-label="Preço">
        R$ <?php echo number_format($dados['precoproduto'], 2, ',', '.'); ?>
    </td>

    <td data-label="Promoção">
        <?php
        if ($dados['precopromocional'] > 0) {
            echo "R$ " . number_format($dados['precopromocional'], 2, ',', '.');
        } else {
            echo "Leve 2 pague 3";
        }
        ?>
    </td>

</tr>

<?php } ?>
