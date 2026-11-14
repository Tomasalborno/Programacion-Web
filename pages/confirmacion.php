<?php
$rutaBase     = '../';
$tituloPagina = 'Mensaje enviado';
$cssPagina    = 'confirmacion';

$motivos = require __DIR__ . '/../data/motivos.php';

// Campos que debe traer el formulario y su nombre legible para los mensajes de error.
$etiquetasCampos = [
    'nombre'   => 'Nombre',
    'apellido' => 'Apellido',
    'email'    => 'Correo electrónico',
    'motivo'   => 'Motivo de contacto',
    'mensaje'  => 'Mensaje',
];

$errores        = [];  // Mensajes de error, indexados por campo.
$datos          = [];  // Valores ya saneados, listos para mostrar en pantalla.
$valoresLimpios = [];  // Valores con trim() aplicado, usados para validar.

// 1) Solo se procesa si la petición llegó por POST.
$accesoDirecto = ($_SERVER['REQUEST_METHOD'] !== 'POST');

if (!$accesoDirecto) {

    // 2) Capturar cada campo (sin generar "undefined index") y comprobar que no esté vacío.
    foreach ($etiquetasCampos as $campo => $etiqueta) {

        $valor = (isset($_POST[$campo]) && is_string($_POST[$campo]))
            ? trim($_POST[$campo])
            : '';

        $valoresLimpios[$campo] = $valor;

        if (empty($valor)) {
            $errores[$campo] = 'El campo «' . $etiqueta . '» es obligatorio.';
        }
    }

    // 3) Validaciones de contenido (solo sobre los campos que sí llegaron completos).
    if (!isset($errores['nombre']) && strlen($valoresLimpios['nombre']) < 2) {
        $errores['nombre'] = 'El nombre debe tener al menos 2 caracteres.';
    }

    if (!isset($errores['apellido']) && strlen($valoresLimpios['apellido']) < 2) {
        $errores['apellido'] = 'El apellido debe tener al menos 2 caracteres.';
    }

    if (!isset($errores['email']) && !filter_var($valoresLimpios['email'], FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'El correo electrónico no tiene un formato válido.';
    }

    if (!isset($errores['motivo']) && !array_key_exists($valoresLimpios['motivo'], $motivos)) {
        $errores['motivo'] = 'El motivo de contacto seleccionado no es válido.';
    }

    if (!isset($errores['mensaje']) && strlen($valoresLimpios['mensaje']) < 10) {
        $errores['mensaje'] = 'El mensaje debe tener al menos 10 caracteres.';
    }

    // 4) Si todo es correcto, sanear con htmlspecialchars antes de mostrar los datos.
    if (empty($errores)) {
        foreach ($valoresLimpios as $campo => $valor) {
            $datos[$campo] = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
        }
        $motivoElegido = $motivos[$valoresLimpios['motivo']];
    }
}

$exito = (!$accesoDirecto && empty($errores));

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="confirmacion">

                <?php if ($exito): ?>

                    <h2>¡Gracias, <?= $datos['nombre'] ?> <?= $datos['apellido'] ?>!</h2>

                    <p>
                        Registramos tu consulta correctamente. Quedó asociada a tu dirección de correo
                        <strong><?= $datos['email'] ?></strong>.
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
                            <dd><?= $datos['nombre'] ?> <?= $datos['apellido'] ?></dd>

                            <dt>Correo electrónico</dt>
                            <dd><?= $datos['email'] ?></dd>

                            <dt>Motivo de contacto</dt>
                            <dd><?= $motivoElegido['etiqueta'] ?></dd>

                            <dt>Mensaje</dt>
                            <dd><?= nl2br($datos['mensaje']) ?></dd>
                        </dl>

                    </div>

                    <p class="respuesta-motivo">
                        <?= $motivoElegido['respuesta'] ?>
                    </p>

                    <a href="../index.php" class="boton">
                        Volver al Inicio
                    </a>

                <?php elseif ($accesoDirecto): ?>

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
                        <?php foreach ($errores as $mensajeError): ?>
                            <li><?= $mensajeError ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="contacto.php" class="boton">
                        Volver al formulario de contacto
                    </a>

                <?php endif; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
