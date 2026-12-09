<?php
// O aluno marca um curso como "quero fazer" ou "concluído" (ou desmarca).
require __DIR__ . '/../../bd/usuarios.php';
require __DIR__ . '/../../bd/cursos.php';

// Volta para a mesma lista (com os mesmos filtros), no mesmo curso
$f = cursosFiltros($_POST);
$voltar = '../Cursos.php';
$query = http_build_query(array_filter(['q' => $f['q'], 'preco' => $f['preco'], 'duracao' => $f['duracao'], 'cert' => $f['cert'] ? 1 : '', 'meus' => $f['meus'], 'ordem' => $f['ordem'] === 'recentes' ? '' : $f['ordem']]));
if ($query) {
    $voltar .= '?' . $query;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar($voltar);
}
if (empty($_SESSION['id'])) {
    avisar('info', 'Entre na sua conta para marcar os cursos que quer fazer.');
    redirecionar('../Login.php');
}

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($status === 'remover') {
    $stmt = mysqli_prepare($con, 'DELETE FROM tb_curso_usuario WHERE id_usuario = ? AND id_curso = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $_SESSION['id'], $id);
    mysqli_stmt_execute($stmt);
} elseif (in_array($status, ['quero', 'concluido'], true)) {
    try {
        $stmt = mysqli_prepare($con, 'INSERT INTO tb_curso_usuario (id_usuario, id_curso, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = VALUES(status)');
        mysqli_stmt_bind_param($stmt, 'iis', $_SESSION['id'], $id, $status);
        mysqli_stmt_execute($stmt);
        if ($status === 'concluido') {
            avisar('success', 'Parabéns por concluir mais um curso! 🎉');
        }
    } catch (mysqli_sql_exception $e) {
        avisar('danger', 'Curso não encontrado.');
    }
}

redirecionar($voltar . '#curso-' . $id);
