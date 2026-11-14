<?php
$rutaBase     = '../';
$tituloPagina = 'Curiosidades';
$cssPagina    = 'curiosidades';

$curiosidades = require __DIR__ . '/../data/curiosidades.php';

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="introduccion">

                <h2>Curiosidades de la Serie</h2>

                <p>
                    Stranger Things no solo conquistó a millones de espectadores por su historia y personajes, sino también por la enorme cantidad de referencias a la cultura popular de los años 80. A lo largo de sus temporadas se pueden encontrar homenajes a películas, videojuegos y elementos icónicos de aquella década.
                </p>

                <figure class="imagen-curiosidades">

                    <img
                        src="../img/curiosidades/curiosidades2.png"
                        alt="Elenco principal de Stranger Things">

                    <figcaption>
                        Stranger Things se convirtió en un fenómeno cultural mundial.
                    </figcaption>

                </figure>

            </section>

            <section class="curiosidades-grid">

                <?php foreach ($curiosidades as $curiosidad): ?>
                    <article class="curiosidad">
                        <h3><?= $curiosidad['icono'] ?> <?= $curiosidad['titulo'] ?></h3>
                        <p>
                            <?= $curiosidad['texto'] ?>
                        </p>
                    </article>
                <?php endforeach; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
