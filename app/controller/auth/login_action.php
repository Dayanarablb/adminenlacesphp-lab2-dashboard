<?php
// Login mínimo para poder probar las rutas protegidas del CRUD.
SessionManager::start();

// Credenciales simples para la práctica
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === 'admin@demo.com' && $password === 'admin123') {
    SessionManager::set('auth', true);
    SessionManager::flash('alert', 'Sesión iniciada correctamente.');
    redirect('/products');
}

SessionManager::flash('alert', 'Credenciales incorrectas. Usa admin@demo.com / admin123');
redirect('/login');
