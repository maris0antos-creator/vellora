
<?php
session_start();
require_once "../config/conexao.php";

if (
    !isset($_SESSION['usuario_id']) ||
    ($_SESSION['usuario_tipo'] ?? '') !== 'admin'
) {
    header("Location: ../login.php");
    exit;
}

$pedidos = $conexao->query(
    "SELECT pedidos.*,
            usuarios.nome AS cliente,
            usuarios.email
     FROM pedidos
     INNER JOIN usuarios
     ON pedidos.usuario_id = usuarios.id
     ORDER BY pedidos.id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pedidos | Vellora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<header class="cabecalho">

    <a href="index.php" class="marca">VELLORA</a>

    <p class="submarca">PAINEL ADMINISTRATIVO</p>

    <nav class="menu">

        <a href="index.php">Painel</a>

        <a href="produtos.php">Produtos</a>

        <a href="pedidos.php">Pedidos</a>

        <a href="../index.php">Ver loja</a>

        <a href="../logout.php">Sair</a>

    </nav>

</header>

<main class="container py-5">

    <h1 class="titulo-secao">
        Pedidos realizados
    </h1>

    <?php if (empty($pedidos)): ?>

        <div class="caixa-conteudo text-center">

            <h4>Nenhum pedido registrado.</h4>

            <p>
                As compras realizadas aparecerão aqui.
            </p>

        </div>

    <?php endif; ?>

    <?php foreach ($pedidos as $pedido): ?>

        <?php

        $consulta = $conexao->prepare(
            "SELECT itens_pedido.*,
                    produtos.nome,
                    produtos.imagem
             FROM itens_pedido
             INNER JOIN produtos
             ON itens_pedido.produto_id = produtos.id
             WHERE itens_pedido.pedido_id = ?"
        );

        $consulta->execute([$pedido['id']]);

        $itens = $consulta->fetchAll();

        ?>

        <div class="caixa-conteudo mb-4">

            <div class="pedido-cabecalho">

                <h3>
                    Pedido #<?= $pedido['id'] ?>
                </h3>

                <span>

                    <?= date(
                        'd/m/Y H:i',
                        strtotime($pedido['data_pedido'])
                    ) ?>

                </span>

            </div>

            <div class="row mb-3">

                <div class="col-md-6">

                    <p>

                        <strong>Cliente:</strong>

                        <?= htmlspecialchars($pedido['cliente']) ?>

                    </p>

                    <p>

                        <strong>E-mail:</strong>

                        <?= htmlspecialchars($pedido['email']) ?>

                    </p>

                </div>

                <div class="col-md-6">

                    <p>

                        <strong>Pagamento:</strong>

                        <?= htmlspecialchars($pedido['forma_pagamento']) ?>

                    </p>

                    <p>

                        <strong>Tipo:</strong>

                        Compra simulada

                    </p>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table tabela-admin">

                    <thead>

                        <tr>

                            <th>Perfume</th>
                            <th>Quantidade</th>
                            <th>Preço unitário</th>
                            <th>Subtotal</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($itens as $item): ?>

                            <tr>

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <img
                                            src="../fotos/<?= htmlspecialchars($item['imagem']) ?>"
                                            class="foto-admin"
                                            alt="<?= htmlspecialchars($item['nome']) ?>"
                                        >

                                        <?= htmlspecialchars($item['nome']) ?>

                                    </div>

                                </td>

                                <td>

                                    <?= $item['quantidade'] ?>

                                </td>

                                <td>

                                    R$ <?= number_format(
                                        $item['preco_unitario'],
                                        2, ',', '.'
                                    ) ?>

                                </td>

                                <td>

                                    R$ <?= number_format(
                                        $item['preco_unitario'] *
                                        $item['quantidade'],
                                        2, ',', '.'
                                    ) ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="resumo-carrinho">

                <h4>Total do pedido</h4>

                <p class="total-carrinho">

                    R$ <?= number_format(
                        $pedido['total'], 2, ',', '.'
                    ) ?>

                </p>

            </div>

        </div>

    <?php endforeach; ?>

</main>

<footer class="rodape">

    <p>© 2026 Vellora Perfumaria</p>

    <p>Área administrativa</p>

</footer>

</body>
</html>
