<?php
require __DIR__ . '/View/base.php';
if ($logado) {
    header('Location: menu.php');
    exit;
}
$dados = $_SESSION['cadastro'] ?? ['pn' => '', 'un' => '', 'email' => ''];
unset($_SESSION['cadastro']);
$titulo = 'Criar conta';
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
                <h1 class="fs-xl fw-semibold text-center mb-0">Crie sua conta</h1>
                <p class="text-center fg-2 small mb-5">Já possui conta? <a href="Login.php">Entre</a></p>

                <?php include __DIR__ . '/View/aviso.php'; ?>

                <form name="CriarConta" action="validacoes/cadastraConta.php" method="POST" class="vstack gap-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label" for="pn">Nome</label>
                            <input type="text" id="pn" class="form-control" name="PrimeiroNome" maxlength="45" value="<?= e($dados['pn']) ?>" autocomplete="given-name" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="un">Sobrenome</label>
                            <input type="text" id="un" class="form-control" name="UltimoNome" maxlength="45" value="<?= e($dados['un']) ?>" autocomplete="family-name" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" id="email" class="form-control" name="email" maxlength="60" value="<?= e($dados['email']) ?>" autocomplete="email" required>
                    </div>
                    <div>
                        <label class="form-label" for="senha">Senha</label>
                        <input type="password" id="senha" class="form-control" name="senha" minlength="6" autocomplete="new-password" required>
                        <div class="form-text">Pelo menos 6 caracteres.</div>
                    </div>
                    <div>
                        <label class="form-label" for="senhac">Confirme a senha</label>
                        <input type="password" id="senhac" class="form-control" name="senhac" minlength="6" autocomplete="new-password" required>
                    </div>
                    <div class="form-field">
                        <input type="checkbox" id="termos" class="check" name="termos" value="1" required>
                        <label for="termos" class="small">Li e concordo com os <a href="politicas/termos.php" target="_blank">Termos de uso</a></label>
                    </div>
                    <button class="btn btn-lg btn-solid theme-primary w-100" type="submit" name="cadastrar" value="cadastrar">Criar conta</button>
                </form>
            </div>
        </div>
    </main>
    <script type="module" src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Avisa na hora se as senhas não conferem
        const senha = document.getElementById('senha');
        const conf = document.getElementById('senhac');
        const conferir = () => conf.setCustomValidity(conf.value && conf.value !== senha.value ? 'As senhas não são iguais.' : '');
        senha.addEventListener('input', conferir);
        conf.addEventListener('input', conferir);
    </script>
</body>

</html>
