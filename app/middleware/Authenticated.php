<?php

class Authenticated
{
    /**
     * Middleware: permite acceso solo si existe $_SESSION['auth'] = true.
     */
    public static function handle(): void
    {
        SessionManager::start();
        if (empty($_SESSION['auth'])) {
            SessionManager::flash('alert', 'Debes iniciar sesión para acceder a esta sección.');
            redirect('/login');
        }
    }
}
