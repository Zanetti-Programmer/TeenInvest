<?php
require __DIR__ . '/View/base.php';
exigirLogin();

$cpf = $_SESSION['cpf'] ?? '';
if (preg_match('/^\d{11}$/', (string) $cpf)) {
    $cpf = preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf);
}
$titulo = 'Meu perfil';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main class="container py-12">
        <div class="row justify-content-center">
            <div class="lg:col-8">
                <div class="d-flex align-items-center gap-5 mb-7">
                    <div class="perfil-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($_SESSION['pn'] ?? '?', 0, 1))) ?></div>
                    <div>
                        <h1 class="fs-3xl fw-semibold mb-0">Meu perfil</h1>
                        <p class="fg-2 mb-0"><?= e(($_SESSION['pn'] ?? '') . ' ' . ($_SESSION['un'] ?? '')) ?></p>
                    </div>
                </div>

                <?php include __DIR__ . '/View/aviso.php'; ?>

                <form name="Perfil" action="validacoes/passaDados.php" method="POST" class="card shadow-sm">
                    <div class="card-header fw-semibold">Dados pessoais</div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="md:col-6">
                                <label class="form-label" for="pn">Nome</label>
                                <input type="text" id="pn" class="form-control" name="PrimeiroNome" maxlength="45" value="<?= e($_SESSION['pn'] ?? '') ?>" required>
                            </div>
                            <div class="md:col-6">
                                <label class="form-label" for="un">Sobrenome</label>
                                <input type="text" id="un" class="form-control" name="UltimoNome" maxlength="45" value="<?= e($_SESSION['un'] ?? '') ?>" required>
                            </div>
                            <div class="md:col-6">
                                <label class="form-label" for="email">E-mail</label>
                                <input type="email" id="email" class="form-control" name="email" maxlength="60" value="<?= e($_SESSION['e'] ?? '') ?>" required>
                            </div>
                            <div class="md:col-6">
                                <label class="form-label" for="nascimento">Data de nascimento</label>
                                <input type="date" id="nascimento" class="form-control" name="nascimento" value="<?= e($_SESSION['n'] ?? '') ?>" max="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="md:col-6">
                                <label class="form-label" for="cpf">CPF</label>
                                <input type="text" id="cpf" class="form-control" name="cpf" inputmode="numeric" maxlength="14" placeholder="000.000.000-00" value="<?= e($cpf) ?>">
                            </div>
                            <div class="md:col-6">
                                <label class="form-label" for="telefone">Telefone</label>
                                <input type="tel" id="telefone" class="form-control" name="telefone" maxlength="30" placeholder="(00) 00000-0000" value="<?= e($_SESSION['t'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="card-header fw-semibold border-top">Senha</div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="md:col-6">
                                <label class="form-label" for="senha_atual">Senha atual <span class="fg-danger">*</span></label>
                                <input type="password" id="senha_atual" class="form-control" name="senha_atual" autocomplete="current-password" required>
                                <div class="form-text">Necessária para salvar qualquer alteração.</div>
                            </div>
                            <div class="md:col-6">
                                <label class="form-label" for="nova_senha">Nova senha</label>
                                <input type="password" id="nova_senha" class="form-control" name="nova_senha" minlength="6" autocomplete="new-password">
                                <div class="form-text">Deixe em branco para manter a atual.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between gap-3 flex-wrap">
                        <button type="button" class="btn btn-outline theme-danger" data-bs-toggle="dialog" data-bs-target="#excluirConta">
                            <i class="bi bi-trash"></i> Excluir conta
                        </button>
                        <button type="submit" name="alterar" class="btn btn-solid theme-primary"><i class="bi bi-check2"></i> Salvar alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <dialog class="dialog" id="excluirConta" aria-labelledby="excluirContaTitulo">
        <form method="post" action="validacoes/excluiConta.php">
            <div class="dialog-header">
                <h2 class="dialog-title fs-lg" id="excluirContaTitulo">Excluir conta</h2>
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Fechar"></button>
            </div>
            <div class="dialog-body">
                <p>Todos os seus dados serão apagados e isso não pode ser desfeito.</p>
                <label class="form-label" for="senha_exclusao">Digite sua senha para confirmar</label>
                <input type="password" id="senha_exclusao" name="senha_exclusao" class="form-control" autocomplete="current-password" required>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">Cancelar</button>
                <button type="submit" class="btn btn-solid theme-danger">Excluir minha conta</button>
            </div>
        </form>
    </dialog>

    <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
