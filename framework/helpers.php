<?php

/**
 * Devuelve una instancia global de la base de datos.
 * Se define en public/index.php como $GLOBALS['db'].
 */
function db(): Database
{
    return $GLOBALS['db'];
}

/**
 * Renderiza una vista dentro de /resources
 * @param string $template Nombre del archivo, ej: 'products.template.php'
 * @param array $data Variables para la vista
 */
function view(string $template, array $data = []): void
{
    extract($data);
    require __DIR__ . '/../resources/' . $template;
}

/**
 * Redirección simple.
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Calcula estadísticas básicas para el dashboard a partir de arrays.
 *
 * Flujo: DB (get()) -> arrays asociativos -> función de procesamiento -> array de resultados.
 *
 * @param array $links Array de links (cada link es un array asociativo).
 * @param array $users Array de usuarios (cada usuario es un array asociativo).
 * @return array Estadísticas calculadas.
 */
function calculate_dashboard_stats(array $links, array $users): array
{
    // Usamos funciones nativas de PHP para contar elementos
    $total_links = count($links);
    $total_users = count($users);

    // Lógica simple: obtener el email del último usuario (asumiendo ID incremental o inserción ordenada)
    $last_user_email = 'N/A';
    if (!empty($users)) {
        $last_user = end($users); // end() mueve el puntero al final y devuelve el último elemento
        $last_user_email = $last_user['email'] ?? 'N/A';
    }

    return [
        'total_links' => $total_links,
        'total_users' => $total_users,
        'last_user_email' => $last_user_email,
    ];
}
