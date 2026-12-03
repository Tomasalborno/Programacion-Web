<?php
$basePath    = '../';
$pageTitle   = 'Temporadas';
$pageCss     = 'temporadas';
$headerTitle = 'Temporadas de Stranger Things';

$seasons = require __DIR__ . '/../data/seasons.php';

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

                <?php foreach ($seasons as $season): ?>

                    <article class="temporada<?= $season['is_last'] ? ' temporada--final' : '' ?>">

                        <img src="../<?= e($season['image']) ?>"
                            alt="Temporada <?= e($season['number']) ?>">

                        <h2>Temporada <?= e($season['number']) ?></h2>

                        <?php if ($season['is_last']): ?>
                            <span class="etiqueta etiqueta--final">Temporada final</span>
                        <?php endif; ?>

                        <p>Estrenada en <?= e($season['year']) ?></p>
                        <p><?= e($season['episodes']) ?> episodios</p>

                        <p>
                            <?= e($season['description']) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
