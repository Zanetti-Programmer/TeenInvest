<?php
require __DIR__ . '/../View/base.php';
require __DIR__ . '/../../bd/simulador.php';

$historico = [];
if ($logado) {
    require_once __DIR__ . '/../../bd/conexao.php';
    $historico = simHistorico($con, (int) $_SESSION['id']);
}
$perfis = simPerfis();

$titulo = 'Simulador';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/../View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../View/app_header.php'; ?>

    <main>
        <section class="simulador-hero" data-bs-theme="dark">
            <div class="container">
                <div class="simulador-hero-conteudo">
                    <p class="text-uppercase small fw-semibold mb-0 opacity-75">Simulador de investimentos</p>
                    <h1 class="fs-5xl fw-bold mb-0">Quanto seu dinheiro pode crescer?</h1>
                    <p class="fs-lg mb-0">
                        Diga quanto tem e quanto consegue guardar por mês. Em 2 minutos você descobre seu perfil de investidor,
                        vê seu dinheiro crescendo num gráfico e compara com a poupança.
                    </p>
                    <div>
                        <a href="perguntas.php" class="btn btn-lg btn-solid theme-primary">
                            Começar <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <div class="container py-12">
            <?php include __DIR__ . '/../View/aviso.php'; ?>

            <?php if ($logado): ?>
                <section id="historico" class="sim-historico">
                    <h2 class="fs-2xl fw-semibold mb-5">Suas simulações</h2>
                    <?php if (!$historico): ?>
                        <div class="card shadow-sm">
                            <div class="card-body text-center fg-2">
                                Você ainda não fez nenhuma simulação. <a href="perguntas.php">Fazer a primeira</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="card shadow-sm">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Data</th>
                                            <th scope="col" class="text-end">Valor inicial</th>
                                            <th scope="col" class="text-end">Por mês</th>
                                            <th scope="col" class="text-end">Prazo</th>
                                            <th scope="col">Perfil</th>
                                            <th scope="col" class="text-end">Resultado esperado</th>
                                            <th scope="col"><span class="visually-hidden">Ações</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($historico as $h):
                                            $res = simMontarResultado($h)['projecao']; ?>
                                            <tr>
                                                <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($h['data'])) ?></td>
                                                <td class="text-end text-nowrap"><?= reais($h['valor_inicial']) ?></td>
                                                <td class="text-end text-nowrap"><?= reais($h['aporte_mensal']) ?></td>
                                                <td class="text-end text-nowrap"><?= $h['anos'] ?> ano<?= $h['anos'] > 1 ? 's' : '' ?></td>
                                                <td><?= $perfis[$h['perfil']]['nome'] ?></td>
                                                <td class="text-end text-nowrap fw-semibold"><?= reais($res['esperado']) ?></td>
                                                <td class="text-end text-nowrap">
                                                    <a href="resultado.php?id=<?= $h['id'] ?>" class="btn btn-sm btn-outline theme-primary">Ver</a>
                                                    <form method="post" action="../validacoes/excluiSimulacao.php" class="d-inline" onsubmit="return confirm('Remover esta simulação do histórico?')">
                                                        <input type="hidden" name="id" value="<?= $h['id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline theme-danger" aria-label="Remover simulação de <?= date('d/m/Y H:i', strtotime($h['data'])) ?>"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <p class="small fg-3 mt-3 mb-0">Mostrando as <?= count($historico) ?> simulações mais recentes.</p>
                    <?php endif; ?>
                </section>
            <?php else: ?>
                <div class="alert theme-info d-flex flex-wrap align-items-center gap-3 mb-0">
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                    <span class="flex-grow-1">Quer guardar suas simulações para comparar depois? <a href="../Login.php">Entre</a> ou <a href="../CriarConta.php">crie uma conta grátis</a>.</span>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include __DIR__ . '/../View/template.php'; ?>
</body>

</html>
