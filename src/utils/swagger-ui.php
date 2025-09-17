<?php
/**
 * Interfaz de Swagger UI para visualizar la documentación de la API
 */

// Establecer explícitamente el tipo de contenido como text/html
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API TodoCamisetas - Documentación Swagger</title>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/swagger-ui-dist@4.5.0/swagger-ui.css" />
    <link rel="icon" type="image/png" href="https://unpkg.com/swagger-ui-dist@4.5.0/favicon-32x32.png" sizes="32x32" />
    <style>
        html {
            box-sizing: border-box;
            overflow: -moz-scrollbars-vertical;
            overflow-y: scroll;
        }
        
        *,
        *:before,
        *:after {
            box-sizing: inherit;
        }
        
        body {
            margin: 0;
            background: #fafafa;
        }
        
        .swagger-ui .topbar {
            background-color: #4C1D95;
        }
        
        .swagger-ui .info .title {
            color: #4C1D95;
        }
        
        .swagger-ui .opblock.opblock-get {
            background: rgba(97, 175, 254, .1);
            border-color: #61affe;
        }
        
        .swagger-ui .opblock.opblock-post {
            background: rgba(73, 204, 144, .1);
            border-color: #49cc90;
        }
        
        .swagger-ui .opblock.opblock-put {
            background: rgba(252, 161, 48, .1);
            border-color: #fca130;
        }
        
        .swagger-ui .opblock.opblock-delete {
            background: rgba(249, 62, 62, .1);
            border-color: #f93e3e;
        }
        
        .swagger-ui .opblock-summary-method {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@4.5.0/swagger-ui-bundle.js"></script>
    <script src="https://unpkg.com/swagger-ui-dist@4.5.0/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function() {
            const ui = SwaggerUIBundle({
                url: "<?php echo 'http://' . $_SERVER['HTTP_HOST'] . API_BASE_PATH . '/swagger.json'; ?>",
                dom_id: '#swagger-ui',
                deepLinking: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                plugins: [
                    SwaggerUIBundle.plugins.DownloadUrl
                ],
                layout: "StandaloneLayout",
                docExpansion: "list",
                defaultModelsExpandDepth: 1,
                defaultModelExpandDepth: 1,
                displayRequestDuration: true,
                filter: true,
                withCredentials: true
            });

            window.ui = ui;
        };
    </script>
</body>
</html>