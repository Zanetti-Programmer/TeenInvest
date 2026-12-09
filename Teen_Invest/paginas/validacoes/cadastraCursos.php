<?php
require __DIR__ . '/../../bd/admin.php';
exigirAdmin('../Cursos.php');

$nome = trim($_POST['nomeCurso'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$preco = trim($_POST['preco'] ?? '');
$link = trim($_POST['link'] ?? '');

try {
    if ($nome === '' || $descricao === '' || $preco === '' || $link === '') {
        throw new Exception('Preencha todos os campos.');
    }
    if (!filter_var($link, FILTER_VALIDATE_URL)) {
        throw new Exception('Informe um link válido (começando com http:// ou https://).');
    }
    $imagem = salvarImagem(__DIR__ . '/../../Img/cursos');

    $stmt = mysqli_prepare($con, 'INSERT INTO tb_cursos (nome_cursos, descricao_cursos, preco_cursos, link_cursos, img_cursos) VALUES (?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sssss', $nome, $descricao, $preco, $link, $imagem);
    mysqli_stmt_execute($stmt);
    avisar('success', 'Curso cadastrado com sucesso.');
} catch (Exception $ex) {
    avisar('danger', $ex->getMessage());
}

redirecionar('../Cursos.php');
