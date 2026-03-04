<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Clínica Veterinária Animal Flex</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
        <span class="logo-icone">🐾</span>
        <div>
            <h1>Clínica Veterinária Animal Flex</h1>
            <p>Cuidado completo para o seu melhor amigo</p>
        </div>
    </div>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="produtos.php">Loja</a>
        <a href="carrinho.php">Carrinho</a>
        <?php if(isset($_SESSION['usuario'])): ?>
            <a href="dashboard.php">Painel</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <div class="hero-texto">
        <h2>Cuidando do seu pet com amor ❤️</h2>
        <p>Agende consultas, vacinas e banho &amp; tosa, além de comprar produtos selecionados para saúde e bem-estar do seu pet.</p>
        <a href="produtos.php" class="btn-principal">Ver produtos e serviços</a>
    </div>
</section>

<section class="destaques">
    <h3>Serviços em destaque</h3>
    <div class="grid-cards">
        <div class="card">
            <h4>Consulta Veterinária</h4>
            <p>Avaliação completa com nossos profissionais.</p>
            <span class="preco">R$ 120,00</span>
        </div>
        <div class="card">
            <h4>Vacinação</h4>
            <p>Protocolos atualizados para cães e gatos.</p>
            <span class="preco">A partir de R$ 90,00</span>
        </div>
        <div class="card">
            <h4>Banho &amp; Tosa</h4>
            <p>Conforto, segurança e muito carinho.</p>
            <span class="preco">A partir de R$ 70,00</span>
        </div>
    </div>
</section>

</body>
</html>