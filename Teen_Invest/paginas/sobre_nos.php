<?php
require __DIR__ . '/View/base.php';

$equipe = [
    [
        'nome' => 'Guilherme Talhari Zanetti',
        'foto' => 'Zanetti.jpg',
        'cidade' => 'Nova Aliança-SP',
        'participacao' => 'Back-end, DER e MER.',
        'instagram' => 'https://www.instagram.com/oficial_zanetti/',
        'github' => 'https://github.com/Zanetti-Creator',
    ],
    [
        'nome' => 'Lucas Mendes Campagna',
        'foto' => 'mendes.jpg',
        'cidade' => 'Palestina-SP',
        'participacao' => 'Front-end das telas, documentação e validações.',
        'instagram' => 'https://www.instagram.com/lucascampagna/',
        'github' => 'https://github.com/M4lakoi',
    ],
    [
        'nome' => 'Lucas Rodrigues Vacari',
        'foto' => 'vacari.jfif',
        'cidade' => 'Mirassol-SP',
        'participacao' => 'Back-end do projeto, documentação e banco de dados.',
        'instagram' => 'https://www.instagram.com/lucas_vacarii/',
        'github' => 'https://github.com/BrookSK',
    ],
];

$titulo = 'Sobre nós';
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
        <h1 class="fs-4xl">Sobre nós</h1>
        <p class="fs-lg">
          O Teen Invest foi criado como Trabalho de Conclusão de Curso do 3º ano de Desenvolvimento de Sistemas
          da Etec Philadelpho Gouvêa Netto, para ajudar jovens a cuidar melhor do próprio dinheiro.
        </p>
      </div>
    </section>

    <div class="container py-12">
      <div class="row row-cols-1 md:row-cols-3 g-7">
        <?php foreach ($equipe as $p): ?>
          <div class="col">
            <article class="card card-hover h-100 shadow-sm text-center">
              <div class="card-body align-items-center">
                <img src="../Img/Criadores/<?= e($p['foto']) ?>" class="rounded-circle membro-foto" width="160" height="160" alt="Foto de <?= e($p['nome']) ?>">
                <h2 class="fs-lg fw-semibold mb-0"><?= e($p['nome']) ?></h2>
                <p class="small fg-2 mb-0">Aluno do 3º ano de Desenvolvimento de Sistemas · <?= e($p['cidade']) ?></p>
                <p class="mb-0"><?= e($p['participacao']) ?></p>
              </div>
              <div class="card-footer d-flex justify-content-center gap-3">
                <a class="btn btn-sm btn-outline theme-primary" href="<?= e($p['instagram']) ?>" target="_blank" rel="noopener"><i class="bi bi-instagram"></i> Instagram</a>
                <a class="btn btn-sm btn-outline theme-secondary" href="<?= e($p['github']) ?>" target="_blank" rel="noopener"><i class="bi bi-github"></i> GitHub</a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/View/template.php'; ?>
</body>

</html>
