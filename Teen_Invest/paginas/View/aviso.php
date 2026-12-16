<?php
// Só pode ser incluído por outra página
if (!isset($R)) { http_response_code(404); exit; }
// Mostra (uma única vez) a mensagem guardada por avisar().
if (!empty($_SESSION['aviso'])):
    $tiAviso = $_SESSION['aviso'];
    unset($_SESSION['aviso']);
    $tiIcone = ['success' => 'bi-check-circle', 'danger' => 'bi-exclamation-triangle', 'info' => 'bi-info-circle'][$tiAviso['tipo']] ?? 'bi-info-circle';
?>
    <div class="alert theme-<?= e($tiAviso['tipo']) ?> d-flex align-items-center gap-3" role="<?= $tiAviso['tipo'] === 'danger' ? 'alert' : 'status' ?>">
        <i class="bi <?= $tiIcone ?>" aria-hidden="true"></i>
        <span><?= e($tiAviso['texto']) ?></span>
    </div>
<?php endif; ?>
