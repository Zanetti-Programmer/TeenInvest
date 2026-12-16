<?php
require __DIR__ . '/View/base.php';
require_once __DIR__ . '/../bd/conexao.php';
require __DIR__ . '/../bd/suporte.php';
require __DIR__ . '/../bd/conteudo.php';

$motivos = suporteMotivos();

// Formulário: o que foi digitado (se deu erro) ou os dados de quem está logado
$form = $_SESSION['suporte_form'] ?? null;
unset($_SESSION['suporte_form']);
$form = ($form ?? []) + [
    'nome' => trim(($_SESSION['pn'] ?? '') . ' ' . ($_SESSION['un'] ?? '')),
    'email' => $_SESSION['e'] ?? '',
    'motivo' => $_GET['motivo'] ?? '',
    'assunto' => '',
    'mensagem' => '',
];

// Algumas perguntas frequentes, para resolver sem precisar escrever
$faq = perguntasFrequentes();
$rapidas = array_merge(
    array_column($faq['Sobre o Teen Invest'], 0),
    array_slice(array_column($faq['Primeiros passos'], 0), 0, 2)
);

// Administrador: caixa de mensagens
if ($admin) {
    $ver = ($_GET['ver'] ?? '') === 'resolvidas' ? 'resolvida' : 'aberta';
    $contagem = suporteContagem($con);
    $mensagens = suporteMensagens($con, $ver);
}

