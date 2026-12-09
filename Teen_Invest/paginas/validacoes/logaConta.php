<?php
require __DIR__ . '/../../bd/usuarios.php';
require __DIR__ . '/../../bd/simulador.php';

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
// Veio do botão "Salvar esta simulação": guarda e volta para o resultado
if ($idSimulacao = simSalvarPendente($con)) {
    avisar('success', 'Sua simulação foi salva no histórico.');
    redirecionar('../simulador/resultado.php?id=' . $idSimulacao);
}

redirecionar('../menu.php');
