<?php
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../noticias.php');

$id = (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($con, 'DELETE FROM tb_noticias WHERE id_noticias = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

avisar(mysqli_stmt_affected_rows($stmt) ? 'success' : 'danger', mysqli_stmt_affected_rows($stmt) ? 'Notícia excluída.' : 'Notícia não encontrada.');
redirecionar('../noticias.php');
