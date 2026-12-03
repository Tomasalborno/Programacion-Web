<?php
require_once __DIR__ . '/../includes/session.php';

// Solo se cierra sesión por POST con token CSRF válido (botón del menú).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isCsrfValid()) {
    redirect('../index.php');
}

logoutUser();
setFlash('info', 'Cerraste sesión correctamente.');
redirect('../index.php');
