<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

require_once "includes/conexao.php";

$nomeUsuario = mysqli_real_escape_string($conexao, $_SESSION["usuario_nome"]);
$sql = "SELECT * FROM alunos WHERE nome = '$nomeUsuario' LIMIT 1";
$res = mysqli_query($conexao, $sql);
$ficha = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Vice Fit</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header class="topo">
        <a href="index.php" class="logo-vice">
            <img src="imagens/logo.jpg" alt="Logo Vice Fit">
        </a>
        <nav class="menu">
            <a href="index.php">Início</a>
            <a href="modalidades.php">Modalidades</a>
            <a href="planos.php">Planos</a>

            <?php if (!isset($_SESSION["usuario_tipo"]) || $_SESSION["usuario_tipo"] === "admin"): ?>
                <a href="cadastro.php">Cadastrar</a>
            <?php endif; ?>

            <?php if (isset($_SESSION["usuario_tipo"]) && $_SESSION["usuario_tipo"] === "admin"): ?>
                <a href="listar.php">Alunos</a>
            <?php endif; ?>

            <a href="perfil.php">Perfil</a>
            <button type="button" id="btn-tema" class="btn-tema">Modo Claro</button>
        </nav>
    </header>

    <main class="container">
        <section class="caixa">
            <h2>Meu Perfil</h2>
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?></p>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($_SESSION["usuario_email"]); ?></p>
            <p><strong>Nível de Acesso:</strong> <?php echo $_SESSION["usuario_tipo"] === "admin" ? "Administrador" : "Aluno"; ?></p>
        </section>

        <?php if ($_SESSION["usuario_tipo"] === "aluno"): ?>
            <section class="caixa">
                <h2>Minha Ficha</h2>
                <?php if ($ficha): ?>
                    <p><strong>Telefone:</strong> <?php echo htmlspecialchars($ficha["telefone"]); ?></p>
                    <p><strong>Modalidade:</strong> <?php echo htmlspecialchars($ficha["modalidade"]); ?></p>
                    <p><strong>Plano Atual:</strong> <?php echo htmlspecialchars($ficha["plano"]); ?></p>
                    <p><strong>Objetivo:</strong> <?php echo htmlspecialchars($ficha["objetivo"]); ?></p>
                    <p><strong>Status da Matrícula:</strong> Ativa</p>
                <?php else: ?>
                    <p>Nenhuma matrícula ativa encontrada para este aluno.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <section class="caixa">
            <a href="logout.php" class="btn-intro">Sair da Conta</a>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
