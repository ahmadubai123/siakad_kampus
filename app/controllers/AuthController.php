<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/session.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Proses Login
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ../../views/auth/login.php');
            exit();
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            setError('Email dan password wajib diisi.');
            header('Location: ../../views/auth/login.php');
            exit();
        }

        $user = $this->userModel->authenticate($email, $password);

        if (!$user) {
            setError('Email atau password salah.');
            header('Location: ../../views/auth/login.php');
            exit();
        }

        setSession('user', [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role']
        ]);

        setSuccess('Login berhasil.');

        if ($user['role'] === 'admin') {
            header('Location: ../../views/dashboard/index.php');
            exit();
        }

        if ($user['role'] === 'mahasiswa') {
            header('Location: ../../views/mahasiswa_panel/dashboard.php');
            exit();
        }

        header('Location: ../../views/auth/login.php');
        exit();
    }

    /**
     * Logout
     */
    public function logout()
    {
        destroySession();

        header('Location: ../../views/auth/login.php');
        exit();
    }

    /**
     * Cek Login
     */
    public function check()
    {
        return hasSession('user');
    }

    /**
     * Ambil User Login
     */
    public function user()
    {
        return getSession('user');
    }
}

/*
|--------------------------------------------------------------------------
| Router Sederhana
|--------------------------------------------------------------------------
*/

$auth = new AuthController();

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;
}