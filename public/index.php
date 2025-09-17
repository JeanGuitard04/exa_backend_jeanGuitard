<?php
/**
 * Punto de entrada principal para la API REST de TodoCamisetas
 * Este archivo recibe todas las peticiones HTTP y las dirige al router
 */

// Mostrar errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Permitir solicitudes CORS desde cualquier origen
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Si es una solicitud OPTIONS preflight, responder inmediatamente
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("HTTP/1.1 200 OK");
    exit;
}

// Log de solicitudes para depuración
file_put_contents(__DIR__ . '/../logs/requests.log', 
    date('Y-m-d H:i:s') . " - " . $_SERVER['REQUEST_METHOD'] . " " . $_SERVER['REQUEST_URI'] . "\n", 
    FILE_APPEND);

// Asegurar que existe el directorio de logs
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0777, true);
}

// No establecemos el Content-Type aquí para permitir que cada controlador o vista
// establezca el suyo propio. Para rutas de la API, estableceremos JSON en el Router.

// Configuración y autoload
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/routes/Router.php';

// Iniciar el enrutador
$router = new Router();
$router->handleRequest();