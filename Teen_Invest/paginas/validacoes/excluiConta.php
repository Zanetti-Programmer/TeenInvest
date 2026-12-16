<?php
require __DIR__ . '/../../bd/usuarios.php';

if (empty($_SESSION['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('../Perfil.php');
}

$id = (int) $_SESSION['id'];
$usuario = buscarUsuarioPorId($con, $id);

if (!$usuario || !conferirSenha($con, $usuario, $_POST['senha_exclusao'] ?? '')) {
    avisar('danger', 'Senha incorreta. Sua conta não foi excluída.');
    redirecionar('../Perfil.php');
}

$stmt = mysqli_prepare($con, 'DELETE FROM tb_usuario WHERE id_usuario = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$_SESSION = [];
session_destroy();
redirecionar('../../index.php');
