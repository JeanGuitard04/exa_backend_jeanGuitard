# API TodoCamisetas - Backend sin Framework

Este proyecto implementa una API RESTful en PHP puro (sin frameworks) para la gestión de un sistema de inventario de camisetas deportivas. La API permite administrar camisetas y clientes, además de calcular precios con descuentos personalizados.

## Estructura del Proyecto

```
todocamisetas-api/
│
├── public/                     # Punto de entrada público
│   ├── index.php               # Controlador frontal
│   └── swagger/                # Documentación de la API
│       ├── index.php           # Interfaz Swagger UI
│       └── swagger.json        # Definición de la API en OpenAPI
│
├── src/                        # Código fuente
│   ├── controllers/            # Controladores de la aplicación
│   │   ├── CamisetaController.php  # Controlador para camisetas
│   │   └── ClienteController.php   # Controlador para clientes
│   │
│   ├── models/                 # Modelos de datos
│   │   ├── Camiseta.php        # Modelo para camisetas
│   │   └── Cliente.php         # Modelo para clientes
│   │
│   ├── routes/                 # Sistema de enrutamiento
│   │   ├── Router.php          # Router principal
│   │   └── api_routes.php      # Definición de rutas específicas
│   │
│   ├── utils/                  # Utilidades
│   │   └── Response.php        # Clase para formatear respuestas
│   │
│   └── config/                 # Configuración
│       ├── config.php          # Configuraciones generales
│       └── Database.php        # Conexión a la base de datos
│
├── database/                   # Archivos de base de datos
│   └── todocamisetas.sql       # Script SQL para crear la base de datos
│
└── README.md                   # Documentación del proyecto
```

## Explicación Detallada de los Archivos

### 1. public/index.php

Este archivo es el punto de entrada de la aplicación. Todas las peticiones HTTP son dirigidas aquí.

```php
<?php
/**
 * Punto de entrada principal para la API REST de TodoCamisetas
 * Este archivo recibe todas las peticiones HTTP y las dirige al router
 */

// Permitir solicitudes CORS desde cualquier origen
// Líneas 7-9: Configuración de cabeceras CORS para permitir solicitudes desde cualquier origen
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Si es una solicitud OPTIONS preflight, responder inmediatamente
// Líneas 12-15: Manejo de solicitudes preflight OPTIONS para CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("HTTP/1.1 200 OK");
    exit;
}

// Configuración y autoload
// Líneas 18-19: Importación de archivos necesarios para el funcionamiento
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/routes/Router.php';

// Iniciar el enrutador
// Líneas 22-23: Creación del enrutador y manejo de la solicitud entrante
$router = new Router();
$router->handleRequest();
```

### 2. src/config/config.php

Archivo de configuración principal que define constantes y configuraciones globales.

```php
<?php
/**
 * Configuración global de la aplicación
 */

// Configuración de la base de datos
// Líneas 6-9: Definición de las constantes para conexión a la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todocamisetas');

// Configuración de la API
// Líneas 12-13: Definición de la ruta base y versión de la API
define('API_BASE_PATH', '/todocamisetas-api');
define('API_VERSION', 'v1');

// Rutas de la aplicación
// Líneas 16-17: Definición de rutas de la aplicación para facilitar inclusión de archivos
define('BASE_PATH', dirname(__DIR__));
define('SRC_PATH', BASE_PATH . '/src');

// Configuración de errores
// Líneas 20-21: Configuración para mostrar errores durante el desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función de autoload simple
// Líneas 24-43: Implementación de función de autocarga para cargar clases automáticamente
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
```

### 3. src/config/Database.php

Clase para manejar la conexión a la base de datos utilizando el patrón Singleton.

```php
<?php
/**
 * Clase para la conexión a la base de datos
 */
class Database {
    // Línea 6: Variable estática para almacenar la única instancia
    private static $instance = null;
    // Línea 7: Variable para almacenar la conexión a la base de datos
    private $connection;
    
    /**
     * Constructor privado para evitar instanciación directa (patrón Singleton)
     */
    // Líneas 12-26: Constructor privado que crea la conexión a la base de datos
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
    // Líneas 32-37: Método estático para obtener la instancia de la base de datos
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->connection;
    }
    
    /**
     * Evitar clonación del objeto
     */
    // Línea 43: Método privado para evitar la clonación
    private function __clone() {}
}
```

