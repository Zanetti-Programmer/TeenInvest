<?php
// Notícias do mercado (NewsAPI) separadas por tema.

const NOTICIAS_CHAVE = '718ce93b25e0449a9d8abb0fd93d2e77';

/**
 * Temas da página. A busca é só nos títulos do InfoMoney: a NewsAPI indexa poucos
 * sites brasileiros de finanças e, sem esse filtro, a página se enchia de política.
 */
function noticiasTemas()
{
    return [
        'investimentos' => ['Investimentos', 'bi-graph-up-arrow', '"renda fixa" OR "Tesouro Direto" OR CDB OR LCI OR LCA OR dividendos OR FII OR FIIs OR ações OR Ibovespa OR ETF'],
        'economia' => ['Economia', 'bi-bank', 'Selic OR inflação OR IPCA OR juros OR dólar OR Copom OR PIB'],
        'cripto' => ['Criptomoedas', 'bi-currency-bitcoin', 'bitcoin OR cripto OR criptos OR criptomoedas OR criptomoeda OR ethereum'],
        'seu-dinheiro' => ['Seu dinheiro', 'bi-wallet2', '"educação financeira" OR poupança OR "Imposto de Renda" OR Pix OR "quanto rendem" OR "quanto rende" OR "reserva de emergência" OR "cartão de crédito" OR "como investir"'],
    ];
}

/**
 * Notícias de um tema, da mais nova para a mais antiga. Cópia de 1 hora por tema
 * (o plano grátis da NewsAPI permite 100 buscas por dia); se a API falhar, usa a cópia antiga.
 * Devolve uma lista de ['titulo', 'resumo', 'url', 'imagem', 'fonte', 'data', 'tema'].
 */
function noticiasDoTema($tema)
{
    $temas = noticiasTemas();
    if (!isset($temas[$tema])) {
        return [];
    }
    $cache = sys_get_temp_dir() . '/teeninvest_noticias_' . $tema . '.json';
    $copia = is_file($cache) ? json_decode(file_get_contents($cache), true) : null;
    if (is_array($copia) && filemtime($cache) > time() - 3600) {
        return $copia;
    }

    $url = 'https://newsapi.org/v2/everything?' . http_build_query([
        'q' => $temas[$tema][2],
        'searchIn' => 'title',
        'domains' => 'infomoney.com.br',
        'from' => date('Y-m-d', strtotime('-20 days')),
        'sortBy' => 'publishedAt',
        'pageSize' => 40,
        'apiKey' => NOTICIAS_CHAVE,
    ]);
    $ctx = stream_context_create(['http' => ['header' => "User-Agent: TeenInvest/1.0\r\n", 'timeout' => 10, 'ignore_errors' => true]]);
    $resposta = @file_get_contents($url, false, $ctx);
    $dados = $resposta ? json_decode($resposta, true) : null;

    if (($dados['status'] ?? '') !== 'ok') {
        return is_array($copia) ? $copia : [];
    }

    $lista = [];
    foreach ($dados['articles'] ?? [] as $a) {
        $titulo = trim($a['title'] ?? '');
        if ($titulo === '' || $titulo === '[Removed]' || empty($a['url'])) {
            continue;
        }
        $lista[] = [
            'titulo' => $titulo,
            'resumo' => noticiaLimparResumo($a['description'] ?? ''),
            'url' => $a['url'],
            'imagem' => $a['urlToImage'] ?? '',
            'fonte' => $a['source']['name'] ?? '',
            'data' => strtotime($a['publishedAt'] ?? '') ?: null,
            'tema' => $tema,
        ];
    }
    @file_put_contents($cache, json_encode($lista));
    return $lista;
}

/** Junta as notícias (de um tema ou de todos), sem repetidas, da mais nova para a mais antiga. */
function noticiasBuscar($tema = null)
{
    $temas = $tema ? [$tema] : array_keys(noticiasTemas());
    $vistas = [];
    $lista = [];
    foreach ($temas as $t) {
        foreach (noticiasDoTema($t) as $n) {
            $chave = $n['url'];
            if (isset($vistas[$chave])) {
                continue;
            }
            $vistas[$chave] = true;
            $lista[] = $n;
        }
    }
    usort($lista, fn($a, $b) => ($b['data'] ?? 0) <=> ($a['data'] ?? 0));
    return $lista;
}

/** Resumo sem HTML e sem o rodapé automático "The post ... appeared first on ...". */
function noticiaLimparResumo($texto)
{
    $texto = html_entity_decode(strip_tags((string) $texto), ENT_QUOTES, 'UTF-8');
    $texto = preg_replace('/\s*The post\b.*$/su', '', $texto);
    return trim(preg_replace('/\s+/u', ' ', $texto));
}

/** "há 5 min", "há 3 h", "ontem", "12/12". */
function noticiaQuando($ts)
{
    if (!$ts) {
        return '';
    }
    $seg = time() - $ts;
    if ($seg < 3600) {
        return 'há ' . max(1, intdiv($seg, 60)) . ' min';
    }
    if ($seg < 86400) {
        return 'há ' . intdiv($seg, 3600) . ' h';
    }
    if (date('Y-m-d', $ts) === date('Y-m-d', strtotime('-1 day'))) {
        return 'ontem';
    }
    return date('d/m', $ts);
}
