<?php session_start(); 

if (!isset($_SESSION["usuario_tipo"]) || $_SESSION["usuario_tipo"] !== "admin") {
    header("Location: index.php");
    exit;
}



?>



<?php
require_once "includes/conexao.php";
$sql = "SELECT * FROM alunos ORDER BY id DESC";
$res = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos - Vice Fit</title>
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
            <h2>Lista de Alunos</h2>
            <input type="text" id="filtro-aluno" placeholder="Buscar por nome ou plano...">

            <table class="tabela" id="tabela-alunos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>Plano</th>
                        <th>Objetivo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($aluno = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><?php echo $aluno["id"]; ?></td>
                            <td><?php echo htmlspecialchars($aluno["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($aluno["telefone"]); ?></td>
                            <td><?php echo htmlspecialchars($aluno["plano"]); ?></td>
                            <td><?php echo htmlspecialchars($aluno["objetivo"]); ?></td>
                            <td>
                                <a href="editar.php?id=<?php echo $aluno["id"]; ?>">Editar</a> |
                                <a href="excluir.php?id=<?php echo $aluno["id"]; ?>" class="btn-excluir">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
