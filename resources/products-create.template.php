<?php require __DIR__ . '/partials/header.php'; ?>

<div class="max-w-2xl mx-auto bg-white rounded border border-gray-200 p-6">
    <h1 class="text-2xl font-semibold mb-4">Crear producto</h1>

    <form method="POST" action="/products" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Nombre</label>
            <input name="name" class="mt-1 w-full rounded border border-gray-300 p-2" required minlength="3">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Descripción</label>
            <textarea name="description" class="mt-1 w-full rounded border border-gray-300 p-2" rows="4"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Precio</label>
                <input name="price" type="number" step="0.01" class="mt-1 w-full rounded border border-gray-300 p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">SKU</label>
                <input name="sku" class="mt-1 w-full rounded border border-gray-300 p-2" required minlength="3">
            </div>
        </div>

        <div class="flex gap-3">
            <button class="rounded bg-zinc-900 px-4 py-2 text-white hover:bg-zinc-800" type="submit">
                Guardar
            </button>
            <a href="/products" class="rounded border border-gray-300 px-4 py-2 hover:bg-gray-50">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
