<?php
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "lumo";

$conn = mysqli_connect($serverName, $userName, $password, $dbName);

if($conn){
   // echo("Banco conectado com sucesso!");
}
else {
    die("Erro ao conectar ao banco: " . mysqli_connect_error());
}
?>