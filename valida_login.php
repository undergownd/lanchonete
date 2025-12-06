<?php
include_once('../ConectaBanco/ConectaBanco.php');

if ($_SERVER["REQUEST_METHOD"] == "POST"); {
    $login = $_POST["login"];
    $senha = $_POST["senha"];
    $acao  = $_POST["acao"];

    switch ($acao) {
        case "cadastrar":
            createlogin($login, $senha, $conn);
            break;

        case "logar":
            logar($login, $senha, $conn);
            break;

        default:
            echo "Ação inválida";
    }
}

/* Método de cadastro */
function createlogin($login, $senha, $conn)
{
    /* Verifica se o usuário já existe no banco */
    $sql = "SELECT usuario FROM login WHERE usuario = '$login'";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        echo "Usuário já cadastrado!";
        return;
    }

    /* Insere o novo usuário */
    $sql = "INSERT INTO login (usuario, senha) VALUES ('$login', '$senha')";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "Dados inseridos com sucesso!";
    } else {
        die("Erro ao inserir dados: " . mysqli_error($conn));
    }
}

function logar ($login, $senha, $conn)
{
    $sql= ("SELECT USUARIO, SENHA FROM LOGIN
    WHERE USUARIO = '$login' AND  SENHA = '$senha'");
    $query = mysqli_query($conn, $sql);

if (mysqli_num_rows($query)>0)
{
    echo ("Usuario logado");
} else {
    echo ("Usuario não cadastrado");
}
}


?>
