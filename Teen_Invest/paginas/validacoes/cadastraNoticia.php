<?php
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../noticias.php');

$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$autor = trim($_POST['autor'] ?? '');
$link = trim($_POST['link'] ?? '');

try {
    if (mb_strlen($titulo) > 100 || mb_strlen($descricao) > 255 || mb_strlen($autor) > 100) {
        throw new Exception('Algum campo passou do tamanho máximo.');
    }
    if ($titulo === '' || $descricao === '' || $autor === '' || $link === '') {
        throw new Exception('Preencha todos os campos.');
    }
    if (!filter_var($link, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $link)) {
        throw new Exception('Informe um link válido (começando com http:// ou https://).');
    }
    // A imagem é opcional: sem ela, a página mostra um quadro com ícone
    $semImagem = ($_FILES['imagem']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE;
    $imagem = $semImagem ? '' : salvarImagem(__DIR__ . '/../../Img/noticias');

    $stmt = mysqli_prepare($con, 'INSERT INTO tb_noticias (titulo_noticias, descricao_noticias, autor_noticias, link_noticias, img_noticias) VALUES (?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sssss', $titulo, $descricao, $autor, $link, $imagem);
    mysqli_stmt_execute($stmt);
    avisar('success', 'Notícia indicada! Ela aparece em "A equipe recomenda".');
} catch (Exception $ex) {
    avisar('danger', $ex->getMessage());
}

redirecionar('../noticias.php');
