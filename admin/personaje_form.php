<?php
/**
 * Formulario de alta (sin ?id) y edición (?id=N) de personajes.
 * Patrón Post/Redirect/Get: al guardar se redirige al panel con un mensaje flash.
 */
require_once __DIR__ . '/../includes/session.php';

$basePath = '../';
$pageCss  = 'admin';

requireAdmin($basePath);

require_once __DIR__ . '/../includes/connection.php';
require_once __DIR__ . '/../includes/character_model.php';

$roles = characterRoles();

// Si llega ?id se edita; si no, se da de alta.
$editId    = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$isEditing = ($editId !== false && $editId !== null);

$values = [
    'nombre'      => '',
    'actor'       => '',
    'rol'         => '',
    'descripcion' => '',
    'file_name'   => '',
    'alt'         => '',
];
$errors = [];

if ($isEditing) {
    $character = getCharacter($connection, $editId);

    if ($character === null) {
        setFlash('error', 'El personaje que querés editar no existe.');
        redirect('index.php');
    }

    $values = [
        'nombre'      => $character['nombre'],
        'actor'       => $character['actor'],
        'rol'         => $character['rol'],
        'descripcion' => $character['descripcion'],
        'file_name'   => basename($character['imagen']),
        'alt'         => $character['alt'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isCsrfValid()) {
        $errors['general'] = 'La sesión del formulario expiró. Volvé a intentarlo.';
    }

    [$data, $fieldErrors] = validateCharacter($_POST, $connection, $isEditing ? $editId : 0);
    $errors = array_merge($errors, $fieldErrors);
    $values = array_intersect_key($data, $values);

    if (empty($errors)) {
        if ($isEditing) {
            updateCharacter($connection, $editId, $data);
            setFlash('success', 'Personaje «' . $data['nombre'] . '» actualizado correctamente.');
        } else {
            createCharacter($connection, $data);
            setFlash('success', 'Personaje «' . $data['nombre'] . '» agregado correctamente.');
        }
        redirect('index.php');
    }
}

$pageTitle  = $isEditing ? 'Editar personaje' : 'Nuevo personaje';
$formAction = $isEditing ? 'personaje_form.php?id=' . (int) $editId : 'personaje_form.php';

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="panel panel--angosto">

                <h2><?= e($pageTitle) ?></h2>

                <?php if ($errors): ?>
                    <ul class="lista-errores">
                        <?php foreach ($errors as $errorMessage): ?>
                            <li><?= e($errorMessage) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form action="<?= e($formAction) ?>" method="post" novalidate>

                    <?= csrfField() ?>

                    <label for="nombre">Nombre del personaje:</label>
                    <input type="text" id="nombre" name="nombre" maxlength="80"
                        value="<?= e($values['nombre']) ?>" required>

                    <label for="actor">Actor / actriz:</label>
                    <input type="text" id="actor" name="actor" maxlength="80"
                        value="<?= e($values['actor']) ?>" required>

                    <label for="rol">Rol:</label>
                    <select id="rol" name="rol" required>
                        <option value="" disabled<?= $values['rol'] === '' ? ' selected' : '' ?>>Seleccione un rol</option>
                        <?php foreach ($roles as $password => $label): ?>
                            <option value="<?= e($password) ?>"<?= $values['rol'] === $password ? ' selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="4" maxlength="500" required><?= e($values['descripcion']) ?></textarea>

                    <label for="file_name">Archivo de imagen (carpeta img/personajes/):</label>
                    <input type="text" id="file_name" name="file_name" maxlength="100"
                        placeholder="Ej.: Eleven.png" value="<?= e($values['file_name']) ?>" required>

                    <label for="alt">Texto alternativo de la imagen (opcional):</label>
                    <input type="text" id="alt" name="alt" maxlength="150" value="<?= e($values['alt']) ?>">

                    <div class="acciones-form">
                        <button type="submit"><?= $isEditing ? 'Guardar cambios' : 'Agregar personaje' ?></button>
                        <a class="boton boton--secundario" href="index.php">Cancelar</a>
                    </div>

                </form>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
