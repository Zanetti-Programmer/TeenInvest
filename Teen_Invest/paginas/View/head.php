<?php
// Só pode ser incluído por outra página
if (!isset($R)) { http_response_code(404); exit; }
// Conteúdo comum do <head>. Defina $titulo antes de incluir.
?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($titulo) ? $titulo . ' | Teen Invest' : 'Teen Invest') ?></title>
    <link rel="icon" href="<?= $R ?>Img/icones/favicon_io/favicon.ico">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- O CSS do tema antigo entra numa camada de prioridade menor que a do Bootstrap 6,
         para não sobrescrever botões, links e componentes novos -->
    <style>
        @layer legado;
        @import url("<?= $R ?>css/style.css") layer(legado);
    </style>
    <link href="<?= $R ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $R ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $R ?>vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