### 4. src/utils/Response.php

Clase para estandarizar las respuestas de la API en formato JSON.

```php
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
    // Líneas 11-16: Método base para enviar respuestas JSON con código HTTP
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
    // Líneas 25-32: Método para enviar respuestas exitosas con formato estándar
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
    // Líneas 41-48: Método para enviar respuestas de error con formato estándar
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
    // Líneas 56-58: Método específico para error 404 (no encontrado)
    public static function notFound($message = "Recurso no encontrado") {
        self::error($message, 404);
    }
    
    /**
     * Respuesta para error de validación
     * 
     * @param array $errors Lista de errores de validación
     * @return void
     */
    // Líneas 65-67: Método específico para errores de validación (422)
    public static function validationError($errors) {
        self::error("Error de validación", 422, $errors);
    }
}
```

### 5. src/routes/Router.php

Clase para manejar el enrutamiento de peticiones HTTP.

```php
<?php
/**
 * Sistema de enrutamiento para la API REST
 */

require_once __DIR__ . '/../utils/Response.php';

class Router {
    // Líneas 8-13: Propiedades para almacenar las rutas registradas por método HTTP
    private $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => []
    ];
    
    /**
     * Constructor que registra las rutas disponibles
     */
    // Líneas 17-19: Constructor que llama al método para registrar todas las rutas
    public function __construct() {
        $this->registerRoutes();
    }
    
    /**
     * Registra todas las rutas de la API
     */
    // Líneas 24-39: Método que registra todas las rutas de la aplicación
    private function registerRoutes() {
        // Incluir los archivos de rutas
        require_once __DIR__ . '/api_routes.php';
        
        // Registrar las rutas para camisetas
        $this->get('/api/' . API_VERSION . '/camisetas', 'CamisetaController@index');
        $this->get('/api/' . API_VERSION . '/camisetas/{id}', 'CamisetaController@show');
        $this->post('/api/' . API_VERSION . '/camisetas', 'CamisetaController@store');
        $this->put('/api/' . API_VERSION . '/camisetas/{id}', 'CamisetaController@update');
        $this->delete('/api/' . API_VERSION . '/camisetas/{id}', 'CamisetaController@destroy');
        $this->get('/api/' . API_VERSION . '/camisetas/cliente/{cliente_id}', 'CamisetaController@preciosPorCliente');
        
        // Registrar las rutas para clientes
        $this->get('/api/' . API_VERSION . '/clientes', 'ClienteController@index');
        $this->get('/api/' . API_VERSION . '/clientes/{id}', 'ClienteController@show');
        $this->post('/api/' . API_VERSION . '/clientes', 'ClienteController@store');
        $this->put('/api/' . API_VERSION . '/clientes/{id}', 'ClienteController@update');
        $this->delete('/api/' . API_VERSION . '/clientes/{id}', 'ClienteController@destroy');
    }
    
    /**
     * Registrar una ruta GET
     */
    // Líneas 43-45: Método para registrar rutas GET
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    
    /**
     * Registrar una ruta POST
     */
    // Líneas 49-51: Método para registrar rutas POST
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }
    
    /**
     * Registrar una ruta PUT
     */
    // Líneas 55-57: Método para registrar rutas PUT
    public function put($path, $handler) {
        $this->routes['PUT'][$path] = $handler;
    }
    
    /**
     * Registrar una ruta DELETE
     */
    // Líneas 61-63: Método para registrar rutas DELETE
    public function delete($path, $handler) {
        $this->routes['DELETE'][$path] = $handler;
    }
    
    /**
     * Manejar la solicitud entrante
     */
    // Líneas 67-83: Método principal para procesar las solicitudes HTTP
    public function handleRequest() {
        // Obtener el método HTTP y la ruta solicitada
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Eliminar la ruta base si existe
        if (!empty(API_BASE_PATH) && strpos($uri, API_BASE_PATH) === 0) {
            $uri = substr($uri, strlen(API_BASE_PATH));
        }
        
        // Verificar si la ruta existe para el método solicitado
        $route = $this->findRoute($method, $uri);
        
        if ($route) {
            list($handler, $params) = $route;
            $this->executeHandler($handler, $params);
        } else {
            Response::notFound("Ruta no encontrada: $method $uri");
        }
    }
    
    /**
     * Buscar una ruta que coincida con el método y URI
     * 
     * @param string $method Método HTTP (GET, POST, etc.)
     * @param string $uri URI solicitada
     * @return array|null Handler y parámetros o null si no se encuentra
     */
    // Líneas 91-126: Método para buscar una ruta que coincida con la solicitud
    private function findRoute($method, $uri) {
        if (!isset($this->routes[$method])) {
            return null;
        }
        
        // Primero buscar coincidencia exacta
        if (isset($this->routes[$method][$uri])) {
            return [$this->routes[$method][$uri], []];
        }
        
        // Si no hay coincidencia exacta, buscar rutas con parámetros
        foreach ($this->routes[$method] as $route => $handler) {
            $pattern = $this->convertRouteToRegex($route);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Eliminar la coincidencia completa
                
                // Extraer nombres de parámetros de la ruta
                $paramNames = [];
                preg_match_all('/{([^}]+)}/', $route, $paramMatches);
                
                if (isset($paramMatches[1])) {
                    $paramNames = $paramMatches[1];
                }
                
                // Combinar nombres con valores
                $params = [];
                foreach ($paramNames as $index => $name) {
                    $params[$name] = isset($matches[$index]) ? $matches[$index] : null;
                }
                
                return [$handler, $params];
            }
        }
        
        return null;
    }
    
    /**
     * Convertir una ruta con parámetros a una expresión regular
     * 
     * @param string $route Ruta con formato "/ruta/{parametro}/otra"
     * @return string Expresión regular para coincidencia
     */
    // Líneas 134-137: Método para convertir rutas con parámetros a expresiones regulares
    private function convertRouteToRegex($route) {
        $pattern = preg_replace('/{[^}]+}/', '([^/]+)', $route);
        return '#^' . $pattern . '$#';
    }
    
    /**
     * Ejecutar el manejador de la ruta
     * 
     * @param string $handler Controlador@método
     * @param array $params Parámetros de la ruta
     */
    // Líneas 144-185: Método para ejecutar el manejador de la ruta
    private function executeHandler($handler, $params) {
        list($controller, $method) = explode('@', $handler);
        
        $controllerFile = SRC_PATH . '/controllers/' . $controller . '.php';
        
        if (!file_exists($controllerFile)) {
            Response::error("Controlador no encontrado: $controller", 500);
        }
        
        require_once $controllerFile;
        
        if (!class_exists($controller)) {
            Response::error("Clase de controlador no encontrada: $controller", 500);
        }
        
        $controllerInstance = new $controller();
        
        if (!method_exists($controllerInstance, $method)) {
            Response::error("Método no encontrado en controlador: $method", 500);
        }
        
        // Obtener el cuerpo de la solicitud para métodos POST y PUT
        $requestBody = null;
        if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'PUT') {
            $requestBody = json_decode(file_get_contents('php://input'), true);
        }
        
        // Ejecutar el método del controlador con los parámetros
        call_user_func_array([$controllerInstance, $method], ['params' => $params, 'body' => $requestBody]);
    }
}
```

