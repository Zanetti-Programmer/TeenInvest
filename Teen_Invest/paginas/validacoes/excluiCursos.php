<?php
// Exclui um curso (e a imagem dele, se nenhum outro curso usa). Só administradores.
require __DIR__ . '/../../bd/admin.php';
require __DIR__ . '/../../bd/cursos.php';
exigirAdmin('../Cursos.php');

$id = (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($con, 'SELECT img_cursos FROM tb_cursos WHERE id_curos = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$curso = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($curso) {
    $stmt = mysqli_prepare($con, 'DELETE FROM tb_cursos WHERE id_curos = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    cursoApagarImagem($con, $curso['img_cursos']);
    avisar('success', 'Curso excluído.');
} else {
    avisar('danger', 'Curso não encontrado.');
}
redirecionar('../Cursos.php');
