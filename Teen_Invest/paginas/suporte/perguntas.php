<?php
require __DIR__ . '/../View/base.php';

$grupos = [
    'Ações' => [
        ['O que são ações?', 'Ações representam uma fração do capital social de uma empresa. Ao comprar uma ação, o investidor se torna sócio da empresa, ou seja, de um negócio. Passa a correr os riscos desse negócio e participa dos lucros e prejuízos como qualquer empresário.'],
        ['Como compro ações?', 'Primeiro você abre uma conta em uma corretora de valores (muitas são gratuitas). Depois, pela plataforma ou aplicativo da corretora, escolhe a ação pelo código (por exemplo, PETR4) e envia a ordem de compra. As ações são negociadas na B3, a Bolsa brasileira.'],
        ['Como ganhar dinheiro com ações?', 'A forma mais segura de conseguir bons retornos investindo em ações é comprar papéis de empresas bem geridas, que apresentem lucros sólidos e crescentes, e não ter pressa de vendê-los. O investidor deve analisar os fundamentos das empresas e não se preocupar com as oscilações de curto prazo.'],
    ],
    'Primeiros passos' => [
        ['Menor de idade pode investir?', 'Pode. No Brasil, menores de 18 anos podem ter conta em corretora com a autorização e o acompanhamento de um responsável legal, que assina a abertura da conta.'],
        ['Quanto dinheiro preciso para começar?', 'Pouco. Há títulos do Tesouro Direto a partir de cerca de R$ 30 e CDBs a partir de R$ 1 em várias instituições. O mais importante é começar com um dinheiro que você não vai precisar no curto prazo.'],
        ['O que é renda fixa e renda variável?', 'Na renda fixa (Tesouro Direto, CDB, LCI) você sabe ou consegue estimar quanto vai receber. Na renda variável (ações, fundos imobiliários, criptomoedas) o retorno muda conforme o mercado: pode render mais, mas também pode dar prejuízo.'],
    ],
];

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
