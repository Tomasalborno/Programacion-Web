<?php
require_once __DIR__ . '/../includes/session.php';

$basePath  = '../';
$pageTitle = 'Panel de administración';
$pageCss   = 'admin';

requireAdmin($basePath);

require_once __DIR__ . '/../includes/connection.php';
require_once __DIR__ . '/../includes/character_model.php';

// Buscador por parámetro recibido por $_GET (nombre o actor).
$search     = getField('q');
$characters = getCharacters($connection, '', $search);
$labels     = characterRoles();

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="panel">

                <h2>Administrar personajes</h2>

                <div class="barra-acciones">

                    <form class="buscador" action="index.php" method="get">
                        <label for="q" class="oculto">Buscar</label>
                        <input type="search" id="q" name="q" maxlength="80"
                            placeholder="Buscar por nombre o actor" value="<?= e($search) ?>">
                        <button type="submit">Buscar</button>
                    </form>

                    <a class="boton" href="personaje_form.php">+ Nuevo personaje</a>

                </div>

                <?php if (empty($characters)): ?>

                    <p class="sin-resultados">No se encontraron personajes<?= $search !== '' ? ' para «' . e($search) . '»' : '' ?>.</p>

                <?php else: ?>

                    <p class="ayuda-texto"><?= count($characters) ?> personaje(s)</p>

                    <div class="tabla-contenedor">
                        <table class="tabla-admin">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Actor</th>
                                    <th>Rol</th>
                                    <th>Imagen</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($characters as $character): ?>
                                    <tr>
                                        <td><?= e($character['id']) ?></td>
                                        <td><?= e($character['nombre']) ?></td>
                                        <td><?= e($character['actor']) ?></td>
                                        <td><span class="etiqueta"><?= e($labels[$character['rol']] ?? $character['rol']) ?></span></td>
                                        <td><?= e($character['imagen']) ?></td>
                                        <td class="acciones">
                                            <a class="boton boton--chico" href="personaje_form.php?id=<?= (int) $character['id'] ?>">Editar</a>
                                            <form action="eliminar.php" method="post"
                                                onsubmit="return confirm('¿Eliminar a <?= e(addslashes($character['nombre'])) ?>? Esta acción no se puede deshacer.');">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="id" value="<?= (int) $character['id'] ?>">
                                                <button type="submit" class="boton--peligro">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
