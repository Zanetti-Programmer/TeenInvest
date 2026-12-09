<?php
require __DIR__ . '/View/base.php';
require_once __DIR__ . '/../bd/conexao.php';

// Notícias cadastradas pela equipe (banco de dados)
$resultado = mysqli_query($con, 'SELECT * FROM tb_noticias ORDER BY id_noticias DESC');
$noticiasBanco = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

/**
 * Busca notícias na NewsAPI, guardando a resposta em cache por 30 minutos
 * (o plano gratuito permite poucas requisições por dia).
 */
function buscarNoticiasApi($termo)
{
    $cache = sys_get_temp_dir() . '/teeninvest_noticias_' . md5($termo) . '.json';
    if (is_file($cache) && filemtime($cache) > time() - 1800) {
        return json_decode(file_get_contents($cache));
    }
    $url = 'https://newsapi.org/v2/everything?' . http_build_query([
        'q' => $termo,
        'language' => 'pt',
        'from' => date('Y-m-d', strtotime('-25 days')),
        'sortBy' => 'publishedAt',
        'pageSize' => 30,
        'apiKey' => '718ce93b25e0449a9d8abb0fd93d2e77',
    ]);
    $ctx = stream_context_create(['http' => [
        'header' => "User-Agent: TeenInvest/1.0\r\n",
        'timeout' => 10,
        'ignore_errors' => true,
    ]]);
    $resposta = @file_get_contents($url, false, $ctx);
    $dados = $resposta ? json_decode($resposta) : null;
    if (($dados->status ?? '') === 'ok') {
        @file_put_contents($cache, $resposta);
        return $dados;
    }
    // Falhou: usa o cache antigo, se existir
    return is_file($cache) ? json_decode(file_get_contents($cache)) : null;
}

$api = buscarNoticiasApi('bitcoin OR investimentos OR "educação financeira"');
$noticiasApi = array_filter($api->articles ?? [], function ($n) {
    return !empty($n->urlToImage) && !empty($n->title) && $n->title !== '[Removed]';
});

$titulo = 'Notícias';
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
                <p class="fs-lg">As principais notícias do mercado financeiro, atualizadas todos os dias.</p>
            </div>
        </section>

        <div class="container py-12">
      <?php include __DIR__ . "/View/aviso.php"; ?>
            <?php if ($admin): ?>
                <details class="card shadow-sm mb-12">
                    <summary class="card-header fw-semibold d-flex flex-row align-items-center gap-3" style="cursor: pointer">
                        <i class="bi bi-plus-circle"></i> Cadastrar notícia
                    </summary>
                    <div class="card-body">
                        <form name="cadastraNoticia" action="validacoes/cadastraNoticia.php" method="POST" enctype="multipart/form-data" class="row g-5">
                            <div class="md:col-8">
                                <label class="form-label" for="titulo">Título</label>
                                <input type="text" id="titulo" class="form-control" name="titulo" maxlength="100" required>
                            </div>
                            <div class="md:col-4">
                                <label class="form-label" for="autor">Autor</label>
                                <input type="text" id="autor" class="form-control" name="autor" maxlength="100" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="descricao">Descrição</label>
                                <textarea id="descricao" class="form-control" name="descricao" maxlength="255" required rows="3"></textarea>
                            </div>
                            <div class="md:col-8">
                                <label class="form-label" for="link">Link da publicação</label>
                                <input type="url" id="link" class="form-control" name="link" placeholder="https://..." required>
                            </div>
                            <div class="md:col-4">
                                <label class="form-label" for="imagem">Imagem</label>
                                <input type="file" id="imagem" class="form-control" name="imagem" accept="image/*">
                            </div>
                            <div class="col-12">
                                <button class="btn btn-solid theme-primary" name="cadastrar" value="cadastrar">Cadastrar notícia</button>
                            </div>
                        </form>
                    </div>
                </details>
            <?php endif; ?>

            <?php if ($noticiasBanco): ?>
                <h2 class="fs-2xl fw-semibold mb-7">Destaques da equipe</h2>
                <div class="row row-cols-1 md:row-cols-2 lg:row-cols-3 g-7 mb-12">
                    <?php foreach ($noticiasBanco as $n): ?>
                        <div class="col">
                            <article class="card card-hover h-100 shadow-sm">
                                <img src="../Img/noticias/<?= e($n['img_noticias']) ?>" class="card-img-top noticia-img" alt="">
                                <div class="card-body">
                                    <h3 class="fs-lg fw-semibold mb-0"><?= e($n['titulo_noticias']) ?></h3>
                                    <p class="small fg-2 mb-0"><?= e($n['descricao_noticias']) ?></p>
                                    <p class="small fg-3 mb-0"><?= e($n['autor_noticias']) ?></p>
                                </div>
                                <div class="card-footer d-flex gap-3">
                                    <a class="btn btn-sm btn-solid theme-primary" href="<?= e($n['link_noticias']) ?>" target="_blank" rel="noopener">Ler mais</a>
                                    <?php if ($admin): ?>
                                        <form method="post" action="validacoes/excluiNoticias.php" onsubmit="return confirm('Deseja realmente excluir a notícia?')">
                      <input type="hidden" name="id" value="<?= (int) $n['id_noticias'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline theme-danger">Excluir</button>
                    </form>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h2 class="fs-2xl fw-semibold mb-7">Últimas do mercado</h2>
            <?php if (!$noticiasApi): ?>
                <p class="fg-2">Não foi possível carregar as notícias agora. Tente novamente mais tarde.</p>
            <?php endif; ?>
            <div class="row row-cols-1 md:row-cols-2 lg:row-cols-3 g-7">
                <?php foreach ($noticiasApi as $n):
                    $data = strtotime($n->publishedAt ?? ''); ?>
                    <div class="col">
                        <article class="card card-hover h-100 shadow-sm">
                            <img src="<?= e($n->urlToImage) ?>" class="card-img-top noticia-img" alt="" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">
                            <div class="card-body">
                                <p class="small fg-3 mb-0">
                                    <?= e($n->source->name ?? '') ?><?= $data ? ' · ' . date('d/m/Y H:i', $data) : '' ?>
                                </p>
                                <h3 class="fs-lg fw-semibold mb-0"><?= e($n->title) ?></h3>
                                <p class="small fg-2 mb-0"><?= e(mb_strimwidth(strip_tags($n->description ?? ''), 0, 220, '…')) ?></p>
                            </div>
                            <div class="card-footer">
                                <a class="btn btn-sm btn-outline theme-primary" href="<?= e($n->url) ?>" target="_blank" rel="noopener">Ler mais <i class="bi bi-box-arrow-up-right"></i></a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="small fg-3 mt-7">Notícias fornecidas por <a href="https://newsapi.org" target="_blank" rel="noopener">NewsAPI</a>.</p>
        </div>
    </main>

    <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
