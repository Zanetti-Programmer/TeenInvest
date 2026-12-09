<?php
// Cotações do dia (HG Finance), usadas na página Mercado e na área do aluno.

const MERCADO_MOEDAS = ['USD', 'EUR', 'GBP', 'ARS', 'CAD', 'AUD', 'JPY', 'CNY', 'BTC'];
const MERCADO_INDICES = ['IBOVESPA', 'IFIX', 'NASDAQ', 'DOWJONES', 'NIKKEI'];

/**
 * Moedas e índices do dia. Guarda uma cópia por 10 minutos para a página abrir rápido
 * e não gastar o limite da API; se a API falhar, usa a última cópia que tiver.
 * Devolve ['currencies' => [...], 'stocks' => [...], 'atualizado' => timestamp] ou [].
 */
function mercadoDados()
{
    $cache = sys_get_temp_dir() . '/teeninvest_mercado.json';
    $copia = is_file($cache) ? json_decode(file_get_contents($cache), true) : null;
    if ($copia && filemtime($cache) > time() - 600) {
        return $copia;
    }

    $ctx = stream_context_create(['http' => ['timeout' => 5]]);
    $json = @file_get_contents('https://api.hgbrasil.com/finance?format=json&key=d1019797', false, $ctx);
    $res = $json ? json_decode($json, true) : null;

    if (!empty($res['results']['currencies'])) {
        $dados = [
            'currencies' => $res['results']['currencies'],
            'stocks' => $res['results']['stocks'] ?? [],
            'atualizado' => time(),
        ];
        @file_put_contents($cache, json_encode($dados));
        return $dados;
    }
    return $copia ?: [];
}

/** Número no formato brasileiro, ou "—" se não houver. */
function numero($valor, $casas = 2)
{
    return is_numeric($valor) ? number_format((float) $valor, $casas, ',', '.') : '—';
}

/** Variação em % com seta e cor (a cor nunca é a única pista: tem seta e sinal). */
function variacao($valor)
{
    if (!is_numeric($valor)) {
        return '<span class="fg-3">—</span>';
    }
    $classe = $valor > 0 ? 'fg-success' : ($valor < 0 ? 'fg-danger' : 'fg-2');
    $icone = $valor > 0 ? 'bi-caret-up-fill' : ($valor < 0 ? 'bi-caret-down-fill' : 'bi-dash');
    $sinal = $valor > 0 ? '+' : '';
    return '<span class="' . $classe . ' fw-semibold text-nowrap"><i class="bi ' . $icone . '" aria-hidden="true"></i> ' . $sinal . numero($valor) . '%</span>';
}

/** Os 4 destaques do topo: Bitcoin, Dólar, Euro e Ibovespa. */
function mercadoDestaques(array $m)
{
    $c = $m['currencies'] ?? [];
    $s = $m['stocks'] ?? [];
    return [
        ['bi-currency-bitcoin', 'Bitcoin', 'R$ ' . numero($c['BTC']['buy'] ?? null, 0), $c['BTC']['variation'] ?? null],
        ['bi-currency-dollar', 'Dólar', 'R$ ' . numero($c['USD']['buy'] ?? null), $c['USD']['variation'] ?? null],
        ['bi-currency-euro', 'Euro', 'R$ ' . numero($c['EUR']['buy'] ?? null), $c['EUR']['variation'] ?? null],
        ['bi-graph-up', 'Ibovespa', numero($s['IBOVESPA']['points'] ?? null, 0) . ' pts', $s['IBOVESPA']['variation'] ?? null],
    ];
}
