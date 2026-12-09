<?php
require __DIR__ . '/View/base.php';
require_once __DIR__ . '/../bd/conexao.php';
require __DIR__ . '/../bd/cursos.php';

$f = cursosFiltros($_GET);
$idUsuario = $logado ? (int) $_SESSION['id'] : null;
if (!$logado) {
    $f['meus'] = '';
}
$cursos = cursosBuscar($con, $f, $idUsuario);
$progresso = $logado ? cursosProgresso($con, $idUsuario) : null;
$opcoes = cursosOpcoes();

/** Campos ocultos para que as ações (marcar curso) voltem para a mesma lista. */
function camposFiltro(array $f)
{
    foreach (['q', 'preco', 'duracao', 'meus', 'ordem'] as $k) {
        if ($f[$k] !== '') {
            echo '<input type="hidden" name="' . $k . '" value="' . e($f[$k]) . '">';
        }
    }
    if ($f['cert']) {
        echo '<input type="hidden" name="cert" value="1">';
    }
}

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
        <p class="fs-lg mb-0">Cursos online selecionados para você aprender educação financeira, a maioria grátis.</p>

        <?php if ($progresso): ?>
          <div class="cursos-progresso mx-auto mt-7">
            <div class="d-flex justify-content-between small mb-1">
              <span>Você concluiu <strong><?= $progresso['concluido'] ?></strong> de <?= $progresso['total'] ?> cursos</span>
              <?php if ($progresso['quero']): ?>
                <a href="?meus=quero"><?= $progresso['quero'] ?> na sua lista</a>
              <?php endif; ?>
            </div>
            <div class="progress" role="progressbar" aria-label="Cursos concluídos" aria-valuenow="<?= $progresso['concluido'] ?>" aria-valuemin="0" aria-valuemax="<?= $progresso['total'] ?>">
              <div class="progress-bar" style="width: <?= $progresso['total'] ? round($progresso['concluido'] / $progresso['total'] * 100) : 0 ?>%"></div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <div class="container py-12">
      <?php include __DIR__ . '/View/aviso.php'; ?>

      <!-- Filtros -->
      <form class="cursos-filtros card shadow-sm mb-5" method="get" action="Cursos.php" role="search" id="filtros">
        <div class="card-body">
          <div class="row g-3 align-items-end">
            <div class="col-12 lg:col">
              <label class="form-label small" for="q">Buscar</label>
              <input class="form-control" type="search" id="q" name="q" value="<?= e($f['q']) ?>" placeholder="Nome do curso ou instituição">
            </div>
            <div class="col-6 lg:col-auto">
              <label class="form-label small" for="preco">Preço</label>
              <select class="form-control" id="preco" name="preco">
                <?php foreach ($opcoes['preco'] as $v => $r): ?>
                  <option value="<?= $v ?>" <?= $f['preco'] === $v ? 'selected' : '' ?>><?= $r ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 lg:col-auto">
              <label class="form-label small" for="duracao">Duração</label>
              <select class="form-control" id="duracao" name="duracao">
                <?php foreach ($opcoes['duracao'] as $v => $r): ?>
                  <option value="<?= $v ?>" <?= $f['duracao'] === $v ? 'selected' : '' ?>><?= $r ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php if ($logado): ?>
              <div class="col-6 lg:col-auto">
                <label class="form-label small" for="meus">Mostrar</label>
                <select class="form-control" id="meus" name="meus">
                  <?php foreach ($opcoes['meus'] as $v => $r): ?>
                    <option value="<?= $v ?>" <?= $f['meus'] === $v ? 'selected' : '' ?>><?= $r ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            <?php endif; ?>
            <div class="col-6 lg:col-auto">
              <label class="form-label small" for="ordem">Ordenar por</label>
              <select class="form-control" id="ordem" name="ordem">
                <?php foreach ($opcoes['ordem'] as $v => $r): ?>
                  <option value="<?= $v ?>" <?= $f['ordem'] === $v ? 'selected' : '' ?>><?= $r ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-auto">
              <div class="form-field cursos-filtro-check">
                <input type="checkbox" class="check" id="cert" name="cert" value="1" <?= $f['cert'] ? 'checked' : '' ?>>
                <label for="cert">Com certificado</label>
              </div>
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-solid theme-primary js-esconder"><i class="bi bi-funnel"></i> Filtrar</button>
            </div>
          </div>
        </div>
      </form>

      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
        <p class="fg-2 mb-0" aria-live="polite">
          <strong class="fg-1"><?= count($cursos) ?></strong> curso<?= count($cursos) === 1 ? '' : 's' ?>
          <?= cursosFiltrando($f) ? 'encontrado' . (count($cursos) === 1 ? '' : 's') : '' ?>
          <?php if (cursosFiltrando($f)): ?>· <a href="Cursos.php<?= $f['ordem'] !== 'recentes' ? '?ordem=' . $f['ordem'] : '' ?>">limpar filtros</a><?php endif; ?>
        </p>
        <?php if ($admin): ?>
          <button type="button" class="btn btn-solid theme-primary" data-bs-toggle="dialog" data-bs-target="#cursoDialog" data-curso-novo>
            <i class="bi bi-plus-lg"></i> Cadastrar curso
          </button>
        <?php endif; ?>
      </div>

      <?php if ($cursos): ?>
        <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 g-7">
          <?php foreach ($cursos as $c):
            $id = (int) $c['id_curos'];
            $status = $c['status'];
            $mostraInst = $c['instituicao_cursos'] !== '' && mb_strtolower($c['instituicao_cursos']) !== mb_strtolower($c['nome_cursos']); ?>
            <div class="col">
              <article class="card h-100 shadow-sm curso-card <?= $status === 'concluido' ? 'curso-concluido' : '' ?>" id="curso-<?= $id ?>" aria-labelledby="curso-titulo-<?= $id ?>">
                <div class="curso-capa">
                  <img src="../Img/cursos/<?= e($c['img_cursos']) ?>" alt="" loading="lazy">
                  <span class="badge curso-preco <?= $c['preco_valor'] > 0 ? 'theme-secondary' : 'theme-success' ?>"><?= cursoPreco($c) ?></span>
                  <?php if ($status === 'concluido'): ?>
                    <span class="badge theme-primary curso-selo"><i class="bi bi-check2-circle"></i> Concluído</span>
                  <?php elseif ($status === 'quero'): ?>
                    <span class="badge theme-info curso-selo"><i class="bi bi-bookmark-fill"></i> Na sua lista</span>
                  <?php endif; ?>
                </div>
                <div class="card-body">
                  <?php if ($mostraInst): ?>
                    <p class="small fw-semibold fg-primary text-uppercase mb-0"><?= e($c['instituicao_cursos']) ?></p>
                  <?php endif; ?>
                  <h2 class="fs-lg fw-semibold mb-0" id="curso-titulo-<?= $id ?>"><?= e($c['nome_cursos']) ?></h2>
                  <?php if ($c['descricao_cursos'] !== ''): ?>
                    <p class="small fg-2 mb-0"><?= e($c['descricao_cursos']) ?></p>
                  <?php endif; ?>
                  <ul class="curso-info list-unstyled small fg-2 mb-0 mt-auto">
                    <?php if ($c['publico_cursos'] !== ''): ?>
                      <li><i class="bi bi-people" aria-hidden="true"></i> <?= e($c['publico_cursos']) ?></li>
                    <?php endif; ?>
                    <li><i class="bi bi-clock" aria-hidden="true"></i> <?= cursoCarga($c) ?> · online</li>
                    <li class="<?= $c['certificado_cursos'] === 'sim' ? 'fg-success fw-semibold' : '' ?>">
                      <i class="bi <?= $c['certificado_cursos'] === 'sim' ? 'bi-patch-check-fill' : 'bi-patch-question' ?>" aria-hidden="true"></i> <?= cursoCertificado($c) ?>
                    </li>
                  </ul>
                </div>
                <div class="card-footer vstack gap-3">
                  <a class="btn btn-solid theme-primary w-100" href="<?= e($c['link_cursos']) ?>" target="_blank" rel="noopener">
                    Acessar curso <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="visually-hidden"> (abre em nova aba)</span>
                  </a>

                  <?php if ($logado): ?>
                    <div class="d-flex gap-3">
                      <?php
                      // Botões do aluno: [status enviado, rótulo, ícone, ativo?]
                      $botoes = $status === 'concluido'
                        ? [['remover', 'Desfazer conclusão', 'bi-arrow-counterclockwise', false]]
                        : [
                          [$status === 'quero' ? 'remover' : 'quero', $status === 'quero' ? 'Na lista' : 'Quero fazer', $status === 'quero' ? 'bi-bookmark-fill' : 'bi-bookmark', $status === 'quero'],
                          ['concluido', 'Concluí', 'bi-check2-circle', false],
                        ];
                      foreach ($botoes as [$valor, $rotulo, $icone, $ativo]): ?>
                        <form method="post" action="validacoes/marcarCurso.php" class="flex-fill">
                          <input type="hidden" name="id" value="<?= $id ?>">
                          <input type="hidden" name="status" value="<?= $valor ?>">
                          <?php camposFiltro($f); ?>
                          <button type="submit" class="btn btn-sm btn-outline theme-secondary w-100 <?= $ativo ? 'active' : '' ?>" <?= $ativo ? 'aria-pressed="true" title="Tirar da lista"' : '' ?>>
                            <i class="bi <?= $icone ?>" aria-hidden="true"></i> <?= $rotulo ?>
                          </button>
                        </form>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>

                  <?php if ($admin): ?>
                    <div class="d-flex gap-3 border-top pt-3">
                      <button type="button" class="btn btn-sm btn-subtle theme-secondary flex-fill" data-bs-toggle="dialog" data-bs-target="#cursoDialog"
                        data-curso="<?= e(json_encode([
                          'id' => $id, 'nome' => $c['nome_cursos'], 'instituicao' => $c['instituicao_cursos'], 'descricao' => $c['descricao_cursos'],
                          'publico' => $c['publico_cursos'], 'carga' => $c['carga_horas'], 'certificado' => $c['certificado_cursos'],
                          'preco' => $c['preco_valor'] > 0 ? number_format($c['preco_valor'], 2, ',', '') : '', 'link' => $c['link_cursos'],
                        ], JSON_UNESCAPED_UNICODE)) ?>">
                        <i class="bi bi-pencil"></i> Editar
                      </button>
                      <form method="post" action="validacoes/excluiCursos.php" class="flex-fill" data-confirmar="Excluir o curso &quot;<?= e($c['nome_cursos']) ?>&quot;?">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <button type="submit" class="btn btn-sm btn-subtle theme-danger w-100"><i class="bi bi-trash"></i> Excluir</button>
                      </form>
                    </div>
                  <?php endif; ?>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="text-center py-12">
          <i class="bi bi-search fs-4xl fg-3" aria-hidden="true"></i>
          <p class="fs-lg fw-semibold mb-1">Nenhum curso encontrado</p>
          <p class="fg-2">
            <?php if ($f['meus'] === 'quero'): ?>Você ainda não marcou nenhum curso como "Quero fazer".
            <?php elseif ($f['meus'] === 'concluido'): ?>Você ainda não concluiu nenhum curso. Que tal começar um?
            <?php else: ?>Tente buscar outro nome ou tirar alguns filtros.<?php endif; ?>
          </p>
          <a href="Cursos.php" class="btn btn-outline theme-primary">Ver todos os cursos</a>
        </div>
      <?php endif; ?>

      <?php if (!$logado): ?>
        <div class="alert theme-info d-flex flex-wrap align-items-center gap-3 mt-12 mb-0">
          <i class="bi bi-bookmark-check" aria-hidden="true"></i>
          <span class="flex-grow-1"><a href="Login.php">Entre</a> ou <a href="CriarConta.php">crie uma conta</a> para montar sua lista de cursos e acompanhar quais já concluiu.</span>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <?php if ($admin): ?>
    <dialog class="dialog" id="cursoDialog" aria-labelledby="cursoDialogTitulo">
      <form action="validacoes/salvaCurso.php" method="POST" enctype="multipart/form-data" id="cursoForm">
        <div class="dialog-header">
          <h2 class="dialog-title fs-lg" id="cursoDialogTitulo">Cadastrar curso</h2>
          <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Fechar"></button>
        </div>
        <div class="dialog-body">
          <input type="hidden" name="id" value="">
          <div class="row g-5">
            <div class="md:col-8">
              <label class="form-label" for="c_nome">Nome do curso</label>
              <input type="text" id="c_nome" class="form-control" name="nome" maxlength="100" required>
            </div>
            <div class="md:col-4">
              <label class="form-label" for="c_instituicao">Instituição</label>
              <input type="text" id="c_instituicao" class="form-control" name="instituicao" maxlength="60" placeholder="Ex.: FGV" required>
            </div>
            <div class="col-12">
              <label class="form-label" for="c_descricao">Descrição curta <span class="fg-3">(opcional)</span></label>
              <textarea id="c_descricao" class="form-control" name="descricao" maxlength="255" rows="2"></textarea>
            </div>
            <div class="md:col-6">
              <label class="form-label" for="c_publico">Público-alvo</label>
              <input type="text" id="c_publico" class="form-control" name="publico" maxlength="100" placeholder="Ex.: Iniciantes">
            </div>
            <div class="sm:col-6 md:col-3">
              <label class="form-label" for="c_carga">Carga horária</label>
              <div class="input-group">
                <input type="number" id="c_carga" class="form-control" name="carga" min="1" max="999" placeholder="—">
                <span class="input-group-text">h</span>
              </div>
            </div>
            <div class="sm:col-6 md:col-3">
              <label class="form-label" for="c_preco">Preço</label>
              <div class="input-group">
                <span class="input-group-text">R$</span>
                <input type="text" id="c_preco" class="form-control" name="preco" inputmode="decimal" placeholder="Grátis">
              </div>
            </div>
            <div class="md:col-6">
              <label class="form-label" for="c_certificado">Certificado</label>
              <select id="c_certificado" class="form-control" name="certificado">
                <option value="sim">Oferece certificado</option>
                <option value="nao">Não oferece</option>
                <option value="ni">Não informado</option>
              </select>
            </div>
            <div class="md:col-6">
              <label class="form-label" for="c_imagem">Logo / imagem</label>
              <input type="file" id="c_imagem" class="form-control" name="imagem" accept="image/png,image/jpeg,image/gif,image/webp">
              <div class="form-text" id="c_imagem_ajuda">PNG, JPG, GIF ou WEBP, até 5 MB.</div>
            </div>
            <div class="col-12">
              <label class="form-label" for="c_link">Link do curso</label>
              <input type="url" id="c_link" class="form-control" name="link" placeholder="https://..." required>
            </div>
          </div>
        </div>
        <div class="dialog-footer">
          <button type="button" class="btn btn-outline theme-secondary" data-bs-dismiss="dialog">Cancelar</button>
          <button type="submit" class="btn btn-solid theme-primary" id="cursoSalvar">Cadastrar</button>
        </div>
      </form>
    </dialog>
  <?php endif; ?>

  <?php include __DIR__ . '/View/template.php'; ?>
  <script>
    // Filtros: aplicam sozinhos ao mudar (o botão "Filtrar" fica para quem estiver sem JavaScript)
    const filtros = document.getElementById('filtros');
    filtros.querySelectorAll('.js-esconder').forEach((b) => b.classList.add('visually-hidden'));
    filtros.addEventListener('change', (ev) => {
      if (ev.target.name !== 'q') filtros.requestSubmit();
    });

    // Confirmação antes de excluir
    document.querySelectorAll('form[data-confirmar]').forEach((f) => {
      f.addEventListener('submit', (ev) => {
        if (!confirm(f.dataset.confirmar)) ev.preventDefault();
      });
    });

    // Admin: o mesmo formulário serve para cadastrar e editar
    const form = document.getElementById('cursoForm');
    if (form) {
      const titulo = document.getElementById('cursoDialogTitulo');
      const salvar = document.getElementById('cursoSalvar');
      const imagem = document.getElementById('c_imagem');
      const ajuda = document.getElementById('c_imagem_ajuda');
      document.addEventListener('click', (ev) => {
        const botao = ev.target.closest('[data-curso], [data-curso-novo]');
        if (!botao) return;
        const c = botao.dataset.curso ? JSON.parse(botao.dataset.curso) : null;
        form.reset();
        form.elements.id.value = c ? c.id : '';
        for (const campo of ['nome', 'instituicao', 'descricao', 'publico', 'carga', 'preco', 'link']) {
          form.elements[campo].value = c && c[campo] !== null ? c[campo] : '';
        }
        form.elements.certificado.value = c ? c.certificado : 'ni';
        imagem.required = !c;
        ajuda.textContent = c ? 'Deixe em branco para manter a imagem atual.' : 'PNG, JPG, GIF ou WEBP, até 5 MB.';
        titulo.textContent = c ? 'Editar curso' : 'Cadastrar curso';
        salvar.textContent = c ? 'Salvar alterações' : 'Cadastrar';
      }, true);
    }
  </script>
</body>

</html>
