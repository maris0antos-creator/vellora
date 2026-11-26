
<?php
session_start();
require_once "config/conexao.php";

// Verificar se o usuário está logado

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$mensagem = "";
$sucesso = false;
$numeroPedido = 0;
$itens = [];
$total = 0;
$estoqueValido = true;

if (empty($_SESSION['token_checkout'])) {
    $_SESSION['token_checkout'] = bin2hex(random_bytes(32));
}

// Verificar o carrinho

if (empty($_SESSION['carrinho'])) {
    header("Location: carrinho.php");
    exit;
}

// Buscar os produtos

foreach ($_SESSION['carrinho'] as $id => $quantidade) {

    $consulta = $conexao->prepare(
        "SELECT * FROM produtos WHERE id = ?"
    );

    $consulta->execute([$id]);
    $produto = $consulta->fetch();

    if ($produto && $quantidade > 0) {

        $produto['quantidade'] = $quantidade;

        $produto['subtotal'] =
            $produto['preco'] * $quantidade;

        $total += $produto['subtotal'];

        if ($quantidade > $produto['estoque']) {
            $estoqueValido = false;
        }

        $itens[] = $produto;

    } else {

        $estoqueValido = false;

    }
}

// Confirmar a compra

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pagamento = $_POST['pagamento'] ?? '';

    $formasPermitidas = [
        'PIX',
        'Boleto',
        'Cartão'
    ];

    if (!hash_equals(
        $_SESSION['token_checkout'],
        $_POST['token'] ?? ''
    )) {

        $mensagem = "Solicitação inválida. Tente novamente.";

    } elseif (!in_array($pagamento, $formasPermitidas, true)) {

        $mensagem = "Selecione uma forma de pagamento.";

    } elseif (!$estoqueValido || empty($itens)) {

        $mensagem = "Verifique os produtos do carrinho.";

    } else {

        try {

            // Iniciar transação

            $conexao->beginTransaction();

            $totalFinal = 0;
            $produtosPedido = [];

            // Conferir novamente o estoque

            foreach ($_SESSION['carrinho'] as $id => $quantidade) {

                $consulta = $conexao->prepare(
                    "SELECT * FROM produtos
                     WHERE id = ? FOR UPDATE"
                );

                $consulta->execute([$id]);

                $produto = $consulta->fetch();

                if (
                    !$produto ||
                    $quantidade <= 0 ||
                    $quantidade > $produto['estoque']
                ) {

                    throw new Exception(
                        "Estoque insuficiente para concluir a compra."
                    );

                }

                $produto['quantidade'] = $quantidade;

                $totalFinal +=
                    $produto['preco'] * $quantidade;

                $produtosPedido[] = $produto;
            }

            // Registrar o pedido

            $consulta = $conexao->prepare(
                "INSERT INTO pedidos
                 (usuario_id, forma_pagamento, total)
                 VALUES (?, ?, ?)"
            );

            $consulta->execute([
                $_SESSION['usuario_id'],
                $pagamento,
                $totalFinal
            ]);

            $numeroPedido = $conexao->lastInsertId();

            // Registrar os itens e atualizar o estoque

            foreach ($produtosPedido as $produto) {

                $consulta = $conexao->prepare(
                    "INSERT INTO itens_pedido
                     (pedido_id, produto_id,
                      quantidade, preco_unitario)
                     VALUES (?, ?, ?, ?)"
                );

                $consulta->execute([
                    $numeroPedido,
                    $produto['id'],
                    $produto['quantidade'],
                    $produto['preco']
                ]);

                $consulta = $conexao->prepare(
                    "UPDATE produtos
                     SET estoque = estoque - ?
                     WHERE id = ?"
                );

                $consulta->execute([
                    $produto['quantidade'],
                    $produto['id']
                ]);
            }

            // Confirmar a transação

            $conexao->commit();

            $_SESSION['carrinho'] = [];

            unset($_SESSION['token_checkout']);

            $sucesso = true;
            $total = $totalFinal;

        } catch (Exception $e) {

            // Desfazer a transação em caso de erro

            if ($conexao->inTransaction()) {
                $conexao->rollBack();
            }

            $mensagem =
                "Não foi possível concluir o pedido. Confira o estoque e tente novamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Finalizar compra | Vellora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<header class="cabecalho">
    <?php if (isset($_SESSION['usuario_id'])): ?>

    <div class="saudacao-usuario">
        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>
    </div>

<?php endif; ?>

    <a href="index.php" class="marca">VELLORA</a>

    <p class="submarca">PERFUMARIA</p>

    <nav class="menu">

        <a href="index.php">Início</a>

        

        <a href="carrinho.php">Carrinho</a>

        <a href="logout.php">Sair</a>

    </nav>

</header>

<main class="container py-5">

    <?php if ($sucesso): ?>

        <div class="caixa-conteudo pedido-sucesso">

            <div class="simbolo-sucesso">✓</div>

            <h1 class="titulo-secao">
                Pedido realizado com sucesso!
            </h1>

            <p>
                Obrigado por escolher a Vellora,
                <?= htmlspecialchars($_SESSION['usuario_nome']) ?>!
            </p>

            <p>
                Número do pedido:
                <strong>#<?= $numeroPedido ?></strong>
            </p>

            <p>
                Forma de pagamento:
                <strong>
                    <?= htmlspecialchars($pagamento) ?>
                </strong>
            </p>

            <p class="total-carrinho">

                R$ <?= number_format($total, 2, ',', '.') ?>

            </p>

            <p class="text-muted">
                Esta compra é uma simulação acadêmica.
                Nenhuma cobrança real foi realizada.
            </p>

            <a href="index.php" class="btn btn-vellora">
                Voltar à loja
            </a>

        </div>

    <?php else: ?>

        <h1 class="titulo-secao">Finalizar compra</h1>

        <?php if ($mensagem !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($mensagem) ?>
            </div>

        <?php endif; ?>

        <div class="caixa-conteudo checkout">

            <h3 class="titulo-checkout">
                Resumo do pedido
            </h3>

            <?php foreach ($itens as $item): ?>

                <div class="item-checkout">

                    <img
                        src="fotos/<?= htmlspecialchars($item['imagem']) ?>"
                        class="foto-carrinho"
                        alt="<?= htmlspecialchars($item['nome']) ?>"
                    >

                    <div class="flex-grow-1">

                        <strong>
                            <?= htmlspecialchars($item['nome']) ?>
                        </strong>

                        <p class="text-muted mb-0">

                            Quantidade:
                            <?= $item['quantidade'] ?>

                        </p>

                    </div>

                    <strong class="subtotal">

                        R$ <?= number_format(
                            $item['subtotal'], 2, ',', '.'
                        ) ?>

                    </strong>

                </div>

            <?php endforeach; ?>

            <hr>

            <h3 class="titulo-checkout">
                Forma de pagamento
            </h3>

            <form method="POST" id="formPagamento">

                <input type="hidden"
                       name="token"
                       value="<?= htmlspecialchars($_SESSION['token_checkout']) ?>">

                <label class="opcao-pagamento">

                    <input type="radio"
                           name="pagamento"
                           value="PIX"
                           required>

                    PIX

                </label>

                <label class="opcao-pagamento">

                    <input type="radio"
                           name="pagamento"
                           value="Boleto"
                           required>

                    Boleto bancário

                </label>

                <label class="opcao-pagamento">

                    <input type="radio"
                           name="pagamento"
                           value="Cartão"
                           required>

                    Cartão

                </label>

                <div class="aviso-pagamento"
                     id="avisoPagamento">

                    Selecione uma forma de pagamento.
                    Nenhuma cobrança real será realizada.

                </div>

                <div class="resumo-carrinho">

                    <h4>Total do pedido</h4>

                    <p class="total-carrinho">

                        R$ <?= number_format(
                            $total, 2, ',', '.'
                        ) ?>

                    </p>

                    <?php if ($estoqueValido && !empty($itens)): ?>

                        <button type="submit"
                                class="btn btn-vellora w-100">

                            Confirmar pedido

                        </button>

                    <?php else: ?>

                        <p class="text-danger">
                            Existem produtos indisponíveis.
                            Volte ao carrinho.
                        </p>

                        <button class="btn btn-secondary w-100"
                                disabled>

                            Confirmar pedido

                        </button>

                    <?php endif; ?>

                </div>

            </form>

            <a href="carrinho.php" class="link-voltar">
                ← Voltar ao carrinho
            </a>

        </div>

    <?php endif; ?>

</main>

<footer class="rodape">

    <p>© 2026 Vellora Perfumaria</p>

    <p>Projeto acadêmico — Senac</p>

</footer>

<script src="assets/script.js"></script>

</body>
</html>
