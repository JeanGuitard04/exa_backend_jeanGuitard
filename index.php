<?php
/**
 * Punto de entrada principal para la API TodoCamisetas
 * Este archivo redirige todas las solicitudes al punto de entrada real en public/index.php
 */

// Redirección en caso de acceso directo al archivo
if (basename($_SERVER['SCRIPT_NAME']) === 'index.php') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'API TodoCamisetas',
        'endpoints' => [
            'Base API' => $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/todocamisetas-api/',
            'Camisetas' => $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/todocamisetas-api/camisetas',
            'Clientes' => $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/todocamisetas-api/clientes',
            'Documentación' => $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/todocamisetas-api/rutas'
        ]
    ]);
    exit;
}