<?php
// Remove uma simulação do histórico do próprio usuário.
require __DIR__ . '/../../bd/usuarios.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['id'])) {
    redirecionar('../simulador/simulador.php');
}

$id = (int) ($_POST['id'] ?? 0);
$stmt = mysqli_prepare($con, 'DELETE FROM tb_simulacao WHERE id_simulacao = ? AND id_usuario = ?');
mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['id']);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    if (($_SESSION['simulacao']['id'] ?? null) === $id) {
        unset($_SESSION['simulacao']);
    }
    avisar('success', 'Simulação removida do histórico.');
} else {
    avisar('danger', 'Simulação não encontrada.');
}
redirecionar('../simulador/simulador.php#historico');
