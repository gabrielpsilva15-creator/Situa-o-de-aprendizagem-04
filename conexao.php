
<?php

$servidor = "localhost";
$banco = "SA04";
$usuario = "root";
$senha = "123456";

$conexao = mysqli_connect(
    $servidor,
    $usuario,
    $senha,
    $banco
);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");

?>
