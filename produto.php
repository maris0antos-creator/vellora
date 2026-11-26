
<?php
session_start();
require_once "config/conexao.php";

$id = (int) ($_GET['id'] ?? 0);

$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        INNER JOIN categorias
        ON produtos.categoria_id = categorias.id
        WHERE produtos.id = ?";

$consulta = $conexao->prepare($sql);
$consulta->execute([$id]);
$produto = $consulta->fetch();

if (!$produto) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($produto['nome']) ?> | Vellora
    </title>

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

    <a href="index.php" class="marca">
        VELLORA
    </a>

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

    <div class="caixa-conteudo">

        <div class="row align-items-center g-5">

            <div class="col-md-6">

                <img
                    src="fotos/<?= htmlspecialchars($produto['imagem']) ?>"
                    class="imagem-detalhes"
                    alt="<?= htmlspecialchars($produto['nome']) ?>"
                >

            </div>

            <div class="col-md-6">

                <p class="categoria-produto">
                    <?= htmlspecialchars($produto['categoria']) ?>
                </p>

                <h1 class="titulo-produto">
                    <?= htmlspecialchars($produto['nome']) ?>
                </h1>

                <p class="descricao-produto">
                    <?= htmlspecialchars($produto['descricao']) ?>
                </p>

                <p class="preco-detalhes">

                    R$ <?= number_format(
                        $produto['preco'], 2, ',', '.'
                    ) ?>

                </p>

                <?php if ($produto['estoque'] > 0): ?>

                    <p class="estoque">
                        <?= $produto['estoque'] ?> unidades em estoque
                    </p>

                    <form action="carrinho.php" method="POST">

                        <input type="hidden"
                               name="produto_id"
                               value="<?= $produto['id'] ?>">

                        <div class="mb-3">

                            <label for="quantidade"
                                   class="form-label">
                                Quantidade:
                            </label>

                            <input type="number"
                                   id="quantidade"
                                   name="quantidade"
                                   class="form-control quantidade"
                                   value="1"
                                   min="1"
                                   max="<?= $produto['estoque'] ?>"
                                   required>

                        </div>

                        <button type="submit"
                                name="adicionar"
                                class="btn btn-vellora w-100">

                            Adicionar ao carrinho

                        </button>

                    </form>

                <?php else: ?>

                    <p class="text-danger">
                        Produto indisponível no momento.
                    </p>

                    <button class="btn btn-secondary w-100"
                            disabled>
                        Sem estoque
                    </button>

                <?php endif; ?>

                <a href="index.php" class="link-voltar">
                    ← Voltar à vitrine
                </a>

            </div>

        </div>

    </div>

</main>

<footer class="rodape">
    <p>© 2026 Vellora Perfumaria</p>
    <p>Projeto acadêmico — Senac</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/script.js"></script>

</body>
</html>
