<?php
/**
 * Apertura del documento HTML: <!DOCTYPE>, <head> y <body>.
 * El cierre (</body> y </html>) está en components/footer.php.
 *
 * Variables que define cada página ANTES de incluir este archivo:
 *   $rutaBase     Prefijo hasta la raíz del sitio ('' en index.php, '../' en pages/).
 *   $tituloPagina Texto que acompaña a "Stranger Things" en el <title>.
 *   $cssPagina    Nombre (sin extensión) del CSS propio de la página.
 */
$rutaBase     = $rutaBase     ?? '';
$tituloPagina = $tituloPagina ?? 'Inicio';
$cssPagina    = $cssPagina    ?? 'home';
?>
<!DOCTYPE html>

<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Stranger Things - <?= htmlspecialchars($tituloPagina) ?></title>

        <link rel="icon" href="<?= $rutaBase ?>favicon/ico.ico">

        <link rel="stylesheet" href="<?= $rutaBase ?>css/general.css">
        <link rel="stylesheet" href="<?= $rutaBase ?>css/<?= $cssPagina ?>.css">
    </head>

    <body>
