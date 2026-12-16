<?php
require __DIR__ . '/View/base.php';
require __DIR__ . '/../bd/mercado.php';

$mercado = mercadoDados();
$titulo = 'Mercado';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
    <meta name="description" content="Cotações do dia (dólar, euro, Bitcoin, Ibovespa) e o gráfico do Bitcoin em tempo real.">
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main class="container py-7">
        <div class="mb-7">
            <h1 class="fs-3xl fw-semibold mb-1">Mercado</h1>
            <p class="fg-2 mb-0">O Bitcoin em tempo real e as principais cotações do dia.</p>
        </div>

        <?php include __DIR__ . '/View/aviso.php'; ?>

        <?php if ($mercado): ?>
            <section class="mb-7" aria-label="Destaques do dia">
                <?php include __DIR__ . '/View/mercado_destaques.php'; ?>
            </section>
        <?php endif; ?>

        <section class="card shadow-sm mb-7">
            <div class="card-header fw-semibold">Gráfico em tempo real</div>
            <div class="card-body">
                <p class="small fg-2 mb-0">Comece pelo Bitcoin e troque de ativo pelas abas acima do gráfico.</p>
                <div class="tradingview-widget-container">
                    <div id="graficoMercado"></div>
                </div>
                <p class="small fg-3 mb-0">
                    Gráfico por <a href="https://br.tradingview.com/symbols/BTCUSD/?exchange=COINBASE" rel="noopener" target="_blank">TradingView</a>.
                    Bitcoin, Ethereum e ações em dólar (US$); a aba Dólar mostra quantos reais vale 1 dólar.
                </p>
            </div>
        </section>

        <div class="row g-7">
            <section class="lg:col-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Moedas</div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Ativo</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col" class="text-end">Compra (R$)</th>
                                    <th scope="col" class="text-end">Venda (R$)</th>
                                    <th scope="col" class="text-end">Variação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (MERCADO_MOEDAS as $codigo):
                                    $m = $mercado['currencies'][$codigo] ?? []; ?>
                                    <tr>
                                        <th scope="row"><?= e($codigo) ?></th>
                                        <td><?= e($m['name'] ?? '—') ?></td>
                                        <td class="text-end"><?= numero($m['buy'] ?? null, $codigo === 'BTC' ? 2 : 4) ?></td>
                                        <td class="text-end"><?= numero($m['sell'] ?? null, $codigo === 'BTC' ? 2 : 4) ?></td>
                                        <td class="text-end"><?= variacao($m['variation'] ?? null) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="lg:col-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Bolsas de valores</div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Índice</th>
                                    <th scope="col">Local</th>
                                    <th scope="col" class="text-end">Pontos</th>
                                    <th scope="col" class="text-end">Variação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (MERCADO_INDICES as $codigo):
                                    $i = $mercado['stocks'][$codigo] ?? []; ?>
                                    <tr>
                                        <th scope="row" title="<?= e($i['name'] ?? '') ?>"><?= e($codigo) ?></th>
                                        <td><?= e($i['location'] ?? '—') ?></td>
                                        <td class="text-end"><?= numero($i['points'] ?? null) ?></td>
                                        <td class="text-end"><?= variacao($i['variation'] ?? null) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <p class="small fg-3 mt-5">
            Cotações de <a href="https://hgbrasil.com/status/finance" rel="noopener" target="_blank">HG Finance</a><?php if (!empty($mercado['atualizado'])): ?>,
                atualizadas às <?= date('H:i', $mercado['atualizado']) ?><?php endif; ?>.
            <?php if (!$mercado): ?>
                <span class="fg-danger">Não foi possível carregar as cotações agora. Tente de novo em alguns minutos.</span>
            <?php endif; ?>
        </p>

        <aside class="card mercado-entenda mt-7">
            <div class="card-body">
                <h2 class="fs-lg fw-semibold mb-0"><i class="bi bi-lightbulb" aria-hidden="true"></i> Antes de pensar em Bitcoin</h2>
                <p class="mb-0">
                    Criptomoedas sobem e caem muito, às vezes mais de 10% num único dia. Por isso, quem está começando
                    costuma primeiro montar uma reserva em renda fixa e só depois estudar investimentos mais arriscados.
                    Estas cotações são informativas e não são recomendação de compra ou venda.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="informações.php#criptomoedas" class="btn btn-sm btn-outline theme-primary">O que são criptomoedas</a>
                    <a href="simulador/simulador.php" class="btn btn-sm btn-subtle theme-secondary">Descobrir meu perfil de investidor</a>
                </div>
            </div>
        </aside>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>

    <script src="https://s3.tradingview.com/tv.js"></script>
    <script>
        new TradingView.MediumWidget({
            symbols: [
                ['Bitcoin', 'COINBASE:BTCUSD|1D'],
                ['Dólar', 'FX_IDC:USDBRL|1D'],
                ['Ethereum', 'COINBASE:ETHUSD|1D'],
                ['Apple', 'NASDAQ:AAPL|1D'],
                ['Nvidia', 'NASDAQ:NVDA|1D'],
                ['Google', 'NASDAQ:GOOGL|1D'],
                ['Tesla', 'NASDAQ:TSLA|1D'],
                ['Netflix', 'NASDAQ:NFLX|1D']
            ],
            chartOnly: false,
            width: '100%',
            height: window.innerWidth < 576 ? 380 : 480,
            locale: 'br',
            colorTheme: 'light',
            gridLineColor: 'rgba(0, 0, 0, 0)',
            isTransparent: true,
            autosize: false,
            showVolume: false,
            chartType: 'area',
            lineColor: '#2055a6',
            topColor: 'rgba(32, 85, 166, 0.3)',
            bottomColor: 'rgba(32, 85, 166, 0)',
            lineWidth: 2,
            container_id: 'graficoMercado'
        });
    </script>
</body>

</html>
