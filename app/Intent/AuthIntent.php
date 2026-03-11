<?php

namespace App\Intent;

use App\Model\User;

class AuthIntent {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        include 'templates/login.php';
    }

    public function showRegister() {
        include 'templates/register.php';
    }

    public function login($data) {
        $user = $this->userModel->findByUsername($data['username']);
        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nombre'] = $user['nombre_completo'];
            $_SESSION['rol'] = $user['rol'];
            header("Location: index.php?url=dashboard");
        } else {
            $error = "Usuario o contraseña incorrectos";
            include 'templates/login.php';
        }
    }

    public function register($data) {
        if ($this->userModel->create($data)) {
            header("Location: index.php?url=login&registered=1");
        } else {
            $error = "Error al registrar usuario";
            include 'templates/register.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?url=login");
    }
}
