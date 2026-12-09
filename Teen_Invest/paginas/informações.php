<?php
require __DIR__ . '/View/base.php';

// [título, ícone, descrição, detalhes, link]
$investimentos = [
    ['Fundo de Investimento', 'bi-pie-chart', 'Um time de especialistas cuida do seu investimento e você aplica, de uma vez só, em vários produtos financeiros.', ['aplicação mín: R$0,01'], 'https://bb.com.br/uci/fundos.html#home'],
    ['LCI', 'bi-house', 'Seu jeito de investir em títulos de créditos imobiliários com baixo risco, rentabilidade e isenção de Imposto de Renda.', ['aplicação mín: R$500', 'carência mín: 90 dias'], 'https://bb.com.br/uci/lci.html#/'],
    ['CDB', 'bi-bank', 'Pra você que busca um investimento seguro, com rentabilidade diária, opções com resgate a qualquer momento e movimentação descomplicada.', ['aplicação mín: R$500', 'resgate: Imediato'], 'https://www.bb.com.br/uci/cdb.html'],
    ['Títulos de Crédito Privado', 'bi-building', 'Empreste dinheiro pra grandes empresas e receba juros por isso!', ['ordem mín. compra: R$100', 'vencimento: Diversos'], 'https://www.bb.com.br/uci/credito-privado.html'],
    ['Tesouro Direto', 'bi-shield-check', 'Para você que quer negociar títulos públicos federais de um jeito prático e seguro.', ['aplicação mín: R$30', 'resgate: D+0'], 'https://bb.com.br/uci/tesouro-direto.html'],
    ['Ações', 'bi-graph-up', 'Participe da Bolsa de Valores. Aqui você pode especular no mercado e receber lucros e dividendos.', ['ordem mín. compra: R$100', 'liquidação: D+2'], 'https://bb.com.br/uci/acoes.html'],
    ['Fundos Imobiliários', 'bi-shop', 'Para você que deseja investir no mercado imobiliário e receber uma renda mensal isenta de IR.', ['ordem mín. compra: R$100', 'liquidação: D+2'], 'https://www.bb.com.br/uci/fii.html'],
    ['Previdência', 'bi-hourglass-split', 'Para quem pensa no futuro, com foco na construção de patrimônio, aposentadoria e outros objetivos de médio e longo prazo.', ['aplicação mín: R$100', 'resgate: D+5'], 'https://bb.com.br/uci/previdencia.html'],
    ['Poupança', 'bi-piggy-bank', 'O primeiro passo para realizar seus sonhos. Aqui você começa a poupar com qualquer valor e pode resgatar seu dinheiro quando quiser.', ['aplicação mín: R$0,01', 'resgate: Imediato'], 'https://www.bb.com.br/uci/poupanca.html'],
    ['ETFs', 'bi-collection', 'Com um valor acessível, você pode aplicar em uma cesta de diferentes ativos e acompanhar o índice que você deseja.', ['ordem mín compra: R$100', 'liquidação: D+2'], 'https://www.bb.com.br/uci/etf.html'],
    ['BDRs', 'bi-globe2', 'Seu jeito de investir em empresas no exterior sem a burocracia das transações internacionais.', ['ordem mín compra: R$100', 'liquidação: D+2'], 'https://www.bb.com.br/uci/bdr.html'],
    ['Ouro', 'bi-gem', 'Para quem busca diversificação e proteção contra cenários de crise, este investimento possui liquidez diária e a solidez de um metal precioso.', ['aplicação mín: 25g', 'resgate: D+0'], 'https://www.bb.com.br/uci/ouro.html'],
    ['COE', 'bi-shuffle', 'Mescla características de renda fixa e variável podendo apostar na alta ou na baixa de um ativo.', ['aplicação mín: 5.000', 'vencimento: Diversos'], 'https://bb.com.br/uci/coe.html'],
];

$conceitos = [
    ['Criptomoedas', 'bi-currency-bitcoin', 'É um meio de troca que utiliza uma tecnologia de blockchain que dá a criptografia para assegurar e validar as transações.', [], 'https://academy.binance.com/pt/articles/a-complete-guide-to-cryptocurrency-trading-for-beginners'],
    ['Previdência Privada', 'bi-umbrella', 'É uma forma de investimento em que você contribui com uma quantia em dinheiro por um determinado período e esse valor fica rendendo.', [], 'https://www.caixa.gov.br/voce/previdencia/Paginas/default.aspx'],
    ['Controle de Gastos', 'bi-wallet2', 'Um jeito bastante simples de controlar suas despesas diariamente é fazendo anotações no celular ou usando aplicativos de controle financeiro.', [], 'https://blog.toroinvestimentos.com.br/controle-de-gastos-pessoais'],
    ['Mercado Futuro', 'bi-calendar-event', 'Quando falamos de investimentos, estamos falando em termos gerais de uma aplicação que é feita pensando no futuro.', [], 'https://artigos.toroinvestimentos.com.br/mercado-futuro'],
    ['Renda Extra', 'bi-cash-coin', 'A renda extra, como o nome sugere, é uma forma de remuneração adicional, conquistada a partir de uma atividade além da sua principal.', [], 'https://riconnect.rico.com.vc/blog/renda-extra'],
];

function cartoes($lista)
{
    foreach ($lista as [$tituloCard, $icone, $descricao, $detalhes, $link]): ?>
        <div class="col">
            <article class="card card-hover h-100 shadow-sm info-card" id="<?= ancora($tituloCard) ?>">
                <div class="card-body">
                    <div class="info-icone"><i class="bi <?= $icone ?>" aria-hidden="true"></i></div>
                    <h3 class="fs-lg fw-semibold mb-0"><?= e($tituloCard) ?></h3>
                    <p class="fg-2 mb-0"><?= e($descricao) ?></p>
                    <?php if ($detalhes): ?>
                        <ul class="list-unstyled small mb-0 mt-auto">
                            <?php foreach ($detalhes as $d): ?>
                                <li><i class="bi bi-check2 fg-primary"></i> <?= e($d) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a class="btn btn-sm btn-outline theme-primary" href="<?= e($link) ?>" target="_blank" rel="noopener">Saiba mais <i class="bi bi-box-arrow-up-right"></i></a>
                </div>
            </article>
        </div>
    <?php endforeach;
}

$titulo = 'Informações';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main>
        <section class="page-hero">
            <div class="container">
                <h1 class="fs-4xl">Informações</h1>
                <p class="fs-lg">Conheça os principais tipos de investimento e descubra quais combinam com o seu perfil.</p>
            </div>
        </section>

        <div class="container py-12">
            <h2 class="fs-2xl fw-semibold mb-7">Tipos de investimento</h2>
            <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 g-7 mb-12">
                <?php cartoes($investimentos); ?>
            </div>

            <h2 class="fs-2xl fw-semibold mb-7">Conceitos e dicas</h2>
            <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 g-7">
                <?php cartoes($conceitos); ?>
            </div>

            <p class="small fg-3 mt-12 mb-0">
                <i class="bi bi-exclamation-circle"></i>
                Conteúdo educativo. Valores mínimos e prazos podem mudar; confira sempre no site da instituição.
            </p>
        </div>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
