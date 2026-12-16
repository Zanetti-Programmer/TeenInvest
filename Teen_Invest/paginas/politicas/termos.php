<?php
require __DIR__ . '/../View/base.php';

$secoes = [
    'sobre' => ['Sobre o Teen Invest', [
        'O Teen Invest é um site educativo, criado como Trabalho de Conclusão de Curso na Etec Philadelpho Gouvêa Netto, com o objetivo de ensinar educação financeira a adolescentes e a qualquer pessoa interessada no assunto.',
        'Ao criar uma conta ou usar o site, você concorda com estes termos.',
    ]],
    'conteudo' => ['Conteúdo educativo, não recomendação', [
        'Cursos, notícias, cotações, informações sobre investimentos e o simulador têm finalidade exclusivamente educativa. Nada no site é recomendação de compra ou venda de ativos nem consultoria financeira.',
        'Os resultados do simulador usam rentabilidades sorteadas dentro de faixas fixas e não representam ganhos reais. Rentabilidade passada não garante rentabilidade futura.',
        'Cotações e notícias vêm de serviços de terceiros (HG Finance, TradingView e NewsAPI) e podem ter atraso ou ficar indisponíveis.',
    ]],
    'conta' => ['Sua conta', [
        'Você é responsável por manter sua senha em segredo e pelas atividades feitas com a sua conta.',
        'Menores de 18 anos devem usar o site com o conhecimento de um responsável.',
        'Você pode alterar seus dados ou excluir sua conta a qualquer momento na página Meu perfil.',
    ]],
    'uso' => ['Uso adequado', [
        'Não é permitido usar o site para atividades ilegais, tentar acessar contas de outras pessoas ou prejudicar o funcionamento do serviço.',
        'Links para cursos e sites externos levam a serviços de terceiros, que têm seus próprios termos.',
    ]],
    'alteracoes' => ['Alterações nestes termos', [
        'Estes termos podem ser atualizados. A data da última atualização aparece no fim desta página.',
    ]],
];

$titulo = 'Termos de uso';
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
                <h1 class="fs-4xl">Termos de uso</h1>
                <p class="fs-lg">As regras para usar o Teen Invest.</p>
            </div>
        </section>

        <div class="container py-12">
            <div class="row g-12">
                <nav class="lg:col-3" aria-label="Seções">
                    <div class="sticky-top" style="top: 5rem">
                        <ul class="nav flex-column">
                            <?php foreach ($secoes as $id => [$t]): ?>
                                <li class="nav-item"><a class="nav-link" href="#<?= $id ?>"><?= e($t) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </nav>
                <div class="lg:col-9">
                    <article class="card shadow-sm">
                        <div class="card-body politica">
                            <?php foreach ($secoes as $id => [$t, $paragrafos]): ?>
                                <section id="<?= $id ?>">
                                    <h2 class="fs-xl fw-semibold"><?= e($t) ?></h2>
                                    <?php foreach ($paragrafos as $p): ?>
                                        <p><?= e($p) ?></p>
                                    <?php endforeach; ?>
                                </section>
                            <?php endforeach; ?>
                            <p class="small fg-3 mb-0">Última atualização: dezembro de 2026. Veja também a <a href="privacidade.php">Política de privacidade</a>.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../View/template.php'; ?>
</body>

</html>
