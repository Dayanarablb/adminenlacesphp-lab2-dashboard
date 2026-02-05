<?php
// Navbar con estado "activo" según la URL actual.
SessionManager::start();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function navClass(string $target, string $uri): string
{
    $active = ($target === '/post')
        ? str_starts_with($uri, '/post')
        : ($uri === $target);

    return $active
        ? 'bg-gray-900 text-white'
        : 'text-gray-300 hover:bg-gray-700 hover:text-white';
}

$isAuth = (bool)SessionManager::get('auth', false);
?>
<nav class="bg-zinc-950 border-b border-zinc-800">
    <div class="mx-auto max-w-7xl flex h-16 items-center justify-center">
        <div class="flex gap-4">
            <a href="/"
               class="<?= navClass('/', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Inicio</a>

            <a href="/post"
               class="<?= navClass('/post', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Post</a>

            <a href="/about"
               class="<?= navClass('/about', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Acerca de</a>

            <a href="/links"
               class="<?= navClass('/links', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Proyectos</a>

            <a href="/products"
               class="<?= navClass('/products', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Productos</a>
<a href="/dashboard"
   class="<?= navClass('/dashboard', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Dashboard</a>

            <?php if ($isAuth): ?>
                <a href="/logout"
                   class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Salir</a>
            <?php else: ?>
                <a href="/login"
                   class="<?= navClass('/login', $uri) ?> rounded-md px-3 py-2 text-sm font-medium">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
