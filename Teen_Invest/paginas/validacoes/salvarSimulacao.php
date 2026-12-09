<?php
// Botão "Salvar esta simulação" do resultado.
// Logado: salva na hora. Visitante: guarda o pedido e manda criar conta (ou entrar);
// a simulação é salva assim que ele terminar (veja simSalvarPendente).
require __DIR__ . '/../../bd/usuarios.php';
require __DIR__ . '/../../bd/simulador.php';

$s = $_SESSION['simulacao'] ?? null;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($s['respostas'])) {
    redirecionar('../simulador/simulador.php');
}

if (!empty($s['id']) && !empty($_SESSION['id'])) {
    redirecionar('../simulador/resultado.php?id=' . (int) $s['id']);
}

if (!empty($_SESSION['id'])) {
    try {
        $id = simSalvar($con, (int) $_SESSION['id'], $s);
    } catch (mysqli_sql_exception $erro) {
        error_log('Simulador: não foi possível salvar: ' . $erro->getMessage());
        avisar('danger', 'Não foi possível salvar a simulação agora. Tente de novo.');
        redirecionar('../simulador/resultado.php');
    }
    $_SESSION['simulacao']['id'] = $id;
    avisar('success', 'Simulação salva no seu histórico.');
    redirecionar('../simulador/resultado.php?id=' . $id);
}

$_SESSION['salvar_simulacao'] = true;
if (($_POST['destino'] ?? '') === 'login') {
    avisar('info', 'Entre na sua conta e a simulação será salva no seu histórico.');
    redirecionar('../Login.php');
}
avisar('info', 'Crie sua conta grátis e a simulação será salva no seu histórico. Já tem conta? É só entrar pelo link abaixo do formulário.');
redirecionar('../CriarConta.php');
