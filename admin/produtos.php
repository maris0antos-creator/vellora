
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

$mensagem = "";
$tipoMensagem = "success";

if (empty($_SESSION['token_admin'])) {
    $_SESSION['token_admin'] = bin2hex(random_bytes(32));
}

$categorias = $conexao->query(
    "SELECT * FROM categorias ORDER BY id"
)->fetchAll();

// Cadastrar, editar ou excluir produtos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['token_admin'],
        $_POST['token'] ?? ''
    )) {
        die("Solicitação inválida.");
    }

    try {

        if (isset($_POST['salvar'])) {

            $id = (int) ($_POST['id'] ?? 0);
            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $categoria = (int) ($_POST['categoria_id'] ?? 0);

            $preco = filter_var(
                $_POST['preco'] ?? '',
                FILTER_VALIDATE_FLOAT
            );

            $estoque = filter_var(
                $_POST['estoque'] ?? '',
                FILTER_VALIDATE_INT
            );

            $imagem = trim($_POST['imagem'] ?? '');

            if (
                $nome === '' ||
                $descricao === '' ||
                $categoria <= 0 ||
                $preco === false ||
                $preco <= 0 ||
                $estoque === false ||
                $estoque < 0 ||
                !preg_match(
                    '/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i',
                    $imagem
                )
            ) {
                throw new Exception(
                    "Preencha todos os campos corretamente."
                );
            }

            if (!is_file(__DIR__ . '/../fotos/' . $imagem)) {

                throw new Exception(
                    "A imagem informada não existe na pasta fotos."
                );

            }

            if ($id > 0) {

                $consulta = $conexao->prepare(
                    "UPDATE produtos
                     SET nome = ?,
                         descricao = ?,
                         categoria_id = ?,
                         preco = ?,
                         estoque = ?,
                         imagem = ?
                     WHERE id = ?"
                );

                $consulta->execute([
                    $nome,
                    $descricao,
                    $categoria,
                    $preco,
                    $estoque,
                    $imagem,
                    $id
                ]);

                $mensagem = "Produto atualizado com sucesso!";

            } else {

                $consulta = $conexao->prepare(
                    "INSERT INTO produtos
                     (nome, descricao, categoria_id,
                      preco, estoque, imagem)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );

                $consulta->execute([
                    $nome,
                    $descricao,
                    $categoria,
                    $preco,
                    $estoque,
                    $imagem
                ]);

                $mensagem = "Produto cadastrado com sucesso!";

            }

        }

        if (isset($_POST['excluir'])) {

            $id = (int) ($_POST['id'] ?? 0);

            $consulta = $conexao->prepare(
                "SELECT COUNT(*) FROM itens_pedido
                 WHERE produto_id = ?"
            );

            $consulta->execute([$id]);

            if ($consulta->fetchColumn() > 0) {

                throw new Exception(
                    "Este produto possui vendas registradas e não pode ser excluído."
                );

            }

            $consulta = $conexao->prepare(
                "DELETE FROM produtos WHERE id = ?"
            );

            $consulta->execute([$id]);

            $mensagem = "Produto excluído com sucesso!";
        }

        $_SESSION['mensagem_admin'] = $mensagem;

        header("Location: produtos.php");
        exit;

    } catch (PDOException $e) {

        $mensagem = "Não foi possível realizar a operação.";
        $tipoMensagem = "danger";

    } catch (Exception $e) {

        $mensagem = $e->getMessage();
        $tipoMensagem = "danger";

    }
}

if (isset($_SESSION['mensagem_admin'])) {

    $mensagem = $_SESSION['mensagem_admin'];

    unset($_SESSION['mensagem_admin']);

}

// Buscar produto para edição

$editar = null;

if (isset($_GET['editar'])) {

    $id = (int) $_GET['editar'];

    $consulta = $conexao->prepare(
        "SELECT * FROM produtos WHERE id = ?"
    );

    $consulta->execute([$id]);

    $editar = $consulta->fetch();
}

// Listar produtos

