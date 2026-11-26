
<?php
session_start();
require_once "config/conexao.php";

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $mensagem = "Preencha os dados corretamente.";

    } elseif (strlen($senha) < 6) {

        $mensagem = "A senha deve ter pelo menos 6 caracteres.";

    } elseif ($senha !== $confirmar) {

        $mensagem = "As senhas não coincidem.";

    } else {

        $consulta = $conexao->prepare(
            "SELECT id FROM usuarios WHERE email = ?"
        );

        $consulta->execute([$email]);

        if ($consulta->fetch()) {

            $mensagem = "Este e-mail já está cadastrado.";

        } else {

            $senhaHash = password_hash(
                $senha, PASSWORD_DEFAULT
            );

            $consulta = $conexao->prepare(
                "INSERT INTO usuarios (nome, email, senha, tipo)
                 VALUES (?, ?, ?, 'cliente')"
            );

            $consulta->execute([
                $nome, $email, $senhaHash
            ]);

            header("Location: login.php?cadastro=sucesso");
            exit;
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

    <title>Cadastro | Vellora</title>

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
        <a href="login.php">Entrar</a>
        <a href="carrinho.php">Carrinho</a>
    </nav>

</header>

<main class="container">

    <div class="caixa-formulario">

        <h2 class="titulo-secao">Crie sua conta</h2>

        <p class="text-center mb-4">
            Faça parte da Vellora.
        </p>

        <?php if ($mensagem !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($mensagem) ?>
            </div>

        <?php endif; ?>

        <form method="POST" id="formCadastro">

            <div class="mb-3">
                <label class="form-label">Nome completo</label>

                <input type="text"
                       name="nome"
                       class="form-control"
                       maxlength="100"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">E-mail</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       maxlength="150"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>

                <input type="password"
                       name="senha"
                       id="senha"
                       class="form-control"
                       minlength="6"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirmar senha</label>

                <input type="password"
                       name="confirmar"
                       id="confirmar"
                       class="form-control"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-vellora w-100">
                Criar conta
            </button>

        </form>

        <p class="text-center mt-4">
            Já possui uma conta?
            <a href="login.php" class="link-vellora">
                Entre aqui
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