$titulo = 'Suporte';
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
        <h1 class="fs-4xl">Fale com a gente</h1>
        <p class="fs-lg">Dúvida sobre investimentos, problema no site ou uma sugestão? A equipe do Teen Invest lê todas as mensagens.</p>
      </div>
    </section>

    <div class="container py-12">
      <div class="row g-12">
        <!-- Formulário -->
        <div class="lg:col-7" id="formulario">
          <?php include __DIR__ . '/View/aviso.php'; ?>

          <form class="card shadow-sm" method="post" action="validacoes/enviaSuporte.php">
            <div class="card-header fw-semibold"><span><i class="bi bi-envelope" aria-hidden="true"></i> Enviar mensagem</span></div>
            <div class="card-body">
              <div class="row g-5">
                <div class="md:col-6">
                  <label class="form-label" for="nome">Seu nome</label>
                  <input type="text" class="form-control" name="nome" id="nome" maxlength="100" autocomplete="name" value="<?= e($form['nome']) ?>" required>
                </div>
                <div class="md:col-6">
                  <label class="form-label" for="email">Seu e-mail</label>
                  <input type="email" class="form-control" name="email" id="email" maxlength="150" autocomplete="email" value="<?= e($form['email']) ?>" required>
                  <p class="small fg-3 mb-0 mt-1">A resposta chega neste e-mail.</p>
                </div>
                <div class="md:col-5">
                  <label class="form-label" for="motivo">Sobre o quê?</label>
                  <select class="form-control" name="motivo" id="motivo" required>
                    <option value="" disabled <?= !isset($motivos[$form['motivo']]) ? 'selected' : '' ?>>Escolha…</option>
                    <?php foreach ($motivos as $chave => $nome): ?>
                      <option value="<?= $chave ?>" <?= $form['motivo'] === $chave ? 'selected' : '' ?>><?= $nome ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="md:col-7">
                  <label class="form-label" for="assunto">Assunto</label>
                  <input type="text" class="form-control" name="assunto" id="assunto" maxlength="100" placeholder="Resuma em poucas palavras" value="<?= e($form['assunto']) ?>" required>
                </div>
                <div class="col-12">
                  <label class="form-label d-flex justify-content-between" for="mensagem">
                    <span>Mensagem</span>
                    <span class="small fg-3" aria-live="polite"><span id="contador"><?= mb_strlen($form['mensagem']) ?></span>/<?= SUPORTE_MENSAGEM_MAX ?></span>
                  </label>
                  <textarea rows="7" class="form-control" name="mensagem" id="mensagem" maxlength="<?= SUPORTE_MENSAGEM_MAX ?>" placeholder="Conte com detalhes. Se for um problema no site, diga em qual página aconteceu." required><?= e($form['mensagem']) ?></textarea>
                </div>
                <!-- Armadilha para robôs de spam: escondida de quem usa o site -->
                <div class="suporte-armadilha" aria-hidden="true">
                  <label for="site">Não preencha</label>
                  <input type="text" name="site" id="site" tabindex="-1" autocomplete="off">
                </div>
              </div>
            </div>
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-3">
              <span class="small fg-3"><i class="bi bi-lock" aria-hidden="true"></i> Usamos seus dados só para responder.</span>
              <button class="btn btn-solid theme-primary" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Enviar mensagem</button>
            </div>
          </form>
        </div>

        <!-- Ajuda rápida -->
        <aside class="lg:col-5 vstack gap-7" aria-label="Ajuda rápida">
          <div class="card shadow-sm area-card">
            <div class="card-body">
              <h2 class="fs-lg fw-semibold mb-0"><i class="bi bi-lightning-charge" aria-hidden="true"></i> Talvez já tenha resposta</h2>
              <ul class="list-unstyled mb-0 suporte-rapidas">
                <?php foreach ($rapidas as $pergunta): ?>
                  <li><a href="suporte/perguntas.php#<?= ancora($pergunta) ?>"><?= e($pergunta) ?></a></li>
                <?php endforeach; ?>
              </ul>
              <a href="suporte/perguntas.php" class="btn btn-sm btn-outline theme-primary align-self-start">Ver todas as perguntas</a>
            </div>
          </div>

          <div class="card shadow-sm area-card">
            <div class="card-body">
              <h2 class="fs-lg fw-semibold mb-0"><i class="bi bi-compass" aria-hidden="true"></i> Atalhos</h2>
              <a href="informações.php" class="area-atalho"><i class="bi bi-book" aria-hidden="true"></i><span class="fw-semibold">Entender um investimento</span><i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i></a>
              <a href="simulador/simulador.php" class="area-atalho"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span class="fw-semibold">Descobrir meu perfil</span><i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i></a>
              <?php if (!$logado): ?>
                <a href="Login.php" class="area-atalho"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i><span class="fw-semibold">Entrar na minha conta</span><i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i></a>
              <?php else: ?>
                <a href="Perfil.php" class="area-atalho"><i class="bi bi-person" aria-hidden="true"></i><span class="fw-semibold">Alterar meus dados</span><i class="bi bi-chevron-right ms-auto" aria-hidden="true"></i></a>
              <?php endif; ?>
            </div>
          </div>

          <p class="small fg-3 mb-0">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            Não damos recomendação individual de investimento (comprar ou vender um ativo específico).
            Para isso, procure um profissional certificado.
          </p>
        </aside>
      </div>

      <?php if ($admin): ?>
        <!-- Caixa de mensagens (só administrador) -->
        <section class="mt-12" id="mensagens" aria-labelledby="tituloMensagens">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-5 mb-7">
            <h2 class="fs-2xl fw-semibold mb-0" id="tituloMensagens">Mensagens recebidas</h2>
            <ul class="noticias-temas list-unstyled mb-0">
              <li><a href="suporte.php#mensagens" <?= $ver === 'aberta' ? 'aria-current="page"' : '' ?>>Abertas <span class="badge theme-danger"><?= $contagem['aberta'] ?></span></a></li>
              <li><a href="suporte.php?ver=resolvidas#mensagens" <?= $ver === 'resolvida' ? 'aria-current="page"' : '' ?>>Resolvidas (<?= $contagem['resolvida'] ?>)</a></li>
            </ul>
          </div>

          <?php if (!$mensagens): ?>
            <div class="card">
              <div class="card-body align-items-center text-center py-12">
                <i class="bi bi-inbox fs-3xl fg-3" aria-hidden="true"></i>
                <p class="fg-2 mb-0"><?= $ver === 'aberta' ? 'Nenhuma mensagem esperando resposta.' : 'Nenhuma mensagem resolvida ainda.' ?></p>
              </div>
            </div>
          <?php else: ?>
            <div class="vstack gap-5">
              <?php foreach ($mensagens as $m):
                $resposta = 'mailto:' . rawurlencode($m['email_suporte']) . '?subject=' . rawurlencode('Re: ' . $m['assunto_suporte']) . '&body=' . rawurlencode('Olá, ' . $m['nome_suporte'] . "!\n\n"); ?>
                <article class="card shadow-sm suporte-msg">
                  <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                      <h3 class="fs-md fw-semibold mb-0"><?= e($m['assunto_suporte']) ?></h3>
                      <span class="small fg-3 text-nowrap"><?= e(date('d/m/Y H:i', strtotime($m['data_suporte']))) ?></span>
                    </div>
                    <p class="small fg-2 mb-0">
                      <i class="bi bi-person" aria-hidden="true"></i> <?= e($m['nome_suporte']) ?> ·
                      <a href="mailto:<?= e($m['email_suporte']) ?>"><?= e($m['email_suporte']) ?></a>
                    </p>
                    <p class="mb-0 suporte-texto"><?= nl2br(e($m['mensagem_suporte'])) ?></p>
                  </div>
                  <div class="card-footer d-flex flex-wrap gap-3">
                    <a class="btn btn-sm btn-solid theme-primary" href="<?= e($resposta) ?>"><i class="bi bi-reply" aria-hidden="true"></i> Responder por e-mail</a>
                    <form method="post" action="validacoes/suporteAdmin.php">
                      <input type="hidden" name="id" value="<?= (int) $m['id_suporte'] ?>">
                      <?php if ($ver === 'aberta'): ?>
                        <button class="btn btn-sm btn-outline theme-success" name="acao" value="resolver"><i class="bi bi-check2" aria-hidden="true"></i> Marcar como resolvida</button>
                      <?php else: ?>
                        <button class="btn btn-sm btn-outline theme-secondary" name="acao" value="reabrir"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Reabrir</button>
                      <?php endif; ?>
                    </form>
                    <form method="post" action="validacoes/suporteAdmin.php" class="ms-auto" data-confirmar="Excluir a mensagem de <?= e($m['nome_suporte']) ?>? Isso não pode ser desfeito.">
                      <input type="hidden" name="id" value="<?= (int) $m['id_suporte'] ?>">
                      <input type="hidden" name="ver" value="<?= $ver === 'resolvida' ? 'resolvidas' : '' ?>">
                      <button class="btn btn-sm btn-subtle theme-danger" name="acao" value="excluir"><i class="bi bi-trash" aria-hidden="true"></i> Excluir</button>
                    </form>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/View/template.php'; ?>

  <script>
    // Contador de caracteres da mensagem
    (() => {
      const campo = document.getElementById('mensagem');
      const contador = document.getElementById('contador');
      campo.addEventListener('input', () => contador.textContent = campo.value.length);
    })();
  </script>
</body>

</html>
