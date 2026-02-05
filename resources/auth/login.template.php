<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="max-w-md mx-auto bg-white rounded border border-gray-200 p-6">
    <h1 class="text-2xl font-semibold mb-4">Iniciar sesión</h1>
    <p class="text-sm text-gray-600 mb-4">
        Para esta práctica usa: <strong>admin@demo.com</strong> / <strong>admin123</strong>
    </p>

    <form method="POST" action="/login" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input name="email" type="email" class="mt-1 w-full rounded border border-gray-300 p-2" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input name="password" type="password" class="mt-1 w-full rounded border border-gray-300 p-2" required>
        </div>

        <button class="rounded bg-zinc-900 px-4 py-2 text-white hover:bg-zinc-800" type="submit">
            Entrar
        </button>
    </form>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
