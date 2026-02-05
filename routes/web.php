<?php
// Sistema de rutas con soporte por metodo HTTP (GET/POST/PUT/DELETE).
// El index.php decidira que handler ejecutar según REQUEST_METHOD.
return [
    'GET' => [
        '/' => 'app/controller/home.php',
        '/about' => 'app/controller/about.php',
        '/links' => 'app/controller/links.php',
        '/post' => 'app/controller/post.php',

        // CRUD de Productos (listar y formularios)
        '/products' => 'app/controller/products/index.php',

        // Dashboard de estadísticas (Lab 2)
        '/dashboard' => 'app/controller/dashboard.php',
        '/products/create' => 'app/controller/products/create.php',
        '/products/edit' => 'app/controller/products/edit.php',

        // Auth mínima para probar middleware
        '/login' => 'app/controller/auth/login.php',
        '/logout' => 'app/controller/auth/logout.php',
    ],
    'POST' => [
        // CRUD de Productos (acciones)
        '/products' => 'app/controller/products/store.php',
        '/login' => 'app/controller/auth/login_action.php',
    ],
    // Se soporta method override con _method desde formularios HTML.
    'PUT' => [
        '/products/update' => 'app/controller/products/update.php',
    ],
    'DELETE' => [
        '/products/destroy' => 'app/controller/products/destroy.php',
    ],
];
