<?php
$conexao = mysqli_connect("localhost", "root", "", "sistema_academia", 3307);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");
?>
