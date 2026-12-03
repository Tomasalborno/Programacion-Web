<?php
/**
 * Encabezado del sitio (<header>) con su barra de navegación (<nav>) y los
 * mensajes flash pendientes.
 *
 * La navegación se adapta al estado de la sesión:
 *   - visitante:        Inicio ... Contacto + "Ingresar"
 *   - administrador:    Inicio ... Contacto + "Panel admin" + "Cerrar sesión"
 *
 * Variables opcionales que puede definir la página:
 *   $basePath        Prefijo hasta la raíz del sitio ('' o '../').
 *   $headerTitle    Texto del <h1> (por defecto "Stranger Things").
 *   $headerSubtitle Texto del <h2> bajo el título (por defecto no se muestra).
 */
require_once __DIR__ . '/../includes/session.php';

$basePath       = $basePath        ?? '';
$headerTitle    = $headerTitle    ?? 'Stranger Things';
$headerSubtitle = $headerSubtitle ?? '';

// Ruta del archivo visitado relativa a la raíz del sitio (ej. "admin/index.php"),
// para marcar el enlace activo del menú sin confundir index.php con admin/index.php.
$siteRoot    = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
$realFile    = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME']));
$currentPage = ltrim(substr($realFile, strlen($siteRoot)), '/');

// Cada ítem del menú: texto visible y ruta relativa a la raíz del sitio.
$menu = [
    ['label' => 'Inicio',       'path' => 'index.php'],
    ['label' => 'Sinopsis',     'path' => 'pages/serie.php'],
    ['label' => 'Elenco',       'path' => 'pages/elenco.php'],
    ['label' => 'Temporadas',   'path' => 'pages/temporadas.php'],
    ['label' => 'Curiosidades', 'path' => 'pages/curiosidades.php'],
    ['label' => 'Eventos',      'path' => 'pages/eventos.php'],
    ['label' => 'Contacto',     'path' => 'pages/contacto.php'],
];

$currentUser = loggedInUser();

if ($currentUser === null) {
    $menu[] = ['label' => 'Ingresar', 'path' => 'admin/login.php'];
} elseif (isAdmin()) {
    $menu[] = ['label' => 'Panel admin', 'path' => 'admin/index.php'];
}

$flashMessages = getFlash();
?>
        <header>

            <h1><?= e($headerTitle) ?></h1>

            <?php if ($headerSubtitle !== ''): ?>
                <h2><?= e($headerSubtitle) ?></h2>
            <?php endif; ?>

            <nav aria-label="Menú principal">
                <ul>
                    <?php foreach ($menu as $item): ?>
                        <?php $isActive = ($item['path'] === $currentPage); ?>
                        <li>
                            <a href="<?= e($basePath . $item['path']) ?>"<?= $isActive ? ' class="activo" aria-current="page"' : '' ?>>
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <?php if ($currentUser !== null): ?>
                        <li>
                            <form class="form-logout" action="<?= e($basePath) ?>admin/logout.php" method="post">
                                <?= csrfField() ?>
                                <button type="submit" class="boton-enlace">
                                    Cerrar sesión (<?= e($currentUser['name']) ?>)
                                </button>
                            </form>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

        </header>

        <?php if ($flashMessages): ?>
            <div class="mensajes-flash">
                <?php foreach ($flashMessages as $flash): ?>
                    <p class="flash flash--<?= e($flash['type']) ?>" role="status">
                        <?= e($flash['message']) ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
