<?php
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../Cursos.php');

$id = (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($con, 'DELETE FROM tb_cursos WHERE id_curos = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

avisar(mysqli_stmt_affected_rows($stmt) ? 'success' : 'danger', mysqli_stmt_affected_rows($stmt) ? 'Curso excluído.' : 'Curso não encontrado.');
redirecionar('../Cursos.php');
