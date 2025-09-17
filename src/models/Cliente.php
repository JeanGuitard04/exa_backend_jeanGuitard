<?php
/**
 * Modelo para la entidad Cliente
 */
require_once __DIR__ . '/../config/Database.php';

class Cliente {
    // Propiedades que coinciden con los atributos de la tabla
    private $id;
    private $nombre_comercial;
    private $rut;
    private $direccion;
    private $categoria;
    private $contacto;
    private $porcentaje_oferta;
    
    // Conexión a base de datos
    private $db;
    
    /**
     * Constructor del modelo
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtener todos los clientes
     * 
     * @return array Lista de clientes
     */
    public function getAll() {
        $query = "SELECT * FROM clientes";
        $result = $this->db->query($query);
        
        $clientes = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Procesar contacto (almacenado como JSON)
                $row['contacto'] = json_decode($row['contacto'], true);
                $clientes[] = $row;
            }
        }
        
        return $clientes;
    }
    
    /**
     * Obtener un cliente por su ID
     * 
     * @param int $id ID del cliente
     * @return array|null Datos del cliente o null si no se encuentra
     */
    public function getById($id) {
        $query = "SELECT * FROM clientes WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $cliente = $result->fetch_assoc();
            // Procesar contacto (almacenado como JSON)
            $cliente['contacto'] = json_decode($cliente['contacto'], true);
            return $cliente;
        }
        
        return null;
    }
    
    /**
     * Crear un nuevo cliente
     * 
     * @param array $data Datos del cliente
     * @return array|false Datos del cliente creado o false si falla
     */
    public function create($data) {
        // Validar datos necesarios
        if (!$this->validateData($data)) {
            return false;
        }
        
        // Convertir contacto a JSON para almacenar
        $contacto = isset($data['contacto']) ? json_encode($data['contacto']) : json_encode([]);
        
        // Asegurar que el porcentaje de oferta sea un entero
        $porcentajeOferta = intval($data['porcentaje_oferta']);
        
        $query = "INSERT INTO clientes (nombre_comercial, rut, direccion, categoria, contacto, porcentaje_oferta) 
                  VALUES (?, ?, ?, ?, ?, ?)";
                  
        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "sssssi", // Cambiado de "sssssd" a "sssssi" para usar entero
            $data['nombre_comercial'], 
            $data['rut'], 
            $data['direccion'], 
            $data['categoria'], 
            $contacto,
            $porcentajeOferta
        );
        
        if ($stmt->execute()) {
            $id = $stmt->insert_id;
            return $this->getById($id);
        }
        
        return false;
    }
    
    /**
     * Actualizar un cliente existente
     * 
     * @param int $id ID del cliente
     * @param array $data Nuevos datos
     * @return array|false Datos actualizados o false si falla
     */
    public function update($id, $data) {
        // Verificar que el cliente existe
        $cliente = $this->getById($id);
        if (!$cliente) {
            return false;
        }
        
        // Preparar datos para actualización
        $updateData = [];
        $types = "";
        $values = [];
        
        // Verificar cada campo para incluirlo en la actualización si existe
        if (isset($data['nombre_comercial'])) {
            $updateData[] = "nombre_comercial = ?";
            $types .= "s";
            $values[] = $data['nombre_comercial'];
        }
        
        if (isset($data['rut'])) {
            $updateData[] = "rut = ?";
            $types .= "s";
            $values[] = $data['rut'];
        }
        
        if (isset($data['direccion'])) {
            $updateData[] = "direccion = ?";
            $types .= "s";
            $values[] = $data['direccion'];
        }
        
        if (isset($data['categoria'])) {
            $updateData[] = "categoria = ?";
            $types .= "s";
            $values[] = $data['categoria'];
        }
        
        if (isset($data['contacto'])) {
            $updateData[] = "contacto = ?";
            $types .= "s";
            $values[] = json_encode($data['contacto']);
        }
        
        if (isset($data['porcentaje_oferta'])) {
            $updateData[] = "porcentaje_oferta = ?";
            $types .= "i";  // Cambiado de 'd' a 'i' para valores enteros
            $values[] = intval($data['porcentaje_oferta']);  // Asegurar que sea entero
        }
        
        // Si no hay datos para actualizar
        if (empty($updateData)) {
            return $cliente;
        }
        
        // Añadir ID para la condición WHERE
        $types .= "i";
        $values[] = $id;
        
        // Construir la consulta
        $query = "UPDATE clientes SET " . implode(", ", $updateData) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        
        // Enlazar parámetros dinámicamente
        $bindParams = array($types);
        for ($i = 0; $i < count($values); $i++) {
            $bindParams[] = &$values[$i];
        }
        
        call_user_func_array(array($stmt, 'bind_param'), $bindParams);
        
        if ($stmt->execute()) {
            return $this->getById($id);
        }
        
        return false;
    }
    
    /**
     * Eliminar un cliente
     * 
     * @param int $id ID del cliente
     * @return bool Éxito de la operación
     */
    public function delete($id) {
        $query = "DELETE FROM clientes WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
    
    /**
     * Validar datos de entrada para cliente
     * 
     * @param array $data Datos a validar
     * @return bool Resultado de la validación
     */
    private function validateData($data) {
        $required = ['nombre_comercial', 'rut', 'direccion', 'categoria'];
        
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return false;
            }
        }
        
        // Validar RUT chileno (formato XX.XXX.XXX-X)
        if (isset($data['rut']) && !preg_match('/^[0-9]{1,2}\.[0-9]{3}\.[0-9]{3}-[0-9kK]$/', $data['rut'])) {
            return false;
        }
        
        // Validar que el porcentaje de oferta sea un número entero entre 0 y 100
        if (isset($data['porcentaje_oferta'])) {
            // Convertir a entero para asegurar que no tiene decimales
            $data['porcentaje_oferta'] = intval($data['porcentaje_oferta']);
            if ($data['porcentaje_oferta'] < 0 || $data['porcentaje_oferta'] > 100) {
                return false;
            }
        } else {
            // Valor por defecto si no se proporciona
            $data['porcentaje_oferta'] = 0;
        }
        
        return true;
    }
}