<?php
require __DIR__ . '/../View/base.php';
require __DIR__ . '/../../bd/simulador.php';

// Preenche com o que foi digitado (após erro) ou com a última simulação
$form = $_SESSION['simulador_form'] ?? null;
unset($_SESSION['simulador_form']);
$ultima = $_SESSION['simulacao'] ?? null;
if (!$form && isset($ultima['respostas'])) {
    $form = $ultima['respostas'] + [
        'valor_inicial' => number_format($ultima['valor_inicial'], 2, ',', '.'),
        'aporte_mensal' => number_format($ultima['aporte_mensal'], 2, ',', '.'),
        'anos' => $ultima['anos'],
    ];
}
// Valores vindos da calculadora da página inicial (?aporte=100&anos=10) têm prioridade
if (isset($_GET['aporte']) || isset($_GET['anos'])) {
    $form = $form ?? [];
    if (is_numeric($_GET['aporte'] ?? null) && $_GET['aporte'] >= 0 && $_GET['aporte'] <= SIM_LIMITE_APORTE) {
        $form['aporte_mensal'] = number_format((float) $_GET['aporte'], 2, ',', '.');
    }
    if (ctype_digit((string) ($_GET['anos'] ?? ''))) {
        $form['anos'] = (int) $_GET['anos'];
    }
}
$form = ($form ?? []) + ['valor_inicial' => '', 'aporte_mensal' => '', 'anos' => 5];
$anos = max(SIM_ANOS_MIN, min(SIM_ANOS_MAX, (int) $form['anos']));

$titulo = 'Simulador';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/../View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../View/app_header.php'; ?>

    <main class="container py-12">
        <div class="row justify-content-center">
            <div class="lg:col-8">
                <h1 class="fs-3xl fw-semibold mb-1">Simulador de investimentos</h1>
                <p class="fg-2 mb-7">Conte quanto você quer investir e responda algumas perguntas para descobrir seu perfil.</p>

                <?php include __DIR__ . '/../View/aviso.php'; ?>

                <form id="simulador" name="simulador" action="../validacoes/resultquiz.php" method="POST" class="vstack gap-7">
                    <section class="card shadow-sm" aria-labelledby="secDinheiro">
                        <div class="card-header fw-semibold flex-row align-items-center gap-3" id="secDinheiro">
                            <i class="bi bi-cash-coin fg-primary" aria-hidden="true"></i> Seu dinheiro
                        </div>
                        <div class="card-body">
                            <div class="row g-5">
                                <div class="md:col-6">
                                    <label class="form-label" for="valor_inicial">Quanto você tem para começar?</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="text" inputmode="decimal" class="form-control" id="valor_inicial" name="valor_inicial" placeholder="0,00" value="<?= e($form['valor_inicial']) ?>" autocomplete="off" pattern="[0-9.,]*">
                                    </div>
                                    <div class="form-text">Pode ser zero.</div>
                                </div>
                                <div class="md:col-6">
                                    <label class="form-label" for="aporte_mensal">Quanto consegue guardar por mês?</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="text" inputmode="decimal" class="form-control" id="aporte_mensal" name="aporte_mensal" placeholder="0,00" value="<?= e($form['aporte_mensal']) ?>" autocomplete="off" pattern="[0-9.,]*">
                                    </div>
                                    <div class="form-text">Mesada, salário de estágio, um trabalho extra…</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-flex justify-content-between" for="anos">
                                        <span>Por quanto tempo vai deixar investido?</span>
                                        <output for="anos" id="anosValor" class="fw-semibold fg-primary text-nowrap"><?= $anos ?> ano<?= $anos > 1 ? 's' : '' ?></output>
                                    </label>
                                    <input type="range" class="form-range" id="anos" name="anos" min="<?= SIM_ANOS_MIN ?>" max="<?= SIM_ANOS_MAX ?>" step="1" value="<?= $anos ?>">
                                    <div class="d-flex justify-content-between small fg-3"><span>1 ano</span><span>40 anos</span></div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <?php $n = 1;
                    foreach (simPerguntas() as $campo => [$pergunta, $opcoes]): ?>
                        <fieldset class="card shadow-sm" aria-labelledby="p_<?= $campo ?>">
                            <div class="card-header fw-semibold flex-row align-items-center gap-3" id="p_<?= $campo ?>">
                                <span class="badge theme-primary"><?= $n++ ?></span><?= e($pergunta) ?>
                            </div>
                            <div class="card-body">
                                <?php foreach ($opcoes as $valor => [$rotulo]):
                                    $id = $campo . '_' . $valor; ?>
                                    <div class="form-field">
                                        <input type="radio" class="radio" id="<?= e($id) ?>" name="<?= $campo ?>" value="<?= e($valor) ?>" required <?= (string) ($form[$campo] ?? '') === (string) $valor ? 'checked' : '' ?>>
                                        <label for="<?= e($id) ?>"><?= e($rotulo) ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-between">
                        <a href="simulador.php" class="btn btn-outline theme-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                        <button class="btn btn-solid theme-primary" type="submit">Ver resultado <i class="bi bi-arrow-right"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../View/template.php'; ?>
    <script>
        // Mostra o prazo escolhido ao lado do controle deslizante
        const anos = document.getElementById('anos');
        const anosValor = document.getElementById('anosValor');
        anos.addEventListener('input', () => {
            anosValor.textContent = anos.value + (anos.value === '1' ? ' ano' : ' anos');
        });
    </script>
</body>

</html>
