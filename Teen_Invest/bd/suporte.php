<?php
// Mensagens de suporte (formulário "Fale com a gente").

const SUPORTE_MENSAGEM_MAX = 2000;

/** Motivos do contato: aparecem no formulário e no começo do assunto salvo. */
function suporteMotivos()
{
    return [
        'duvida' => 'Dúvida sobre investimentos',
        'site' => 'Problema no site',
        'conta' => 'Minha conta',
        'sugestao' => 'Sugestão',
        'outro' => 'Outro assunto',
    ];
}

/** Mensagens para o administrador, das mais novas para as mais antigas. */
function suporteMensagens($con, $status)
{
    $stmt = mysqli_prepare($con, 'SELECT * FROM tb_suporte WHERE status_suporte = ? ORDER BY data_suporte DESC, id_suporte DESC LIMIT 100');
    mysqli_stmt_bind_param($stmt, 's', $status);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

/** Quantas mensagens em cada situação: ['aberta' => n, 'resolvida' => n]. */
function suporteContagem($con)
{
    $contagem = ['aberta' => 0, 'resolvida' => 0];
    foreach (mysqli_fetch_all(mysqli_query($con, 'SELECT status_suporte, COUNT(*) FROM tb_suporte GROUP BY status_suporte')) as [$s, $n]) {
        $contagem[$s] = (int) $n;
    }
    return $contagem;
}
