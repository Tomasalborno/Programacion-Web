<?php
$rutaBase     = '../';
$tituloPagina = 'Temporadas';
$cssPagina    = 'temporadas';
$tituloHeader = 'Temporadas de Stranger Things';

$temporadas = require __DIR__ . '/../data/temporadas.php';

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="introduccion">

                <h2>Temporadas de la Serie</h2>

                <p>
                    Stranger Things narra la historia de un grupo de amigos que se enfrenta a fenómenos sobrenaturales y amenazas provenientes del Mundo del Revés. Cada temporada amplía el universo de la serie y desarrolla nuevos desafíos para los protagonistas.
                </p>

            </section>

            <section class="contenedor">

                <?php foreach ($temporadas as $temporada): ?>

                    <article class="temporada<?= $temporada['ultima'] ? ' temporada--final' : '' ?>">

                        <img src="../<?= $temporada['imagen'] ?>"
                            alt="Temporada <?= $temporada['numero'] ?>">

                        <h2>Temporada <?= $temporada['numero'] ?></h2>

                        <?php if ($temporada['ultima']): ?>
                            <span class="etiqueta etiqueta--final">Temporada final</span>
                        <?php endif; ?>

                        <p>Estrenada en <?= $temporada['anio'] ?></p>
                        <p><?= $temporada['episodios'] ?> episodios</p>

                        <p>
                            <?= $temporada['descripcion'] ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
