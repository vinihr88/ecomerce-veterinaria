<?php
session_start();

$carrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];
if (empty($carrinho)) {
    header('Location: carrinho.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Clínica Veterinária Vida Animal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
        <span class="logo-icone">🐾</span>
        <div>
            <h1>Checkout</h1>
            <p>Informe seus dados para concluir o pedido</p>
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

<section class="checkout">
    <h2>Dados do responsável e do pet</h2>

    <form action="finalizar_pedido.php" method="post" class="form-checkout">
        <div class="grupo-campos">
            <label for="nome_cliente">Seu nome</label>
            <input type="text" id="nome_cliente" name="nome_cliente" required>
        </div>

        <div class="grupo-campos">
            <label for="telefone">Telefone / WhatsApp</label>
            <input type="text" id="telefone" name="telefone" required>
        </div>

        <div class="grupo-campos">
            <label for="nome_pet">Nome do pet</label>
            <input type="text" id="nome_pet" name="nome_pet" required>
        </div>

        <div class="grupo-campos">
            <label for="data_preferencia">Data preferencial</label>
            <input type="date" id="data_preferencia" name="data_preferencia">
        </div>

        <div class="grupo-campos">
            <label for="observacoes">Observações (ex: porte, restrições, sintomas)</label>
            <textarea id="observacoes" name="observacoes" rows="4"></textarea>
        </div>

        <div class="grupo-campos">
            <label for="pagamento">Forma de pagamento</label>
            <select id="pagamento" name="pagamento" required>
                <option value="">Selecione</option>
                <option value="cartao">Cartão na clínica</option>
                <option value="pix">PIX</option>
                <option value="dinheiro">Dinheiro</option>
            </select>
        </div>

        <button type="submit" class="btn-principal">Finalizar pedido</button>
    </form>
</section>

</body>
</html>

