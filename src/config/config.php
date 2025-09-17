<?php
/**
 * Configuración global de la aplicación
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todocamisetas');

// Configuración de la API
define('API_BASE_PATH', '/todocamisetas-api');
define('API_VERSION', 'v1');

// Rutas de la aplicación
define('BASE_PATH', dirname(dirname(__DIR__))); // Un nivel más arriba (todocamisetas-api)
define('SRC_PATH', BASE_PATH . '/src');

// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función de autoload simple
spl_autoload_register(function ($class) {
    // Convertir nombres de clase a rutas de archivo
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    
    // Buscar en controladores
    $controllerFile = SRC_PATH . '/controllers/' . $class . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        return;
    }
    
    // Buscar en modelos
    $modelFile = SRC_PATH . '/models/' . $class . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
        return;
    }
    
    // Buscar en utilidades
    $utilFile = SRC_PATH . '/utils/' . $class . '.php';
    if (file_exists($utilFile)) {
        require_once $utilFile;
        return;
    }
});