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
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                        <input type="search" class="form-control" id="buscaFaq" placeholder="Buscar uma dúvida (ex.: Tesouro, conta, menor de idade)" aria-label="Buscar nas perguntas frequentes">
                    </div>
                    <p class="fg-2 mb-0" id="faqVazio" hidden aria-live="polite">Nenhuma pergunta encontrada. Que tal <a href="../suporte.php">mandar a sua para a equipe</a>?</p>

                    <?php foreach ($grupos as $grupo => $perguntas): ?>
                        <section class="faq-grupo">
                            <h2 class="fs-2xl fw-semibold mb-5"><?= e($grupo) ?></h2>
                            <div class="accordion accordion-gap">
                                <?php foreach ($perguntas as $i => [$pergunta, $resposta]): ?>
                                    <details class="accordion-item faq-item" id="<?= ancora($pergunta) ?>" name="faq-<?= ancora($grupo) ?>" <?= $i === 0 ? 'open' : '' ?>>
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

    <script>
        (() => {
            // Link direto para uma pergunta (#menor-de-idade-pode-investir): abre e mostra
            const abrir = () => {
                const alvo = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
                if (alvo && alvo.tagName === 'DETAILS') {
                    alvo.open = true;
                    alvo.scrollIntoView({ block: 'center' });
                }
            };
            abrir();
            window.addEventListener('hashchange', abrir);

            // Busca: esconde as perguntas (e grupos) que não combinam
            const busca = document.getElementById('buscaFaq');
            const normalizar = (t) => t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            busca.addEventListener('input', () => {
                const termo = normalizar(busca.value.trim());
                let total = 0;
                document.querySelectorAll('.faq-grupo').forEach((grupo) => {
                    let noGrupo = 0;
                    grupo.querySelectorAll('.faq-item').forEach((item) => {
                        const ok = !termo || normalizar(item.textContent).includes(termo);
                        item.hidden = !ok;
                        if (termo && ok) item.open = true;
                        noGrupo += ok;
                    });
                    grupo.hidden = noGrupo === 0;
                    total += noGrupo;
                });
                document.getElementById('faqVazio').hidden = total > 0;
            });
        })();
    </script>
</body>

</html>
