<?php
// Inclua no topo de cada página, antes de qualquer HTML.
require_once __DIR__ . '/../../bd/sessao.php'; // inicia a sessão e confere se o usuário existe

// $R = caminho relativo da página atual até a raiz do site (ex.: "", "../", "../../")
if (!isset($R)) {
    $tiRaiz = realpath(__DIR__ . '/../..');
    $tiPagina = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
    $tiRel = trim(str_replace('\\', '/', substr($tiPagina, strlen($tiRaiz))), '/');
    $R = $tiRel === '' ? '' : str_repeat('../', substr_count($tiRel, '/') + 1);
}

$logado = !empty($_SESSION['id']);
$admin = ($_SESSION['tipo'] ?? '') === 'admin';

/** Escapa texto para HTML. */
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Redireciona para o login quando a página exige usuário logado. */
function exigirLogin()
{
    global $logado, $R;
    if (!$logado) {
        header('Location: ' . $R . 'paginas/Login.php');
        exit;
    }
}

/** Gera um id de âncora a partir de um título ("Títulos Públicos" -> "titulos-publicos"). */
function ancora($texto)
{
    $texto = strtr(mb_strtolower((string) $texto, 'UTF-8'), [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i',
        'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ü' => 'u', 'ç' => 'c',
    ]);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $texto), '-');
}

/** Caminho de um arquivo do site com a versão (data de alteração), para o navegador não usar cópia antiga. */
function asset($caminho)
{
    global $R;
    $arquivo = __DIR__ . '/../../' . $caminho;
    return $R . $caminho . (is_file($arquivo) ? '?v=' . filemtime($arquivo) : '');
}
