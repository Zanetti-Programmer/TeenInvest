<?php
/*
 * Lógica do simulador de investimentos.
 *
 * O cálculo é determinístico: as mesmas respostas sempre dão o mesmo resultado
 * (para a mesma taxa Selic). As taxas de cada cenário são premissas educativas,
 * não previsões.
 */

// Premissas usadas quando não há dado da API
const SIM_SELIC_PADRAO = 13.75;   // % ao ano
const SIM_INFLACAO = 4.5;         // % ao ano (estimativa, perto do teto da meta)
const SIM_LIMITE_VALOR = 10000000;
const SIM_LIMITE_APORTE = 100000;
const SIM_ANOS_MIN = 1;
const SIM_ANOS_MAX = 40;

/** Perguntas de perfil: campo => [pergunta, [valor => [rótulo, pontos]]] */
function simPerguntas()
{
    return [
        'objetivo' => ['Para que é esse dinheiro?', [
            'reserva' => ['Uma reserva para emergências', 0],
            'compra' => ['Comprar algo nos próximos anos (celular, carro, viagem, faculdade)', 1],
            'crescer' => ['Fazer meu dinheiro crescer no longo prazo', 2],
        ]],
        'conhecimento' => ['Quanto você já sabe sobre investimentos?', [
            'nada' => ['Nunca investi', 0],
            'basico' => ['Conheço poupança, Tesouro Direto ou CDB', 1],
            'avancado' => ['Já investi em ações, fundos ou ETFs', 2],
        ]],
        'queda' => ['Se seu investimento caísse 20% em um mês, o que você faria?', [
            'vende' => ['Venderia tudo para não perder mais', 0],
            'espera' => ['Esperaria o preço se recuperar', 1],
            'compra' => ['Aproveitaria para investir mais, porque está mais barato', 2],
        ]],
        'expectativa' => ['Qual destas opções você escolheria?', [
            '1' => ['100% de chance de ganhar 10% ao ano', 0],
            '2' => ['Ganhar entre 5% e 20% ao ano', 1],
            '3' => ['Ganhar entre 0% e 25% ao ano', 2],
            '4' => ['Perder até 10% ou ganhar até 40% ao ano', 3],
        ]],
    ];
}

/** Pontos pelo prazo: quem pode esperar mais aguenta mais oscilação. */
function simPontosPrazo($anos)
{
    return $anos <= 2 ? 0 : ($anos <= 5 ? 1 : 2);
}

const SIM_PONTOS_MAX = 11; // 2 + 2 + 2 + 3 (perguntas) + 2 (prazo)

/** Soma os pontos e devolve [pontos, perfil]. */
function simCalcularPerfil(array $respostas, $anos)
{
    $pontos = simPontosPrazo($anos);
    foreach (simPerguntas() as $campo => [, $opcoes]) {
        $pontos += $opcoes[$respostas[$campo]][1];
    }
    $perfil = $pontos <= 4 ? 'conservador' : ($pontos <= 7 ? 'moderado' : 'arrojado');
    return [$pontos, $perfil];
}

