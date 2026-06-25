<?php

require_once __DIR__ . '/../config/session.php';

class AuthMiddleware
{
    public static function handle()
    {
        if (!hasSession('user')) {

            setError('Silakan login terlebih dahulu.');

            header('Location: ../../views/auth/login.php');
            exit();
        }

        return true;
    }
}