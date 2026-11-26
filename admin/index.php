
<?php
session_start();
require_once "../config/conexao.php";

// Proteger a área administrativa

if (
    !isset($_SESSION['usuario_id']) ||
    ($_SESSION['usuario_tipo'] ?? '') !== 'admin'
) {
    header("Location: ../login.php");
    exit;
}

$totalProdutos = $conexao->query(
    "SELECT COUNT(*) FROM produtos"
)->fetchColumn();

$totalClientes = $conexao->query(
    "SELECT COUNT(*) FROM usuarios
     WHERE tipo = 'cliente'"
)->fetchColumn();

$totalPedidos = $conexao->query(
    "SELECT COUNT(*) FROM pedidos"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administração | Vellora</title>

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
        Painel de administração
    </h1>

    <p class="text-center mb-5">

        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>!
        Gerencie sua perfumaria.

    </p>

    <div class="row g-4 mb-5">

        <div class="col-md-4">

            <div class="card-admin">

                <h5>Produtos cadastrados</h5>

                <p><?= $totalProdutos ?></p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-admin">

                <h5>Clientes cadastrados</h5>

                <p><?= $totalClientes ?></p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-admin">

                <h5>Pedidos realizados</h5>

                <p><?= $totalPedidos ?></p>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="caixa-conteudo h-100">

                <h3 class="titulo-checkout">
                    Gerenciar perfumes
                </h3>

                <p>
                    Cadastre, edite e exclua produtos.
                    Atualize os preços e o estoque.
                </p>

                <a href="produtos.php"
                   class="btn btn-vellora">

                    Gerenciar produtos

                </a>

            </div>

        </div>

        <div class="col-md-6">

            <div class="caixa-conteudo h-100">

                <h3 class="titulo-checkout">
                    Pedidos realizados
                </h3>

                <p>
                    Acompanhe as compras realizadas
                    pelos clientes da Vellora.
                </p>

                <a href="pedidos.php"
                   class="btn btn-vellora">

                    Visualizar pedidos

                </a>

            </div>

        </div>

    </div>

</main>

<footer class="rodape">

    <p>© 2026 Vellora Perfumaria</p>

    <p>Área administrativa</p>

</footer>

</body>
</html>
