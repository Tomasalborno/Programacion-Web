<?php
$rutaBase        = '../';
$tituloPagina    = 'Elenco';
$cssPagina       = 'elenco';
$subtituloHeader = 'Elenco y Personajes';

$personajes = require __DIR__ . '/../data/personajes.php';

// Texto de la etiqueta según el rol del personaje.
$etiquetasRol = [
    'principal'    => '⭐ Personaje principal',
    'protagonista' => 'Protagonista',
    'aliado'       => 'Aliado',
    'antagonista'  => '☠️ Antagonista',
];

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

            <section class="galeria-personajes">

                <?php foreach ($personajes as $personaje): ?>

                    <?php
                    // Lógica condicional: cada rol cambia el estilo de la tarjeta y de su etiqueta.
                    if ($personaje['rol'] === 'antagonista') {
                        $claseTarjeta = 'personaje personaje--antagonista';
                    } elseif ($personaje['rol'] === 'principal') {
                        $claseTarjeta = 'personaje personaje--principal';
                    } else {
                        $claseTarjeta = 'personaje';
                    }
                    ?>

                    <article class="<?= $claseTarjeta ?>">
                        <img src="../<?= $personaje['imagen'] ?>" alt="<?= $personaje['alt'] ?>">
                        <span class="etiqueta etiqueta--<?= $personaje['rol'] ?>"><?= $etiquetasRol[$personaje['rol']] ?></span>
                        <h3><?= $personaje['nombre'] ?></h3>
                        <p><?= $personaje['descripcion'] ?></p>
                        <p class="actor">Interpretado por <?= $personaje['actor'] ?></p>
                    </article>

                <?php endforeach; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
