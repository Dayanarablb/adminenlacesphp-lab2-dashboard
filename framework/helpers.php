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
