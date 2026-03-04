<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>Painel Administrativo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
        <span class="logo-icone">🐾</span>
        <div>
            <h1>Painel Administrativo</h1>
            <p>Gerencie o e-commerce da clínica</p>
        </div>
    </div>

    <nav class="menu">
        <a href="index.php">Site</a>
        <a href="produtos.php">Loja</a>
        <a href="carrinho.php">Carrinho</a>
        <a href="logout.php">Sair</a>
    </nav>
</header>

<section class="dashboard">
    <h2>Bem-vindo, <?php echo $_SESSION['usuario']; ?> 👋</h2>
    <p>Aqui você poderá gerenciar consultas, clientes, pets e pedidos (a ser implementado).</p>
</section>

</body>
</html>