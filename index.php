<?php session_start(); ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início - Vice Fit</title>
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
        <section class="banner-intro">
            <img src="imagens/luciasaicort.jpg" alt="Vice Fit Academia">
            <div class="banner-texto">
                <div>
                    <h1>Vice Fit - Academia e Treinamento</h1>
                    <p>Controle de matrículas, planos e objetivos dos alunos.</p>
                </div>
                <a href="planos.php" class="btn-intro">Ver Planos</a>
            </div>
        </section>

        <section class="grid-inferior">
                    <section class="grid-inferior">
            <div class="caixa">
                <h2>Avisos da Academia</h2>
                <article class="noticia">
                    <h3>Novos horários de funcionamento</h3>
                    <p>A academia agora funciona de segunda a sábado, das 06h às 22h, com acompanhamento na sala de musculação.</p>
                </article>
                <article class="noticia">
                    <h3>Avaliação física liberada</h3>
                    <p>Alunos matriculados nos planos Trimestral e Anual já podem agendar a reavaliação na recepção.</p>
                </article>
            </div>

            <?php if (!isset($_SESSION["usuario_id"])): ?>
                <div class="caixa">
                
                    <?php if (isset($_GET["erro"]) && $_GET["erro"] === "login"): ?>
                        <p class="erro">E-mail ou senha inválidos.</p>
                    <?php endif; ?>

                    <form action="login.php" method="POST" class="form-login">
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" placeholder="admin@vicefit.com" required>

                        <label for="senha">Senha:</label>
                        <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

                        <button type="submit">Entrar</button>
                    </form>
                </div>
            <?php endif; ?>
        </section>

                </form>
            </div>
        </section>
    </main>

    <footer class="rodape">
        <p><strong>Vice Fit Academia</strong> - Av. Central, 500 - Centro</p>
        <p>Funcionamento: Seg a Sáb, das 06h às 22h | WhatsApp: (21) 99999-0000</p>
    </footer>


    <script src="js/script.js"></script>
</body>
</html>
