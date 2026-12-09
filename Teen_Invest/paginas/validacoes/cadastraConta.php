<?php
require __DIR__ . '/../../bd/usuarios.php';
require __DIR__ . '/../../bd/simulador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('../CriarConta.php');
}

$pn = trim($_POST['PrimeiroNome'] ?? '');
$un = trim($_POST['UltimoNome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$confirmacao = $_POST['senhac'] ?? '';

// Mantém o que foi digitado se precisar voltar ao formulário
$_SESSION['cadastro'] = ['pn' => $pn, 'un' => $un, 'email' => $email];

$erro = null;
if ($pn === '' || $un === '' || $email === '' || $senha === '') {
    $erro = 'Preencha todos os campos.';
} elseif (mb_strlen($pn) > 45 || mb_strlen($un) > 45) {
    $erro = 'Nome e sobrenome podem ter no máximo 45 caracteres.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 60) {
    $erro = 'Informe um e-mail válido.';
} elseif (strlen($senha) < 6) {
    $erro = 'A senha precisa ter pelo menos 6 caracteres.';
} elseif ($senha !== $confirmacao) {
    $erro = 'As senhas não são iguais.';
} elseif (empty($_POST['termos'])) {
    $erro = 'É preciso aceitar os termos de uso.';
} elseif (buscarUsuarioPorEmail($con, $email)) {
    $erro = 'Já existe uma conta com esse e-mail.';
}

if ($erro) {
    avisar('danger', $erro);
    redirecionar('../CriarConta.php');
}

$hash = password_hash($senha, PASSWORD_BCRYPT);
$stmt = mysqli_prepare($con, 'INSERT INTO tb_usuario (primeironome_usuario, ultimonome_usuario, email_usuario, senha_usuario) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $pn, $un, $email, $hash);
mysqli_stmt_execute($stmt);

unset($_SESSION['cadastro']);
iniciarSessao(buscarUsuarioPorId($con, mysqli_insert_id($con)));
avisar('success', 'Conta criada! Bem-vindo(a) ao Teen Invest.');
// Veio do botão "Salvar esta simulação": guarda e volta para o resultado
if ($idSimulacao = simSalvarPendente($con)) {
    avisar('success', 'Conta criada! Sua simulação foi salva no histórico.');
    redirecionar('../simulador/resultado.php?id=' . $idSimulacao);
}

redirecionar('../menu.php');
