<?php
/**
 * Apertura del documento HTML: <!DOCTYPE>, <head> y <body>.
 * El cierre (</body> y </html>) está en components/footer.php.
 *
 * Variables que define cada página ANTES de incluir este archivo:
 *   $basePath     Prefijo hasta la raíz del sitio ('' en index.php, '../' en pages/).
 *   $pageTitle Texto que acompaña a "Stranger Things" en el <title>.
 *   $pageCss    Nombre (sin extensión) del CSS propio de la página.
 *
 * También inicia la sesión (includes/session.php), por eso este archivo debe
 * incluirse antes de imprimir cualquier salida.
 */
require_once __DIR__ . '/../includes/session.php';

$basePath  = $basePath     ?? '';
$pageTitle = $pageTitle ?? 'Inicio';
$pageCss   = $pageCss    ?? 'home';
?>
<!DOCTYPE html>

<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Stranger Things - <?= e($pageTitle) ?></title>

        <link rel="icon" href="<?= e($basePath) ?>favicon/ico.ico">

        <link rel="stylesheet" href="<?= e($basePath) ?>css/general.css">
        <link rel="stylesheet" href="<?= e($basePath) ?>css/<?= e($pageCss) ?>.css">
    </head>

    <body>
