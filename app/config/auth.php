<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 */
function isLoggedIn()
{
    return isset($_SESSION['user']);
}

/**
 * Ambil data user yang login
 */
function user()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Ambil role user
 */
function role()
{
    return $_SESSION['user']['role'] ?? null;
}

/**
 * Cek apakah admin
 */
function isAdmin()
{
    return role() === 'admin';
}

/**
 * Cek apakah mahasiswa
 */
function isMahasiswa()
{
    return role() === 'mahasiswa';
}

/**
 * Wajib login
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: /SIAKAD_KAMPUS/views/auth/login.php');
        exit();
    }
}

/**
 * Wajib admin
 */
function requireAdmin()
{
    requireLogin();

    if (!isAdmin()) {
        http_response_code(403);
        die('403 Forbidden - Akses Ditolak');
    }
}

/**
 * Wajib mahasiswa
 */
function requireMahasiswa()
{
    requireLogin();

    if (!isMahasiswa()) {
        http_response_code(403);
        die('403 Forbidden - Akses Ditolak');
    }
}

/**
 * Redirect sesuai role
 */
function redirectByRole()
{
    if (!isLoggedIn()) {
        return;
    }

    if (isAdmin()) {
        header('Location: /SIAKAD_KAMPUS/views/dashboard/index.php');
        exit();
    }

    if (isMahasiswa()) {
        header('Location: /SIAKAD_KAMPUS/views/mahasiswa_panel/dashboard.php');
        exit();
    }
}

/**
 * Logout
 */
function logout()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}