/** Descrição de cada perfil e a carteira educativa sugerida (soma 100%). */
function simPerfis()
{
    return [
        'conservador' => [
            'nome' => 'Conservador',
            'icone' => 'bi-shield-check',
            'descricao' => 'Você prioriza a segurança e não gosta de ver o dinheiro oscilar. A maior parte da carteira fica em renda fixa, com só um pouco em renda variável para ganhar experiência.',
            'carteira' => [
                ['Tesouro Selic', 50, 'rf', 'tesouro-direto', 'Reserva com resgate a qualquer dia e baixíssimo risco.'],
                ['CDB e LCI', 40, 'rf', 'cdb', 'Renda fixa de bancos, protegida pelo FGC até R$ 250 mil.'],
                ['ETFs de ações', 10, 'rv', 'etfs', 'Uma cesta de ações em um só investimento, para começar na Bolsa.'],
            ],
        ],
        'moderado' => [
            'nome' => 'Moderado',
            'icone' => 'bi-sliders',
            'descricao' => 'Você gosta de segurança, mas aceita alguma oscilação para buscar retornos maiores no longo prazo. A carteira equilibra renda fixa e renda variável.',
            'carteira' => [
                ['Tesouro Selic', 30, 'rf', 'tesouro-direto', 'Reserva de emergência e parte segura da carteira.'],
                ['CDB e LCI', 25, 'rf', 'cdb', 'Renda fixa com rentabilidade acima da poupança.'],
                ['Tesouro IPCA+', 15, 'rf', 'tesouro-direto', 'Protege seu dinheiro da inflação no longo prazo.'],
                ['ETFs de ações', 20, 'rv', 'etfs', 'Várias empresas de uma vez, com pouco dinheiro.'],
                ['Fundos imobiliários', 10, 'rv', 'fundos-imobiliarios', 'Renda mensal vinda de aluguéis de imóveis.'],
            ],
        ],
        'arrojado' => [
            'nome' => 'Arrojado',
            'icone' => 'bi-graph-up-arrow',
            'descricao' => 'Você entende que quedas fazem parte do caminho e aceita mais risco para buscar ganhos maiores no longo prazo. Mesmo assim, mantenha sempre uma reserva em renda fixa.',
            'carteira' => [
                ['Tesouro Selic', 20, 'rf', 'tesouro-direto', 'Reserva de emergência: nunca invista sem ela.'],
                ['CDB e Tesouro IPCA+', 20, 'rf', 'cdb', 'Parte estável, que segura a carteira nas quedas.'],
                ['Ações e ETFs', 35, 'rv', 'acoes', 'O motor de crescimento da carteira no longo prazo.'],
                ['Fundos imobiliários', 15, 'rv', 'fundos-imobiliarios', 'Renda mensal e exposição ao mercado imobiliário.'],
                ['BDRs (empresas de fora)', 10, 'rv', 'bdrs', 'Diversifica com empresas de outros países.'],
            ],
        ],
    ];
}

/** Selic atual pela HG Finance (cache de 12 h). Devolve ['selic', 'fonte', 'data']. */
function simTaxaSelic()
{
    $cache = sys_get_temp_dir() . '/teeninvest_selic.json';
    if (is_file($cache) && filemtime($cache) > time() - 12 * 3600) {
        $dados = json_decode(file_get_contents($cache), true);
        if (!empty($dados['selic'])) {
            return $dados;
        }
    }

    $ctx = stream_context_create(['http' => ['timeout' => 5]]);
    $json = @file_get_contents('https://api.hgbrasil.com/finance/taxes?format=json&key=d1019797', false, $ctx);
    $res = $json ? json_decode($json, true) : null;
    $taxa = $res['results'][0] ?? null;

    if ($taxa && is_numeric($taxa['selic'] ?? null) && $taxa['selic'] > 0) {
        $dados = ['selic' => (float) $taxa['selic'], 'fonte' => 'HG Finance', 'data' => $taxa['date'] ?? date('Y-m-d')];
        @file_put_contents($cache, json_encode($dados));
        return $dados;
    }
    return ['selic' => SIM_SELIC_PADRAO, 'fonte' => 'estimativa', 'data' => null];
}

/**
 * Taxas anuais (%) de cada cenário para um perfil.
 * Renda fixa rende o CDI; renda variável varia por cenário em relação ao CDI.
 */
function simTaxas($perfil, $selic)
{
    $cdi = $selic - 0.10;
    $premioRv = ['pessimista' => -15, 'esperado' => 3, 'otimista' => 12];

    $pesoRv = 0;
    foreach (simPerfis()[$perfil]['carteira'] as [, $pct, $classe]) {
        if ($classe === 'rv') {
            $pesoRv += $pct / 100;
        }
    }

    $taxas = ['cdi' => $cdi, 'peso_rv' => $pesoRv];
    foreach ($premioRv as $cenario => $premio) {
        $taxas[$cenario] = (1 - $pesoRv) * $cdi + $pesoRv * ($cdi + $premio);
    }
    // Poupança: 0,5% ao mês quando a Selic passa de 8,5%; senão, 70% da Selic (TR desconsiderada)
    $taxas['poupanca'] = $selic > 8.5 ? (pow(1.005, 12) - 1) * 100 : 0.7 * $selic;
    $taxas['inflacao'] = SIM_INFLACAO;
    return $taxas;
}

