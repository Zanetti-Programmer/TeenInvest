<?php
require __DIR__ . '/View/base.php';
http_response_code(404);
$titulo = 'Página não encontrada';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main class="container py-12 text-center">
        <p class="fs-6xl fw-bold fg-primary mb-0">404</p>
        <h1 class="fs-2xl fw-semibold">Página não encontrada</h1>
        <p class="fg-2 mb-7">O link pode estar quebrado ou a página pode ter sido removida.</p>
        <a href="<?= $R ?>index.php" class="btn btn-solid theme-primary"><i class="bi bi-house"></i> Página inicial</a>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
