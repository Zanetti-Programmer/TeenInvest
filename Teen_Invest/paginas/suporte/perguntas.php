<?php
require __DIR__ . '/../View/base.php';

require __DIR__ . '/../../bd/conteudo.php';
$grupos = perguntasFrequentes();

$titulo = 'Perguntas frequentes';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/../View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../View/app_header.php'; ?>

    <main>
        <section class="page-hero">
            <div class="container">
                <h1 class="fs-4xl">Perguntas frequentes</h1>
                <p class="fs-lg">Respostas rápidas para quem está começando a investir.</p>
            </div>
        </section>

        <div class="container py-12">
            <div class="row justify-content-center">
                <div class="lg:col-8 vstack gap-12">
                    <?php foreach ($grupos as $grupo => $perguntas): ?>
                        <section>
                            <h2 class="fs-2xl fw-semibold mb-5"><?= e($grupo) ?></h2>
                            <div class="accordion accordion-gap">
                                <?php foreach ($perguntas as $i => [$pergunta, $resposta]): ?>
                                    <details class="accordion-item" name="faq-<?= e($grupo) ?>" <?= $i === 0 ? 'open' : '' ?>>
                                        <summary class="accordion-header">
                                            <?= e($pergunta) ?>
                                            <svg class="accordion-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 5 6 6 6-6" /></svg>
                                        </summary>
                                        <div class="accordion-body"><?= e($resposta) ?></div>
                                    </details>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>

                    <div class="card shadow-sm">
                        <div class="card-body flex-row align-items-center justify-content-between gap-5 flex-wrap">
                            <div>
                                <h2 class="fs-lg fw-semibold mb-0">Não encontrou sua dúvida?</h2>
                                <p class="fg-2 mb-0">Mande uma mensagem para a nossa equipe.</p>
                            </div>
                            <a href="../suporte.php" class="btn btn-solid theme-primary">Falar com o suporte</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../View/template.php'; ?>
</body>

</html>
