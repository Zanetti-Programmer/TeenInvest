<?php
require __DIR__ . '/../../bd/usuarios.php';

if (empty($_SESSION['id'])) {
    redirecionar('../Login.php');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('../Perfil.php');
}

$id = (int) $_SESSION['id'];
$usuario = buscarUsuarioPorId($con, $id);
if (!$usuario) {
    session_destroy();
    redirecionar('../Login.php');
}

$pn = trim($_POST['PrimeiroNome'] ?? '');
$un = trim($_POST['UltimoNome'] ?? '');
$email = trim($_POST['email'] ?? '');
$cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$nascimento = trim($_POST['nascimento'] ?? '');
$senhaAtual = $_POST['senha_atual'] ?? '';
$novaSenha = $_POST['nova_senha'] ?? '';

$erro = null;
if ($pn === '' || $un === '' || $email === '') {
    $erro = 'Nome, sobrenome e e-mail são obrigatórios.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = 'Informe um e-mail válido.';
} elseif ($cpf !== '' && strlen($cpf) !== 11) {
    $erro = 'O CPF deve ter 11 dígitos.';
} elseif ($nascimento !== '' && !DateTime::createFromFormat('Y-m-d', $nascimento)) {
    $erro = 'Data de nascimento inválida.';
} elseif (!conferirSenha($con, $usuario, $senhaAtual)) {
    $erro = 'Senha atual incorreta. Digite sua senha para salvar as alterações.';
} elseif ($novaSenha !== '' && strlen($novaSenha) < 6) {
    $erro = 'A nova senha precisa ter pelo menos 6 caracteres.';
} else {
    $outro = buscarUsuarioPorEmail($con, $email);
    if ($outro && (int) $outro['id_usuario'] !== $id) {
        $erro = 'Esse e-mail já está em uso por outra conta.';
    }
}

if ($erro) {
    avisar('danger', $erro);
    redirecionar('../Perfil.php');
}

$cpf = $cpf !== '' ? $cpf : null;
$nascimento = $nascimento !== '' ? $nascimento : null;
$telefone = $telefone !== '' ? $telefone : null;

$stmt = mysqli_prepare($con, 'UPDATE tb_usuario SET primeironome_usuario = ?, ultimonome_usuario = ?, cpf_usuario = ?, email_usuario = ?, nascimento_usuario = ?, telefone_usuario = ? WHERE id_usuario = ?');
mysqli_stmt_bind_param($stmt, 'ssssssi', $pn, $un, $cpf, $email, $nascimento, $telefone, $id);

try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $ex) {
    avisar('danger', $ex->getCode() === 1062 ? 'Esse CPF já está cadastrado em outra conta.' : 'Não foi possível salvar as alterações.');
    redirecionar('../Perfil.php');
}

if ($novaSenha !== '') {
    $hash = password_hash($novaSenha, PASSWORD_BCRYPT);
    $stmt = mysqli_prepare($con, 'UPDATE tb_usuario SET senha_usuario = ? WHERE id_usuario = ?');
    mysqli_stmt_bind_param($stmt, 'si', $hash, $id);
    mysqli_stmt_execute($stmt);
}

iniciarSessao(buscarUsuarioPorId($con, $id));
avisar('success', 'Dados alterados com sucesso.');
redirecionar('../Perfil.php');
