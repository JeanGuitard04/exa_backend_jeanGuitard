<?php
/**
 * Controlador para la entidad Camiseta
 * Maneja todas las operaciones CRUD y lógica de negocio relacionada con camisetas
 */
require_once __DIR__ . '/../models/Camiseta.php';
require_once __DIR__ . '/../utils/Response.php';

class CamisetaController {
    private $model;
    
    /**
     * Constructor del controlador
     */
    public function __construct() {
        $this->model = new Camiseta();
    }
    
    /**
     * Listar todas las camisetas
     * 
     * @param array $params Parámetros de la ruta
     * @param array $body Cuerpo de la solicitud (no usado en este método)
     * @return void
     */
    public function index($params = [], $body = null) {
        $camisetas = $this->model->getAll();
        Response::success($camisetas, 'Lista de camisetas obtenida con éxito');
    }
    
    /**
     * Obtener una camiseta específica por ID
     * 
     * @param array $params Parámetros de la ruta (incluye el ID)
     * @param array $body Cuerpo de la solicitud (no usado en este método)
     * @return void
     */
    public function show($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de camiseta no proporcionado', 400);
        }
        
        $id = $params['id'];
        $camiseta = $this->model->getById($id);
        
        if (!$camiseta) {
            Response::notFound("Camiseta con ID $id no encontrada");
        }
        
        Response::success($camiseta, 'Camiseta obtenida con éxito');
    }
    
    /**
     * Crear una nueva camiseta
     * 
     * @param array $params Parámetros de la ruta (no usado en este método)
     * @param array $body Datos de la nueva camiseta
     * @return void
     */
    public function store($params = [], $body = null) {
        // Validar que el cuerpo contiene datos
        if (!$body) {
            Response::error('No se proporcionaron datos para la camiseta', 400);
        }
        
        // Validar campos requeridos
        $errors = $this->validate($body);
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        // Intentar crear la camiseta
        $camiseta = $this->model->create($body);
        
        if (!$camiseta) {
            Response::error('Error al crear la camiseta', 500);
        }
        
        Response::success($camiseta, 'Camiseta creada con éxito', 201);
    }
    
    /**
     * Actualizar una camiseta existente
     * 
     * @param array $params Parámetros de la ruta (incluye el ID)
     * @param array $body Nuevos datos de la camiseta
     * @return void
     */
    public function update($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de camiseta no proporcionado', 400);
        }
        
        $id = $params['id'];
        
        // Crear directorio de logs si no existe
        $logDir = dirname(__DIR__) . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        // Registrar datos recibidos
        file_put_contents(
            $logDir . '/update_request.log', 
            date('Y-m-d H:i:s') . " - ID: $id - Body recibido: " . json_encode($body) . "\n", 
            FILE_APPEND
        );
        
        // Si el body está vacío, intentar leer el raw input
        if (empty($body)) {
            $rawInput = file_get_contents('php://input');
            file_put_contents(
                $logDir . '/update_raw_input.log', 
                date('Y-m-d H:i:s') . " - ID: $id - Raw input: $rawInput\n", 
                FILE_APPEND
            );
            
            // Intentar decodificar el JSON
            $decodedInput = json_decode($rawInput, true);
            if ($decodedInput) {
                $body = $decodedInput;
                file_put_contents(
                    $logDir . '/update_decoded.log', 
                    date('Y-m-d H:i:s') . " - ID: $id - Decoded input: " . json_encode($body) . "\n", 
                    FILE_APPEND
                );
            }
        }
        
        // Verificar que hay datos para actualizar
        if (empty($body)) {
            Response::error('No se proporcionaron datos para actualizar', 400);
        }
        
        // Verificar que la camiseta existe
        $camiseta = $this->model->getById($id);
        if (!$camiseta) {
            Response::notFound("Camiseta con ID $id no encontrada");
        }
        
        // Intentar actualizar la camiseta
        $updated = $this->model->update($id, $body);
        
        if (!$updated) {
            Response::error('Error al actualizar la camiseta', 500);
        }
        
        Response::success($updated, 'Camiseta actualizada con éxito');
    }
    
    /**
     * Eliminar una camiseta
     * 
     * @param array $params Parámetros de la ruta (incluye el ID)
     * @param array $body Cuerpo de la solicitud (no usado en este método)
     * @return void
     */
    public function destroy($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de camiseta no proporcionado', 400);
        }
        
        $id = $params['id'];
        
        // Verificar que la camiseta existe
        $camiseta = $this->model->getById($id);
        if (!$camiseta) {
            Response::notFound("Camiseta con ID $id no encontrada");
        }
        
        // Intentar eliminar la camiseta
        $deleted = $this->model->delete($id);
        
        if (!$deleted) {
            Response::error('Error al eliminar la camiseta', 500);
        }
        
        Response::success(null, 'Camiseta eliminada con éxito');
    }
    
    /**
     * Calcular precio de camiseta para un cliente específico
     * 
     * @param array $params Parámetros de la ruta (incluye cliente_id)
     * @param array $body Cuerpo de la solicitud (puede incluir ID de camiseta)
     * @return void
     */
    public function preciosPorCliente($params = [], $body = null) {
        if (!isset($params['cliente_id']) || empty($params['cliente_id'])) {
            Response::error('ID de cliente no proporcionado', 400);
        }
        
        $clienteId = $params['cliente_id'];
        
        // Si se proporciona un ID de camiseta específico en el cuerpo
        if ($body && isset($body['camiseta_id'])) {
            $camisetaId = $body['camiseta_id'];
            $precioInfo = $this->model->calcularPrecioCliente($camisetaId, $clienteId);
            
            if (!$precioInfo) {
                Response::notFound("Camiseta con ID $camisetaId no encontrada");
            }
            
            Response::success($precioInfo, 'Precio calculado con éxito');
        } else {
            // Si no se proporciona ID específico, calcular para todas las camisetas
            $camisetas = $this->model->getAll();
            $precios = [];
            
            foreach ($camisetas as $camiseta) {
                $precios[] = $this->model->calcularPrecioCliente($camiseta['id'], $clienteId);
            }
            
            Response::success($precios, 'Precios calculados con éxito');
        }
    }
    
    /**
     * Validar los datos de entrada para una camiseta
     * 
     * @param array $data Datos a validar
     * @return array Lista de errores (vacía si no hay errores)
     */
    private function validate($data) {
        $errors = [];
        
        // Campos requeridos
        $required = [
            'titulo' => 'El título de la camiseta es obligatorio',
            'club' => 'El club de la camiseta es obligatorio',
            'precio' => 'El precio de la camiseta es obligatorio',
            'codigo_producto' => 'El código de producto es obligatorio'
        ];
        
        foreach ($required as $field => $message) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $errors[$field] = $message;
            }
        }
        
        // Validar que el precio sea un número positivo
        if (isset($data['precio']) && (!is_numeric($data['precio']) || $data['precio'] <= 0)) {
            $errors['precio'] = 'El precio debe ser un número positivo';
        }
        
        // Validar tallas (si se proporcionan)
        if (isset($data['tallas']) && !is_array($data['tallas'])) {
            $errors['tallas'] = 'Las tallas deben ser proporcionadas como un array';
        }
        
        return $errors;
    }
}