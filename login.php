<?php
session_start();
require_once "includes/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($conexao, trim($_POST["email"]));
    $senha = mysqli_real_escape_string($conexao, trim($_POST["senha"]));

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    $res = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($res) > 0) {
        $usuario = mysqli_fetch_assoc($res);
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];
        $_SESSION["usuario_email"] = $usuario["email"];
        $_SESSION["usuario_tipo"] = $usuario["tipo"];

        if ($usuario["tipo"] === "admin") {
            header("Location: listar.php");
        } else {
            header("Location: perfil.php");
        }
        exit;
    } else {
        header("Location: index.php?erro=login");
        exit;
    }
}
header("Location: index.php");
exit;
?>
