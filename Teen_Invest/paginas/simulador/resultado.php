<?php
require __DIR__ . '/../View/base.php';
require __DIR__ . '/../../bd/simulador.php';

// Simulação salva (?id=) do próprio usuário, ou a última da sessão
$sim = null;
if (isset($_GET['id'])) {
    if ($logado) {
        require_once __DIR__ . '/../../bd/conexao.php';
        $sim = simBuscar($con, (int) $_GET['id'], (int) $_SESSION['id']);
    }
    if (!$sim) {
        $_SESSION['aviso'] = ['tipo' => 'danger', 'texto' => 'Simulação não encontrada.'];
        header('Location: simulador.php');
        exit;
    }
} elseif (isset($_SESSION['simulacao']['respostas'])) {
    $sim = $_SESSION['simulacao'];
} else {
    header('Location: perguntas.php');
    exit;
}

$salva = $logado && !empty($sim['id']);
$r = simMontarResultado($sim);
$p = $r['projecao'];
$t = $r['taxas'];
$perfil = simPerfis()[$r['perfil']];
$anos = $r['anos'];
$txtAnos = $anos . ($anos > 1 ? ' anos' : ' ano');
$pctJuros = $p['esperado'] > 0 ? max(0, $p['juros']) / $p['esperado'] * 100 : 0;
$difPoupanca = $p['esperado'] - $p['poupanca'];
$selicInfo = simTaxaSelic();

// Cores da barra da carteira (paleta categórica validada, em ordem fixa)
$coresCarteira = ['#257de0', '#f47230', '#00b894', '#f2a600', '#ee7fac'];

// Linha do tempo resumida para a tabela (um ponto por ano)
$tabela = [];
for ($a = 1; $a <= $anos; $a++) {
    $i = $a * 12;
    $tabela[] = [$a, $p['series']['investido'][$i], $p['series']['poupanca'][$i], $p['series']['pessimista'][$i], $p['series']['esperado'][$i], $p['series']['otimista'][$i]];
}

