<?php
$basePath  = '../';
$pageTitle = 'Mensaje enviado';
$pageCss   = 'confirmacion';

$reasons = require __DIR__ . '/../data/reasons.php';

// Campos que debe traer el formulario y su nombre legible para los mensajes de error.
$fieldLabels = [
    'first_name' => 'Nombre',
    'last_name'  => 'Apellido',
    'email'      => 'Correo electrónico',
    'reason'     => 'Motivo de contacto',
    'message'    => 'Mensaje',
];

$errors      = [];  // Mensajes de error, indexados por campo.
$data        = [];  // Valores ya saneados, listos para mostrar en pantalla.
$cleanValues = [];  // Valores con trim() aplicado, usados para validar.

// 1) Solo se procesa si la petición llegó por POST.
$directAccess = ($_SERVER['REQUEST_METHOD'] !== 'POST');

if (!$directAccess) {

    // 2) Capturar cada campo (sin generar "undefined index") y comprobar que no esté vacío.
    foreach ($fieldLabels as $field => $label) {

        $value = (isset($_POST[$field]) && is_string($_POST[$field]))
            ? trim($_POST[$field])
            : '';

        $cleanValues[$field] = $value;

        if (empty($value)) {
            $errors[$field] = 'El campo «' . $label . '» es obligatorio.';
        }
    }

    // 3) Validaciones de contenido (solo sobre los campos que sí llegaron completos).
    if (!isset($errors['first_name']) && strlen($cleanValues['first_name']) < 2) {
        $errors['first_name'] = 'El nombre debe tener al menos 2 caracteres.';
    }

    if (!isset($errors['last_name']) && strlen($cleanValues['last_name']) < 2) {
        $errors['last_name'] = 'El apellido debe tener al menos 2 caracteres.';
    }

    if (!isset($errors['email']) && !filter_var($cleanValues['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'El correo electrónico no tiene un formato válido.';
    }

    if (!isset($errors['reason']) && !array_key_exists($cleanValues['reason'], $reasons)) {
        $errors['reason'] = 'El motivo de contacto seleccionado no es válido.';
    }

    if (!isset($errors['message']) && strlen($cleanValues['message']) < 10) {
        $errors['message'] = 'El mensaje debe tener al menos 10 caracteres.';
    }

    // 4) Si todo es correcto, sanear con htmlspecialchars antes de mostrar los datos.
    if (empty($errors)) {
        foreach ($cleanValues as $field => $value) {
            $data[$field] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }
        $chosenReason = $reasons[$cleanValues['reason']];
    }
}

$success = (!$directAccess && empty($errors));

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="confirmacion">

                <?php if ($success): ?>

                    <h2>¡Gracias, <?= $data['first_name'] ?> <?= $data['last_name'] ?>!</h2>

                    <p>
                        Registramos tu consulta correctamente. Quedó asociada a tu dirección de correo
                        <strong><?= $data['email'] ?></strong>.
                    </p>

                    <figure>

                        <img src="../img/confirmacion/confirmacion.png"
                            alt="Personajes principales de Stranger Things">

                        <figcaption>
                            Tu mensaje fue recibido exitosamente.
                        </figcaption>

                    </figure>

                    <div class="resumen">

                        <h3>Resumen de tu consulta</h3>

                        <dl>
                            <dt>Nombre completo</dt>
                            <dd><?= $data['first_name'] ?> <?= $data['last_name'] ?></dd>

                            <dt>Correo electrónico</dt>
                            <dd><?= $data['email'] ?></dd>

                            <dt>Motivo de contacto</dt>
                            <dd><?= e($chosenReason['label']) ?></dd>

                            <dt>Mensaje</dt>
                            <dd><?= nl2br($data['message']) ?></dd>
                        </dl>

                    </div>

                    <p class="respuesta-motivo">
                        <?= e($chosenReason['reply']) ?>
                    </p>

                    <a href="../index.php" class="boton">
                        Volver al Inicio
                    </a>

                <?php elseif ($directAccess): ?>

                    <h2>No hay ninguna consulta para mostrar</h2>

                    <p>
                        Esta página solo está disponible después de enviar el formulario de contacto.
                        Parece que ingresaste directamente a través de la dirección.
                    </p>

                    <a href="contacto.php" class="boton">
                        Ir al formulario de contacto
                    </a>

                <?php else: ?>

                    <h2>No pudimos registrar tu consulta</h2>

                    <p>
                        Encontramos los siguientes problemas con los datos enviados:
                    </p>

                    <ul class="lista-errores">
                        <?php foreach ($errors as $errorMessage): ?>
                            <li><?= e($errorMessage) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="contacto.php" class="boton">
                        Volver al formulario de contacto
                    </a>

                <?php endif; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
