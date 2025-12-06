<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once ('../ConectaBanco/ConectaBanco.php');
$sql = 'SELECT * FROM PRODUTO';
$query = mysqli_query ($conn, $sql);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/thegame.css">
</head>


<body>
      
<?php
while($dados = mysqli_fetch_assoc($query)) { ?>

    <div class="container">
        <section>
            <div class="content-cards-produto">
                <div class="card-produto">
                    <img src="<?php echo '../' . $dados['imagemproduto']; ?>">
                    <div class="body-card-produto">
                        <h3><?php echo $dados['nomeproduto']; ?></h3>
                        <p>
                            <span style="<?php echo $dados['precopromocional'] <= 0 ? 'display:none;' : ''; ?>">
                                <?php echo "R$ " . number_format($dados['precopromocional'], 2, ',', '.'); ?>
                            </span>
                            <label>
                                R$ <?php echo number_format($dados['precoproduto'], 2, ',', '.'); ?>
                            </label>
                        </p>
                        <button type="button">Comprar</button>
                    </div>

                </div>
            </div>
        </section>      
    </div>

    <?php  } ?>

</body>

</html>