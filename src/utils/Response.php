<?php
/**
 * Clase para manejar las respuestas HTTP de la API
 */
class Response {
    /**
     * Enviar una respuesta JSON al cliente
     * 
     * @param mixed $data Los datos a enviar
     * @param int $statusCode Código de estado HTTP
     * @return void
     */
    public static function json($data, $statusCode = 200) {
        header("Content-Type: application/json");
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }
    
    /**
     * Enviar una respuesta de éxito
     * 
     * @param mixed $data Los datos a enviar
     * @param string $message Mensaje de éxito
     * @param int $statusCode Código de estado HTTP
     * @return void
     */
    public static function success($data, $message = "Operación exitosa", $statusCode = 200) {
        self::json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
    
    /**
     * Enviar una respuesta de error
     * 
     * @param string $message Mensaje de error
     * @param int $statusCode Código de estado HTTP
     * @param array $errors Errores adicionales
     * @return void
     */
    public static function error($message, $statusCode = 400, $errors = []) {
        self::json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }
    
    /**
     * Respuesta para recurso no encontrado
     * 
     * @param string $message Mensaje de error
     * @return void
     */
    public static function notFound($message = "Recurso no encontrado") {
        self::error($message, 404);
    }
    
    /**
     * Respuesta para error de validación
     * 
     * @param array $errors Lista de errores de validación
     * @return void
     */
    public static function validationError($errors) {
        self::error("Error de validación", 422, $errors);
    }
}