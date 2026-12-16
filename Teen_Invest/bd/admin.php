<?php
// Funções para as ações de administrador (cursos e notícias).
require_once __DIR__ . '/usuarios.php';

/** Interrompe se quem chamou não for administrador. */
function exigirAdmin($voltarPara)
{
    if (($_SESSION['tipo'] ?? '') !== 'admin') {
        avisar('danger', 'Apenas administradores podem fazer isso.');
        redirecionar($voltarPara);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirecionar($voltarPara);
    }
}

/**
 * Salva a imagem enviada no campo "imagem" dentro de $pasta com um nome único.
 * Devolve o nome do arquivo salvo, ou lança Exception com a mensagem de erro.
 */
function salvarImagem($pasta)
{
    $arquivo = $_FILES['imagem'] ?? null;
    if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        throw new Exception('Escolha uma imagem.');
    }
    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Não foi possível enviar a imagem (erro ' . $arquivo['error'] . ').');
    }
    if ($arquivo['size'] > 5 * 1024 * 1024) {
        throw new Exception('A imagem pode ter no máximo 5 MB.');
    }

    $tipos = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
    if (!isset($tipos[$mime])) {
        throw new Exception('Formato de imagem inválido. Use PNG, JPG, GIF ou WEBP.');
    }

    $nome = bin2hex(random_bytes(8)) . '.' . $tipos[$mime];
    if (!move_uploaded_file($arquivo['tmp_name'], rtrim($pasta, '/') . '/' . $nome)) {
        throw new Exception('Não foi possível salvar a imagem.');
    }
    return $nome;
}
