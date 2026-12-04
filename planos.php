<?php session_start(); ?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos - Vice Fit</title>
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
            <h2>Nossos Planos</h2>

            <div class="grid-planos">
                <article class="card-plano">
                    <div class="espaco-img-plano">
                        <img src="imagens/jayp.jpg" alt="Plano Mensal">
                    </div>
                    <div class="conteudo-plano">
                        <h3>Plano Mensal</h3>
                        <p class="preco">R$ 119,90 <span>/mês</span></p>
                        <ul class="lista-beneficios">
                            <li>Acesso livre à musculação</li>
                            <li>Avaliação física inicial</li>
                            <li>Sem fidelidade</li>
                        </ul>
                        <a href="cadastro.php" class="btn-plano">Matricular</a>
                    </div>
                </article>

                <article class="card-plano">
                    <div class="espaco-img-plano">
                        <img src="imagens/luciapeso.jpg" alt="Plano Trimestral">
                    </div>
                    <div class="conteudo-plano">
                        <h3>Plano Trimestral</h3>
                        <p class="preco">R$ 99,90 <span>/mês</span></p>
                        <ul class="lista-beneficios">
                            <li>Musculação e aulas coletivas</li>
                            <li>Ficha de treino personalizada</li>
                            <li>Reavaliação a cada 45 dias</li>
                        </ul>
                        <a href="cadastro.php" class="btn-plano">Matricular</a>
                    </div>
                </article>

                <article class="card-plano">
                    <div class="espaco-img-plano">
                        <img src="imagens/bicvice.jpg" alt="Plano Anual">
                    </div>
                    <div class="conteudo-plano">
                        <h3>Plano Anual</h3>
                        <p class="preco">R$ 79,90 <span>/mês</span></p>
                        <ul class="lista-beneficios">
                            <li>Acesso total ilimitado</li>
                            <li>Acompanhamento mensal</li>
                            <li>Direito a 1 convidado por mês</li>
                        </ul>
                        <a href="cadastro.php" class="btn-plano">Matricular</a>
                    </div>
                </article>
            </div>
        </section>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
