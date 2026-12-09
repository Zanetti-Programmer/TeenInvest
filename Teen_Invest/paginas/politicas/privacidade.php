<?php
require __DIR__ . '/../View/base.php';

$secoes = [
    'declaracao' => ['Declaração de privacidade', [
        'Esta Declaração de privacidade explica as práticas do Teen Invest, incluindo as suas escolhas, sobre a coleta, o uso e a divulgação de informações, incluindo seus dados pessoais, em relação ao serviço Teen Invest.',
    ]],
    'dados' => ['Quais dados coletamos', [
        'Ao criar uma conta: nome, sobrenome, e-mail e senha. A senha é guardada de forma criptografada (hash) e ninguém da equipe consegue vê-la.',
        'Se você preencher no seu perfil: CPF, telefone e data de nascimento. Esses campos são opcionais.',
        'Ao usar a página de suporte: nome, e-mail e a mensagem enviada.',
        'Usamos apenas um cookie de sessão, necessário para manter você conectado. Não usamos cookies de publicidade.',
    ]],
    'uso' => ['Como usamos seus dados', [
        'Seus dados são usados somente para dar acesso ao site, personalizar sua área (por exemplo, mostrar seu nome) e responder mensagens de suporte. Não vendemos nem compartilhamos seus dados com terceiros.',
    ]],
    'direitos' => ['Seus dados e direitos', [
        'Você pode solicitar confirmação de que tratamos seus dados pessoais, bem como pedir acesso a eles e corrigir ou atualizar dados desatualizados ou incorretos. Você também pode pedir que o Teen Invest exclua seus dados pessoais — ou excluí-los você mesmo, na página Meu perfil.',
        'Você pode se opor ao uso dos seus dados, pedir que o Teen Invest restrinja esse uso ou solicitar a portabilidade deles. Se tratamos seus dados com base no seu consentimento, você pode retirá-lo a qualquer momento; isso não afeta a legalidade do uso feito antes da retirada.',
    ]],
    'alteracoes' => ['Alterações nesta declaração', [
        'O Teen Invest poderá alterar esta Declaração de privacidade para atender a mudanças na legislação ou no serviço. Mudanças importantes serão avisadas no site. Se não concordar com alguma atualização, você pode excluir a sua conta.',
    ]],
];

$titulo = 'Política de privacidade';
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
                <h1 class="fs-4xl">Política de privacidade</h1>
                <p class="fs-lg">Como o Teen Invest cuida dos seus dados pessoais.</p>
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
                            <p class="small fg-3 mb-0">Última atualização: dezembro de 2026. Veja também os <a href="termos.php">Termos de uso</a>.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../View/template.php'; ?>
</body>

</html>
