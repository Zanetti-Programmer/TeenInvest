<?php
require __DIR__ . '/View/base.php';
if ($logado) {
    header('Location: menu.php');
    exit;
}
$ultimoEmail = $_SESSION['ultimo_email'] ?? '';
$titulo = 'Entrar';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
</head>

<body>
    <main class="auth-page">
        <div class="card auth-card shadow-lg">
            <div class="card-body">
                <a href="../index.php" class="d-block text-center mb-3">
                    <img src="../Img/Logo/imgTCC_logo6Prt2.png" alt="Teen Invest" class="img-fluid" style="max-height: 72px">
                </a>
                <h1 class="fs-xl fw-semibold text-center mb-0">Entre na sua conta</h1>
                <p class="text-center fg-2 small mb-5">Ainda não tem uma conta? <a href="CriarConta.php">Crie agora</a></p>

                <?php include __DIR__ . '/View/aviso.php'; ?>

                <form name="Login" action="validacoes/logaConta.php" method="POST" class="vstack gap-5">
                    <div>
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($ultimoEmail) ?>" autocomplete="email" required autofocus>
                    </div>
                    <div>
                        <label class="form-label" for="senha">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-lg btn-solid theme-primary w-100" type="submit" name="entrar" value="entrar">Entrar</button>
                </form>
            </div>
        </div>
    </main>
    <script type="module" src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
