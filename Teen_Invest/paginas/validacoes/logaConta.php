<?php
require __DIR__ . '/../../bd/usuarios.php';

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $email === '' || $senha === '') {
    redirecionar('../Login.php');
}

$usuario = buscarUsuarioPorEmail($con, $email);

if (!$usuario || !conferirSenha($con, $usuario, $senha)) {
    $_SESSION['ultimo_email'] = $email;
    avisar('danger', 'E-mail ou senha incorretos.');
    redirecionar('../Login.php');
}

unset($_SESSION['ultimo_email']);
iniciarSessao($usuario);
redirecionar('../menu.php');
