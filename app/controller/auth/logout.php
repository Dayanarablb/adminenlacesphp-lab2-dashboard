<?php
SessionManager::start();
SessionManager::forget('auth');
SessionManager::flash('alert', 'Sesión cerrada.');
redirect('/');
