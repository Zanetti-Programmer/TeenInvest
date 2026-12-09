<?php
require __DIR__ . '/View/base.php';
require_once __DIR__ . '/../bd/conexao.php';

$enviado = false;
$erro = '';
$campos = ['nome' => $_SESSION['pn'] ?? '', 'email' => $_SESSION['e'] ?? '', 'assunto' => '', 'mensagem' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $k => $v) {
        $campos[$k] = trim($_POST[$k] ?? '');
    }
    if (in_array('', $campos, true)) {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($campos['email'], FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } else {
        $stmt = mysqli_prepare($con, 'INSERT INTO tb_suporte (nome_suporte, email_suporte, assunto_suporte, mensagem_suporte) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $campos['nome'], $campos['email'], $campos['assunto'], $campos['mensagem']);
        $enviado = mysqli_stmt_execute($stmt);
        if ($enviado) {
            $campos['assunto'] = $campos['mensagem'] = '';
        } else {
            $erro = 'Não foi possível enviar sua mensagem. Tente novamente.';
        }
    }
}

$mensagens = $admin
    ? mysqli_fetch_all(mysqli_query($con, 'SELECT * FROM tb_suporte ORDER BY data_suporte DESC LIMIT 50'), MYSQLI_ASSOC)
    : [];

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
        <p class="fs-lg">Tem alguma dúvida ou sugestão? Envie uma mensagem para a equipe do Teen Invest.</p>
      </div>
    </section>

    <div class="container py-12">
      <div class="row g-12 justify-content-center">
        <div class="lg:col-7">
          <?php if ($enviado): ?>
            <div class="alert theme-success mb-7" role="status">
              <i class="bi bi-check-circle"></i> Mensagem enviada! Responderemos no e-mail informado.
            </div>
          <?php elseif ($erro): ?>
            <div class="alert theme-danger mb-7" role="alert">
              <i class="bi bi-exclamation-triangle"></i> <?= e($erro) ?>
            </div>
          <?php endif; ?>

          <form class="card shadow-sm" method="post" action="suporte.php">
            <div class="card-body">
              <div class="row g-5">
                <div class="md:col-6">
                  <label class="form-label" for="nome">Seu nome</label>
                  <input type="text" class="form-control" name="nome" id="nome" maxlength="100" value="<?= e($campos['nome']) ?>" required>
                </div>
                <div class="md:col-6">
                  <label class="form-label" for="email">Seu e-mail</label>
                  <input type="email" class="form-control" name="email" id="email" maxlength="150" value="<?= e($campos['email']) ?>" required>
                </div>
                <div class="col-12">
                  <label class="form-label" for="assunto">Assunto</label>
                  <input type="text" class="form-control" name="assunto" id="assunto" maxlength="150" value="<?= e($campos['assunto']) ?>" required>
                </div>
                <div class="col-12">
                  <label class="form-label" for="mensagem">Mensagem</label>
                  <textarea rows="6" class="form-control" name="mensagem" id="mensagem" required><?= e($campos['mensagem']) ?></textarea>
                </div>
              </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <a href="suporte/perguntas.php" class="small">Ver perguntas frequentes</a>
              <button class="btn btn-solid theme-primary" type="submit"><i class="bi bi-send"></i> Enviar</button>
            </div>
          </form>
        </div>
      </div>

      <?php if ($admin): ?>
        <section class="mt-12">
          <h2 class="fs-2xl fw-semibold mb-7">Mensagens recebidas</h2>
          <?php if (!$mensagens): ?>
            <p class="fg-2">Nenhuma mensagem ainda.</p>
          <?php else: ?>
            <div class="card shadow-sm">
              <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                  <thead>
                    <tr>
                      <th scope="col">Data</th>
                      <th scope="col">De</th>
                      <th scope="col">Assunto</th>
                      <th scope="col">Mensagem</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($mensagens as $m): ?>
                      <tr>
                        <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime($m['data_suporte']))) ?></td>
                        <td><?= e($m['nome_suporte']) ?><br><a class="small" href="mailto:<?= e($m['email_suporte']) ?>"><?= e($m['email_suporte']) ?></a></td>
                        <td><?= e($m['assunto_suporte']) ?></td>
                        <td><?= nl2br(e($m['mensagem_suporte'])) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
