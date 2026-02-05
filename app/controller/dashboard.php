<?php
// Dashboard de estadísticas (Laboratorio 2: Arrays y Funciones)
// Ruta: /dashboard (protegida con middleware Authenticated)

$title = "Dashboard";

// 1) Obtener datos "crudos" desde la base de datos (arrays de arrays asociativos)
$links = db()->query('SELECT * FROM links')->get();
$users = db()->query('SELECT * FROM users ORDER BY id ASC')->get();

// 2) Procesar arrays con la función de ayuda (framework/helpers.php)
$stats = calculate_dashboard_stats($links, $users);

// 3) Pasar el array de estadísticas a la vista
view('dashboard.template.php', [
    'title' => $title,
    'stats' => $stats,
]);