$produtos = $conexao->query(
    "SELECT produtos.*, categorias.nome AS categoria
     FROM produtos
     INNER JOIN categorias
     ON produtos.categoria_id = categorias.id
     ORDER BY produtos.id"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gerenciar produtos | Vellora</title>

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
        Gerenciamento de produtos
    </h1>

    <?php if ($mensagem !== ''): ?>

        <div class="alert alert-<?= $tipoMensagem ?>">

            <?= htmlspecialchars($mensagem) ?>

        </div>

    <?php endif; ?>

    <div class="caixa-conteudo mb-5">

        <h3 class="titulo-checkout">

            <?= $editar ? 'Editar perfume' : 'Cadastrar perfume' ?>

        </h3>

        <form method="POST">

            <input type="hidden"
                   name="token"
                   value="<?= htmlspecialchars($_SESSION['token_admin']) ?>">

            <input type="hidden"
                   name="id"
                   value="<?= $editar['id'] ?? 0 ?>">

            <div class="row g-3">

                <div class="col-md-8">

                    <label class="form-label">
                        Nome do perfume
                    </label>

                    <input type="text"
                           name="nome"
                           class="form-control"
                           maxlength="150"
                           value="<?= htmlspecialchars($editar['nome'] ?? '') ?>"
                           required>

                </div>

                <div class="col-md-4">

                    <label class="form-label">
                        Categoria
                    </label>

                    <select name="categoria_id"
                            class="form-select"
                            required>

                        <option value="">
                            Selecione
                        </option>

                        <?php foreach ($categorias as $cat): ?>

                            <option value="<?= $cat['id'] ?>"
                                <?= ($editar['categoria_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($cat['nome']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-12">

                    <label class="form-label">
                        Descrição
                    </label>

                    <textarea name="descricao"
                              class="form-control"
                              rows="4"
                              required><?= htmlspecialchars($editar['descricao'] ?? '') ?></textarea>

                </div>

                <div class="col-md-4">

                    <label class="form-label">
                        Preço
                    </label>

                    <input type="number"
                           name="preco"
                           class="form-control"
                           min="0.01"
                           step="0.01"
                           value="<?= $editar['preco'] ?? '' ?>"
                           required>

                </div>

                <div class="col-md-4">

                    <label class="form-label">
                        Estoque
                    </label>

                    <input type="number"
                           name="estoque"
                           class="form-control"
                           min="0"
                           value="<?= $editar['estoque'] ?? '' ?>"
                           required>

                </div>

                <div class="col-md-4">

                    <label class="form-label">
                        Nome da imagem
                    </label>

                    <input type="text"
                           name="imagem"
                           class="form-control"
                           placeholder="perfume.jpg"
                           value="<?= htmlspecialchars($editar['imagem'] ?? '') ?>"
                           required>

                    <small class="text-muted">
                        A imagem deve estar na pasta fotos.
                    </small>

                </div>

                <div class="col-12">

                    <button type="submit"
                            name="salvar"
                            class="btn btn-vellora">

                        <?= $editar ? 'Salvar alterações' : 'Cadastrar produto' ?>

                    </button>

                    <?php if ($editar): ?>

                        <a href="produtos.php"
                           class="btn btn-outline-secondary">

                            Cancelar

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </form>

    </div>

    <div class="caixa-conteudo">

        <h3 class="titulo-checkout">
            Perfumes cadastrados
        </h3>

        <div class="table-responsive">

            <table class="table tabela-admin">

                <thead>

                    <tr>

                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Ações</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($produtos as $produto): ?>

                        <tr>

                            <td>

                                <img
                                    src="../fotos/<?= htmlspecialchars($produto['imagem']) ?>"
                                    class="foto-admin"
                                    alt="<?= htmlspecialchars($produto['nome']) ?>"
                                >

                            </td>

                            <td>

                                <?= htmlspecialchars($produto['nome']) ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($produto['categoria']) ?>

                            </td>

                            <td>

                                R$ <?= number_format(
                                    $produto['preco'], 2, ',', '.'
                                ) ?>

                            </td>

                            <td>

                                <?= $produto['estoque'] ?>

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="?editar=<?= $produto['id'] ?>"
                                       class="btn btn-outline-secondary btn-sm">

                                        Editar

                                    </a>

                                    <form method="POST"
                                          class="form-excluir">

                                        <input type="hidden"
                                               name="token"
                                               value="<?= htmlspecialchars($_SESSION['token_admin']) ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= $produto['id'] ?>">

                                        <button type="submit"
                                                name="excluir"
                                                class="btn btn-outline-danger btn-sm">

                                            Excluir

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>

<footer class="rodape">

    <p>© 2026 Vellora Perfumaria</p>

    <p>Área administrativa</p>

</footer>

<script src="../assets/script.js"></script>

</body>
</html>
