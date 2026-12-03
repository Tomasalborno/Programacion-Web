<?php
require_once __DIR__ . '/../includes/session.php';

requireAdmin('../');

// Solo se elimina por POST con token CSRF válido.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isCsrfValid()) {
    setFlash('error', 'Solicitud no válida.');
    redirect('index.php');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false || $id === null) {
    setFlash('error', 'El identificador del personaje no es válido.');
    redirect('index.php');
}

require_once __DIR__ . '/../includes/connection.php';
require_once __DIR__ . '/../includes/character_model.php';

$character = getCharacter($connection, $id);

if ($character !== null && deleteCharacter($connection, $id)) {
    setFlash('success', 'Personaje «' . $character['nombre'] . '» eliminado correctamente.');
} else {
    setFlash('error', 'No se encontró el personaje a eliminar.');
}

redirect('index.php');
