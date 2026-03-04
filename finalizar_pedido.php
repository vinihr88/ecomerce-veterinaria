<?php
session_start();

$carrinho = isset($_SESSION['carrinho']) ? $_SESSION['carrinho'] : [];

if (empty($carrinho)) {
    header('Location: carrinho.php');
    exit;
}

$nomeCliente    = isset($_POST['nome_cliente']) ? trim($_POST['nome_cliente']) : '';
$telefone       = isset($_POST['telefone']) ? trim($_POST['telefone']) : '';
$nomePet        = isset($_POST['nome_pet']) ? trim($_POST['nome_pet']) : '';
$dataPreferencia = isset($_POST['data_preferencia']) ? $_POST['data_preferencia'] : '';
$observacoes    = isset($_POST['observacoes']) ? trim($_POST['observacoes']) : '';
$pagamento      = isset($_POST['pagamento']) ? $_POST['pagamento'] : '';

// Cálculo total simples
$total = 0;
foreach ($carrinho as $item) {
    $total += $item['preco'] * $item['quantidade'];
}

// Aqui poderia salvar em banco de dados (pedidos) ou enviar por e-mail/WhatsApp
// Neste exemplo, apenas exibimos o resumo e limpamos o carrinho.

$_SESSION['carrinho'] = [];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pedido finalizado | Clínica Veterinária Vida Animal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
        <span class="logo-icone">🐾</span>
        <div>
            <h1>Pedido realizado</h1>
            <p>Obrigado por confiar na Vida Animal</p>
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

<section class="pedido-resumo">
    <h2>Resumo do pedido</h2>

    <div class="bloco-resumo">
        <h3>Dados do responsável</h3>
        <p><strong>Nome:</strong> <?php echo htmlspecialchars($nomeCliente); ?></p>
        <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone); ?></p>
        <p><strong>Nome do pet:</strong> <?php echo htmlspecialchars($nomePet); ?></p>
        <?php if ($dataPreferencia): ?>
            <p><strong>Data preferencial:</strong> <?php echo htmlspecialchars($dataPreferencia); ?></p>
        <?php endif; ?>
        <?php if ($observacoes): ?>
            <p><strong>Observações:</strong> <?php echo nl2br(htmlspecialchars($observacoes)); ?></p>
        <?php endif; ?>
        <p><strong>Forma de pagamento:</strong> <?php echo htmlspecialchars($pagamento); ?></p>
    </div>

    <div class="bloco-resumo">
        <h3>Total estimado</h3>
        <p><strong>Valor total:</strong> R$ <?php echo number_format($total, 2, ',', '.'); ?></p>
        <p>Um atendente da clínica entrará em contato para confirmar o horário e os detalhes do atendimento/pedido.</p>
    </div>

    <a href="index.php" class="btn-principal">Voltar para a página inicial</a>
</section>

</body>
</html>

