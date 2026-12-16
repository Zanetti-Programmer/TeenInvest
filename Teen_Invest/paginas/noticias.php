<?php
require __DIR__ . '/View/base.php';
require_once __DIR__ . '/../bd/conexao.php';
require __DIR__ . '/../bd/noticias.php';

$temas = noticiasTemas();
$tema = isset($temas[$_GET['tema'] ?? '']) ? $_GET['tema'] : null;

// Notícias escolhidas pela equipe (banco de dados) aparecem em "Todas"
$daEquipe = $tema ? [] : mysqli_fetch_all(mysqli_query($con, 'SELECT * FROM tb_noticias ORDER BY id_noticias DESC'), MYSQLI_ASSOC);
$noticias = noticiasBuscar($tema);
$destaque = array_shift($noticias);
const NOTICIAS_POR_VEZ = 12;

/** Imagem da notícia, ou um quadro com ícone quando não houver (ou não carregar). */
function noticiaImagem($src, $icone, $classe = '')
{
    $vazio = '<span class="noticia-sem-img ' . $classe . '"><i class="bi ' . $icone . '" aria-hidden="true"></i></span>';
    if (!$src) {
        return $vazio;
    }
    return '<img src="' . e($src) . '" class="noticia-img ' . $classe . '" alt="" loading="lazy" referrerpolicy="no-referrer"'
        . ' onerror="this.outerHTML=this.nextElementSibling.innerHTML"><template>' . $vazio . '</template>';
}

