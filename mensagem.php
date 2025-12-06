<?php

$titulo = $_GET['titulo'] ?? 'Aviso';
$texto = $_GET['texto'] ?? 'Sem mensagem';
$icon = $_GET['icon'] ?? 'info';
$path = $_GET['path'] ?? '../login/login.html';

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

   <script>
    theme: 'dark'
    title: '<?= $titulo ?>',
    text: '<?= $texto ?>',
    icon: '<?= $icon ?>',
    confirmButtonText: 'OK'
    timer: 5000,
    timerProgressBar: true

    }).then((result) => {
        <?php if ($icon == 'sucess') : ?>
            window.location.href = '<?php echo $path ?>';
        <?php else : ?>
            window.history.back();
        <?php endif; ?>

    });
   </script>
</body>

</html>