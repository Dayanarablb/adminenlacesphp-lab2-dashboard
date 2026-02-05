<?php
// Formulario de edición (READ 1)
$title = "Editar producto";

$id = $_GET['id'] ?? '';
if ($id === '' || !ctype_digit((string)$id)) {
    SessionManager::flash('alert', 'ID de producto inválido.');
    redirect('/products');
}

$product = db()->query('SELECT * FROM products WHERE id = :id', ['id' => $id])->first();

if (!$product) {
    SessionManager::flash('alert', 'Producto no encontrado.');
    redirect('/products');
}

view('products-edit.template.php', [
    'title' => $title,
    'product' => $product
]);
