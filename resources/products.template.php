<?php require __DIR__ . '/partials/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-semibold">Productos</h1>

    <?php if (SessionManager::get('auth', false)): ?>
        <a href="/products/create"
           class="rounded bg-zinc-900 px-4 py-2 text-white hover:bg-zinc-800">
            + Nuevo producto
        </a>
    <?php else: ?>
        <a href="/login" class="text-sm text-gray-600 underline">Inicia sesión para crear productos</a>
    <?php endif; ?>
</div>

<div class="overflow-x-auto bg-white rounded border border-gray-200">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Nombre</th>
                <th class="p-3">SKU</th>
                <th class="p-3">Precio</th>
                <th class="p-3">Creado</th>
                <th class="p-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td class="p-3 text-gray-600" colspan="6">No hay productos registrados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr class="border-t">
                        <td class="p-3"><?= (int)$p['id'] ?></td>
                        <td class="p-3"><?= htmlspecialchars($p['name']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($p['sku'] ?? '') ?></td>
                        <td class="p-3">$<?= number_format((float)$p['price'], 2) ?></td>
                        <td class="p-3"><?= htmlspecialchars($p['created_at'] ?? '') ?></td>
                        <td class="p-3">
                            <?php if (SessionManager::get('auth', false)): ?>
                                <a class="text-blue-700 underline mr-3"
                                   href="/products/edit?id=<?= (int)$p['id'] ?>">Editar</a>

                                <form method="POST" action="/products/destroy" class="inline"
                                      onsubmit="return confirm('¿Eliminar este producto?');">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button class="text-red-700 underline" type="submit">Eliminar</button>
                                </form>
                            <?php else: ?>
                                <span class="text-gray-400">Protegido</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
