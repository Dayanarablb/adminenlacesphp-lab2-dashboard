<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title><?= $title; ?></title>
</head>

<body>
<?php
require __DIR__ . '/navbar.php';

$alert = SessionManager::pull('alert');
$errorsJson = SessionManager::pull('errors');
$errors = $errorsJson ? json_decode($errorsJson, true) : null;
?>

<div class="container mx-auto p-4">

    <?php if ($alert): ?>
        <div class="mb-4 rounded border border-green-200 bg-green-50 p-3 text-green-800">
            <?= htmlspecialchars($alert) ?>
        </div>
    <?php endif; ?>

    <?php if (is_array($errors) && !empty($errors)): ?>
        <div class="mb-4 rounded border border-red-200 bg-red-50 p-3 text-red-800">
            <p class="font-semibold mb-2">Errores de validación:</p>
            <ul class="list-disc pl-6">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ($fieldErrors as $msg): ?>
                        <li><?= htmlspecialchars($msg) ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