/**
 * Projeta mês a mês. O aporte entra no fim de cada mês.
 * Devolve as séries mensais e um resumo.
 */
function simProjetar($valorInicial, $aporte, $anos, array $taxas)
{
    $meses = $anos * 12;
    $series = ['investido' => [], 'poupanca' => [], 'pessimista' => [], 'esperado' => [], 'otimista' => []];
    $mensal = [];
    foreach (['poupanca', 'pessimista', 'esperado', 'otimista'] as $s) {
        $mensal[$s] = pow(1 + $taxas[$s] / 100, 1 / 12) - 1;
        $saldo[$s] = $valorInicial;
        $series[$s][] = round($valorInicial, 2);
    }
    $investido = $valorInicial;
    $series['investido'][] = round($investido, 2);

    for ($m = 1; $m <= $meses; $m++) {
        $investido += $aporte;
        $series['investido'][] = round($investido, 2);
        foreach ($mensal as $s => $taxa) {
            $saldo[$s] = $saldo[$s] * (1 + $taxa) + $aporte;
            $series[$s][] = round($saldo[$s], 2);
        }
    }

    $final = fn($s) => end($series[$s]);
    $esperado = $final('esperado');
    return [
        'series' => $series,
        'investido' => $investido,
        'esperado' => $esperado,
        'pessimista' => $final('pessimista'),
        'otimista' => $final('otimista'),
        'poupanca' => $final('poupanca'),
        'juros' => $esperado - $investido,
        // Quanto o valor esperado compraria em dinheiro de hoje
        'esperado_hoje' => $esperado / pow(1 + $taxas['inflacao'] / 100, $anos),
    ];
}

/**
 * Valida o formulário. Devolve [dados, erro]; erro é null quando está tudo certo.
 * Valores monetários aceitam "1.500,50", "1500,50" ou "1500.50".
 */
function simValidar(array $post)
{
    $dinheiro = function ($v) {
        $v = trim((string) $v);
        if ($v === '') {
            return 0.0;
        }
        $v = preg_replace('/[^\d,.]/', '', $v);
        if (str_contains($v, ',')) {
            $v = str_replace(['.', ','], ['', '.'], $v);       // 1.500,50
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $v)) {
            $v = str_replace('.', '', $v);                      // 2.000 ou 1.000.000
        }
        return is_numeric($v) ? round((float) $v, 2) : null;
    };

    $valor = $dinheiro($post['valor_inicial'] ?? '');
    $aporte = $dinheiro($post['aporte_mensal'] ?? '');
    $anos = filter_var($post['anos'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => SIM_ANOS_MIN, 'max_range' => SIM_ANOS_MAX]]);

    if ($valor === null || $aporte === null || $valor < 0 || $aporte < 0) {
        return [null, 'Digite valores em reais válidos.'];
    }
    if ($valor > SIM_LIMITE_VALOR || $aporte > SIM_LIMITE_APORTE) {
        return [null, 'O valor inicial pode ir até R$ 10 milhões e o valor mensal até R$ 100 mil.'];
    }
    if ($valor == 0 && $aporte == 0) {
        return [null, 'Informe um valor inicial, um valor por mês ou os dois.'];
    }
    if ($anos === false) {
        return [null, 'Escolha um prazo entre ' . SIM_ANOS_MIN . ' e ' . SIM_ANOS_MAX . ' anos.'];
    }

    $respostas = [];
    foreach (simPerguntas() as $campo => [, $opcoes]) {
        $r = (string) ($post[$campo] ?? '');
        if (!isset($opcoes[$r])) {
            return [null, 'Responda todas as perguntas sobre o seu perfil.'];
        }
        $respostas[$campo] = $r;
    }

    return [['valor_inicial' => $valor, 'aporte_mensal' => $aporte, 'anos' => $anos, 'respostas' => $respostas], null];
}