$titulo = $tema ? 'Notícias de ' . $temas[$tema][0] : 'Notícias';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
    <?php include __DIR__ . '/View/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/View/app_header.php'; ?>

    <main>
        <section class="page-hero">
            <div class="container">
                <h1 class="fs-4xl">Notícias</h1>
                <p class="fs-lg">O que está acontecendo com investimentos, juros, dólar e criptomoedas, explicado por quem acompanha o mercado.</p>
            </div>
        </section>

        <div class="container py-12">
            <?php include __DIR__ . '/View/aviso.php'; ?>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-5 mb-7">
                <nav aria-label="Temas das notícias">
                    <ul class="noticias-temas list-unstyled mb-0">
                        <li><a href="noticias.php" <?= !$tema ? 'aria-current="page"' : '' ?>>Todas</a></li>
                        <?php foreach ($temas as $chave => [$nome, $icone]): ?>
                            <li><a href="?tema=<?= $chave ?>" <?= $tema === $chave ? 'aria-current="page"' : '' ?>><i class="bi <?= $icone ?>" aria-hidden="true"></i> <?= $nome ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <?php if ($admin): ?>
                    <button type="button" class="btn btn-solid theme-primary" data-bs-toggle="dialog" data-bs-target="#noticiaDialog">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i> Indicar notícia
                    </button>
                <?php endif; ?>
            </div>

            <?php if ($daEquipe): ?>
                <section class="mb-12" aria-labelledby="tituloEquipe">
                    <h2 class="fs-xl fw-semibold mb-5" id="tituloEquipe"><i class="bi bi-star-fill fg-warning" aria-hidden="true"></i> A equipe recomenda</h2>
                    <div class="row row-cols-1 md:row-cols-2 lg:row-cols-3 g-7">
                        <?php foreach ($daEquipe as $n): ?>
                            <div class="col">
                                <article class="card h-100 shadow-sm noticia-card">
                                    <?= noticiaImagem($n['img_noticias'] ? '../Img/noticias/' . $n['img_noticias'] : '', 'bi-star') ?>
                                    <div class="card-body">
                                        <p class="small fg-3 mb-0">Indicada por <?= e($n['autor_noticias']) ?></p>
                                        <h3 class="fs-md fw-semibold mb-0">
                                            <a href="<?= e($n['link_noticias']) ?>" target="_blank" rel="noopener" class="stretched-link noticia-link"><?= e($n['titulo_noticias']) ?></a>
                                        </h3>
                                        <p class="small fg-2 mb-0 noticia-resumo"><?= e($n['descricao_noticias']) ?></p>
                                    </div>
                                    <?php if ($admin): ?>
                                        <div class="card-footer noticia-admin">
                                            <form method="post" action="validacoes/excluiNoticias.php" data-confirmar="Remover a indicação &quot;<?= e($n['titulo_noticias']) ?>&quot;?">
                                                <input type="hidden" name="id" value="<?= (int) $n['id_noticias'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline theme-danger"><i class="bi bi-trash" aria-hidden="true"></i> Remover</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (!$destaque): ?>
                <div class="card shadow-sm">
                    <div class="card-body align-items-center text-center py-12">
                        <i class="bi bi-cloud-slash fs-3xl fg-3" aria-hidden="true"></i>
                        <p class="fs-lg fw-semibold mb-0">Não foi possível carregar as notícias agora.</p>
                        <p class="fg-2 mb-0">Tente de novo em alguns minutos.</p>
                    </div>
                </div>
            <?php else: ?>
                <h2 class="visually-hidden">Últimas notícias</h2>

                <!-- Notícia mais recente em destaque -->
                <article class="card shadow-sm noticia-card noticia-destaque mb-7">
                    <?= noticiaImagem($destaque['imagem'], $temas[$destaque['tema']][1]) ?>
                    <div class="card-body">
                        <p class="small mb-0">
                            <span class="badge theme-primary"><?= $temas[$destaque['tema']][0] ?></span>
                            <span class="fg-3 ms-2"><?= e($destaque['fonte']) ?> · <?= noticiaQuando($destaque['data']) ?></span>
                        </p>
                        <h3 class="fs-2xl fw-semibold mb-0">
                            <a href="<?= e($destaque['url']) ?>" target="_blank" rel="noopener" class="stretched-link noticia-link"><?= e($destaque['titulo']) ?></a>
                        </h3>
                        <p class="fg-2 mb-0"><?= e(mb_strimwidth($destaque['resumo'], 0, 260, '…')) ?></p>
                        <span class="fw-semibold small fg-primary mt-auto">Ler no <?= e($destaque['fonte']) ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></span>
                    </div>
                </article>

                <div class="row row-cols-1 md:row-cols-2 lg:row-cols-3 g-7" id="listaNoticias">
                    <?php foreach ($noticias as $i => $n): ?>
                        <div class="col" <?= $i >= NOTICIAS_POR_VEZ ? 'hidden' : '' ?>>
                            <article class="card h-100 shadow-sm noticia-card">
                                <?= noticiaImagem($n['imagem'], $temas[$n['tema']][1]) ?>
                                <div class="card-body">
                                    <p class="small mb-0">
                                        <?php if (!$tema): ?><span class="badge theme-secondary"><?= $temas[$n['tema']][0] ?></span><?php endif; ?>
                                        <span class="fg-3 <?= !$tema ? 'ms-2' : '' ?>"><?= e($n['fonte']) ?> · <?= noticiaQuando($n['data']) ?></span>
                                    </p>
                                    <h3 class="fs-md fw-semibold mb-0">
                                        <a href="<?= e($n['url']) ?>" target="_blank" rel="noopener" class="stretched-link noticia-link"><?= e($n['titulo']) ?></a>
                                    </h3>
                                    <?php if ($n['resumo']): ?>
                                        <p class="small fg-2 mb-0 noticia-resumo"><?= e($n['resumo']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($noticias) > NOTICIAS_POR_VEZ): ?>
                    <div class="text-center mt-7">
                        <button type="button" class="btn btn-outline theme-primary" id="maisNoticias">
                            Mostrar mais notícias <span class="fg-3">(<span id="restantes"><?= count($noticias) - NOTICIAS_POR_VEZ ?></span>)</span>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <aside class="card mercado-entenda mt-12">
                <div class="card-body flex-row flex-wrap align-items-center gap-5">
                    <div class="flex-grow-1">
                        <h2 class="fs-lg fw-semibold mb-1"><i class="bi bi-lightbulb" aria-hidden="true"></i> Notícia não é dica de investimento</h2>
                        <p class="mb-0">
                            Uma ação que subiu hoje pode cair amanhã. Use as notícias para entender o mercado, e não para
                            decidir com pressa. Não entendeu algum termo? Veja a explicação dele.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="informações.php" class="btn btn-sm btn-outline theme-primary">Tipos de investimento</a>
                        <a href="mercado.php" class="btn btn-sm btn-subtle theme-secondary">Cotações do dia</a>
                    </div>
                </div>
            </aside>

            <p class="small fg-3 mt-5 mb-0">
                Notícias do <a href="https://www.infomoney.com.br" target="_blank" rel="noopener">InfoMoney</a>, reunidas pela
                <a href="https://newsapi.org" target="_blank" rel="noopener">NewsAPI</a> e atualizadas a cada hora. Os links abrem o site original.
            </p>
        </div>
    </main>

    <?php if ($admin): ?>
        <dialog class="dialog" id="noticiaDialog" aria-labelledby="noticiaDialogTitulo">
            <form action="validacoes/cadastraNoticia.php" method="POST" enctype="multipart/form-data">
                <div class="dialog-header">
                    <h2 class="dialog-title fs-lg" id="noticiaDialogTitulo">Indicar notícia</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Fechar"></button>
                </div>
                <div class="dialog-body">
                    <div class="row g-5">
                        <div class="col-12">
                            <label class="form-label" for="n_link">Link da notícia</label>
                            <input type="url" id="n_link" class="form-control" name="link" placeholder="https://..." required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="n_titulo">Título</label>
                            <input type="text" id="n_titulo" class="form-control" name="titulo" maxlength="100" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="n_descricao">Por que vale a leitura?</label>
                            <textarea id="n_descricao" class="form-control" name="descricao" maxlength="255" rows="3" required></textarea>
                        </div>
                        <div class="md:col-6">
                            <label class="form-label" for="n_autor">Indicada por</label>
                            <input type="text" id="n_autor" class="form-control" name="autor" maxlength="100" value="<?= e(trim(($_SESSION['pn'] ?? '') . ' ' . ($_SESSION['un'] ?? ''))) ?>" required>
                        </div>
                        <div class="md:col-6">
                            <label class="form-label" for="n_imagem">Imagem <span class="fg-3">(opcional)</span></label>
                            <input type="file" id="n_imagem" class="form-control" name="imagem" accept="image/png,image/jpeg,image/gif,image/webp">
                        </div>
                    </div>
                </div>
                <div class="dialog-footer">
                    <button type="button" class="btn btn-subtle theme-secondary" data-bs-dismiss="dialog">Cancelar</button>
                    <button type="submit" class="btn btn-solid theme-primary">Publicar indicação</button>
                </div>
            </form>
        </dialog>
    <?php endif; ?>

    <?php include __DIR__ . '/View/template.php'; ?>

    <script>
        // "Mostrar mais": revela as próximas notícias, já carregadas na página
        (() => {
            const botao = document.getElementById('maisNoticias');
            if (!botao) return;
            botao.addEventListener('click', () => {
                const ocultas = [...document.querySelectorAll('#listaNoticias > [hidden]')];
                ocultas.slice(0, <?= NOTICIAS_POR_VEZ ?>).forEach((el) => el.hidden = false);
                const resto = ocultas.length - <?= NOTICIAS_POR_VEZ ?>;
                if (resto > 0) {
                    document.getElementById('restantes').textContent = resto;
                } else {
                    botao.parentElement.remove();
                }
                ocultas[0]?.querySelector('a')?.focus();
            });
        })();
    </script>
</body>

</html>
