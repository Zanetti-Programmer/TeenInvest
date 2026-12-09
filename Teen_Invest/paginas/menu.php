<?php
require __DIR__ . '/View/base.php';
exigirLogin();
require_once __DIR__ . '/../bd/conexao.php';
require __DIR__ . '/../bd/mercado.php';
require __DIR__ . '/../bd/simulador.php';
require __DIR__ . '/../bd/cursos.php';

$idUsuario = (int) $_SESSION['id'];
$mercado = mercadoDados();
$ultima = simHistorico($con, $idUsuario, 1)[0] ?? null;
$resultado = $ultima ? simMontarResultado($ultima) : null;
$progresso = cursosProgresso($con, $idUsuario);

$atalhos = [
    ['simulador/perguntas.php', 'bi-graph-up-arrow', 'Nova simulação'],
    ['Cursos.php?meus=quero', 'bi-bookmark-check', 'Minha lista de cursos'],
    ['informações.php', 'bi-book', 'Tipos de investimento'],
    ['noticias.php', 'bi-newspaper', 'Notícias do dia'],
    ['mercado.php', 'bi-currency-bitcoin', 'Bitcoin e cotações'],
    ['Perfil.php', 'bi-person', 'Meu perfil'],
];

$titulo = 'Minha área';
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
            <p class="fg-2 mb-0">Aqui ficam suas simulações, seus cursos e o resumo do mercado.</p>
        </div>

        <?php include __DIR__ . '/View/aviso.php'; ?>

        <div class="row g-7 mb-7">
            <!-- Última simulação -->
            <section class="lg:col-6">
                <div class="card shadow-sm h-100 area-card">
                    <div class="card-header flex-row justify-content-between align-items-center fw-semibold">
                        <span><i class="bi bi-graph-up-arrow" aria-hidden="true"></i> Sua última simulação</span>
                        <?php if ($ultima): ?><a href="simulador/simulador.php#historico" class="small fw-normal">Ver histórico</a><?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if ($ultima):
                            $perfil = simPerfis()[$ultima['perfil']]; ?>
                            <p class="mb-0">
                                <span class="badge theme-primary"><i class="bi <?= $perfil['icone'] ?>" aria-hidden="true"></i> <?= $perfil['nome'] ?></span>
                                <span class="small fg-3 ms-2"><?= date('d/m/Y', strtotime($ultima['data'])) ?></span>
                            </p>
                            <p class="mb-0 fg-2">
                                <?php if ($ultima['aporte_mensal'] > 0): ?><?= reais($ultima['aporte_mensal']) ?> por mês<?php else: ?><?= reais($ultima['valor_inicial']) ?><?php endif; ?>
                                durante <?= $ultima['anos'] ?> <?= $ultima['anos'] > 1 ? 'anos' : 'ano' ?> podem virar
                            </p>
                            <p class="mercado-valor fg-primary mb-0"><?= reais($resultado['projecao']['esperado']) ?></p>
                            <div class="d-flex flex-wrap gap-3 mt-auto">
                                <a href="simulador/resultado.php?id=<?= $ultima['id'] ?>" class="btn btn-sm btn-solid theme-primary">Ver resultado</a>
                                <a href="simulador/perguntas.php" class="btn btn-sm btn-outline theme-secondary">Nova simulação</a>
                            </div>
                        <?php else: ?>
                            <p class="fg-2 mb-0">Você ainda não fez nenhuma simulação. Leva 2 minutos: descubra seu perfil de investidor e veja quanto seu dinheiro pode crescer.</p>
                            <div class="mt-auto">
                                <a href="simulador/perguntas.php" class="btn btn-sm btn-solid theme-primary">Fazer minha primeira simulação</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Cursos -->
            <section class="lg:col-6">
                <div class="card shadow-sm h-100 area-card">
                    <div class="card-header fw-semibold"><span><i class="bi bi-mortarboard" aria-hidden="true"></i> Seus cursos</span></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between small">
                            <span>Você concluiu <strong><?= $progresso['concluido'] ?></strong> de <?= $progresso['total'] ?> cursos</span>
                            <span class="fg-2"><?= $progresso['quero'] ?> na sua lista</span>
                        </div>
                        <div class="progress" role="progressbar" aria-label="Cursos concluídos" aria-valuenow="<?= $progresso['concluido'] ?>" aria-valuemin="0" aria-valuemax="<?= $progresso['total'] ?>">
                            <div class="progress-bar" style="width: <?= $progresso['total'] ? round($progresso['concluido'] / $progresso['total'] * 100) : 0 ?>%"></div>
                        </div>
                        <p class="fg-2 mb-0">
                            <?php if ($progresso['quero']): ?>
                                Continue de onde parou: marque "Concluí" quando terminar um curso da sua lista.
                            <?php elseif ($progresso['concluido']): ?>
                                Muito bem! Que tal escolher o próximo curso?
                            <?php else: ?>
                                Escolha um curso e clique em "Quero fazer" para montar sua lista.
                            <?php endif; ?>
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-auto">
                            <?php if ($progresso['quero']): ?>
                                <a href="Cursos.php?meus=quero" class="btn btn-sm btn-solid theme-primary">Ver minha lista</a>
                            <?php endif; ?>
                            <a href="Cursos.php" class="btn btn-sm <?= $progresso['quero'] ? 'btn-outline theme-secondary' : 'btn-solid theme-primary' ?>">Ver cursos</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Mercado -->
        <section class="mb-7" aria-labelledby="tituloMercado">
            <div class="d-flex justify-content-between align-items-end gap-3 mb-5">
                <h2 class="fs-xl fw-semibold mb-0" id="tituloMercado">Mercado hoje</h2>
                <a href="mercado.php" class="small fw-semibold">Gráfico do Bitcoin e todas as cotações <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php if ($mercado): ?>
                <?php include __DIR__ . '/View/mercado_destaques.php'; ?>
            <?php else: ?>
                <p class="fg-2">Não foi possível carregar as cotações agora.</p>
            <?php endif; ?>
        </section>

        <!-- Atalhos -->
        <section aria-labelledby="tituloAtalhos">
            <h2 class="fs-xl fw-semibold mb-5" id="tituloAtalhos">Atalhos</h2>
            <div class="row g-5">
                <?php foreach ($atalhos as [$href, $icone, $rotulo]): ?>
                    <div class="sm:col-6 lg:col-4">
                        <a href="<?= $href ?>" class="area-atalho">
                            <i class="bi <?= $icone ?>" aria-hidden="true"></i>
                            <span class="fw-semibold"><?= $rotulo ?></span>
                            <i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
