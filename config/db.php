<?php
// config/db.php
// Ruta a DB SQLite
define('DB_PATH', __DIR__ . '/../database/puppyconfort.db');

// BASE_URL: la carpeta donde alojaste el proyecto en Apache.
// Si lo tienes en http://localhost/veterinaria -> usar '/veterinaria'
define('BASE_URL', '/veterinaria');

// Helper para construir URLs sin preocuparse de barras duplicadas
if (!function_exists('base_url')) {
    function base_url($path = '') {
        // Devuelve: BASE_URL + '/' + path (limpiando barras)
        $base = rtrim(BASE_URL, '/');
        if ($path === '') return $base . '/';
        return $base . '/' . ltrim($path, '/');
    }
}

try {
    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON;');
} catch (PDOException $e) {
    // No mostrar detalles en producción; aquí es útil para debug en local
    echo "Error de conexión a la base de datos: " . $e->getMessage();
    exit();
}