### 6. src/routes/api_routes.php

Archivo para definiciones adicionales o rutas especiales.

```php
<?php
/**
 * Definición de rutas específicas de la API
 * Este archivo es incluido por el Router principal
 */

// Las rutas se registran en el constructor del Router
// Este archivo está reservado para definiciones adicionales o rutas especiales

// Puedes añadir rutas personalizadas aquí si es necesario
```

### 7. src/models/Camiseta.php

Modelo para la entidad Camiseta con operaciones CRUD.

```php
<?php
/**
 * Modelo para la entidad Camiseta
 */
require_once __DIR__ . '/../config/Database.php';

class Camiseta {
    // Propiedades que coinciden con los atributos de la tabla
    // Líneas 8-17: Propiedades del modelo que representan columnas de la tabla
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
    // Línea 20: Propiedad para almacenar la conexión a la base de datos
    private $db;
    
    /**
     * Constructor del modelo
     */
    // Líneas 25-27: Constructor que inicializa la conexión a la base de datos
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtener todas las camisetas
     * 
     * @return array Lista de camisetas
     */
    // Líneas 34-47: Método para obtener todas las camisetas
    public function getAll() {
        $query = "SELECT * FROM camisetas";
        $result = $this->db->query($query);
        
        $camisetas = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Decodificar tallas (almacenadas como JSON)
                $row['tallas'] = json_decode($row['tallas'], true);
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
    // Líneas 55-71: Método para obtener una camiseta por su ID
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
    // Líneas 79-107: Método para crear una nueva camiseta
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
        $stmt->bind_param(
            "sssssdsss", 
            $data['titulo'], 
            $data['club'], 
            $data['pais'], 
            $data['tipo'], 
            $data['color'], 
            $data['precio'],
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
    // Líneas 115-190: Método para actualizar una camiseta existente
    public function update($id, $data) {
        // Verificar que la camiseta existe
        $camiseta = $this->getById($id);
        if (!$camiseta) {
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
            $types .= "d";
            $values[] = $data['precio'];
        }
        
        if (isset($data['tallas'])) {
            $updateData[] = "tallas = ?";
            $types .= "s";
            $values[] = json_encode($data['tallas']);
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
            return $camiseta;
        }
        
        // Añadir ID para la condición WHERE
        $types .= "i";
        $values[] = $id;
        
        // Construir la consulta
        $query = "UPDATE camisetas SET " . implode(", ", $updateData) . " WHERE id = ?";
        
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
     * Eliminar una camiseta
     * 
     * @param int $id ID de la camiseta
     * @return bool Éxito de la operación
     */
    // Líneas 197-204: Método para eliminar una camiseta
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
    // Líneas 212-244: Método para calcular el precio con descuento según el cliente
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
        $descuento = ($precioOriginal * $porcentajeDescuento) / 100;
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
    // Líneas 251-267: Método para validar los datos de entrada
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
```

