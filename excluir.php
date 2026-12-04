<?php
require_once "includes/conexao.php";

if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    mysqli_query($conexao, "DELETE FROM alunos WHERE id = $id");
}

header("Location: listar.php");
exit;
?>
