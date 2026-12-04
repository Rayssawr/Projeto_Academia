<?php session_start(); ?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modalidades - Vice Fit</title>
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
            <h2>Nossas Modalidades</h2>

            <div class="grid-planos">
                <article class="card-plano">
                    <div class="espaco-img-plano">
                        <img src="imagens/agachalu.jpg" alt="Musculação">
                    </div>
                    <div class="conteudo-plano">
                        <h3>Musculação</h3>
                        <p>Treinos de força e hipertrofia com acompanhamento de instrutores na sala.</p>
                        <p><strong>Horários:</strong> Seg a Sáb - 06h às 22h</p>
                    </div>
                </article>

                <article class="card-plano">
                    <div class="espaco-img-plano">
                        <img src="imagens/lucibrac.jpg" alt="Treino Funcional">
                    </div>
                    <div class="conteudo-plano">
                        <h3>Treino Funcional</h3>
                        <p>Aulas dinâmicas focadas em resistência, agilidade e condicionamento físico.</p>
                        <p><strong>Horários:</strong> Seg, Qua e Sex - 08h e 18h</p>
                    </div>
                </article>

                <article class="card-plano">
                    <div class="espaco-img-plano">
                        <img src="imagens/lulev.jpg" alt="Cardio e Mobilidade">
                    </div>
                    <div class="conteudo-plano">
                        <h3>Cardio e Mobilidade</h3>
                        <p>Sessões voltadas para gasto calórico, fôlego e alongamento articular.</p>
                        <p><strong>Horários:</strong> Ter e Qui - 09h e 19h</p>
                    </div>
                </article>
            </div>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
