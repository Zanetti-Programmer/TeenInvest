<?php
require __DIR__ . '/View/base.php';
require_once __DIR__ . '/../bd/conexao.php';

$busca = trim($_GET['pesquisar'] ?? $_POST['pesquisar'] ?? '');
if ($busca !== '') {
    $stmt = mysqli_prepare($con, 'SELECT * FROM tb_cursos WHERE nome_cursos LIKE ? ORDER BY id_curos DESC');
    $termo = '%' . $busca . '%';
    mysqli_stmt_bind_param($stmt, 's', $termo);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    $resultado = mysqli_query($con, 'SELECT * FROM tb_cursos ORDER BY id_curos DESC');
}
$cursos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

$titulo = 'Cursos';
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
        <h1 class="fs-4xl">Cursos</h1>
        <p class="fs-lg">Alguns cursos para você que quer aprender mais sobre educação financeira!</p>
        <form class="d-flex gap-3 mx-auto mt-7" style="max-width: 28rem" method="get" action="Cursos.php" role="search">
          <input class="form-control" type="search" name="pesquisar" value="<?= e($busca) ?>" placeholder="Pesquisar cursos..." aria-label="Pesquisar cursos">
          <button class="btn btn-solid theme-primary" type="submit"><i class="bi bi-search"></i><span class="visually-hidden">Buscar</span></button>
        </form>
      </div>
    </section>

    <div class="container py-12">
      <?php include __DIR__ . "/View/aviso.php"; ?>
      <?php if ($admin): ?>
        <details class="card shadow-sm mb-12">
          <summary class="card-header fw-semibold d-flex flex-row align-items-center gap-3" style="cursor: pointer">
            <i class="bi bi-plus-circle"></i> Cadastrar curso
          </summary>
          <div class="card-body">
            <form name="CadastraCurso" action="validacoes/cadastraCursos.php" method="POST" enctype="multipart/form-data" class="row g-5">
              <div class="md:col-6">
                <label class="form-label" for="nomeCurso">Nome do curso</label>
                <input type="text" id="nomeCurso" class="form-control" name="nomeCurso" required>
              </div>
              <div class="md:col-3">
                <label class="form-label" for="preco">Preço</label>
                <input type="text" id="preco" class="form-control" placeholder="Ex.: 49.90 ou Grátis" name="preco" required>
              </div>
              <div class="md:col-3">
                <label class="form-label" for="imagem">Imagem</label>
                <input type="file" id="imagem" class="form-control" name="imagem" accept="image/*">
              </div>
              <div class="col-12">
                <label class="form-label" for="descricao">Descrição</label>
                <textarea id="descricao" class="form-control" name="descricao" required rows="5">Público-alvo: Iniciantes/Iniciados/Jovens e Adultos<br>
Carga horária: Total em horas<br>
Formato: Online ou não<br>
Oferece certificado? Sim/Não</textarea>
              </div>
              <div class="col-12">
                <label class="form-label" for="link">Link do curso</label>
                <input type="url" id="link" class="form-control" name="link" placeholder="https://..." required>
              </div>
              <div class="col-12">
                <button class="btn btn-solid theme-primary" name="cadastrar" value="cadastrar">Cadastrar curso</button>
              </div>
            </form>
          </div>
        </details>
      <?php endif; ?>

      <?php if ($busca !== ''): ?>
        <p class="fg-2 mb-7">
          <?= count($cursos) ?> resultado(s) para "<strong><?= e($busca) ?></strong>" —
          <a href="Cursos.php">ver todos</a>
        </p>
      <?php endif; ?>

      <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 g-7">
        <?php foreach ($cursos as $curso):
          $preco = $curso['preco_cursos'];
          $gratis = !is_numeric(str_replace(',', '.', $preco)); ?>
          <div class="col">
            <article class="card card-hover h-100 shadow-sm">
              <img src="../Img/cursos/<?= e($curso['img_cursos']) ?>" class="card-img-top curso-img" alt="<?= e($curso['nome_cursos']) ?>">
              <div class="card-body">
                <h2 class="fs-lg fw-semibold mb-0"><?= e($curso['nome_cursos']) ?></h2>
                <p class="small fg-2 mb-0"><?= strip_tags($curso['descricao_cursos'], '<br>') ?></p>
              </div>
              <div class="card-footer d-flex justify-content-between align-items-center gap-3">
                <div class="d-flex gap-3">
                  <a class="btn btn-sm btn-solid theme-primary" href="<?= e($curso['link_cursos']) ?>" target="_blank" rel="noopener">Começar</a>
                  <?php if ($admin): ?>
                    <form method="post" action="validacoes/excluiCursos.php" onsubmit="return confirm('Deseja realmente excluir o curso?')">
                      <input type="hidden" name="id" value="<?= (int) $curso['id_curos'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline theme-danger">Excluir</button>
                    </form>
                  <?php endif; ?>
                </div>
                <span class="badge <?= $gratis ? 'theme-success' : 'theme-primary' ?>">
                  <?= $gratis ? e($preco) : 'R$ ' . e(number_format((float) str_replace(',', '.', $preco), 2, ',', '.')) ?>
                </span>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (!$cursos): ?>
        <p class="text-center fg-2 py-12">Nenhum curso encontrado.</p>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
