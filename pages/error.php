<?php
$rutaBase        = '../';
$tituloPagina    = 'Error';
$cssPagina       = 'error';
$subtituloHeader = 'Error';

// Sugerencias de ayuda que se muestran en tarjetas.
$sugerencias = [
    'Volver al inicio del sitio.',
    'Revisar la dirección ingresada.',
    'Utilizar el menú de navegación.',
];

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="error-principal">

                <h2>⚠️ 404 - Ups, esta página no existe</h2>

                <p>
                    Parece que te perdiste en el Mundo del Revés. La página que buscás no fue encontrada o fue movida a otra ubicación.
                </p>

                <figure>

                    <img src="../img/error/error.png"
                        alt="Portal al Mundo del Revés">

                    <figcaption>
                        El portal hacia el Mundo del Revés.
                    </figcaption>

                </figure>

            </section>

            <section class="ayuda">

                <h3>¿Qué podés hacer?</h3>

                <div class="opciones">

                    <?php foreach ($sugerencias as $sugerencia): ?>
                        <article class="card-ayuda">
                            <p><?= $sugerencia ?></p>
                        </article>
                    <?php endforeach; ?>

                </div>

                <a href="../index.php" class="btn-volver">
                    Volver al inicio
                </a>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
