<?php
// Consultas e formatação da página de cursos.

const CURSOS_PASTA_IMG = __DIR__ . '/../Img/cursos';

/** Opções dos filtros (valor => rótulo). A primeira de cada um é o padrão. */
function cursosOpcoes()
{
    return [
        'preco' => ['' => 'Qualquer preço', 'gratis' => 'Grátis', 'pago' => 'Pagos'],
        'duracao' => ['' => 'Qualquer duração', 'curto' => 'Até 5 horas', 'medio' => 'De 6 a 20 horas', 'longo' => 'Mais de 20 horas'],
        'meus' => ['' => 'Todos os cursos', 'quero' => 'Quero fazer', 'concluido' => 'Concluídos'],
        'ordem' => ['recentes' => 'Mais recentes', 'nome' => 'Nome (A–Z)', 'duracao' => 'Mais curtos primeiro', 'preco' => 'Menor preço'],
    ];
}

/** Lê e valida os filtros vindos da URL. */
function cursosFiltros(array $get)
{
    $op = cursosOpcoes();
    $f = ['q' => mb_substr(trim((string) ($get['q'] ?? $get['pesquisar'] ?? '')), 0, 80), 'cert' => !empty($get['cert'])];
    foreach (['preco', 'duracao', 'meus', 'ordem'] as $k) {
        $v = (string) ($get[$k] ?? '');
        $f[$k] = isset($op[$k][$v]) ? $v : array_key_first($op[$k]);
    }
    return $f;
}

/** Algum filtro diferente do padrão está ativo? */
function cursosFiltrando(array $f)
{
    return $f['q'] !== '' || $f['cert'] || $f['preco'] !== '' || $f['duracao'] !== '' || $f['meus'] !== '';
}

/**
 * Busca os cursos aplicando os filtros. Quando há usuário, traz também o status dele
 * em cada curso ('quero', 'concluido' ou null).
 */
function cursosBuscar($con, array $f, $idUsuario = null)
{
    $sql = 'SELECT c.*, cu.status FROM tb_cursos c
            LEFT JOIN tb_curso_usuario cu ON cu.id_curso = c.id_curos AND cu.id_usuario = ?';
    $onde = [];
    $tipos = 'i';
    $params = [(int) $idUsuario];

    if ($f['q'] !== '') {
        $onde[] = '(c.nome_cursos LIKE ? OR c.instituicao_cursos LIKE ? OR c.descricao_cursos LIKE ?)';
        $termo = '%' . $f['q'] . '%';
        array_push($params, $termo, $termo, $termo);
        $tipos .= 'sss';
    }
    if ($f['preco'] === 'gratis') {
        $onde[] = 'c.preco_valor = 0';
    } elseif ($f['preco'] === 'pago') {
        $onde[] = 'c.preco_valor > 0';
    }
    if ($f['cert']) {
        $onde[] = "c.certificado_cursos = 'sim'";
    }
    $faixas = ['curto' => 'c.carga_horas <= 5', 'medio' => 'c.carga_horas BETWEEN 6 AND 20', 'longo' => 'c.carga_horas > 20'];
    if (isset($faixas[$f['duracao']])) {
        $onde[] = $faixas[$f['duracao']];
    }
    if ($idUsuario && $f['meus'] !== '') {
        $onde[] = 'cu.status = ?';
        $params[] = $f['meus'];
        $tipos .= 's';
    }
    if ($onde) {
        $sql .= ' WHERE ' . implode(' AND ', $onde);
    }

    $ordens = [
        'recentes' => 'c.data_cursos DESC, c.id_curos DESC',
        'nome' => 'c.nome_cursos',
        'duracao' => 'c.carga_horas IS NULL, c.carga_horas, c.nome_cursos', // sem carga informada vai para o fim
        'preco' => 'c.preco_valor, c.nome_cursos',
    ];
    $sql .= ' ORDER BY ' . $ordens[$f['ordem']];

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, $tipos, ...$params);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

/** Total de cursos e quantos o usuário marcou em cada status. */
function cursosProgresso($con, $idUsuario)
{
    $total = (int) mysqli_fetch_row(mysqli_query($con, 'SELECT COUNT(*) FROM tb_cursos'))[0];
    $stmt = mysqli_prepare($con, 'SELECT status, COUNT(*) FROM tb_curso_usuario WHERE id_usuario = ? GROUP BY status');
    mysqli_stmt_bind_param($stmt, 'i', $idUsuario);
    mysqli_stmt_execute($stmt);
    $contagem = ['quero' => 0, 'concluido' => 0];
    foreach (mysqli_fetch_all(mysqli_stmt_get_result($stmt)) as [$status, $n]) {
        $contagem[$status] = (int) $n;
    }
    return ['total' => $total] + $contagem;
}

function cursoPreco(array $c)
{
    return $c['preco_valor'] > 0 ? 'R$ ' . number_format($c['preco_valor'], 2, ',', '.') : 'Grátis';
}

function cursoCarga(array $c)
{
    if ($c['carga_horas'] === null) {
        return 'Carga horária não informada';
    }
    return $c['carga_horas'] . ($c['carga_horas'] == 1 ? ' hora' : ' horas');
}

function cursoCertificado(array $c)
{
    return ['sim' => 'Com certificado', 'nao' => 'Sem certificado', 'ni' => 'Certificado não informado'][$c['certificado_cursos']];
}

/** Apaga a imagem de um curso se nenhum outro curso usa o mesmo arquivo. */
function cursoApagarImagem($con, $arquivo)
{
    $arquivo = basename((string) $arquivo);
    if ($arquivo === '') {
        return;
    }
    $stmt = mysqli_prepare($con, 'SELECT COUNT(*) FROM tb_cursos WHERE img_cursos = ?');
    mysqli_stmt_bind_param($stmt, 's', $arquivo);
    mysqli_stmt_execute($stmt);
    if ((int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] === 0 && is_file(CURSOS_PASTA_IMG . '/' . $arquivo)) {
        @unlink(CURSOS_PASTA_IMG . '/' . $arquivo);
    }
}
