<?php
/**
 * Encabezado del sitio (<header>) con su barra de navegación (<nav>).
 *
 * Variables opcionales que puede definir la página:
 *   $rutaBase        Prefijo hasta la raíz del sitio ('' o '../').
 *   $tituloHeader    Texto del <h1> (por defecto "Stranger Things").
 *   $subtituloHeader Texto del <h2> bajo el título (por defecto no se muestra).
 */
$rutaBase        = $rutaBase        ?? '';
$tituloHeader    = $tituloHeader    ?? 'Stranger Things';
$subtituloHeader = $subtituloHeader ?? '';

// Archivo que se está visitando, para marcar el enlace activo del menú.
$paginaActual = basename($_SERVER['SCRIPT_NAME']);

// Cada ítem del menú: texto visible y ruta relativa a la raíz del sitio.
$menu = [
    ['texto' => 'Inicio',       'ruta' => 'index.php'],
    ['texto' => 'Sinopsis',     'ruta' => 'pages/serie.php'],
    ['texto' => 'Elenco',       'ruta' => 'pages/elenco.php'],
    ['texto' => 'Temporadas',   'ruta' => 'pages/temporadas.php'],
    ['texto' => 'Curiosidades', 'ruta' => 'pages/curiosidades.php'],
    ['texto' => 'Eventos',      'ruta' => 'pages/eventos.php'],
    ['texto' => 'Contacto',     'ruta' => 'pages/contacto.php'],
    ['texto' => 'Error',        'ruta' => 'pages/error.php'],
];
?>
        <header>

            <h1><?= htmlspecialchars($tituloHeader) ?></h1>

            <?php if ($subtituloHeader !== ''): ?>
                <h2><?= htmlspecialchars($subtituloHeader) ?></h2>
            <?php endif; ?>

            <nav aria-label="Menú principal">
                <ul>
                    <?php foreach ($menu as $item): ?>
                        <?php $esActivo = (basename($item['ruta']) === $paginaActual); ?>
                        <li>
                            <a href="<?= $rutaBase . $item['ruta'] ?>"<?= $esActivo ? ' class="activo" aria-current="page"' : '' ?>>
                                <?= $item['texto'] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

        </header>
