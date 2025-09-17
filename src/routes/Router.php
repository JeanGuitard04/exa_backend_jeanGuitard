<?php
/**
 * Sistema de enrutamiento para la API REST
 */

require_once __DIR__ . '/../utils/Response.php';

class Router {
    private $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => []
    ];
    
    /**
     * Constructor que registra las rutas disponibles
     */
    public function __construct() {
        $this->registerRoutes();
    }
    
    /**
     * Registra todas las rutas de la API
     */
    private function registerRoutes() {
        // Incluir los archivos de rutas
        require_once __DIR__ . '/api_routes.php';
        
        // Ruta raíz para verificación de la API
        $this->get('/', function() {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'API TodoCamisetas funcionando correctamente']);
        });
        
        // Registrar las rutas simplificadas para camisetas
        $this->get('/camisetas', 'CamisetaController@index');
        $this->get('/camisetas/{id}', 'CamisetaController@show');
        $this->post('/camisetas', 'CamisetaController@store');
        $this->put('/camisetas/{id}', 'CamisetaController@update');
        $this->delete('/camisetas/{id}', 'CamisetaController@destroy');
        $this->get('/camisetas/cliente/{cliente_id}', 'CamisetaController@preciosPorCliente');
        
        // Registrar las rutas simplificadas para clientes
        $this->get('/clientes', 'ClienteController@index');
        $this->get('/clientes/{id}', 'ClienteController@show');
        $this->post('/clientes', 'ClienteController@store');
        $this->put('/clientes/{id}', 'ClienteController@update');
        $this->delete('/clientes/{id}', 'ClienteController@destroy');
        
        // Rutas de diagnóstico y documentación
        $this->get('/debug/info', function() {
            header('Content-Type: application/json');
            echo json_encode([
                'server' => $_SERVER,
                'request' => $_REQUEST,
                'api_base' => API_BASE_PATH,
                'version' => API_VERSION
            ], JSON_PRETTY_PRINT);
        });
        
        // Rutas para documentación Swagger
        $this->get('/swagger', function() {
            // Limpiar cualquier salida anterior
            if (ob_get_level()) ob_clean();
            
            // Redireccionar al archivo HTML estático
            header('Location: ' . API_BASE_PATH . '/public/swagger.html');
            exit;
        });
        
        // API de documentación OpenAPI/Swagger
        $this->get('/swagger.json', function() {
            require_once __DIR__ . '/../utils/SwaggerGenerator.php';
            header('Content-Type: application/json');
            echo json_encode(SwaggerGenerator::generate(), JSON_PRETTY_PRINT);
        });
        
        // Ruta para ver todas las rutas disponibles
        $this->get('/rutas', function() {
            header('Content-Type: application/json');
            
            // Obtener todas las rutas registradas
            $router = new Router();
            $routes = [
                'camisetas' => [
                    ['método' => 'GET', 'ruta' => '/camisetas', 'descripción' => 'Obtener todas las camisetas'],
                    ['método' => 'GET', 'ruta' => '/camisetas/{id}', 'descripción' => 'Obtener una camiseta por ID'],
                    ['método' => 'POST', 'ruta' => '/camisetas', 'descripción' => 'Crear una nueva camiseta'],
                    ['método' => 'PUT', 'ruta' => '/camisetas/{id}', 'descripción' => 'Actualizar una camiseta existente'],
                    ['método' => 'DELETE', 'ruta' => '/camisetas/{id}', 'descripción' => 'Eliminar una camiseta'],
                    ['método' => 'GET', 'ruta' => '/camisetas/cliente/{cliente_id}', 'descripción' => 'Obtener precios de camisetas por cliente']
                ],
                'clientes' => [
                    ['método' => 'GET', 'ruta' => '/clientes', 'descripción' => 'Obtener todos los clientes'],
                    ['método' => 'GET', 'ruta' => '/clientes/{id}', 'descripción' => 'Obtener un cliente por ID'],
                    ['método' => 'POST', 'ruta' => '/clientes', 'descripción' => 'Crear un nuevo cliente'],
                    ['método' => 'PUT', 'ruta' => '/clientes/{id}', 'descripción' => 'Actualizar un cliente existente'],
                    ['método' => 'DELETE', 'ruta' => '/clientes/{id}', 'descripción' => 'Eliminar un cliente']
                ],
                'otros' => [
                    ['método' => 'GET', 'ruta' => '/', 'descripción' => 'Verificar si la API está funcionando'],
                    ['método' => 'GET', 'ruta' => '/rutas', 'descripción' => 'Ver todas las rutas disponibles'],
                    ['método' => 'GET', 'ruta' => '/debug/info', 'descripción' => 'Ver información de depuración']
                ]
            ];
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Rutas disponibles en la API TodoCamisetas',
                'base_url' => 'http://' . $_SERVER['HTTP_HOST'] . API_BASE_PATH,
                'rutas' => $routes
            ], JSON_PRETTY_PRINT);
        });
    }
    
    /**
     * Registrar una ruta GET
     */
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    
    /**
     * Registrar una ruta POST
     */
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }
    
    /**
     * Registrar una ruta PUT
     */
    public function put($path, $handler) {
        $this->routes['PUT'][$path] = $handler;
    }
    
    /**
     * Registrar una ruta DELETE
     */
    public function delete($path, $handler) {
        $this->routes['DELETE'][$path] = $handler;
    }
    
    /**
     * Manejar la solicitud entrante
     */
    public function handleRequest() {
        // Obtener el método HTTP y la ruta solicitada
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Crear directorio de logs si no existe
        $logDir = dirname(__DIR__) . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        // Depuración - guardar la URI original para análisis
        file_put_contents($logDir . '/debug_uri.log', date('Y-m-d H:i:s') . " - URI original: $uri\n", FILE_APPEND);
        
        // Simplificar el procesamiento de la ruta
        // Primero extraemos la parte relevante de la URL
        $pattern = '#^' . API_BASE_PATH . '(?:/public)?/?(.*)$#';
        if (preg_match($pattern, $uri, $matches)) {
            $uri = '/' . $matches[1];
        }
        
        // Si la URI está vacía después de procesar, asignar valor por defecto
        if (empty($uri) || $uri === '/') {
            $uri = '/';
        }
        
        // Log de la URI procesada
        file_put_contents($logDir . '/debug_uri.log', date('Y-m-d H:i:s') . " - URI procesada: $uri\n", FILE_APPEND);
        
        // Depuración - guardar la URI después del procesamiento
        file_put_contents(__DIR__ . '/debug_uri.log', date('Y-m-d H:i:s') . " - URI procesada: $uri\n", FILE_APPEND);
        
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
    private function convertRouteToRegex($route) {
        $pattern = preg_replace('/{[^}]+}/', '([^/]+)', $route);
        return '#^' . $pattern . '$#';
    }
    
    /**
     * Ejecutar el manejador de la ruta
     * 
     * @param string|callable $handler Controlador@método o función anónima
     * @param array $params Parámetros de la ruta
     */
    private function executeHandler($handler, $params) {
        // Si el handler es una función anónima, ejecutarla directamente
        if (is_callable($handler)) {
            call_user_func($handler, $params);
            return;
        }
        
        // Si es un string, asumimos el formato Controlador@método
        list($controller, $method) = explode('@', $handler);
        
        // Depurar la búsqueda del controlador
        $logDir = dirname(__DIR__) . '/../logs';
        $controllerFile = SRC_PATH . '/controllers/' . $controller . '.php';
        file_put_contents($logDir . '/debug_controller.log', 
            date('Y-m-d H:i:s') . " - Buscando controlador: $controllerFile\n" . 
            "SRC_PATH: " . SRC_PATH . "\n" .
            "Existe archivo: " . (file_exists($controllerFile) ? 'Sí' : 'No') . "\n", 
            FILE_APPEND);
        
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
            $rawInput = file_get_contents('php://input');
            $requestBody = json_decode($rawInput, true);
            
            // Depurar el cuerpo de la solicitud
            file_put_contents($logDir . '/request_body.log', 
                date('Y-m-d H:i:s') . " - Método: " . $_SERVER['REQUEST_METHOD'] . 
                "\nURI: " . $_SERVER['REQUEST_URI'] . 
                "\nCuerpo RAW: " . $rawInput . 
                "\nCuerpo JSON decodificado: " . print_r($requestBody, true) . "\n\n", 
                FILE_APPEND);
        }
        
        // Ejecutar el método del controlador con los parámetros
        call_user_func_array([$controllerInstance, $method], ['params' => $params, 'body' => $requestBody]);
    }
}