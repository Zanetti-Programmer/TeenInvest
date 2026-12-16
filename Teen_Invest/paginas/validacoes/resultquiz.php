<?php
// Recebe o formulário do simulador, calcula o perfil e mostra o resultado.
// Usuário logado: a simulação é salva no histórico (tb_simulacao).
require __DIR__ . '/../../bd/usuarios.php';
require __DIR__ . '/../../bd/simulador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('../simulador/perguntas.php');
}

[$dados, $erro] = simValidar($_POST);
if ($erro) {
    $_SESSION['simulador_form'] = $_POST; // para preencher o formulário de novo
    avisar('danger', $erro);
    redirecionar('../simulador/perguntas.php');
}

[$pontos, $perfil] = simCalcularPerfil($dados['respostas'], $dados['anos']);
$selic = simTaxaSelic();

$simulacao = $dados + ['pontos' => $pontos, 'perfil' => $perfil, 'selic' => $selic['selic'], 'id' => null];

if (!empty($_SESSION['id'])) {
    try {
        $simulacao['id'] = simSalvar($con, (int) $_SESSION['id'], $simulacao);
    } catch (mysqli_sql_exception $erroBanco) {
        // O histórico é um extra: se não der para salvar, o resultado aparece mesmo assim
        error_log('Simulador: não foi possível salvar no histórico: ' . $erroBanco->getMessage());
        avisar('warning', 'Não foi possível salvar esta simulação no seu histórico, mas o resultado está abaixo.');
    }
}

// A última simulação fica na sessão (usada por visitantes e para "Ajustar respostas")
$_SESSION['simulacao'] = $simulacao;
unset($_SESSION['simulador_form']);

redirecionar('../simulador/resultado.php' . ($simulacao['id'] ? '?id=' . $simulacao['id'] : ''));
