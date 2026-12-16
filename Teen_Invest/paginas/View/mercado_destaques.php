<?php
// Só pode ser incluído por outra página
if (!isset($R)) { http_response_code(404); exit; }
// Quatro destaques do mercado (Bitcoin, Dólar, Euro, Ibovespa). Precisa de $mercado.
?>
<div class="row g-5">
  <?php foreach (mercadoDestaques($mercado) as [$icone, $nome, $valor, $var]): ?>
    <div class="col-6 lg:col-3">
      <div class="card shadow-sm h-100 mercado-tile">
        <div class="card-body">
          <p class="d-flex align-items-center gap-2 fg-2 small fw-semibold mb-0">
            <i class="bi <?= $icone ?>" aria-hidden="true"></i> <?= $nome ?>
          </p>
          <p class="mercado-valor mb-0"><?= $valor ?></p>
          <p class="small mb-0"><?= variacao($var) ?> <span class="fg-3">hoje</span></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
