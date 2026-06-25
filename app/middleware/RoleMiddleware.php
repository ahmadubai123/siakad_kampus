<?php

require_once __DIR__ . '/../config/session.php';

class RoleMiddleware
{
    public static function admin()
    {
        if (!hasSession('user')) {

            header('Location: ../../views/auth/login.php');
            exit();
        }

        $user = getSession('user');

        if (!isset($user['role']) || $user['role'] !== 'admin') {

            setError('Akses ditolak.');

            header('Location: ../../views/auth/login.php');
            exit();
        }

        return true;
    }

    public static function mahasiswa()
    {
        if (!hasSession('user')) {

            header('Location: ../../views/auth/login.php');
            exit();
        }

        $user = getSession('user');

        if (!isset($user['role']) || $user['role'] !== 'mahasiswa') {

            setError('Akses ditolak.');

            header('Location: ../../views/auth/login.php');
            exit();
        }

        return true;
    }
}