<?php
session_start();
require_once 'produtos_dados.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$acao = isset($_GET['acao']) ? $_GET['acao'] : null;
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($acao === 'adicionar' && $id && isset($produtos[$id])) {
    if (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['quantidade']++;
    } else {
        $_SESSION['carrinho'][$id] = [
            'nome' => $produtos[$id]['nome'],
            'preco' => $produtos[$id]['preco'],
            'quantidade' => 1,
        ];
    }
    header('Location: carrinho.php');
    exit;
}

if ($acao === 'remover' && $id && isset($_SESSION['carrinho'][$id])) {
    unset($_SESSION['carrinho'][$id]);
    header('Location: carrinho.php');
    exit;
}

if ($acao === 'atualizar' && !empty($_POST['quantidade'])) {
    foreach ($_POST['quantidade'] as $produtoId => $qtd) {
        $produtoId = (int) $produtoId;
        $qtd = (int) $qtd;
        if ($qtd <= 0) {
            unset($_SESSION['carrinho'][$produtoId]);
        } elseif (isset($_SESSION['carrinho'][$produtoId])) {
            $_SESSION['carrinho'][$produtoId]['quantidade'] = $qtd;
        }
    }
    header('Location: carrinho.php');
    exit;
}

$carrinho = $_SESSION['carrinho'];

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Carrinho | Clínica Veterinária Vida Animal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="logo-area">
        <span class="logo-icone">🐾</span>
        <div>
            <h1>Carrinho</h1>
            <p>Revise seu pedido antes de finalizar</p>
        </div>
    </div>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="produtos.php">Loja</a>
        <a href="carrinho.php" class="ativo">Carrinho</a>
        <?php if(isset($_SESSION['usuario'])): ?>
            <a href="dashboard.php">Painel</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<section class="carrinho">
    <h2>Seu carrinho</h2>

    <?php if (empty($carrinho)): ?>
        <p>Seu carrinho está vazio.</p>
        <a href="produtos.php" class="btn-principal">Ver produtos</a>
    <?php else: ?>
        <form method="post" action="carrinho.php?acao=atualizar">
            <table class="tabela-carrinho">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $total = 0;
                    foreach ($carrinho as $produtoId => $item):
                        $subtotal = $item['preco'] * $item['quantidade'];
                        $total += $subtotal;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['nome']); ?></td>
                        <td>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                        <td>
                            <input type="number" name="quantidade[<?php echo $produtoId; ?>]" value="<?php echo (int)$item['quantidade']; ?>" min="0">
                        </td>
                        <td>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                        <td>
                            <a href="carrinho.php?acao=remover&id=<?php echo $produtoId; ?>" class="link-remover">Remover</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="texto-direita"><strong>Total</strong></td>
                        <td colspan="2"><strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong></td>
                    </tr>
                </tfoot>
            </table>

            <div class="acoes-carrinho">
                <button type="submit" class="btn-secundario">Atualizar quantidades</button>
                <a href="checkout.php" class="btn-principal">Ir para checkout</a>
            </div>
        </form>
    <?php endif; ?>
</section>

</body>
</html>

