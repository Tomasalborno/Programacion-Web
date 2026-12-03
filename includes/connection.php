<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$configFile = __DIR__ . '/config.php';

if (!is_file($configFile)) {
    http_response_code(500);
    exit('Falta el archivo includes/config.php (copiar config.example.php y completar los datos).');
}

$config = require $configFile;

try {
    $connection = mysqli_connect(
        $config['host'],
        $config['user'],
        $config['password'],
        $config['database'],
        (int) $config['port']
    );
    mysqli_set_charset($connection, 'utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('[connection.php] ' . $exception->getMessage());
    http_response_code(500);
    exit('No se pudo conectar con la base de datos. Intentá nuevamente en unos minutos.');
}

unset($config, $configFile);
