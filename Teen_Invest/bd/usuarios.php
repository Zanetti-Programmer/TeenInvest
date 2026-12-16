<?php
// Funções de conta de usuário (login, cadastro, sessão).
require_once __DIR__ . '/sessao.php'; // conexão + sessão + usuário ainda existe

/** Busca um usuário pelo e-mail. */
function buscarUsuarioPorEmail($con, $email)
{
    $stmt = mysqli_prepare($con, 'SELECT * FROM tb_usuario WHERE email_usuario = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
}

/** Busca um usuário pelo id. */
function buscarUsuarioPorId($con, $id)
{
    $stmt = mysqli_prepare($con, 'SELECT * FROM tb_usuario WHERE id_usuario = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
}

/**
 * Confere a senha. Contas antigas guardavam a senha em texto puro: se for o caso
 * e ela estiver certa, troca pelo hash na hora (o usuário não percebe nada).
 */
function conferirSenha($con, array $usuario, $senhaDigitada)
{
    $guardada = $usuario['senha_usuario'];
    $info = password_get_info($guardada);

    if ($info['algo'] !== null && $info['algoName'] !== 'unknown') {
        return password_verify($senhaDigitada, $guardada);
    }

    if (hash_equals($guardada, $senhaDigitada)) {
        $hash = password_hash($senhaDigitada, PASSWORD_BCRYPT);
        $stmt = mysqli_prepare($con, 'UPDATE tb_usuario SET senha_usuario = ? WHERE id_usuario = ?');
        mysqli_stmt_bind_param($stmt, 'si', $hash, $usuario['id_usuario']);
        mysqli_stmt_execute($stmt);
        return true;
    }
    return false;
}

/** Guarda os dados do usuário na sessão (nunca a senha). */
function iniciarSessao(array $usuario)
{
    session_regenerate_id(true);
    $_SESSION['id'] = (int) $usuario['id_usuario'];
    $_SESSION['pn'] = $usuario['primeironome_usuario'];
    $_SESSION['un'] = $usuario['ultimonome_usuario'];
    $_SESSION['e'] = $usuario['email_usuario'];
    $_SESSION['cpf'] = $usuario['cpf_usuario'];
    $_SESSION['n'] = $usuario['nascimento_usuario'];
    $_SESSION['t'] = $usuario['telefone_usuario'];
    $_SESSION['tipo'] = $usuario['tipo'];
}

/** Mensagem que aparece uma vez na próxima página. */
function avisar($tipo, $texto)
{
    $_SESSION['aviso'] = ['tipo' => $tipo, 'texto' => $texto];
}

function redirecionar($url)
{
    header('Location: ' . $url);
    exit;
}
