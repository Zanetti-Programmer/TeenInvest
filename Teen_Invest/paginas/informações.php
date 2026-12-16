<?php
require __DIR__ . '/View/base.php';
require __DIR__ . '/../bd/conteudo.php';

$investimentos = investimentos();
$conceitos = conceitosFinanceiros();
$tipos = ['rf' => 'Renda fixa', 'rv' => 'Renda variável', 'outros' => 'Fundos e outros'];
$riscos = [0 => 'Depende', 1 => 'Baixo', 2 => 'Médio', 3 => 'Alto', 4 => 'Muito alto'];

/** Link externo abre em nova aba; link do próprio site, não. */
function linkFonte(array $fonte, $classe)
{
    [$texto, $url] = $fonte;
    $externo = str_starts_with($url, 'http');
    return '<a class="' . $classe . '" href="' . e($url) . '"' . ($externo ? ' target="_blank" rel="noopener"' : '') . '>'
        . e($texto) . ($externo ? ' <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>' : ' <i class="bi bi-arrow-right" aria-hidden="true"></i>') . '</a>';
}

$titulo = 'Informações';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
    <meta name="description" content="Poupança, Tesouro Direto, CDB, ações, fundos imobiliários, criptomoedas: cada investimento explicado de um jeito simples.">
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main>
        <section class="page-hero">
            <div class="container">
                <h1 class="fs-4xl">Tipos de investimento</h1>
                <p class="fs-lg">Cada investimento explicado sem complicação: quanto precisa para começar, quando dá para tirar o dinheiro e qual é o risco.</p>
            </div>
        </section>

        <div class="container py-12">
            <!-- Renda fixa x renda variável -->
            <div class="row g-7 mb-12">
                <div class="md:col-6">
                    <div class="card h-100 info-tipo info-tipo-rf">
                        <div class="card-body">
                            <h2 class="fs-xl fw-semibold mb-0"><i class="bi bi-shield-check" aria-hidden="true"></i> Renda fixa</h2>
                            <p class="mb-0">
                                Você empresta dinheiro (para o governo ou um banco) e já sabe, ou consegue estimar, quanto vai receber.
                                Rende menos, mas oscila pouco. É por onde quase todo mundo começa.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="md:col-6">
                    <div class="card h-100 info-tipo info-tipo-rv">
                        <div class="card-body">
                            <h2 class="fs-xl fw-semibold mb-0"><i class="bi bi-graph-up" aria-hidden="true"></i> Renda variável</h2>
                            <p class="mb-0">
                                O valor muda todo dia, conforme o mercado. Pode render bem mais no longo prazo, mas também pode
                                dar prejuízo. Só invista o que você pode deixar parado por anos.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <section aria-labelledby="tituloInvestimentos">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-5 mb-7">
                    <h2 class="fs-2xl fw-semibold mb-0" id="tituloInvestimentos">Investimentos</h2>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <ul class="noticias-temas list-unstyled mb-0" role="group" aria-label="Filtrar por tipo">
                            <li><button type="button" data-filtro="" aria-pressed="true">Todos</button></li>
                            <?php foreach ($tipos as $chave => $nome): ?>
                                <li><button type="button" data-filtro="<?= $chave ?>" aria-pressed="false"><?= $nome ?></button></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="input-group info-busca">
                            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <input type="search" class="form-control" id="buscaInvestimento" placeholder="Buscar…" aria-label="Buscar investimento">
                        </div>
                    </div>
                </div>

                <div class="row row-cols-1 md:row-cols-2 xl:row-cols-3 g-7" id="listaInvestimentos">
                    <?php foreach ($investimentos as $inv): ?>
                        <div class="col" data-tipo="<?= $inv['tipo'] ?>" data-busca="<?= e(mb_strtolower($inv['titulo'] . ' ' . $inv['texto'])) ?>">
                            <article class="card h-100 shadow-sm info-card" id="<?= ancora($inv['titulo']) ?>">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div class="info-icone"><i class="bi <?= $inv['icone'] ?>" aria-hidden="true"></i></div>
                                        <span class="badge <?= $inv['tipo'] === 'rf' ? 'theme-primary' : ($inv['tipo'] === 'rv' ? 'theme-warning' : 'theme-secondary') ?>"><?= $tipos[$inv['tipo']] ?></span>
                                    </div>
                                    <h3 class="fs-lg fw-semibold mb-0"><?= e($inv['titulo']) ?></h3>
                                    <p class="fg-2 mb-0"><?= e($inv['texto']) ?></p>

                                    <div class="info-risco" data-nivel="<?= $inv['risco'] ?>">
                                        <span class="small fg-2">Risco</span>
                                        <?php if ($inv['risco']): ?>
                                            <span class="info-risco-barras" aria-hidden="true"><?= str_repeat('<span></span>', 4) ?></span>
                                        <?php endif; ?>
                                        <strong class="small"><?= $riscos[$inv['risco']] ?><?= $inv['risco'] ? '' : ' do tipo' ?></strong>
                                    </div>

                                    <dl class="info-fatos small mb-0">
                                        <?php foreach ($inv['fatos'] as $rotulo => $valor): ?>
                                            <div>
                                                <dt><?= e($rotulo) ?></dt>
                                                <dd><?= e($valor) ?></dd>
                                            </div>
                                        <?php endforeach; ?>
                                    </dl>
                                </div>
                                <div class="card-footer small">
                                    <?= linkFonte($inv['fonte'], '') ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="fg-2 text-center py-7 mb-0" id="semResultado" hidden>
                    Nenhum investimento encontrado. <button type="button" class="btn btn-sm btn-subtle theme-secondary" id="limparFiltros">Limpar filtros</button>
                </p>
            </section>

            <!-- Conceitos -->
            <section class="mt-12" aria-labelledby="tituloConceitos">
                <h2 class="fs-2xl fw-semibold mb-1" id="tituloConceitos">Conceitos que você precisa conhecer</h2>
                <p class="fg-2 mb-7">Antes de escolher onde investir, vale entender estas ideias.</p>
                <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 g-5">
                    <?php foreach ($conceitos as [$nome, $icone, $texto, $link]): ?>
                        <div class="col">
                            <article class="card h-100 info-conceito info-card" id="<?= ancora($nome) ?>">
                                <div class="card-body">
                                    <h3 class="fs-md fw-semibold mb-0 d-flex align-items-center gap-3">
                                        <i class="bi <?= $icone ?> fg-primary" aria-hidden="true"></i> <?= e($nome) ?>
                                    </h3>
                                    <p class="small fg-2 mb-0"><?= e($texto) ?></p>
                                    <?php if ($link): ?>
                                        <p class="small fw-semibold mb-0 mt-auto"><?= linkFonte($link, '') ?></p>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Chamada para o simulador -->
            <section class="card shadow-sm sim-salvar mt-12">
                <div class="card-body flex-row flex-wrap align-items-center gap-5">
                    <span class="sim-salvar-icone"><i class="bi bi-compass" aria-hidden="true"></i></span>
                    <div class="flex-grow-1">
                        <h2 class="fs-lg fw-semibold mb-1">Qual desses combina com você?</h2>
                        <p class="fg-2 mb-0">Responda 4 perguntas no simulador e veja uma sugestão de carteira para o seu perfil.</p>
                    </div>
                    <a href="simulador/simulador.php" class="btn btn-solid theme-primary">Descobrir meu perfil</a>
                </div>
            </section>

            <p class="small fg-3 mt-7 mb-0">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                Conteúdo educativo, não é recomendação de investimento. Valores mínimos, prazos e regras de imposto mudam com o tempo:
                confira sempre na instituição antes de investir.
            </p>
        </div>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>

    <script>
        // Filtro por tipo + busca, sem recarregar a página
        (() => {
            const cartoes = [...document.querySelectorAll('#listaInvestimentos > .col')];
            const botoes = [...document.querySelectorAll('[data-filtro]')];
            const busca = document.getElementById('buscaInvestimento');
            const vazio = document.getElementById('semResultado');
            let tipo = '';

            const normalizar = (t) => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
            const aplicar = () => {
                const termo = normalizar(busca.value.trim());
                let visiveis = 0;
                cartoes.forEach((c) => {
                    const ok = (!tipo || c.dataset.tipo === tipo) && (!termo || normalizar(c.dataset.busca).includes(termo));
                    c.hidden = !ok;
                    visiveis += ok;
                });
                vazio.hidden = visiveis > 0;
                botoes.forEach((b) => b.setAttribute('aria-pressed', b.dataset.filtro === tipo));
            };

            botoes.forEach((b) => b.addEventListener('click', () => { tipo = b.dataset.filtro; aplicar(); }));
            busca.addEventListener('input', aplicar);
            document.getElementById('limparFiltros').addEventListener('click', () => { tipo = ''; busca.value = ''; aplicar(); busca.focus(); });

            // Veio de um link para um cartão (#cdb): garante que ele esteja visível
            const alvo = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
            if (alvo) alvo.scrollIntoView({ block: 'center' });
        })();
    </script>
</body>

</html>
