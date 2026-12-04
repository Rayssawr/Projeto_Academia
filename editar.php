<?php session_start(); ?>


<?php
require_once "includes/conexao.php";
if (!isset($_GET["id"])) { header("Location: listar.php"); exit; }
$id = (int) $_GET["id"];
$res = mysqli_query($conexao, "SELECT * FROM alunos WHERE id = $id");
$aluno = mysqli_fetch_assoc($res);
if (!$aluno) { header("Location: listar.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = mysqli_real_escape_string($conexao, trim($_POST["nome"]));
    $telefone = mysqli_real_escape_string($conexao, trim($_POST["telefone"]));
    $plano = mysqli_real_escape_string($conexao, $_POST["plano"]);
    $objetivo = mysqli_real_escape_string($conexao, trim($_POST["objetivo"]));
    mysqli_query($conexao, "UPDATE alunos SET nome='$nome', telefone='$telefone', plano='$plano', objetivo='$objetivo' WHERE id=$id");
    header("Location: listar.php");
    exit;
}





?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar - Vice Fit</title>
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
            <h2>Editar Aluno</h2>
            <form method="POST" action="editar.php?id=<?php echo $id; ?>" class="form-padrao">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($aluno["nome"]); ?>" required>

                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($aluno["telefone"]); ?>" required>

                <label for="plano">Plano:</label>
                <select id="plano" name="plano" required>
                    <option value="Mensal" <?php if($aluno["plano"]=="Mensal") echo "selected"; ?>>Mensal</option>
                    <option value="Trimestral" <?php if($aluno["plano"]=="Trimestral") echo "selected"; ?>>Trimestral</option>
                    <option value="Anual" <?php if($aluno["plano"]=="Anual") echo "selected"; ?>>Anual</option>
                </select>

                <label for="objetivo">Objetivo:</label>
                <input type="text" id="objetivo" name="objetivo" value="<?php echo htmlspecialchars($aluno["objetivo"]); ?>" required>

                <button type="submit">Atualizar</button>
            </form>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