$titulo = 'Resultado do simulador';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/../View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../View/app_header.php'; ?>

    <main class="container py-12">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-5 mb-7">
            <div>
                <h1 class="fs-3xl fw-semibold mb-1">Olá, <?= e($_SESSION['pn'] ?? 'investidor') ?>! Veja seu resultado</h1>
                <p class="fg-2 mb-0">
                    <?php if ($r['valor_inicial'] > 0): ?>Começando com <strong><?= reais($r['valor_inicial']) ?></strong><?php endif; ?>
                    <?php if ($r['valor_inicial'] > 0 && $r['aporte_mensal'] > 0): ?> e guardando<?php elseif ($r['aporte_mensal'] > 0): ?>Guardando<?php endif; ?>
                    <?php if ($r['aporte_mensal'] > 0): ?> <strong><?= reais($r['aporte_mensal']) ?> por mês</strong><?php endif; ?>
                    durante <strong><?= $txtAnos ?></strong>.
                </p>
            </div>
            <div class="d-flex gap-3 flex-wrap">
                <?php if ($salva): ?>
                    <span class="btn btn-subtle theme-success pe-none"><i class="bi bi-bookmark-check"></i> Salva no histórico</span>
                <?php else: ?>
                    <form action="../validacoes/salvarSimulacao.php" method="post">
                        <button type="submit" class="btn btn-solid theme-primary"><i class="bi bi-bookmark-plus"></i> Salvar esta simulação</button>
                    </form>
                <?php endif; ?>
                <a href="perguntas.php" class="btn btn-outline theme-secondary"><i class="bi bi-pencil"></i> Ajustar valores</a>
                <?php if ($logado): ?>
                    <a href="simulador.php#historico" class="btn btn-outline theme-secondary"><i class="bi bi-clock-history"></i> Histórico</a>
                <?php endif; ?>
            </div>
        </div>

        <?php include __DIR__ . '/../View/aviso.php'; ?>

        <!-- Números principais -->
        <div class="row g-5 mb-7">
            <div class="sm:col-6 xl:col-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="small fg-2 mb-0">Você vai guardar</p>
                        <p class="sim-valor fw-semibold mb-0"><?= reais($p['investido']) ?></p>
                        <p class="small fg-3 mb-0">do seu próprio bolso</p>
                    </div>
                </div>
            </div>
            <div class="sm:col-6 xl:col-3">
                <div class="card shadow-sm h-100 sim-destaque">
                    <div class="card-body">
                        <p class="small fg-2 mb-0">Na sua carteira, você teria</p>
                        <p class="sim-valor fw-semibold fg-primary mb-0"><?= reais($p['esperado']) ?></p>
                        <p class="small fg-3 mb-0">entre <?= reais($p['pessimista']) ?> e <?= reais($p['otimista']) ?></p>
                    </div>
                </div>
            </div>
            <div class="sm:col-6 xl:col-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="small fg-2 mb-0">Ganho com juros</p>
                        <p class="sim-valor fw-semibold mb-0 <?= $p['juros'] >= 0 ? 'fg-success' : 'fg-danger' ?>"><?= ($p['juros'] >= 0 ? '+' : '') . reais($p['juros']) ?></p>
                        <p class="small fg-3 mb-0"><?= pct($pctJuros, 0) ?> do total veio dos juros</p>
                    </div>
                </div>
            </div>
            <div class="sm:col-6 xl:col-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="small fg-2 mb-0">Na poupança, seria</p>
                        <p class="sim-valor fw-semibold mb-0"><?= reais($p['poupanca']) ?></p>
                        <p class="small fg-3 mb-0">
                            <?= $difPoupanca >= 0 ? reais($difPoupanca) . ' a menos que a carteira' : reais(-$difPoupanca) . ' a mais que a carteira' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico -->
        <section class="card shadow-sm mb-7" aria-labelledby="tituloGrafico">
            <div class="card-header flex-row flex-wrap align-items-center justify-content-between gap-3">
                <h2 class="fs-md fw-semibold mb-0" id="tituloGrafico">Como seu dinheiro cresce</h2>
                <ul class="sim-legenda list-unstyled mb-0">
                    <li><span class="sim-amostra sim-l-esperado"></span>Carteira (esperado)</li>
                    <li><span class="sim-amostra sim-l-faixa"></span>Pessimista a otimista</li>
                    <li><span class="sim-amostra sim-l-poupanca"></span>Poupança</li>
                    <li><span class="sim-amostra sim-l-investido"></span>Dinheiro guardado</li>
                </ul>
            </div>
            <div class="card-body">
                <div class="sim-grafico-area">
                    <div id="grafico" class="sim-grafico" tabindex="0" role="img"
                        aria-label="Gráfico da evolução do dinheiro em <?= $txtAnos ?>: carteira chega a <?= reais($p['esperado']) ?>, poupança a <?= reais($p['poupanca']) ?> e o dinheiro guardado soma <?= reais($p['investido']) ?>. Use as setas para ver mês a mês."></div>
                </div>
                <p class="small fg-3 mb-0">
                    A área azul mostra o que pode acontecer entre um cenário ruim e um cenário bom para a Bolsa.
                    Passe o mouse (ou use as setas do teclado) para ver os valores de cada mês.
                </p>
                <details class="sim-tabela">
                    <summary class="small fw-semibold">Ver tabela ano a ano</summary>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th scope="col">Ano</th>
                                    <th scope="col" class="text-end">Guardado</th>
                                    <th scope="col" class="text-end">Poupança</th>
                                    <th scope="col" class="text-end">Pessimista</th>
                                    <th scope="col" class="text-end">Esperado</th>
                                    <th scope="col" class="text-end">Otimista</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tabela as [$a, $inv, $poup, $pess, $esp, $otim]): ?>
                                    <tr>
                                        <th scope="row"><?= $a ?>º</th>
                                        <td class="text-end text-nowrap"><?= reais($inv) ?></td>
                                        <td class="text-end text-nowrap"><?= reais($poup) ?></td>
                                        <td class="text-end text-nowrap"><?= reais($pess) ?></td>
                                        <td class="text-end text-nowrap fw-semibold"><?= reais($esp) ?></td>
                                        <td class="text-end text-nowrap"><?= reais($otim) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
            </div>
        </section>

        <div class="row g-7 mb-7">
            <!-- Perfil -->
            <div class="lg:col-5">
                <section class="card shadow-sm h-100" aria-labelledby="tituloPerfil">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-5">
                            <span class="perfil-icone badge theme-primary"><i class="bi <?= $perfil['icone'] ?>" aria-hidden="true"></i></span>
                            <div>
                                <p class="small fg-2 mb-0">Seu perfil de investidor</p>
                                <h2 class="fs-2xl fw-semibold mb-0" id="tituloPerfil"><?= $perfil['nome'] ?></h2>
                            </div>
                        </div>

                        <div class="sim-escala" aria-label="Pontuação <?= $r['pontos'] ?> de <?= SIM_PONTOS_MAX ?>">
                            <div class="sim-escala-trilho">
                                <span class="sim-escala-marca" style="left: <?= round($r['pontos'] / SIM_PONTOS_MAX * 100, 1) ?>%"></span>
                            </div>
                            <div class="d-flex justify-content-between small fg-2">
                                <span class="<?= $r['perfil'] === 'conservador' ? 'fw-semibold fg-1' : '' ?>">Conservador</span>
                                <span class="<?= $r['perfil'] === 'moderado' ? 'fw-semibold fg-1' : '' ?>">Moderado</span>
                                <span class="<?= $r['perfil'] === 'arrojado' ? 'fw-semibold fg-1' : '' ?>">Arrojado</span>
                            </div>
                        </div>

                        <p class="mb-0"><?= e($perfil['descricao']) ?></p>

                        <?php if (($r['respostas']['objetivo'] ?? '') === 'reserva'): ?>
                            <div class="alert theme-info small mb-0 d-flex gap-3">
                                <i class="bi bi-lightbulb" aria-hidden="true"></i>
                                <span>Como é uma reserva de emergência, deixe esse dinheiro em renda fixa com resgate no mesmo dia, como Tesouro Selic ou CDB de liquidez diária.</span>
                            </div>
                        <?php elseif ($anos <= 2 && $r['perfil'] !== 'conservador'): ?>
                            <div class="alert theme-warning small mb-0 d-flex gap-3">
                                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                                <span>Em <?= $txtAnos ?> a Bolsa pode não ter tempo de se recuperar de uma queda. Para prazos curtos, prefira renda fixa.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <!-- Carteira -->
            <div class="lg:col-7">
                <section class="card shadow-sm h-100" aria-labelledby="tituloCarteira">
                    <div class="card-header flex-row align-items-center justify-content-between gap-3">
                        <h2 class="fs-md fw-semibold mb-0" id="tituloCarteira">Como dividir seu dinheiro</h2>
                        <span class="small fg-2 text-nowrap">Renda fixa <?= pct((1 - $t['peso_rv']) * 100, 0) ?> · Variável <?= pct($t['peso_rv'] * 100, 0) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="sim-alocacao" role="img" aria-label="Divisão da carteira: <?= e(implode(', ', array_map(fn($c) => $c[0] . ' ' . $c[1] . '%', $perfil['carteira']))) ?>">
                            <?php foreach ($perfil['carteira'] as $k => [$nome, $pctItem]): ?>
                                <span style="flex-grow: <?= $pctItem ?>; background: <?= $coresCarteira[$k] ?>" title="<?= e($nome) ?>: <?= $pctItem ?>%"></span>
                            <?php endforeach; ?>
                        </div>
                        <ul class="list-unstyled mb-0 vstack gap-3">
                            <?php foreach ($perfil['carteira'] as $k => [$nome, $pctItem, $classe, $ancora, $desc]): ?>
                                <li class="d-flex gap-3">
                                    <span class="sim-quadrado" style="background: <?= $coresCarteira[$k] ?>" aria-hidden="true"></span>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between gap-3">
                                            <a class="fw-semibold" href="../informações.php#<?= e($ancora) ?>"><?= e($nome) ?></a>
                                            <span class="fw-semibold text-nowrap"><?= $pctItem ?>%</span>
                                        </div>
                                        <div class="small fg-2">
                                            <?= e($desc) ?>
                                            <span class="badge <?= $classe === 'rf' ? 'theme-secondary' : 'theme-primary' ?> fw-normal"><?= $classe === 'rf' ? 'Renda fixa' : 'Renda variável' ?></span>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>
            </div>
        </div>

        <!-- Premissas -->
        <details class="card shadow-sm mb-7 sim-premissas">
            <summary class="card-header fw-semibold flex-row align-items-center gap-3">
                <i class="bi bi-calculator fg-primary" aria-hidden="true"></i> Como calculamos
                <i class="bi bi-chevron-down ms-auto sim-seta" aria-hidden="true"></i>
            </summary>
            <div class="card-body">
                <div class="row g-5 small">
                    <div class="md:col-6">
                        <ul class="mb-0">
                            <li>
                                <strong>Selic: <?= pct($r['selic']) ?> ao ano</strong>
                                <?php if (isset($_GET['id']) && abs($r['selic'] - $selicInfo['selic']) > 0.001): ?>
                                    (taxa do dia da simulação; hoje está em <?= pct($selicInfo['selic']) ?>)
                                <?php elseif ($selicInfo['fonte'] === 'HG Finance'): ?>
                                    (taxa atual, fonte HG Finance)
                                <?php else: ?>
                                    (estimativa: não foi possível consultar a taxa atual)
                                <?php endif; ?>
                            </li>
                            <li>Renda fixa rende o CDI: <strong><?= pct($t['cdi']) ?> ao ano</strong>.</li>
                            <li>Renda variável: CDI −15 pontos no cenário pessimista, +3 no esperado e +12 no otimista.</li>
                            <li>Poupança: <strong><?= pct($t['poupanca']) ?> ao ano</strong> (regra oficial, sem a TR).</li>
                        </ul>
                    </div>
                    <div class="md:col-6">
                        <ul class="mb-0">
                            <li>Sua carteira (<?= pct($t['peso_rv'] * 100, 0) ?> em renda variável) rende
                                <strong><?= pct($t['pessimista'], 1) ?></strong>, <strong><?= pct($t['esperado'], 1) ?></strong> ou
                                <strong><?= pct($t['otimista'], 1) ?></strong> ao ano em cada cenário.</li>
                            <li>Juros compostos mês a mês; o valor mensal entra no fim de cada mês.</li>
                            <li>Valores antes do Imposto de Renda e de taxas.</li>
                            <li>Com inflação de <?= pct($t['inflacao'], 1) ?> ao ano, <?= reais($p['esperado']) ?> daqui a <?= $txtAnos ?>
                                compram o mesmo que <strong><?= reais($p['esperado_hoje']) ?></strong> hoje.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </details>

        <?php if (!$salva): ?>
            <section class="card shadow-sm mb-7 sim-salvar" aria-labelledby="tituloSalvar">
                <div class="card-body flex-row flex-wrap align-items-center gap-5">
                    <span class="sim-salvar-icone"><i class="bi bi-bookmark-plus" aria-hidden="true"></i></span>
                    <div class="flex-grow-1">
                        <h2 class="fs-lg fw-semibold mb-1" id="tituloSalvar">Salvar esta simulação</h2>
                        <p class="fg-2 mb-0">
                            <?php if ($logado): ?>
                                Guarde no seu histórico para comparar depois com outras simulações.
                            <?php else: ?>
                                Crie uma conta grátis (ou entre) e ela fica no seu histórico para comparar depois. Você não perde nada do que fez.
                            <?php endif; ?>
                        </p>
                    </div>
                    <form action="../validacoes/salvarSimulacao.php" method="post" class="d-flex flex-wrap gap-3">
                        <?php if ($logado): ?>
                            <button type="submit" class="btn btn-solid theme-primary">Salvar no histórico</button>
                        <?php else: ?>
                            <button type="submit" name="destino" value="cadastro" class="btn btn-solid theme-primary">Criar conta e salvar</button>
                            <button type="submit" name="destino" value="login" class="btn btn-outline theme-secondary">Já tenho conta</button>
                        <?php endif; ?>
                    </form>
                </div>
            </section>
        <?php endif; ?>

        <p class="small fg-3 mb-7">
            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
            Simulação educativa. As taxas de cada cenário são hipóteses, não previsões, e não são recomendação de investimento.
            Rentabilidade passada não garante rentabilidade futura.
        </p>

        <div class="d-flex flex-wrap gap-3">
            <a href="perguntas.php" class="btn btn-solid theme-primary"><i class="bi bi-arrow-repeat"></i> Simular de novo</a>
            <a href="../informações.php" class="btn btn-outline theme-secondary">Conhecer os investimentos</a>
        </div>
    </main>

    <script type="application/json" id="dadosGrafico"><?= json_encode(['series' => $p['series']]) ?></script>
    <?php include __DIR__ . '/../View/template.php'; ?>
    <script src="<?= asset('js/simulador-grafico.js') ?>" defer></script>
</body>

</html>