### 8. src/models/Cliente.php

Modelo para la entidad Cliente con operaciones CRUD.

```php
<?php
/**
 * Modelo para la entidad Cliente
 */
require_once __DIR__ . '/../config/Database.php';

class Cliente {
    // Propiedades que coinciden con los atributos de la tabla
    // Líneas 8-14: Propiedades del modelo que representan columnas de la tabla
    private $id;
    private $nombre_comercial;
    private $rut;
    private $direccion;
    private $categoria;
    private $contacto;
    private $porcentaje_oferta;
    
    // Conexión a base de datos
    // Línea 17: Propiedad para almacenar la conexión a la base de datos
    private $db;
    
    /**
     * Constructor del modelo
     */
    // Líneas 22-24: Constructor que inicializa la conexión a la base de datos
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Obtener todos los clientes
     * 
     * @return array Lista de clientes
     */
    // Líneas 31-44: Método para obtener todos los clientes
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
    // Líneas 52-68: Método para obtener un cliente por su ID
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
    // Líneas 76-102: Método para crear un nuevo cliente
    public function create($data) {
        // Validar datos necesarios
        if (!$this->validateData($data)) {
            return false;
        }
        
        // Convertir contacto a JSON para almacenar
        $contacto = isset($data['contacto']) ? json_encode($data['contacto']) : json_encode([]);
        
        $query = "INSERT INTO clientes (nombre_comercial, rut, direccion, categoria, contacto, porcentaje_oferta) 
                  VALUES (?, ?, ?, ?, ?, ?)";
                  
        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "sssssd", 
            $data['nombre_comercial'], 
            $data['rut'], 
            $data['direccion'], 
            $data['categoria'], 
            $contacto,
            $data['porcentaje_oferta']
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
    // Líneas 110-174: Método para actualizar un cliente existente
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
            $types .= "d";
            $values[] = $data['porcentaje_oferta'];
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
    // Líneas 181-188: Método para eliminar un cliente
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
    // Líneas 195-222: Método para validar los datos de entrada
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
        
        // Validar que el porcentaje de oferta sea un número entre 0 y 100
        if (isset($data['porcentaje_oferta'])) {
            if (!is_numeric($data['porcentaje_oferta']) || $data['porcentaje_oferta'] < 0 || $data['porcentaje_oferta'] > 100) {
                return false;
            }
        } else {
            // Valor por defecto si no se proporciona
            $data['porcentaje_oferta'] = 0;
        }
        
        return true;
    }
}
```

### 9. src/controllers/CamisetaController.php

Controlador para manejar las operaciones relacionadas con camisetas.

