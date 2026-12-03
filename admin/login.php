<?php
require_once __DIR__ . '/../includes/session.php';

$basePath  = '../';
$pageTitle = 'Ingresar';
$pageCss   = 'admin';

// Si ya hay una sesión activa no tiene sentido mostrar el login.
if (loggedInUser() !== null) {
    redirect('index.php');
}

$errors = [];

// Cookie "Recordarme": se usa para precargar el nombre de usuario.
$enteredUser = $_COOKIE['remembered_user'] ?? '';
$rememberMe  = ($enteredUser !== '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $enteredUser = postField('username');
    $password    = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $rememberMe  = isset($_POST['remember_me']);

    if (!isCsrfValid()) {
        $errors[] = 'La sesión del formulario expiró. Volvé a intentarlo.';
    }

    if (empty($enteredUser) || empty($password)) {
        $errors[] = 'Completá usuario y contraseña.';
    }

    if (empty($errors)) {
        require_once __DIR__ . '/../includes/connection.php';
        require_once __DIR__ . '/../includes/character_model.php';

        $user = findUserByUsername($connection, $enteredUser);

        if ($user !== null && password_verify($password, $user['clave_hash'])) {

            loginUser($user);

            // Cookie "Recordarme": guarda (o borra) el nombre de usuario por 30 días.
            $cookieOptions = [
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ];
            if ($rememberMe) {
                setcookie('remembered_user', $user['nombre_usuario'], $cookieOptions + ['expires' => time() + 60 * 60 * 24 * 30]);
            } else {
                setcookie('remembered_user', '', $cookieOptions + ['expires' => time() - 3600]);
            }

            setFlash('success', '¡Bienvenido, ' . $user['nombre_usuario'] . '!');
            redirect($user['rol'] === 'admin' ? 'index.php' : '../index.php');
        }

        // Mensaje genérico: no revela si el usuario existe o no.
        $errors[] = 'Usuario o contraseña incorrectos.';
    }
}

require_once __DIR__ . '/../components/head.php';
require_once __DIR__ . '/../components/header.php';
?>

        <main>

            <section class="panel panel--angosto">

                <h2>Ingresar al panel</h2>

                <p class="ayuda-texto">Acceso exclusivo para administradores del sitio.</p>

                <?php if ($errors): ?>
                    <ul class="lista-errores">
                        <?php foreach ($errors as $errorMessage): ?>
                            <li><?= e($errorMessage) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form action="login.php" method="post" novalidate>

                    <?= csrfField() ?>

                    <label for="username">Usuario:</label>
                    <input type="text" id="username" name="username" maxlength="50"
                        value="<?= e($enteredUser) ?>" autocomplete="username" required>

                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" maxlength="100"
                        autocomplete="current-password" required>

                    <label class="casilla">
                        <input type="checkbox" name="remember_me" value="1"<?= $rememberMe ? ' checked' : '' ?>>
                        Recordarme
                    </label>

                    <button type="submit">Ingresar</button>

                </form>

            </section>

        </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
