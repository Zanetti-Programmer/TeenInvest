<?php
require __DIR__ . '/View/base.php';
exigirLogin();

include '../api/hg_finance.php';
$HGFinance = new HGFinance('d1019797');
$finance = $HGFinance->get() ?: [];

$moedas = ['USD', 'EUR', 'GBP', 'ARS', 'CAD', 'AUD', 'JPY', 'CNY', 'BTC'];
$indices = ['IBOVESPA', 'IFIX', 'NASDAQ', 'DOWJONES', 'NIKKEI'];

function numero($valor, $casas = 2)
{
    return is_numeric($valor) ? number_format((float) $valor, $casas, ',', '.') : '—';
}

function variacao($valor)
{
    if (!is_numeric($valor)) {
        return '<span class="fg-3">—</span>';
    }
    $classe = $valor > 0 ? 'fg-success' : ($valor < 0 ? 'fg-danger' : 'fg-2');
    $icone = $valor > 0 ? 'bi-caret-up-fill' : ($valor < 0 ? 'bi-caret-down-fill' : 'bi-dash');
    return '<span class="' . $classe . ' fw-semibold text-nowrap"><i class="bi ' . $icone . '"></i> ' . numero($valor) . '%</span>';
}

$titulo = 'Início';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main class="container py-7">
        <div class="mb-7">
            <h1 class="fs-3xl fw-semibold mb-1">Olá, <?= e($_SESSION['pn'] ?? 'investidor') ?>!</h1>
            <p class="fg-2 mb-0">Acompanhe as principais cotações do dia.</p>
        </div>

        <?php include __DIR__ . '/View/aviso.php'; ?>

        <section class="card shadow-sm mb-7">
            <div class="card-header fw-semibold">Gráfico das principais cotações</div>
            <div class="card-body">
                <div class="tradingview-widget-container">
                    <div id="tradingview_92ea6" style="height: 480px"></div>
                    <div class="small fg-3 mt-3">
                        <a href="https://br.tradingview.com/symbols/BTCUSD/?exchange=COINBASE" rel="noopener" target="_blank">Bitcoin/USD</a> por TradingView
                    </div>
                </div>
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
                                <?php foreach ($moedas as $codigo):
                                    $m = $finance['currencies'][$codigo] ?? []; ?>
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
                    <div class="card-header fw-semibold">Índices</div>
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
                                <?php foreach ($indices as $codigo):
                                    $i = $finance['stocks'][$codigo] ?? []; ?>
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
            Dados de <a href="https://hgbrasil.com/status/finance" rel="noopener" target="_blank">HG Finance</a>.
            <?php if (empty($finance)): ?>
                <span class="fg-danger">Não foi possível carregar as cotações agora.</span>
            <?php endif; ?>
        </p>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>

    <script src="https://s3.tradingview.com/tv.js"></script>
    <script>
        new TradingView.MediumWidget({
            symbols: [
                ['Bitcoin/USD', 'COINBASE:BTCUSD|1D'],
                ['Ethereum', 'COINBASE:ETHUSD|1D'],
                ['Netflix', 'NASDAQ:NFLX|1D'],
                ['Apple', 'NASDAQ:AAPL|1D'],
                ['Nvidia', 'NASDAQ:NVDA|1D'],
                ['Google', 'NASDAQ:GOOGL|1D'],
                ['Tesla', 'NASDAQ:TSLA|1D']
            ],
            chartOnly: false,
            width: '100%',
            height: '480',
            locale: 'br',
            colorTheme: 'light',
            gridLineColor: 'rgba(0, 0, 0, 0)',
            isTransparent: true,
            autosize: true,
            showVolume: false,
            chartType: 'area',
            lineColor: '#2055a6',
            topColor: 'rgba(32, 85, 166, 0.3)',
            bottomColor: 'rgba(32, 85, 166, 0)',
            lineWidth: 2,
            container_id: 'tradingview_92ea6'
        });
    </script>
</body>

</html>
