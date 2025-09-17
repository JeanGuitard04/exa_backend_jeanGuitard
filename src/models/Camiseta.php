<?php
/**
 * Modelo para la entidad Camiseta
 */
require_once __DIR__ . '/../config/Database.php';

class Camiseta {
    // Propiedades que coinciden con los atributos de la tabla
    private $id;
    private $titulo;
    private $club;
    private $pais;
    private $tipo;
    private $color;
    private $precio;
    private $tallas;
    private $detalle;
    private $codigo_producto;
    
    // Conexión a base de datos
    private $db;
    
    /**
     * Constructor del modelo
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtener todas las camisetas
     * 
     * @return array Lista de camisetas
     */
    public function getAll() {
        $query = "SELECT * FROM camisetas";
        $result = $this->db->query($query);
        
        $camisetas = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Decodificar tallas (almacenadas como JSON)
                $row['tallas'] = json_decode($row['tallas'], true);
                
                // Formatear el precio como entero para pesos chilenos
                $row['precio'] = intval($row['precio']);
                
                $camisetas[] = $row;
            }
        }
        
        return $camisetas;
    }
    
    /**
     * Obtener una camiseta por su ID
     * 
     * @param int $id ID de la camiseta
     * @return array|null Datos de la camiseta o null si no se encuentra
     */
    public function getById($id) {
        $query = "SELECT * FROM camisetas WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $camiseta = $result->fetch_assoc();
            // Decodificar tallas (almacenadas como JSON)
            $camiseta['tallas'] = json_decode($camiseta['tallas'], true);
            
            // Formatear el precio como entero para pesos chilenos
            $camiseta['precio'] = intval($camiseta['precio']);
            
            return $camiseta;
        }
        
        return null;
    }
    
    /**
     * Crear una nueva camiseta
     * 
     * @param array $data Datos de la camiseta
     * @return array|false Datos de la camiseta creada o false si falla
     */
    public function create($data) {
        // Validar datos necesarios
        if (!$this->validateData($data)) {
            return false;
        }
        
        // Convertir tallas a JSON para almacenar
        $tallas = isset($data['tallas']) ? json_encode($data['tallas']) : json_encode([]);
        
        $query = "INSERT INTO camisetas (titulo, club, pais, tipo, color, precio, tallas, detalle, codigo_producto) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                  
        $stmt = $this->db->prepare($query);
        // Formato para pesos chilenos (sin decimales)
        $precioEntero = intval(str_replace(',', '', $data['precio']));
        
        $stmt->bind_param(
            "sssssdsss", 
            $data['titulo'], 
            $data['club'], 
            $data['pais'], 
            $data['tipo'], 
            $data['color'], 
            $precioEntero,
            $tallas,
            $data['detalle'], 
            $data['codigo_producto']
        );
        
        if ($stmt->execute()) {
            $id = $stmt->insert_id;
            return $this->getById($id);
        }
        
        return false;
    }
    
    /**
     * Actualizar una camiseta existente
     * 
     * @param int $id ID de la camiseta
     * @param array $data Nuevos datos
     * @return array|false Datos actualizados o false si falla
     */
    public function update($id, $data) {
        // Crear directorio de logs si no existe
        $logDir = dirname(__DIR__) . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        // Registrar datos recibidos
        file_put_contents(
            $logDir . '/model_update.log', 
            date('Y-m-d H:i:s') . " - Actualizando camiseta ID: $id - Datos: " . json_encode($data) . "\n", 
            FILE_APPEND
        );
        
        // Verificar que la camiseta existe
        $camiseta = $this->getById($id);
        if (!$camiseta) {
            file_put_contents(
                $logDir . '/model_update.log', 
                date('Y-m-d H:i:s') . " - Error: La camiseta con ID $id no existe\n", 
                FILE_APPEND
            );
            return false;
        }
        
        // Preparar datos para actualización
        $updateData = [];
        $types = "";
        $values = [];
        
        // Verificar cada campo para incluirlo en la actualización si existe
        if (isset($data['titulo'])) {
            $updateData[] = "titulo = ?";
            $types .= "s";
            $values[] = $data['titulo'];
        }
        
        if (isset($data['club'])) {
            $updateData[] = "club = ?";
            $types .= "s";
            $values[] = $data['club'];
        }
        
        if (isset($data['pais'])) {
            $updateData[] = "pais = ?";
            $types .= "s";
            $values[] = $data['pais'];
        }
        
        if (isset($data['tipo'])) {
            $updateData[] = "tipo = ?";
            $types .= "s";
            $values[] = $data['tipo'];
        }
        
        if (isset($data['color'])) {
            $updateData[] = "color = ?";
            $types .= "s";
            $values[] = $data['color'];
        }
        
        if (isset($data['precio'])) {
            $updateData[] = "precio = ?";
            // Formato para pesos chilenos (sin decimales)
            $types .= "d";
            // Convertir a entero para eliminar decimales
            $precioEntero = intval(str_replace(',', '', $data['precio']));
            $values[] = $precioEntero;
        }
        
        if (isset($data['tallas'])) {
            $updateData[] = "tallas = ?";
            $types .= "s";
            // Asegurarse de que tallas sea JSON válido
            if (is_array($data['tallas'])) {
                $values[] = json_encode($data['tallas']);
            } else {
                // Si ya es string, verificar si es JSON válido
                $decodedTallas = json_decode($data['tallas']);
                if ($decodedTallas === null && json_last_error() !== JSON_ERROR_NONE) {
                    // No es JSON válido, convertirlo a array y luego a JSON
                    $values[] = json_encode([$data['tallas']]);
                } else {
                    // Ya es JSON válido
                    $values[] = $data['tallas'];
                }
            }
        }
        
        if (isset($data['detalle'])) {
            $updateData[] = "detalle = ?";
            $types .= "s";
            $values[] = $data['detalle'];
        }
        
        if (isset($data['codigo_producto'])) {
            $updateData[] = "codigo_producto = ?";
            $types .= "s";
            $values[] = $data['codigo_producto'];
        }
        
        // Si no hay datos para actualizar
        if (empty($updateData)) {
            file_put_contents(
                $logDir . '/model_update.log', 
                date('Y-m-d H:i:s') . " - No hay campos para actualizar para la camiseta ID: $id\n", 
                FILE_APPEND
            );
            return $camiseta;
        }
        
        // Añadir fecha de actualización
        $updateData[] = "updated_at = NOW()";
        
        // Añadir ID para la condición WHERE
        $types .= "i";
        $values[] = $id;
        
        // Construir la consulta
        $query = "UPDATE camisetas SET " . implode(", ", $updateData) . " WHERE id = ?";
        
        // Log de la consulta SQL
        file_put_contents(
            $logDir . '/model_update_sql.log', 
            date('Y-m-d H:i:s') . " - SQL: $query\nTipos: $types\nValores: " . json_encode($values) . "\n", 
            FILE_APPEND
        );
        
        try {
            $stmt = $this->db->prepare($query);
            
            if (!$stmt) {
                $error = "Error al preparar consulta: " . $this->db->error;
                file_put_contents(
                    $logDir . '/model_update_error.log', 
                    date('Y-m-d H:i:s') . " - $error\n", 
                    FILE_APPEND
                );
                return false;
            }
            
            // Crear un array de referencias para bind_param
            $bindParams = array($types);
            foreach ($values as $key => $value) {
                $bindParams[] = &$values[$key];
            }
            
            // Enlazar parámetros
            call_user_func_array(array($stmt, 'bind_param'), $bindParams);
            
            // Ejecutar la consulta
            $result = $stmt->execute();
            
            if (!$result) {
                $error = "Error al ejecutar consulta: " . $stmt->error;
                file_put_contents(
                    $logDir . '/model_update_error.log', 
                    date('Y-m-d H:i:s') . " - $error\n", 
                    FILE_APPEND
                );
                $stmt->close();
                return false;
            }
            
            $affectedRows = $stmt->affected_rows;
            $stmt->close();
            
            // Log del resultado
            file_put_contents(
                $logDir . '/model_update.log', 
                date('Y-m-d H:i:s') . " - Actualización exitosa. Filas afectadas: $affectedRows\n", 
                FILE_APPEND
            );
            
            // Obtener y devolver la camiseta actualizada
            $updatedCamiseta = $this->getById($id);
            
            // Log de datos actualizados
            file_put_contents(
                $logDir . '/model_update_result.log', 
                date('Y-m-d H:i:s') . " - Camiseta actualizada: " . json_encode($updatedCamiseta) . "\n\n", 
                FILE_APPEND
            );
            
            return $updatedCamiseta;
            
        } catch (Exception $e) {
            file_put_contents(
                $logDir . '/model_update_error.log', 
                date('Y-m-d H:i:s') . " - Excepción: " . $e->getMessage() . "\n", 
                FILE_APPEND
            );
            return false;
        }
    }
    
    /**
     * Eliminar una camiseta
     * 
     * @param int $id ID de la camiseta
     * @return bool Éxito de la operación
     */
    public function delete($id) {
        $query = "DELETE FROM camisetas WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
    
    /**
     * Calcular precio con descuento según cliente
     * 
     * @param int $camisetaId ID de la camiseta
     * @param int $clienteId ID del cliente
     * @return array Información de precio
     */
    public function calcularPrecioCliente($camisetaId, $clienteId) {
        // Obtener la camiseta
        $camiseta = $this->getById($camisetaId);
        if (!$camiseta) {
            return null;
        }
        
        // Obtener información del cliente
        require_once __DIR__ . '/Cliente.php';
        $clienteModel = new Cliente();
        $cliente = $clienteModel->getById($clienteId);
        
        if (!$cliente) {
            return [
                'camiseta' => $camiseta,
                'precio_original' => $camiseta['precio'],
                'precio_final' => $camiseta['precio'],
                'descuento' => 0,
                'mensaje' => 'Cliente no encontrado, se aplica precio estándar'
            ];
        }
        
        // Calcular descuento basado en el porcentaje de oferta del cliente
        $porcentajeDescuento = $cliente['porcentaje_oferta'];
        $precioOriginal = $camiseta['precio'];
        // Calcular el descuento y redondearlo a un número entero
        $descuento = intval(($precioOriginal * $porcentajeDescuento) / 100);
        $precioFinal = $precioOriginal - $descuento;
        
        return [
            'camiseta' => $camiseta,
            'cliente' => $cliente,
            'precio_original' => $precioOriginal,
            'precio_final' => $precioFinal,
            'descuento' => $descuento,
            'porcentaje_descuento' => $porcentajeDescuento,
            'mensaje' => $porcentajeDescuento > 0 
                ? "Se aplicó un descuento del {$porcentajeDescuento}% según categoría del cliente" 
                : "El cliente no tiene descuentos aplicables"
        ];
    }
    
    /**
     * Validar datos de entrada para camiseta
     * 
     * @param array $data Datos a validar
     * @return bool Resultado de la validación
     */
    private function validateData($data) {
        $required = ['titulo', 'club', 'precio', 'codigo_producto'];
        
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return false;
            }
        }
        
        // Validar que el precio sea un número positivo
        if (!is_numeric($data['precio']) || $data['precio'] <= 0) {
            return false;
        }
        
        return true;
    }
}