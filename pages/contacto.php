<?php
$basePath  = '../';
$pageTitle = 'Contacto';
$pageCss   = 'contacto';

// Los motivos se cargan desde un único lugar (también los usa confirmacion.php).
$reasons = require __DIR__ . '/../data/reasons.php';

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="contacto-container">

                <section class="redes">

                    <h2>Contacto y Redes Oficiales</h2>

                    <p>
                        Si sos fanático de Stranger Things, podés seguir las redes oficiales de la serie o dejarnos tu opinión mediante el formulario.
                    </p>

                    <ul>

                        <li>
                            📷 Instagram:
                            <a href="https://www.instagram.com/strangerthingstv/?hl=es-la"
                                target="_blank"
                                rel="noopener noreferrer">
                                @strangerthingstv
                            </a>
                        </li>

                        <li>
                            🎬 Ver la serie:
                            <a href="https://www.netflix.com/es/title/80057281"
                                target="_blank"
                                rel="noopener noreferrer">
                                Netflix
                            </a>
                        </li>

                    </ul>

                </section>

                <section class="formulario">

                    <h2>Envíanos tu opinión</h2>

                    <form action="confirmacion.php" method="post">

                        <label for="first_name">Nombre:</label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            placeholder="Ingrese su nombre"
                            minlength="2"
                            maxlength="50"
                            required>

                        <label for="last_name">Apellido:</label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            placeholder="Ingrese su apellido"
                            minlength="2"
                            maxlength="50"
                            required>

                        <label for="email">Correo electrónico:</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="ejemplo@correo.com"
                            required>

                        <label for="reason">Motivo de contacto:</label>
                        <select id="reason" name="reason" required>
                            <option value="" selected disabled>Seleccione un motivo</option>
                            <?php foreach ($reasons as $password => $reason): ?>
                                <option value="<?= e($password) ?>"><?= e($reason['label']) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label for="message">Mensaje:</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            minlength="10"
                            maxlength="1000"
                            placeholder="Escriba su mensaje..."
                            required></textarea>

                        <button type="submit">
                            Enviar
                        </button>

                    </form>

                </section>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
