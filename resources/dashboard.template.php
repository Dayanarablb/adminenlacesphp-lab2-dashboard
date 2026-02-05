<?php
// Vista: Dashboard de estadísticas
require __DIR__ . '/partials/header.php';
?>

<div class="border-b border-gray-200 pb-6 mb-6">
    <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Dashboard de Estadísticas</h2>
    <p class="text-lg text-gray-600 w-full max-w-4xl mt-2">
        En esta sección se muestran estadísticas calculadas a partir de arrays obtenidos desde la base de datos (links y users).
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Tarjeta 1: Total de Links -->
    <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-6">
        <p class="text-sm font-medium text-gray-500">Total de Links</p>
        <p class="mt-2 text-4xl font-semibold text-blue-600">
            <?= (int)($stats['total_links'] ?? 0) ?>
        </p>
        <p class="mt-2 text-sm text-gray-600">Links registrados en el sistema.</p>
    </div>

    <!-- Tarjeta 2: Total de Usuarios -->
    <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-6">
        <p class="text-sm font-medium text-gray-500">Total de Usuarios</p>
        <p class="mt-2 text-4xl font-semibold text-green-600">
            <?= (int)($stats['total_users'] ?? 0) ?>
        </p>
        <p class="mt-2 text-sm text-gray-600">Usuarios registrados en la plataforma.</p>
    </div>

    <!-- Tarjeta 3: Último Usuario -->
    <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-6">
        <p class="text-sm font-medium text-gray-500">Último Usuario Registrado</p>
        <p class="mt-2 text-xl font-semibold text-gray-900">
            <?= htmlspecialchars((string)($stats['last_user_email'] ?? 'N/A')) ?>
        </p>
        <p class="mt-2 text-sm text-gray-600">Email del usuario más reciente.</p>
    </div>

</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
