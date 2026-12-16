<?php
// Administrador: marcar mensagem de suporte como resolvida / aberta, ou excluir.
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../suporte.php');

$id = (int) ($_POST['id'] ?? 0);
$acao = $_POST['acao'] ?? '';
$voltar = '../suporte.php' . ($acao === 'reabrir' ? '?ver=resolvidas' : '') . '#mensagens';

if ($acao === 'resolver' || $acao === 'reabrir') {
    $status = $acao === 'resolver' ? 'resolvida' : 'aberta';
    $stmt = mysqli_prepare($con, 'UPDATE tb_suporte SET status_suporte = ? WHERE id_suporte = ?');
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);
    mysqli_stmt_execute($stmt);
    avisar('success', $acao === 'resolver' ? 'Mensagem marcada como resolvida.' : 'Mensagem reaberta.');
} elseif ($acao === 'excluir') {
    $stmt = mysqli_prepare($con, 'DELETE FROM tb_suporte WHERE id_suporte = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    avisar(mysqli_stmt_affected_rows($stmt) ? 'success' : 'danger', mysqli_stmt_affected_rows($stmt) ? 'Mensagem excluída.' : 'Mensagem não encontrada.');
    $voltar = '../suporte.php' . (($_POST['ver'] ?? '') === 'resolvidas' ? '?ver=resolvidas' : '') . '#mensagens';
}

redirecionar($voltar);
