<?php
// Cadastra (sem id) ou atualiza (com id) um curso. Só administradores.
require __DIR__ . '/../../bd/admin.php';
require __DIR__ . '/../../bd/cursos.php';
exigirAdmin('../Cursos.php');

$id = (int) ($_POST['id'] ?? 0);
$campos = [
    'nome' => trim($_POST['nome'] ?? ''),
    'instituicao' => trim($_POST['instituicao'] ?? ''),
    'descricao' => trim($_POST['descricao'] ?? ''),
    'publico' => trim($_POST['publico'] ?? ''),
    'link' => trim($_POST['link'] ?? ''),
];
$carga = trim($_POST['carga'] ?? '');
$certificado = $_POST['certificado'] ?? 'ni';
$precoTexto = trim($_POST['preco'] ?? '');

try {
    if ($campos['nome'] === '' || $campos['instituicao'] === '' || $campos['link'] === '') {
        throw new Exception('Preencha nome, instituição e link.');
    }
    $limites = ['nome' => 100, 'instituicao' => 60, 'descricao' => 255, 'publico' => 100];
    foreach ($limites as $campo => $max) {
        if (mb_strlen($campos[$campo]) > $max) {
            throw new Exception("O campo \"$campo\" pode ter no máximo $max caracteres.");
        }
    }
    if (!filter_var($campos['link'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $campos['link'])) {
        throw new Exception('Informe um link válido (começando com http:// ou https://).');
    }
    if ($carga === '') {
        $carga = null;
    } elseif (!ctype_digit($carga) || (int) $carga < 1 || (int) $carga > 999) {
        throw new Exception('A carga horária deve ser um número de 1 a 999 (ou deixe em branco).');
    } else {
        $carga = (int) $carga;
    }
    if (!in_array($certificado, ['sim', 'nao', 'ni'], true)) {
        $certificado = 'ni';
    }
    // Preço: vazio ou "grátis" = 0; aceita 49,90 / 49.90 / 1.299,00
    $p = preg_replace('/[^\d,.]/', '', $precoTexto);
    if (str_contains($p, ',')) {
        $p = str_replace(['.', ','], ['', '.'], $p);
    }
    $preco = $p === '' ? 0.0 : (is_numeric($p) ? round((float) $p, 2) : -1);
    if ($preco < 0 || $preco > 99999) {
        throw new Exception('Preço inválido. Use, por exemplo, 49,90 ou deixe em branco para grátis.');
    }

    if ($id) {
        $stmt = mysqli_prepare($con, 'SELECT img_cursos FROM tb_cursos WHERE id_curos = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $atual = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$atual) {
            throw new Exception('Curso não encontrado.');
        }
        $novaImagem = (($_FILES['imagem']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) ? salvarImagem(CURSOS_PASTA_IMG) : null;
        $imagem = $novaImagem ?? $atual['img_cursos'];

        $stmt = mysqli_prepare($con, 'UPDATE tb_cursos SET nome_cursos = ?, instituicao_cursos = ?, descricao_cursos = ?, publico_cursos = ?, carga_horas = ?, certificado_cursos = ?, preco_valor = ?, link_cursos = ?, img_cursos = ? WHERE id_curos = ?');
        mysqli_stmt_bind_param($stmt, 'ssssisdssi', $campos['nome'], $campos['instituicao'], $campos['descricao'], $campos['publico'], $carga, $certificado, $preco, $campos['link'], $imagem, $id);
        mysqli_stmt_execute($stmt);
        if ($novaImagem) {
            cursoApagarImagem($con, $atual['img_cursos']);
        }
        avisar('success', 'Curso atualizado.');
    } else {
        $imagem = salvarImagem(CURSOS_PASTA_IMG);
        $stmt = mysqli_prepare($con, 'INSERT INTO tb_cursos (nome_cursos, instituicao_cursos, descricao_cursos, publico_cursos, carga_horas, certificado_cursos, preco_valor, link_cursos, img_cursos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssssisdss', $campos['nome'], $campos['instituicao'], $campos['descricao'], $campos['publico'], $carga, $certificado, $preco, $campos['link'], $imagem);
        mysqli_stmt_execute($stmt);
        $id = mysqli_insert_id($con);
        avisar('success', 'Curso cadastrado.');
    }
} catch (Exception $ex) {
    avisar('danger', $ex->getMessage());
    redirecionar('../Cursos.php');
}

redirecionar('../Cursos.php#curso-' . $id);
