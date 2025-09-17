<?php
/**
 * Generador de especificación OpenAPI/Swagger para la API TodoCamisetas
 */

class SwaggerGenerator {
    /**
     * Generar la especificación OpenAPI en formato JSON
     * 
     * @return array Especificación OpenAPI
     */
    public static function generate() {
        $basePath = '/todocamisetas-api';
        $serverUrl = 'http://' . $_SERVER['HTTP_HOST'] . $basePath;
        
        return [
            'openapi' => '3.0.0',
            'info' => [
                'title' => 'API TodoCamisetas',
                'description' => 'API para gestión de camisetas deportivas y clientes',
                'version' => '1.0.0',
                'contact' => [
                    'email' => 'info@todocamisetas.cl'
                ]
            ],
            'servers' => [
                [
                    'url' => $serverUrl,
                    'description' => 'Servidor de desarrollo'
                ]
            ],
            'tags' => [
                [
                    'name' => 'camisetas',
                    'description' => 'Operaciones relacionadas con camisetas deportivas'
                ],
                [
                    'name' => 'clientes',
                    'description' => 'Operaciones relacionadas con clientes'
                ],
                [
                    'name' => 'documentación',
                    'description' => 'Endpoints de documentación y diagnóstico'
                ]
            ],
            'paths' => [
                '/camisetas' => [
                    'get' => [
                        'tags' => ['camisetas'],
                        'summary' => 'Obtener todas las camisetas',
                        'description' => 'Retorna un array con todas las camisetas disponibles',
                        'operationId' => 'getCamisetas',
                        'responses' => [
                            '200' => [
                                'description' => 'Operación exitosa',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => [
                                                    'type' => 'array',
                                                    'items' => ['$ref' => '#/components/schemas/Camiseta']
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ],
                    'post' => [
                        'tags' => ['camisetas'],
                        'summary' => 'Crear una nueva camiseta',
                        'description' => 'Crea una nueva camiseta con los datos proporcionados',
                        'operationId' => 'createCamiseta',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/CamisetaNueva']
                                ]
                            ]
                        ],
                        'responses' => [
                            '201' => [
                                'description' => 'Camiseta creada exitosamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => ['$ref' => '#/components/schemas/Camiseta']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '400' => ['description' => 'Datos inválidos'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ]
                ],
                '/camisetas/{id}' => [
                    'get' => [
                        'tags' => ['camisetas'],
                        'summary' => 'Obtener una camiseta por ID',
                        'description' => 'Retorna una camiseta específica según su ID',
                        'operationId' => 'getCamisetaById',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'ID de la camiseta',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Operación exitosa',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => ['$ref' => '#/components/schemas/Camiseta']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => ['description' => 'Camiseta no encontrada'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ],
                    'put' => [
                        'tags' => ['camisetas'],
                        'summary' => 'Actualizar una camiseta existente',
                        'description' => 'Actualiza los datos de una camiseta según su ID',
                        'operationId' => 'updateCamiseta',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'ID de la camiseta',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/CamisetaActualizar']
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Camiseta actualizada exitosamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => ['$ref' => '#/components/schemas/Camiseta']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '400' => ['description' => 'Datos inválidos'],
                            '404' => ['description' => 'Camiseta no encontrada'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ],
                    'delete' => [
                        'tags' => ['camisetas'],
                        'summary' => 'Eliminar una camiseta',
                        'description' => 'Elimina una camiseta según su ID',
                        'operationId' => 'deleteCamiseta',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'ID de la camiseta',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Camiseta eliminada exitosamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => ['description' => 'Camiseta no encontrada'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ]
                ],
                '/camisetas/cliente/{cliente_id}' => [
                    'get' => [
                        'tags' => ['camisetas'],
                        'summary' => 'Obtener precios de camisetas para un cliente',
                        'description' => 'Retorna todas las camisetas con precios calculados según el cliente',
                        'operationId' => 'getCamisetasPorCliente',
                        'parameters' => [
                            [
                                'name' => 'cliente_id',
                                'in' => 'path',
                                'description' => 'ID del cliente',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Operación exitosa',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => [
                                                    'type' => 'array',
                                                    'items' => ['$ref' => '#/components/schemas/CamisetaPrecio']
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => ['description' => 'Cliente no encontrado'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ]
                ],
                '/clientes' => [
                    'get' => [
                        'tags' => ['clientes'],
                        'summary' => 'Obtener todos los clientes',
                        'description' => 'Retorna un array con todos los clientes registrados',
                        'operationId' => 'getClientes',
                        'responses' => [
                            '200' => [
                                'description' => 'Operación exitosa',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => [
                                                    'type' => 'array',
                                                    'items' => ['$ref' => '#/components/schemas/Cliente']
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ],
                    'post' => [
                        'tags' => ['clientes'],
                        'summary' => 'Crear un nuevo cliente',
                        'description' => 'Crea un nuevo cliente con los datos proporcionados',
                        'operationId' => 'createCliente',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/ClienteNuevo']
                                ]
                            ]
                        ],
                        'responses' => [
                            '201' => [
                                'description' => 'Cliente creado exitosamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => ['$ref' => '#/components/schemas/Cliente']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '400' => ['description' => 'Datos inválidos'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ]
                ],
                '/clientes/{id}' => [
                    'get' => [
                        'tags' => ['clientes'],
                        'summary' => 'Obtener un cliente por ID',
                        'description' => 'Retorna un cliente específico según su ID',
                        'operationId' => 'getClienteById',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'ID del cliente',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Operación exitosa',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => ['$ref' => '#/components/schemas/Cliente']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => ['description' => 'Cliente no encontrado'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ],
                    'put' => [
                        'tags' => ['clientes'],
                        'summary' => 'Actualizar un cliente existente',
                        'description' => 'Actualiza los datos de un cliente según su ID',
                        'operationId' => 'updateCliente',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'ID del cliente',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => ['$ref' => '#/components/schemas/ClienteActualizar']
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Cliente actualizado exitosamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'data' => ['$ref' => '#/components/schemas/Cliente']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '400' => ['description' => 'Datos inválidos'],
                            '404' => ['description' => 'Cliente no encontrado'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ],
                    'delete' => [
                        'tags' => ['clientes'],
                        'summary' => 'Eliminar un cliente',
                        'description' => 'Elimina un cliente según su ID',
                        'operationId' => 'deleteCliente',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'ID del cliente',
                                'required' => true,
                                'schema' => ['type' => 'integer']
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Cliente eliminado exitosamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string']
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => ['description' => 'Cliente no encontrado'],
                            '500' => ['description' => 'Error del servidor']
                        ]
                    ]
                ],
                '/' => [
                    'get' => [
                        'tags' => ['documentación'],
                        'summary' => 'Verificar estado de la API',
                        'description' => 'Verifica que la API esté funcionando correctamente',
                        'operationId' => 'getApiStatus',
                        'responses' => [
                            '200' => [
                                'description' => 'API funcionando correctamente',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string']
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/rutas' => [
                    'get' => [
                        'tags' => ['documentación'],
                        'summary' => 'Listar todas las rutas disponibles',
                        'description' => 'Muestra todas las rutas disponibles en la API',
                        'operationId' => 'getApiRoutes',
                        'responses' => [
                            '200' => [
                                'description' => 'Listado de rutas disponibles',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'status' => ['type' => 'string'],
                                                'message' => ['type' => 'string'],
                                                'base_url' => ['type' => 'string'],
                                                'rutas' => ['type' => 'object']
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/debug/info' => [
                    'get' => [
                        'tags' => ['documentación'],
                        'summary' => 'Información de depuración',
                        'description' => 'Muestra información de depuración sobre la solicitud actual',
                        'operationId' => 'getDebugInfo',
                        'responses' => [
                            '200' => [
                                'description' => 'Información de depuración',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'server' => ['type' => 'object'],
                                                'request' => ['type' => 'object'],
                                                'api_base' => ['type' => 'string'],
                                                'version' => ['type' => 'string']
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'components' => [
                'schemas' => [
                    'Camiseta' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => ['type' => 'integer'],
                            'titulo' => ['type' => 'string'],
                            'club' => ['type' => 'string'],
                            'pais' => ['type' => 'string'],
                            'tipo' => ['type' => 'string'],
                            'color' => ['type' => 'string'],
                            'precio' => ['type' => 'string', 'format' => 'decimal'],
                            'tallas' => ['type' => 'array', 'items' => ['type' => 'string']],
                            'detalle' => ['type' => 'string'],
                            'codigo_producto' => ['type' => 'string'],
                            'created_at' => ['type' => 'string', 'format' => 'date-time'],
                            'updated_at' => ['type' => 'string', 'format' => 'date-time']
                        ]
                    ],
                    'CamisetaNueva' => [
                        'type' => 'object',
                        'required' => ['titulo', 'club', 'pais', 'tipo', 'color', 'precio', 'tallas', 'codigo_producto'],
                        'properties' => [
                            'titulo' => ['type' => 'string'],
                            'club' => ['type' => 'string'],
                            'pais' => ['type' => 'string'],
                            'tipo' => ['type' => 'string'],
                            'color' => ['type' => 'string'],
                            'precio' => ['type' => 'string', 'format' => 'decimal'],
                            'tallas' => ['type' => 'array', 'items' => ['type' => 'string']],
                            'detalle' => ['type' => 'string'],
                            'codigo_producto' => ['type' => 'string']
                        ]
                    ],
                    'CamisetaActualizar' => [
                        'type' => 'object',
                        'properties' => [
                            'titulo' => ['type' => 'string'],
                            'club' => ['type' => 'string'],
                            'pais' => ['type' => 'string'],
                            'tipo' => ['type' => 'string'],
                            'color' => ['type' => 'string'],
                            'precio' => ['type' => 'string', 'format' => 'decimal'],
                            'tallas' => ['type' => 'array', 'items' => ['type' => 'string']],
                            'detalle' => ['type' => 'string'],
                            'codigo_producto' => ['type' => 'string']
                        ]
                    ],
                    'CamisetaPrecio' => [
                        'type' => 'object',
                        'properties' => [
                            'camiseta' => ['$ref' => '#/components/schemas/Camiseta'],
                            'cliente' => ['$ref' => '#/components/schemas/Cliente'],
                            'precio_original' => ['type' => 'string', 'format' => 'decimal'],
                            'precio_final' => ['type' => 'number', 'format' => 'float'],
                            'descuento' => ['type' => 'number', 'format' => 'float'],
                            'porcentaje_descuento' => ['type' => 'string', 'format' => 'decimal'],
                            'mensaje' => ['type' => 'string']
                        ]
                    ],
                    'Cliente' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => ['type' => 'integer'],
                            'nombre_comercial' => ['type' => 'string'],
                            'rut' => ['type' => 'string'],
                            'direccion' => ['type' => 'string'],
                            'categoria' => ['type' => 'string'],
                            'contacto' => [
                                'type' => 'object',
                                'properties' => [
                                    'nombre' => ['type' => 'string'],
                                    'email' => ['type' => 'string', 'format' => 'email'],
                                    'telefono' => ['type' => 'string']
                                ]
                            ],
                            'porcentaje_oferta' => ['type' => 'string', 'format' => 'decimal'],
                            'created_at' => ['type' => 'string', 'format' => 'date-time'],
                            'updated_at' => ['type' => 'string', 'format' => 'date-time']
                        ]
                    ],
                    'ClienteNuevo' => [
                        'type' => 'object',
                        'required' => ['nombre_comercial', 'rut', 'direccion', 'categoria', 'contacto'],
                        'properties' => [
                            'nombre_comercial' => ['type' => 'string'],
                            'rut' => ['type' => 'string'],
                            'direccion' => ['type' => 'string'],
                            'categoria' => ['type' => 'string'],
                            'contacto' => [
                                'type' => 'object',
                                'required' => ['nombre', 'email'],
                                'properties' => [
                                    'nombre' => ['type' => 'string'],
                                    'email' => ['type' => 'string', 'format' => 'email'],
                                    'telefono' => ['type' => 'string']
                                ]
                            ],
                            'porcentaje_oferta' => ['type' => 'string', 'format' => 'decimal']
                        ]
                    ],
                    'ClienteActualizar' => [
                        'type' => 'object',
                        'properties' => [
                            'nombre_comercial' => ['type' => 'string'],
                            'direccion' => ['type' => 'string'],
                            'categoria' => ['type' => 'string'],
                            'contacto' => [
                                'type' => 'object',
                                'properties' => [
                                    'nombre' => ['type' => 'string'],
                                    'email' => ['type' => 'string', 'format' => 'email'],
                                    'telefono' => ['type' => 'string']
                                ]
                            ],
                            'porcentaje_oferta' => ['type' => 'string', 'format' => 'decimal']
                        ]
                    ]
                ]
            ]
        ];
    }
}