/** Junta parâmetros + perfil + taxas + projeção em um só array para a página de resultado. */
function simMontarResultado(array $p)
{
    $taxas = simTaxas($p['perfil'], $p['selic']);
    return $p + ['taxas' => $taxas, 'projecao' => simProjetar($p['valor_inicial'], $p['aporte_mensal'], $p['anos'], $taxas)];
}

/** Uma simulação salva do usuário (ou null se não for dele). */
function simBuscar($con, $id, $idUsuario)
{
    $stmt = mysqli_prepare($con, 'SELECT * FROM tb_simulacao WHERE id_simulacao = ? AND id_usuario = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $id, $idUsuario);
    mysqli_stmt_execute($stmt);
    $linha = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $linha ? simDeLinha($linha) : null;
}

/** Histórico do usuário, mais recente primeiro. */
function simHistorico($con, $idUsuario, $limite = 10)
{
    $stmt = mysqli_prepare($con, 'SELECT * FROM tb_simulacao WHERE id_usuario = ? ORDER BY data_simulacao DESC, id_simulacao DESC LIMIT ?');
    mysqli_stmt_bind_param($stmt, 'ii', $idUsuario, $limite);
    mysqli_stmt_execute($stmt);
    return array_map('simDeLinha', mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC));
}

function simDeLinha(array $l)
{
    return [
        'id' => (int) $l['id_simulacao'],
        'data' => $l['data_simulacao'],
        'valor_inicial' => (float) $l['valor_inicial'],
        'aporte_mensal' => (float) $l['aporte_mensal'],
        'anos' => (int) $l['anos'],
        'respostas' => json_decode($l['respostas'], true) ?: [],
        'pontos' => (int) $l['pontos'],
        'perfil' => $l['perfil'],
        'selic' => (float) $l['selic'],
    ];
}

/** Formata em reais: 1234.5 -> "R$ 1.234,50". */
function reais($v)
{
    return ($v < 0 ? '−' : '') . 'R$ ' . number_format(abs($v), 2, ',', '.');
}

/** Percentual com vírgula: 13.65 -> "13,65%". */
function pct($v, $casas = 2)
{
    return number_format($v, $casas, ',', '.') . '%';
}

/** Grava uma simulação no histórico do usuário e devolve o id. Lança mysqli_sql_exception se falhar. */
function simSalvar($con, $idUsuario, array $s)
{
    $respostas = json_encode($s['respostas']);
    $stmt = mysqli_prepare($con, 'INSERT INTO tb_simulacao (id_usuario, valor_inicial, aporte_mensal, anos, respostas, pontos, perfil, selic) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'iddisisd', $idUsuario, $s['valor_inicial'], $s['aporte_mensal'], $s['anos'], $respostas, $s['pontos'], $s['perfil'], $s['selic']);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($con);
}

/**
 * Depois do login ou do cadastro: se o visitante pediu "Salvar esta simulação",
 * grava a simulação da sessão no histórico dele. Devolve o id salvo, ou null.
 */
function simSalvarPendente($con)
{
    $s = $_SESSION['simulacao'] ?? null;
    if (empty($_SESSION['salvar_simulacao']) || empty($_SESSION['id']) || !isset($s['respostas'])) {
        return null;
    }
    unset($_SESSION['salvar_simulacao']);
    if (!empty($s['id'])) {
        return null; // já está salva
    }
    try {
        $id = simSalvar($con, (int) $_SESSION['id'], $s);
    } catch (mysqli_sql_exception $erro) {
        error_log('Simulador: não foi possível salvar a simulação pendente: ' . $erro->getMessage());
        return null;
    }
    $_SESSION['simulacao']['id'] = $id;
    return $id;
}
