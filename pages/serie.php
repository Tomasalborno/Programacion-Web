<?php
$rutaBase     = '../';
$tituloPagina = 'Serie';
$cssPagina    = 'serie';

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="introduccion">

                <h2>Sobre la Serie</h2>

                <p>
                    Stranger Things es una serie de ciencia ficción, terror y misterio creada por los hermanos Duffer para Netflix. Ambientada en la década de 1980, la historia sigue a un grupo de jóvenes que se enfrenta a fenómenos sobrenaturales, experimentos secretos y criaturas provenientes de una dimensión paralela conocida como el Mundo del Revés.
                </p>

            </section>

            <section class="poster">

                <figure>

                    <img src="../img/poster/poster.png"
                        alt="Póster promocional de Stranger Things">

                    <figcaption>
                        Póster promocional de Stranger Things.
                    </figcaption>

                </figure>

            </section>

            <section>

                <h2>Sinopsis</h2>

                <p>
                    Tras la misteriosa desaparición de Will Byers en el pueblo de Hawkins,
                    un grupo de amigos inicia una búsqueda que los lleva a descubrir secretos
                    gubernamentales, criaturas aterradoras y a una niña con poderes sobrenaturales
                    conocida como Once.
                </p>

            </section>

            <section class="informacion-grid">

                <article class="info-card">

                    <h2>¿Dónde fue grabada?</h2>

                    <p>
                        La serie fue filmada principalmente en Atlanta, Georgia (Estados Unidos), aunque algunas escenas fueron grabadas en otras locaciones utilizadas para representar el pueblo ficticio de Hawkins.
                    </p>

                </article>

                <article class="info-card">

                    <h2>Equipo Creativo</h2>

                    <ul>
                        <li><strong>Creadores:</strong> Matt Duffer y Ross Duffer.</li>
                        <li><strong>Productores:</strong> Shawn Levy, Dan Cohen y los hermanos Duffer.</li>
                        <li><strong>Guionistas:</strong> Matt Duffer, Ross Duffer y colaboradores.</li>
                    </ul>

                </article>

            </section>

            <section>

                <h2>Datos rápidos</h2>

                <ul>
                    <li>🎬 Género: Ciencia ficción, drama y terror.</li>
                    <li>📅 Estreno: 2016.</li>
                    <li>🌎 País de origen: Estados Unidos.</li>
                    <li>📺 Distribución: Netflix.</li>
                </ul>

            </section>

            <section>

                <h2>Banda sonora</h2>

                <p>
                    Escuchá el tema más icónico que apareció en Stranger Things mientras explorás el sitio.
                </p>

                <audio controls muted>
                    <source src="../audio/Running_Up_That_Hill.mp3" type="audio/mpeg">
                    Tu navegador no soporta mp3
                </audio>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
