<?php
session_start();
require_once 'produtos_dados.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Loja | Clínica Veterinária Animal Flex</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
        <span class="logo-icone">🐾</span>
        <div>
            <h1>Loja Animal Flex</h1>
            <p>Serviços e produtos para o seu pet</p>
        </div>
    </div>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="produtos.php" class="ativo">Loja</a>
        <a href="carrinho.php">Carrinho</a>
        <?php if(isset($_SESSION['usuario'])): ?>
            <a href="dashboard.php">Painel</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<section class="lista-produtos">
    <h2>Produtos e serviços</h2>
    <p>Selecione os serviços e itens desejados para o seu pet e finalize o pedido no carrinho.</p>

    <div class="grid-cards">
        <?php foreach ($produtos as $id => $produto): ?>
            <div class="card">
                <span class="categoria"><?php echo htmlspecialchars($produto['categoria']); ?></span>
                <h3><?php echo htmlspecialchars($produto['nome']); ?></h3>
                <p><?php echo htmlspecialchars($produto['descricao']); ?></p>
                <span class="preco">
                    R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                </span>
                <a href="carrinho.php?acao=adicionar&id=<?php echo $id; ?>" class="btn-secundario">
                    Adicionar ao carrinho
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

</body>
</html>

