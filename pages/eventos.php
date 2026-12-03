<?php
$basePath  = '../';
$pageTitle = 'Eventos';
$pageCss   = 'eventos';

$events = require __DIR__ . '/../data/events.php';

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="introduccion">

                <figure class="imagen-eventos">

                    <img
                        src="../img/eventos/evento.png"
                        alt="Evento promocional de Stranger Things">

                    <figcaption>
                        Experiencias y eventos inspirados en el universo de Stranger Things.
                    </figcaption>

                </figure>

                <h2>Eventos y experiencias oficiales</h2>

                <p>
                    Gracias a su enorme popularidad, Stranger Things ha participado
                    en convenciones, exhibiciones y experiencias inmersivas para los fanáticos
                    alrededor del mundo.
                </p>

            </section>

            <section class="eventos-grid">

                <?php foreach ($events as $event): ?>
                    <article class="evento">
                        <h3><?= e($event['icon']) ?> <?= e($event['title']) ?></h3>
                        <p>
                            <?= e($event['text']) ?>
                        </p>
                    </article>
                <?php endforeach; ?>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
