<?php

function characterRoles(): array
{
    return [
        'principal'    => '⭐ Personaje principal',
        'protagonista' => 'Protagonista',
        'aliado'       => 'Aliado',
        'antagonista'  => '☠️ Antagonista',
    ];
}

function getCharacters(mysqli $connection, string $role = '', string $search = ''): array
{
    $sql    = 'SELECT id, nombre, actor, rol, descripcion, imagen, alt FROM personajes';
    $where  = [];
    $types  = '';
    $values = [];

    if ($role !== '') {
        $where[]  = 'rol = ?';
        $types   .= 's';
        $values[] = $role;
    }

    if ($search !== '') {
        $where[]  = '(nombre LIKE ? OR actor LIKE ?)';
        $types   .= 'ss';
        $pattern = '%' . $search . '%';
        $values[] = $pattern;
        $values[] = $pattern;
    }

    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY id ASC';

    $statement = mysqli_prepare($connection, $sql);
    if ($values) {
        mysqli_stmt_bind_param($statement, $types, ...$values);
    }
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);

    $characters = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $characters[] = $row;
    }
    mysqli_stmt_close($statement);

    return $characters;
}

function getCharacter(mysqli $connection, int $id): ?array
{
    $statement = mysqli_prepare(
        $connection,
        'SELECT id, nombre, actor, rol, descripcion, imagen, alt FROM personajes WHERE id = ?'
    );
    mysqli_stmt_bind_param($statement, 'i', $id);
    mysqli_stmt_execute($statement);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    mysqli_stmt_close($statement);

    return $row ?: null;
}

function characterNameExists(mysqli $connection, string $name, int $excludedId = 0): bool
{
    $statement = mysqli_prepare($connection, 'SELECT id FROM personajes WHERE nombre = ? AND id <> ?');
    mysqli_stmt_bind_param($statement, 'si', $name, $excludedId);
    mysqli_stmt_execute($statement);
    $exists = mysqli_fetch_assoc(mysqli_stmt_get_result($statement)) !== null;
    mysqli_stmt_close($statement);

    return $exists;
}

function createCharacter(mysqli $connection, array $fields): int
{
    $statement = mysqli_prepare(
        $connection,
        'INSERT INTO personajes (nombre, actor, rol, descripcion, imagen, alt) VALUES (?, ?, ?, ?, ?, ?)'
    );
    mysqli_stmt_bind_param(
        $statement,
        'ssssss',
        $fields['nombre'], $fields['actor'], $fields['rol'], $fields['descripcion'], $fields['imagen'], $fields['alt']
    );
    mysqli_stmt_execute($statement);
    $newId = mysqli_stmt_insert_id($statement);
    mysqli_stmt_close($statement);

    return (int) $newId;
}

function updateCharacter(mysqli $connection, int $id, array $fields): void
{
    $statement = mysqli_prepare(
        $connection,
        'UPDATE personajes SET nombre = ?, actor = ?, rol = ?, descripcion = ?, imagen = ?, alt = ? WHERE id = ?'
    );
    mysqli_stmt_bind_param(
        $statement,
        'ssssssi',
        $fields['nombre'], $fields['actor'], $fields['rol'], $fields['descripcion'], $fields['imagen'], $fields['alt'], $id
    );
    mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}

function deleteCharacter(mysqli $connection, int $id): bool
{
    $statement = mysqli_prepare($connection, 'DELETE FROM personajes WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'i', $id);
    mysqli_stmt_execute($statement);
    $deletedRows = mysqli_stmt_affected_rows($statement);
    mysqli_stmt_close($statement);

    return $deletedRows > 0;
}

function validateCharacter(array $post, mysqli $connection, int $currentId = 0): array
{
    $text = fn(string $field): string =>
        (isset($post[$field]) && is_string($post[$field])) ? trim($post[$field]) : '';

    $data = [
        'nombre'      => $text('nombre'),
        'actor'       => $text('actor'),
        'rol'         => $text('rol'),
        'descripcion' => $text('descripcion'),
        'file_name'   => $text('file_name'),
        'alt'         => $text('alt'),
    ];
    $errors = [];

    if (empty($data['nombre'])) {
        $errors['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($data['nombre']) < 2 || mb_strlen($data['nombre']) > 80) {
        $errors['nombre'] = 'El nombre debe tener entre 2 y 80 caracteres.';
    } elseif (characterNameExists($connection, $data['nombre'], $currentId)) {
        $errors['nombre'] = 'Ya existe un personaje con ese nombre.';
    }

    if (empty($data['actor'])) {
        $errors['actor'] = 'El actor/actriz es obligatorio.';
    } elseif (mb_strlen($data['actor']) < 2 || mb_strlen($data['actor']) > 80) {
        $errors['actor'] = 'El actor debe tener entre 2 y 80 caracteres.';
    }

    if (!array_key_exists($data['rol'], characterRoles())) {
        $errors['rol'] = 'Seleccioná un rol válido.';
    }

    if (empty($data['descripcion'])) {
        $errors['descripcion'] = 'La descripción es obligatoria.';
    } elseif (mb_strlen($data['descripcion']) < 10 || mb_strlen($data['descripcion']) > 500) {
        $errors['descripcion'] = 'La descripción debe tener entre 10 y 500 caracteres.';
    }

    if (empty($data['file_name'])) {
        $errors['file_name'] = 'El nombre del archivo de imagen es obligatorio.';
    } elseif (!preg_match('/^[A-Za-z0-9_-]+\.(png|jpe?g|webp|gif)$/i', $data['file_name'])) {
        $errors['file_name'] = 'Usá solo el nombre del archivo (letras, números, - o _) con extensión png, jpg, jpeg, webp o gif.';
    }

    if (mb_strlen($data['alt']) > 150) {
        $errors['alt'] = 'El texto alternativo no puede superar los 150 caracteres.';
    }

    // Valores que se guardan en la base de datos.
    $data['imagen'] = 'img/personajes/' . $data['file_name'];
    if (empty($data['alt'])) {
        $data['alt'] = $data['nombre'];
    }

    return [$data, $errors];
}

function findUserByUsername(mysqli $connection, string $username): ?array
{
    $statement = mysqli_prepare(
        $connection,
        'SELECT id, nombre_usuario, clave_hash, rol FROM usuarios WHERE nombre_usuario = ?'
    );
    mysqli_stmt_bind_param($statement, 's', $username);
    mysqli_stmt_execute($statement);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    mysqli_stmt_close($statement);

    return $row ?: null;
}
