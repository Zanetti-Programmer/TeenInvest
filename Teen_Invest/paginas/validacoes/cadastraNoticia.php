<?php
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../noticias.php');

$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$autor = trim($_POST['autor'] ?? '');
$link = trim($_POST['link'] ?? '');

try {
    if ($titulo === '' || $descricao === '' || $autor === '' || $link === '') {
        throw new Exception('Preencha todos os campos.');
    }
    if (!filter_var($link, FILTER_VALIDATE_URL)) {
        throw new Exception('Informe um link válido (começando com http:// ou https://).');
    }
    $imagem = salvarImagem(__DIR__ . '/../../Img/noticias');

    $stmt = mysqli_prepare($con, 'INSERT INTO tb_noticias (titulo_noticias, descricao_noticias, autor_noticias, link_noticias, img_noticias) VALUES (?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sssss', $titulo, $descricao, $autor, $link, $imagem);
    mysqli_stmt_execute($stmt);
    avisar('success', 'Notícia cadastrada com sucesso.');
} catch (Exception $ex) {
    avisar('danger', $ex->getMessage());
}

redirecionar('../noticias.php');
