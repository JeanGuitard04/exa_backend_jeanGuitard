<?php
/**
 * Controlador para la entidad Cliente
 * Maneja todas las operaciones CRUD y lógica de negocio relacionada con clientes
 */
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../utils/Response.php';

class ClienteController {
    private $model;
    
    /**
     * Constructor del controlador
     */
    public function __construct() {
        $this->model = new Cliente();
    }
    
    /**
     * Listar todos los clientes
     * 
     * @param array $params Parámetros de la ruta
     * @param array $body Cuerpo de la solicitud (no usado en este método)
     * @return void
     */
    public function index($params = [], $body = null) {
        $clientes = $this->model->getAll();
        Response::success($clientes, 'Lista de clientes obtenida con éxito');
    }
    
    /**
     * Obtener un cliente específico por ID
     * 
     * @param array $params Parámetros de la ruta (incluye el ID)
     * @param array $body Cuerpo de la solicitud (no usado en este método)
     * @return void
     */
    public function show($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de cliente no proporcionado', 400);
        }
        
        $id = $params['id'];
        $cliente = $this->model->getById($id);
        
        if (!$cliente) {
            Response::notFound("Cliente con ID $id no encontrado");
        }
        
        Response::success($cliente, 'Cliente obtenido con éxito');
    }
    
    /**
     * Crear un nuevo cliente
     * 
     * @param array $params Parámetros de la ruta (no usado en este método)
     * @param array $body Datos del nuevo cliente
     * @return void
     */
    public function store($params = [], $body = null) {
        // Validar que el cuerpo contiene datos
        if (!$body) {
            Response::error('No se proporcionaron datos para el cliente', 400);
        }
        
        // Validar campos requeridos
        $errors = $this->validate($body);
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        // Intentar crear el cliente
        $cliente = $this->model->create($body);
        
        if (!$cliente) {
            Response::error('Error al crear el cliente', 500);
        }
        
        Response::success($cliente, 'Cliente creado con éxito', 201);
    }
    
    /**
     * Actualizar un cliente existente
     * 
     * @param array $params Parámetros de la ruta (incluye el ID)
     * @param array $body Nuevos datos del cliente
     * @return void
     */
    public function update($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de cliente no proporcionado', 400);
        }
        
        $id = $params['id'];
        
        // Verificar que el cliente existe
        $cliente = $this->model->getById($id);
        if (!$cliente) {
            Response::notFound("Cliente con ID $id no encontrado");
        }
        
        // Validar que el cuerpo contiene datos
        if (!$body || empty($body)) {
            Response::error('No se proporcionaron datos para actualizar', 400);
        }
        
        // Validar los datos proporcionados
        $errors = $this->validate($body, true);
        if (!empty($errors)) {
            Response::validationError($errors);
        }
        
        // Intentar actualizar el cliente
        $updated = $this->model->update($id, $body);
        
        if (!$updated) {
            Response::error('Error al actualizar el cliente', 500);
        }
        
        Response::success($updated, 'Cliente actualizado con éxito');
    }
    
    /**
     * Eliminar un cliente
     * 
     * @param array $params Parámetros de la ruta (incluye el ID)
     * @param array $body Cuerpo de la solicitud (no usado en este método)
     * @return void
     */
    public function destroy($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de cliente no proporcionado', 400);
        }
        
        $id = $params['id'];
        
        // Verificar que el cliente existe
        $cliente = $this->model->getById($id);
        if (!$cliente) {
            Response::notFound("Cliente con ID $id no encontrado");
        }
        
        // Intentar eliminar el cliente
        $deleted = $this->model->delete($id);
        
        if (!$deleted) {
            Response::error('Error al eliminar el cliente', 500);
        }
        
        Response::success(null, 'Cliente eliminado con éxito');
    }
    
    /**
     * Validar los datos de entrada para un cliente
     * 
     * @param array $data Datos a validar
     * @param bool $isUpdate Si es una actualización (algunos campos pueden ser opcionales)
     * @return array Lista de errores (vacía si no hay errores)
     */
    private function validate($data, $isUpdate = false) {
        $errors = [];
        
        // Si no es una actualización, verificar campos requeridos
        if (!$isUpdate) {
            $required = [
                'nombre_comercial' => 'El nombre comercial es obligatorio',
                'rut' => 'El RUT es obligatorio',
                'direccion' => 'La dirección es obligatoria',
                'categoria' => 'La categoría es obligatoria'
            ];
            
            foreach ($required as $field => $message) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    $errors[$field] = $message;
                }
            }
        }
        
        // Validar RUT chileno (formato XX.XXX.XXX-X)
        if (isset($data['rut']) && !empty($data['rut'])) {
            if (!preg_match('/^[0-9]{1,2}\.[0-9]{3}\.[0-9]{3}-[0-9kK]$/', $data['rut'])) {
                $errors['rut'] = 'El formato del RUT no es válido. Debe ser XX.XXX.XXX-X';
            }
        }
        
        // Validar que el porcentaje de oferta sea un número entre 0 y 100
        if (isset($data['porcentaje_oferta']) && $data['porcentaje_oferta'] !== null) {
            if (!is_numeric($data['porcentaje_oferta']) || $data['porcentaje_oferta'] < 0 || $data['porcentaje_oferta'] > 100) {
                $errors['porcentaje_oferta'] = 'El porcentaje de oferta debe ser un número entre 0 y 100';
            }
        }
        
        // Validar que el contacto sea un objeto con formato correcto
        if (isset($data['contacto']) && !empty($data['contacto'])) {
            if (!is_array($data['contacto'])) {
                $errors['contacto'] = 'El contacto debe ser un objeto JSON válido';
            } else {
                // Validar que tiene al menos un método de contacto
                if (!isset($data['contacto']['email']) && !isset($data['contacto']['telefono'])) {
                    $errors['contacto'] = 'El contacto debe tener al menos un email o teléfono';
                }
                
                // Validar formato de email si existe
                if (isset($data['contacto']['email']) && !filter_var($data['contacto']['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors['contacto.email'] = 'El email del contacto no tiene un formato válido';
                }
                
                // Validar formato de teléfono si existe
                if (isset($data['contacto']['telefono']) && !preg_match('/^\+?[0-9]{8,15}$/', $data['contacto']['telefono'])) {
                    $errors['contacto.telefono'] = 'El teléfono del contacto no tiene un formato válido';
                }
            }
        }
        
        return $errors;
    }
}