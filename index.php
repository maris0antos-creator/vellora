
<?php
session_start();
require_once "config/conexao.php";

$busca = trim($_GET['busca'] ?? '');
$categoria = (int) ($_GET['categoria'] ?? 0);

$categorias = $conexao->query(
    "SELECT * FROM categorias ORDER BY id"
)->fetchAll();

$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        INNER JOIN categorias
        ON produtos.categoria_id = categorias.id
        WHERE 1=1";

$parametros = [];

if ($busca !== '') {
    $sql .= " AND produtos.nome LIKE ?";
    $parametros[] = "%$busca%";
}

if ($categoria > 0) {
    $sql .= " AND produtos.categoria_id = ?";
    $parametros[] = $categoria;
}

$sql .= " ORDER BY produtos.id";

$consulta = $conexao->prepare($sql);
$consulta->execute($parametros);
$produtos = $consulta->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Vellora | Perfumaria</title>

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

<section class="banner">
    <h1>Fragrâncias que marcam momentos.</h1>
    <p>Descubra o perfume que combina com você.</p>
</section>

<main class="container py-5">

    <form method="GET" class="row g-3 mb-5">

        <div class="col-md-6">
            <input type="text"
                   name="busca"
                   class="form-control"
                   placeholder="Buscar perfume..."
                   value="<?= htmlspecialchars($busca) ?>">
        </div>

        <div class="col-md-4">
            <select name="categoria" class="form-select">

                <option value="0">
                    Todas as categorias
                </option>

                <?php foreach ($categorias as $cat): ?>

                    <option value="<?= $cat['id'] ?>"
                        <?= $categoria == $cat['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($cat['nome']) ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="col-md-2">
            <button type="submit"
                    class="btn btn-vellora w-100">
                Buscar
            </button>
        </div>

    </form>

    <h2 class="titulo-secao">
        Nossos perfumes
    </h2>

    <div class="row g-4">

        <?php if (empty($produtos)): ?>

            <p class="text-center">
                Nenhum perfume encontrado.
            </p>

        <?php endif; ?>

        <?php foreach ($produtos as $produto): ?>

            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card produto-card h-100">

                    <img
                        src="fotos/<?= htmlspecialchars($produto['imagem']) ?>"
                        class="card-img-top produto-imagem"
                        alt="<?= htmlspecialchars($produto['nome']) ?>"
                    >

                    <div class="card-body d-flex flex-column">

                        <span class="categoria-produto">
                            <?= htmlspecialchars($produto['categoria']) ?>
                        </span>

                        <h5 class="nome-produto">
                            <?= htmlspecialchars($produto['nome']) ?>
                        </h5>

                        <p class="preco">
                            R$ <?= number_format(
                                $produto['preco'], 2, ',', '.'
                            ) ?>
                        </p>

                        <p class="estoque">
                            <?php if ($produto['estoque'] > 0): ?>
                                Disponível em estoque
                            <?php else: ?>
                                Produto indisponível
                            <?php endif; ?>
                        </p>

                        <a href="produto.php?id=<?= $produto['id'] ?>"
                           class="btn btn-vellora mt-auto">

                            Ver detalhes

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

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
