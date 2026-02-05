<?php
// Front Controller (punto de entrada)

// 1) Sesiones
session_start();

// 2) Cargar clases/framework
require __DIR__ . '/../framework/Database.php';
require __DIR__ . '/../framework/SessionManager.php';
require __DIR__ . '/../framework/Validator.php';
require __DIR__ . '/../framework/helpers.php';
require __DIR__ . '/../app/middleware/Authenticated.php';

// 3) Conexión a la base de datos (disponible como db())
$db = new Database();
$GLOBALS['db'] = $db;

// 4) Rutas
$routes = require __DIR__ . '/../routes/web.php';

// 5) Detectar método HTTP + method override
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'POST' && isset($_POST['_method'])) {
    $override = strtoupper(trim($_POST['_method']));
    if (in_array($override, ['PUT', 'DELETE'], true)) {
        $method = $override;
    }
}

// 6) Obtener path (sin query string)
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 7) Resolver handler
$route = $routes[$method][$requestUri] ?? null;

if (!$route) {
    http_response_code(404);
    echo "404 Not Found";
    exit;
}

// 8) Proteger rutas de productos que modifican datos (según guía)
//    create/store/edit/update/destroy requieren autenticación
$protected = [
    'GET' => ['/products/create', '/products/edit', '/dashboard'],
    'POST' => ['/products'],
    'PUT' => ['/products/update'],
    'DELETE' => ['/products/destroy'],
];

if (isset($protected[$method]) && in_array($requestUri, $protected[$method], true)) {
    Authenticated::handle();
}

// 9) Ejecutar controlador (archivo)
require __DIR__ . '/../' . $route;
