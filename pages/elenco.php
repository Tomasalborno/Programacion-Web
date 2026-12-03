<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/connection.php';
require_once __DIR__ . '/../includes/character_model.php';

$basePath       = '../';
$pageTitle      = 'Elenco';
$pageCss        = 'elenco';
$headerSubtitle = 'Elenco y Personajes';

$roleLabels = characterRoles();

// ---- Filtros recibidos por $_GET (rol y texto de búsqueda) ----
$search = getField('q');

// El rol se valida contra la lista permitida; cualquier otro valor se ignora.
$roleFilter = '';
if (isset($_GET['rol'])) {
    $receivedRole = getField('rol');
    $roleFilter   = array_key_exists($receivedRole, $roleLabels) ? $receivedRole : '';

    // Cookie: recuerda la última categoría consultada (30 días). Vacía = "Todos" y la borra.
    $cookieOptions = ['path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
    if ($roleFilter !== '') {
        setcookie('last_role', $roleFilter, $cookieOptions + ['expires' => time() + 60 * 60 * 24 * 30]);
    } else {
        setcookie('last_role', '', $cookieOptions + ['expires' => time() - 3600]);
    }
} elseif (isset($_COOKIE['last_role']) && is_string($_COOKIE['last_role'])
    && array_key_exists($_COOKIE['last_role'], $roleLabels)) {
    // Sin filtro en la URL: se recupera la última categoría guardada en la cookie.
    $roleFilter = $_COOKIE['last_role'];
}

$characters = getCharacters($connection, $roleFilter, $search);

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="introduccion">

                <h2>Elenco Principal</h2>

                <p>
                    Stranger Things cuenta con un amplio elenco de personajes que evolucionan a lo largo de las temporadas. A continuación se presentan algunos de los protagonistas y antagonistas más importantes de la serie.
                </p>

            </section>

            <section class="filtros">

                <form action="elenco.php" method="get">

                    <label for="q" class="oculto">Buscar personaje o actor</label>
                    <input type="search" id="q" name="q" maxlength="80"
                        placeholder="Buscar personaje o actor" value="<?= e($search) ?>">

                    <label for="rol" class="oculto">Filtrar por rol</label>
                    <select id="rol" name="rol">
                        <option value="">Todos los roles</option>
                        <?php foreach ($roleLabels as $password => $label): ?>
                            <option value="<?= e($password) ?>"<?= $roleFilter === $password ? ' selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Filtrar</button>

                    <a class="limpiar" href="elenco.php?rol=">Limpiar</a>

                </form>

                <p class="contador">
                    Mostrando <?= count($characters) ?> personaje(s)<?= $roleFilter !== '' ? ' · ' . e($roleLabels[$roleFilter]) : '' ?>
                </p>

            </section>

            <section class="galeria-personajes">

                <?php if (empty($characters)): ?>

                    <p class="sin-resultados">No se encontraron personajes con esos criterios.</p>

                <?php endif; ?>

                <?php foreach ($characters as $character): ?>

                    <?php
                    // Lógica condicional: cada rol cambia el estilo de la tarjeta y de su etiqueta.
                    if ($character['rol'] === 'antagonista') {
                        $cardClass = 'personaje personaje--antagonista';
                    } elseif ($character['rol'] === 'principal') {
                        $cardClass = 'personaje personaje--principal';
                    } else {
                        $cardClass = 'personaje';
                    }
                    ?>

                    <article class="<?= e($cardClass) ?>">
                        <img src="../<?= e($character['imagen']) ?>" alt="<?= e($character['alt']) ?>">
                        <span class="etiqueta etiqueta--<?= e($character['rol']) ?>"><?= e($roleLabels[$character['rol']]) ?></span>
                        <h3><?= e($character['nombre']) ?></h3>
                        <p><?= e($character['descripcion']) ?></p>
                        <p class="actor">Interpretado por <?= e($character['actor']) ?></p>
                    </article>

                <?php endforeach; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
