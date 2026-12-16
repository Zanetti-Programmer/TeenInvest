<?php
// Confere, a cada requisição, se o usuário da sessão ainda existe no banco.
// Se a conta foi apagada (ou o banco foi recriado), a sessão é encerrada
// em vez de deixar a pessoa "logada" como um usuário fantasma.
require_once __DIR__ . '/conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['id'])) {
    $stmtSessao = mysqli_prepare($con, 'SELECT tipo FROM tb_usuario WHERE id_usuario = ?');
    mysqli_stmt_bind_param($stmtSessao, 'i', $_SESSION['id']);
    mysqli_stmt_execute($stmtSessao);
    $usuarioSessao = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtSessao));

    if ($usuarioSessao) {
        // Mantém a permissão em dia (ex.: admin rebaixado no banco)
        $_SESSION['tipo'] = $usuarioSessao['tipo'];
    } else {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    unset($stmtSessao, $usuarioSessao);
}
