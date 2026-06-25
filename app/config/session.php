<?php

/*
|--------------------------------------------------------------------------
| SESSION CONFIGURATION
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| SESSION HELPERS
|--------------------------------------------------------------------------
*/

/**
 * Menyimpan data ke session
 */
function setSession($key, $value)
{
    $_SESSION[$key] = $value;
}

/**
 * Mengambil data session
 */
function getSession($key)
{
    return $_SESSION[$key] ?? null;
}

/**
 * Mengecek apakah session tersedia
 */
function hasSession($key)
{
    return isset($_SESSION[$key]);
}

/**
 * Menghapus satu session
 */
function removeSession($key)
{
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

/**
 * Menghapus seluruh session
 */
function destroySession()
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

/*
|--------------------------------------------------------------------------
| FLASH MESSAGE SUCCESS
|--------------------------------------------------------------------------
*/

function setSuccess($message)
{
    $_SESSION['success'] = $message;
}

function getSuccess()
{
    if (isset($_SESSION['success'])) {

        $message = $_SESSION['success'];

        unset($_SESSION['success']);

        return $message;
    }

    return null;
}

/*
|--------------------------------------------------------------------------
| FLASH MESSAGE ERROR
|--------------------------------------------------------------------------
*/

function setError($message)
{
    $_SESSION['error'] = $message;
}

function getError()
{
    if (isset($_SESSION['error'])) {

        $message = $_SESSION['error'];

        unset($_SESSION['error']);

        return $message;
    }

    return null;
}