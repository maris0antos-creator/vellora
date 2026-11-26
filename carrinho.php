
<?php
session_start();
require_once "config/conexao.php";

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$mensagem = "";

// Adicionar produto

if (isset($_POST['adicionar'])) {

    $id = (int) ($_POST['produto_id'] ?? 0);
    $quantidade = (int) ($_POST['quantidade'] ?? 0);

    $consulta = $conexao->prepare(
        "SELECT * FROM produtos WHERE id = ?"
    );

    $consulta->execute([$id]);
    $produto = $consulta->fetch();

    if ($produto && $quantidade > 0) {

        $quantidadeAtual =
            $_SESSION['carrinho'][$id] ?? 0;

        $novaQuantidade =
            $quantidadeAtual + $quantidade;

        if ($novaQuantidade <= $produto['estoque']) {

            $_SESSION['carrinho'][$id] =
                $novaQuantidade;

            header("Location: carrinho.php?adicionado=1");
            exit;

        } else {

            $mensagem = "Quantidade superior ao estoque disponível.";

        }

    } else {

        $mensagem = "Produto ou quantidade inválida.";

    }
}

// Atualizar quantidade

if (isset($_POST['atualizar'])) {

    $id = (int) ($_POST['produto_id'] ?? 0);
    $quantidade = (int) ($_POST['quantidade'] ?? 0);

    $consulta = $conexao->prepare(
        "SELECT estoque FROM produtos WHERE id = ?"
    );

    $consulta->execute([$id]);
    $produto = $consulta->fetch();

    if (
        isset($_SESSION['carrinho'][$id]) &&
        $produto &&
        $quantidade > 0 &&
        $quantidade <= $produto['estoque']
    ) {

        $_SESSION['carrinho'][$id] = $quantidade;

        header("Location: carrinho.php");
        exit;

    } else {

        $mensagem = "Quantidade indisponível em estoque.";

    }
}

// Remover produto

if (isset($_POST['remover'])) {

    $id = (int) ($_POST['produto_id'] ?? 0);

    unset($_SESSION['carrinho'][$id]);

    header("Location: carrinho.php");
    exit;
}

// Consultar os produtos do carrinho

$itens = [];
$total = 0;
$estoqueValido = true;

foreach ($_SESSION['carrinho'] as $id => $quantidade) {

    $consulta = $conexao->prepare(
        "SELECT * FROM produtos WHERE id = ?"
    );

    $consulta->execute([$id]);
    $produto = $consulta->fetch();

    if ($produto) {

        $produto['quantidade'] = $quantidade;

        $produto['subtotal'] =
            $produto['preco'] * $quantidade;

        $total += $produto['subtotal'];

        if ($quantidade > $produto['estoque']) {
            $estoqueValido = false;
        }

        $itens[] = $produto;

    } else {

        unset($_SESSION['carrinho'][$id]);

    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Carrinho | Vellora</title>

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

        <?php if (isset($_SESSION['usuario_id'])): ?>

           

            <?php if ($_SESSION['usuario_tipo'] === 'admin'): ?>
                <a href="admin/index.php">Administração</a>
            <?php endif; ?>

            <a href="logout.php">Sair</a>

        <?php else: ?>

            <a href="login.php">Entrar</a>
            <a href="cadastro.php">Cadastrar</a>

        <?php endif; ?>

        <a href="carrinho.php">Carrinho</a>

    </nav>

</header>

<main class="container py-5">

    <h1 class="titulo-secao">Meu carrinho</h1>

    <?php if (isset($_GET['adicionado'])): ?>

        <div class="alert alert-success">
            Perfume adicionado ao carrinho!
        </div>

    <?php endif; ?>

    <?php if ($mensagem !== ''): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($mensagem) ?>
        </div>

    <?php endif; ?>

    <?php if (empty($itens)): ?>

        <div class="caixa-conteudo text-center">

            <h4>Seu carrinho está vazio.</h4>

            <p>Explore nossas fragrâncias.</p>

            <a href="index.php" class="btn btn-vellora">
                Ver perfumes
            </a>

        </div>

    <?php else: ?>

        <div class="caixa-conteudo">

            <div class="table-responsive">

                <table class="table tabela-carrinho">

                    <thead>

                        <tr>
                            <th>Perfume</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Subtotal</th>
                            <th>Ação</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($itens as $item): ?>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <img
                                        src="fotos/<?= htmlspecialchars($item['imagem']) ?>"
                                        class="foto-carrinho"
                                        alt="<?= htmlspecialchars($item['nome']) ?>"
                                    >

                                    <div>

                                        <?= htmlspecialchars($item['nome']) ?>

                                        <?php if ($item['quantidade'] > $item['estoque']): ?>

                                            <small class="text-danger d-block">
                                                Estoque insuficiente
                                            </small>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </td>

                            <td>

                                R$ <?= number_format(
                                    $item['preco'], 2, ',', '.'
                                ) ?>

                            </td>

                            <td>

                                <form method="POST"
                                      class="form-quantidade">

                                    <input type="hidden"
                                           name="produto_id"
                                           value="<?= $item['id'] ?>">

                                    <input type="number"
                                           name="quantidade"
                                           class="form-control"
                                           value="<?= $item['quantidade'] ?>"
                                           min="1"
                                           max="<?= $item['estoque'] ?>"
                                           required>

                                    <button type="submit"
                                            name="atualizar"
                                            class="btn btn-outline-secondary btn-sm">

                                        Atualizar

                                    </button>

                                </form>

                            </td>

                            <td class="subtotal">

                                R$ <?= number_format(
                                    $item['subtotal'], 2, ',', '.'
                                ) ?>

                            </td>

                            <td>

                                <form method="POST"
                                      class="form-remover">

                                    <input type="hidden"
                                           name="produto_id"
                                           value="<?= $item['id'] ?>">

                                    <button type="submit"
                                            name="remover"
                                            class="btn btn-outline-danger btn-sm">

                                        Remover

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="resumo-carrinho">

                <h4>Total da compra</h4>

                <p class="total-carrinho">

                    R$ <?= number_format($total, 2, ',', '.') ?>

                </p>

                <?php if ($estoqueValido): ?>

                    <a href="finalizar.php"
                       class="btn btn-vellora">

                        Finalizar compra

                    </a>

                <?php else: ?>

                    <p class="text-danger">
                        Ajuste as quantidades antes de continuar.
                    </p>

                    <button class="btn btn-secondary" disabled>
                        Finalizar compra
                    </button>

                <?php endif; ?>

            </div>

            <a href="index.php" class="link-voltar">
                ← Continuar comprando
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
