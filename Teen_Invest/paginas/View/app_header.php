<?php
// Só pode ser incluído por outra página
if (!isset($R)) { http_response_code(404); exit; }
// Barra de navegação das páginas internas (área do aluno).
$tiAtual = basename($_SERVER['SCRIPT_NAME']);
$tiDir = basename(dirname($_SERVER['SCRIPT_NAME']));
$tiLinks = [
    // "Início": área do aluno para quem está logado; página inicial para visitantes
    [$logado ? 'menu.php' : '../index.php', 'bi-house', 'Início'],
    ['Cursos.php', 'bi-journal-bookmark', 'Cursos'],
    ['informações.php', 'bi-info-circle', 'Informações'],
    ['noticias.php', 'bi-newspaper', 'Notícias'],
    ['mercado.php', 'bi-currency-bitcoin', 'Mercado'],
    ['simulador/simulador.php', 'bi-graph-up-arrow', 'Simulador'],
];
$tiAtivo = function ($href) use ($tiAtual, $tiDir) {
    global $R;
    if ($href === '../index.php') {
        return $R === '' && $tiAtual === 'index.php';
    }
    return $href === $tiAtual || ($tiDir === 'simulador' && str_starts_with($href, 'simulador/'));
};
?>
<div class="contains-inline sticky-top app-header-wrap">
  <nav class="navbar lg:navbar-expand app-navbar" data-bs-theme="dark" aria-label="Navegação principal">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-3" href="<?= $R ?>paginas/<?= $logado ? 'menu.php' : '../index.php' ?>">
        <img src="<?= $R ?>Img/Logo/teste2.png" width="40" height="40" alt="" class="object-fit-contain">
        <strong>Teen Invest</strong>
      </a>
      <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#appDrawer" aria-controls="appDrawer" aria-label="Abrir menu">
        <span class="navbar-toggler-icon" aria-hidden="true"></span>
      </button>
      <dialog class="drawer drawer-end" id="appDrawer" aria-labelledby="appDrawerLabel">
        <div class="drawer-header">
          <h5 class="drawer-title" id="appDrawerLabel">Teen Invest</h5>
          <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Fechar"></button>
        </div>
        <div class="drawer-body">
          <ul class="navbar-nav me-auto">
            <?php foreach ($tiLinks as [$href, $icone, $rotulo]): ?>
              <li class="nav-item">
                <a class="nav-link<?= $tiAtivo($href) ? ' active' : '' ?>" <?= $tiAtivo($href) ? 'aria-current="page"' : '' ?> href="<?= $R ?>paginas/<?= $href ?>">
                  <i class="bi <?= $icone ?>" aria-hidden="true"></i> <?= $rotulo ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
          <ul class="navbar-nav">
            <?php if ($logado): ?>
              <li class="nav-item">
                <a class="nav-link<?= $tiAtual === 'Perfil.php' ? ' active' : '' ?>" href="<?= $R ?>paginas/Perfil.php">
                  <i class="bi bi-person-circle" aria-hidden="true"></i> <?= e($_SESSION['pn'] ?? 'Perfil') ?>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= $R ?>bd/sair.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a class="nav-link" href="<?= $R ?>paginas/Login.php"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </dialog>
    </div>
  </nav>
</div>
