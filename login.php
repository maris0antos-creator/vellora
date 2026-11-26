
<?php
session_start();
require_once "config/conexao.php";

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $consulta = $conexao->prepare(
        "SELECT * FROM usuarios WHERE email = ?"
    );

    $consulta->execute([$email]);

    $usuario = $consulta->fetch();

    if ($usuario && password_verify(
        $senha, $usuario['senha']
    )) {

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        if ($usuario['tipo'] === 'admin') {

            header("Location: admin/index.php");

        } else {

            header("Location: index.php");

        }

        exit;

    } else {

        $mensagem = "E-mail ou senha incorretos.";

    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Vellora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<header class="cabecalho">

    <a href="index.php" class="marca">VELLORA</a>

    <p class="submarca">PERFUMARIA</p>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="cadastro.php">Cadastrar</a>
        <a href="carrinho.php">Carrinho</a>
    </nav>

</header>

<main class="container">

    <div class="caixa-formulario">

        <h2 class="titulo-secao">Bem-vindo à Vellora</h2>

        <p class="text-center mb-4">
            Entre para acessar sua conta.
        </p>

        <?php if (($_GET['cadastro'] ?? '') === 'sucesso'): ?>

            <div class="alert alert-success">
                Cadastro realizado com sucesso!
            </div>

        <?php endif; ?>

        <?php if ($mensagem !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($mensagem) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">E-mail</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">Senha</label>

                <input type="password"
                       name="senha"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-vellora w-100">
                Entrar
            </button>

        </form>

        <p class="text-center mt-4">
            Ainda não possui uma conta?

            <a href="cadastro.php" class="link-vellora">
                Cadastre-se
            </a>
        </p>

    </div>

</main>

<footer class="rodape">
    <p>© 2026 Vellora Perfumaria</p>
    <p>Projeto acadêmico — Senac</p>
</footer>

<script src="assets/script.js"></script>

</body>
</html>
