<?php
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../noticias.php');

$id = (int) ($_POST['id'] ?? 0);

// Guarda o nome da imagem para apagar o arquivo depois
$stmt = mysqli_prepare($con, 'SELECT img_noticias FROM tb_noticias WHERE id_noticias = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$noticia = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$noticia) {
    avisar('danger', 'Notícia não encontrada.');
    redirecionar('../noticias.php');
}

$stmt = mysqli_prepare($con, 'DELETE FROM tb_noticias WHERE id_noticias = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$arquivo = __DIR__ . '/../../Img/noticias/' . basename((string) $noticia['img_noticias']);
if ($noticia['img_noticias'] !== '' && is_file($arquivo)) {
    unlink($arquivo);
}

avisar('success', 'Indicação removida.');
redirecionar('../noticias.php');
