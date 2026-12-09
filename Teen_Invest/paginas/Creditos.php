<?php
require __DIR__ . '/View/base.php';

$criadores = [
    ['Guilherme Talhari Zanetti', 'Zanetti.jpg', 'https://github.com/Zanetti-Creator'],
    ['Lucas Mendes Campagna', 'mendes.jpg', 'https://github.com/M4lakoi'],
    ['Lucas Rodrigues Vacari', 'vacari.jfif', 'https://github.com/BrookSK'],
];

$colaboradores = [
    ['Ryan', 'https://github.com/zProgrammerZ'],
    ['João Pedro', 'https://github.com/JoaoPP4'],
];

$professores = [
    'Ailton Tenani Pauluci',
    'Alex Bueno',
    'Aline Priscila Schmidt',
    'Ana Carolina Lisboa Martins Ferrari',
    'André Furlan',
    'Bruno Duarte Sartori',
    'Caroline Dalbon Reis',
    'Fabiana Cota Pontes',
    'Gustavo de Cadastro Morande',
    'Humberto Cecconi',
    'Isabella Borges Martins',
    'Rosana Regina Gomes Marcelino',
    'Valter Canizares Filho',
];

$titulo = 'Créditos';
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
        <h1 class="fs-4xl">Créditos</h1>
        <p class="fs-lg">As pessoas que tornaram o Teen Invest possível.</p>
      </div>
    </section>

    <div class="container py-12">
      <div class="row g-7">
        <div class="lg:col-6">
          <section class="card shadow-sm mb-7">
            <div class="card-header fw-semibold"><i class="bi bi-code-slash"></i> Criadores</div>
            <ul class="list-group list-group-flush">
              <?php foreach ($criadores as [$nome, $foto, $github]): ?>
                <li class="list-group-item d-flex align-items-center gap-5">
                  <img src="../Img/Criadores/<?= e($foto) ?>" class="rounded-circle membro-foto" width="48" height="48" alt="">
                  <div class="me-auto">
                    <div class="fw-semibold"><?= e($nome) ?></div>
                    <div class="small fg-2">Aluno do 3º ano de Desenvolvimento de Sistemas</div>
                  </div>
                  <a href="<?= e($github) ?>" target="_blank" rel="noopener" aria-label="GitHub de <?= e($nome) ?>"><i class="bi bi-github fs-lg"></i></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>

          <section class="card shadow-sm">
            <div class="card-header fw-semibold"><i class="bi bi-people"></i> Colaboradores</div>
            <ul class="list-group list-group-flush">
              <?php foreach ($colaboradores as [$nome, $github]): ?>
                <li class="list-group-item d-flex align-items-center justify-content-between">
                  <span><?= e($nome) ?></span>
                  <a href="<?= e($github) ?>" target="_blank" rel="noopener" aria-label="GitHub de <?= e($nome) ?>"><i class="bi bi-github fs-lg"></i></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        </div>

        <div class="lg:col-6">
          <section class="card shadow-sm">
            <div class="card-header fw-semibold"><i class="bi bi-mortarboard"></i> Professores orientadores</div>
            <ul class="list-group list-group-flush">
              <?php foreach ($professores as $nome): ?>
                <li class="list-group-item"><?= e($nome) ?></li>
              <?php endforeach; ?>
            </ul>
          </section>
        </div>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
