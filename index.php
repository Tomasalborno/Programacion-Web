<?php
$rutaBase     = '';
$tituloPagina = 'Inicio';
$cssPagina    = 'home';

$datosSerie = require __DIR__ . '/data/datos_serie.php';

require_once __DIR__ . '/components/head.php';
require_once __DIR__ . '/components/header.php';
?>

        <main>

            <section class="presentacion">

                <h2>Bienvenidos al mundo de Stranger Things</h2>

                <p>
                    Stranger Things es una serie de ciencia ficción, misterio y terror creada por los hermanos Duffer y producida por Netflix. Ambientada en la década de 1980, la historia comienza con la desaparición de un niño en el pequeño pueblo de Hawkins, Indiana.
                </p>

                <p>
                    Mientras sus amigos y familiares intentan encontrarlo, descubren experimentos secretos, fenómenos sobrenaturales y una dimensión paralela conocida como el Mundo del Revés.
                </p>

                <img class="logo-home" src="img/logo/logo.png" alt="Logo oficial de Stranger Things">

            </section>

            <section class="datos-serie">

                <h2>Información General</h2>

                <div class="contenedor-datos">

                    <?php foreach ($datosSerie as $dato): ?>
                        <article class="card">
                            <h3><?= $dato['titulo'] ?></h3>
                            <p><?= $dato['texto'] ?></p>
                        </article>
                    <?php endforeach; ?>

                </div>

            </section>

            <section class="destacado">

                <h2>¿Por qué ver Stranger Things?</h2>

                <p>
                    La serie combina aventura, amistad, suspenso y elementos sobrenaturales en una historia que ha cautivado a millones de espectadores alrededor del mundo. Además, sus referencias a la cultura pop de los años 80 la han convertido en un fenómeno cultural.
                </p>

            </section>

        </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
