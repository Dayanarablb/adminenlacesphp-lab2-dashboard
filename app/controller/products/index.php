<?php
// Listado de productos
$title = "Productos";

// Consulta a la BD
$products = db()->query('SELECT * FROM products ORDER BY id DESC')->get();

// Renderizar vista
view('products.template.php', [
    'title' => $title,
    'products' => $products
]);