```php
<?php
/**
 * Controlador para la entidad Camiseta
 * Maneja todas las operaciones CRUD y lógica de negocio relacionada con camisetas
 */
require_once __DIR__ . '/../models/Camiseta.php';
require_once __DIR__ . '/../utils/Response.php';

class CamisetaController {
    // Línea 9: Propiedad para almacenar el modelo de camisetas
    private $model;
    
    /**
     * Constructor del controlador
     */
    // Líneas 14-16: Constructor que inicializa el modelo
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
    // Líneas 25-28: Método para obtener todas las camisetas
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
    // Líneas 37-50: Método para obtener una camiseta por ID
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
    // Líneas 59-77: Método para crear una nueva camiseta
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
    // Líneas 86-113: Método para actualizar una camiseta existente
    public function update($params = [], $body = null) {
        if (!isset($params['id']) || empty($params['id'])) {
            Response::error('ID de camiseta no proporcionado', 400);
        }
        
        $id = $params['id'];
        
        // Verificar que la camiseta existe
        $camiseta = $this->model->getById($id);
        if (!$camiseta) {
            Response::notFound("Camiseta con ID $id no encontrada");
        }
        
        // Validar que el cuerpo contiene datos
        if (!$body || empty($body)) {
            Response::error('No se proporcionaron datos para actualizar', 400);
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
    // Líneas 122-140: Método para eliminar una camiseta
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
    // Líneas 149-176: Método para calcular precios de camisetas para un cliente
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
    // Líneas 183-206: Método para validar los datos de entrada de una camiseta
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
```

### 10. src/controllers/ClienteController.php

Controlador para manejar las operaciones relacionadas con clientes.

```php
<?php
/**
 * Controlador para la entidad Cliente
 * Maneja todas las operaciones CRUD y lógica de negocio relacionada con clientes
 */
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../utils/Response.php';

class ClienteController {
    // Línea 9: Propiedad para almacenar el modelo de clientes
    private $model;
    
    /**
     * Constructor del controlador
     */
    // Líneas 14-16: Constructor que inicializa el modelo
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
    // Líneas 25-28: Método para obtener todos los clientes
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
    // Líneas 37-50: Método para obtener un cliente por ID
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
    // Líneas 59-77: Método para crear un nuevo cliente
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
    // Líneas 86-119: Método para actualizar un cliente existente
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
    // Líneas 128-146: Método para eliminar un cliente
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
    // Líneas 154-201: Método para validar los datos de entrada de un cliente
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
```

## Uso de la API

### Instalación

1. Clona el repositorio en la carpeta htdocs de XAMPP
2. Importa el archivo `database/todocamisetas.sql` a tu MySQL
3. Configura las credenciales de la base de datos en `src/config/config.php`
4. Accede a la API a través de http://localhost/todocamisetas-api/

### Documentación Swagger

La documentación de la API está disponible en:
http://localhost/todocamisetas-api/swagger/

### Endpoints Disponibles

#### Camisetas

- `GET /api/v1/camisetas`: Listar todas las camisetas
- `GET /api/v1/camisetas/{id}`: Obtener una camiseta por ID
- `POST /api/v1/camisetas`: Crear una nueva camiseta
- `PUT /api/v1/camisetas/{id}`: Actualizar una camiseta existente
- `DELETE /api/v1/camisetas/{id}`: Eliminar una camiseta
- `GET /api/v1/camisetas/cliente/{cliente_id}`: Obtener precios de camisetas para un cliente específico

#### Clientes

- `GET /api/v1/clientes`: Listar todos los clientes
- `GET /api/v1/clientes/{id}`: Obtener un cliente por ID
- `POST /api/v1/clientes`: Crear un nuevo cliente
- `PUT /api/v1/clientes/{id}`: Actualizar un cliente existente
- `DELETE /api/v1/clientes/{id}`: Eliminar un cliente

## Características del Sistema

- API RESTful en PHP puro sin frameworks
- Arquitectura MVC (Modelo-Vista-Controlador)
- Sistema de enrutamiento personalizado
- Validación de datos de entrada
- Respuestas JSON estandarizadas
- Cálculo dinámico de precios según cliente
- Documentación con Swagger
- Manejo de errores centralizado

## Requisitos Técnicos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web con soporte para PHP (Apache, Nginx, etc.)
- XAMPP recomendado para desarrollo local

## Seguridad

- Validación de datos de entrada
- Parámetros preparados (prepared statements) para prevenir inyección SQL
- Cabeceras CORS configuradas

## Autor

TodoCamisetas API - Desarrollado para el examen transversal final del módulo de Desarrollo Backend