<?php
// Recebe o formulário de suporte e volta para a página (assim, atualizar não envia de novo).
require __DIR__ . '/../../bd/usuarios.php';
require __DIR__ . '/../../bd/suporte.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('../suporte.php');
}

$motivos = suporteMotivos();
$form = [
    'nome' => trim($_POST['nome'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'motivo' => (string) ($_POST['motivo'] ?? ''),
    'assunto' => trim($_POST['assunto'] ?? ''),
    'mensagem' => trim($_POST['mensagem'] ?? ''),
];

// Campo invisível: pessoas não preenchem, robôs de spam sim. Finge que deu certo.
if (trim($_POST['site'] ?? '') !== '') {
    avisar('success', 'Mensagem enviada! Vamos responder no e-mail informado.');
    redirecionar('../suporte.php');
}

$erro = null;
if (in_array('', $form, true)) {
    $erro = 'Preencha todos os campos.';
} elseif (!isset($motivos[$form['motivo']])) {
    $erro = 'Escolha sobre o que é a sua mensagem.';
} elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($form['email']) > 150) {
    $erro = 'Informe um e-mail válido.';
} elseif (mb_strlen($form['nome']) > 100 || mb_strlen($form['assunto']) > 100) {
    $erro = 'Nome e assunto podem ter no máximo 100 caracteres.';
} elseif (mb_strlen($form['mensagem']) > SUPORTE_MENSAGEM_MAX) {
    $erro = 'A mensagem pode ter no máximo ' . SUPORTE_MENSAGEM_MAX . ' caracteres.';
} elseif (time() - ($_SESSION['suporte_ultimo_envio'] ?? 0) < 30) {
    $erro = 'Você acabou de enviar uma mensagem. Espere alguns segundos para enviar outra.';
}

if ($erro) {
    $_SESSION['suporte_form'] = $form;
    avisar('danger', $erro);
    redirecionar('../suporte.php#formulario');
}

$assunto = $motivos[$form['motivo']] . ': ' . $form['assunto'];
$stmt = mysqli_prepare($con, 'INSERT INTO tb_suporte (nome_suporte, email_suporte, assunto_suporte, mensagem_suporte) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $form['nome'], $form['email'], $assunto, $form['mensagem']);
try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $ex) {
    error_log('Suporte: não foi possível salvar a mensagem: ' . $ex->getMessage());
    $_SESSION['suporte_form'] = $form;
    avisar('danger', 'Não foi possível enviar sua mensagem agora. Tente de novo em instantes.');
    redirecionar('../suporte.php#formulario');
}

$_SESSION['suporte_ultimo_envio'] = time();
unset($_SESSION['suporte_form']);
avisar('success', 'Mensagem enviada! Vamos responder no e-mail ' . $form['email'] . '.');
redirecionar('../suporte.php');
