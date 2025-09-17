<?php
/**
 * Clase para la conexión a la base de datos
 */
class Database {
    private static $instance = null;
    private $connection;
    
    /**
     * Constructor privado para evitar instanciación directa (patrón Singleton)
     */
    private function __construct() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->connection->connect_error) {
                throw new Exception("Error de conexión a la base de datos: " . $this->connection->connect_error);
            }
            
            // Establecer codificación UTF-8
            $this->connection->set_charset("utf8");
        } catch (Exception $e) {
            die("Error fatal: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener instancia de la conexión (Singleton)
     * @return mysqli Conexión a la base de datos
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->connection;
    }
    
    /**
     * Evitar clonación del objeto
     */
    private function __clone() {}
}