<?php

namespace App\Intent;

class Router {
    public function route() {
        $path = $_GET['url'] ?? 'login';
        $action = $_SERVER['REQUEST_METHOD'];

        // Simple Routing Logic
        switch ($path) {
            case 'login':
                $controller = new AuthIntent();
                if ($action === 'POST') {
                    $controller->login($_POST);
                } else {
                    $controller->showLogin();
                }
                break;
            case 'register':
                $controller = new AuthIntent();
                if ($action === 'POST') {
                    $controller->register($_POST);
                } else {
                    $controller->showRegister();
                }
                break;
            case 'logout':
                $controller = new AuthIntent();
                $controller->logout();
                break;
            case 'dashboard':
                $this->checkAuth();
                include 'templates/reporte.php'; // Using one of your existing ones as dashboard for now
                break;
            case 'inventario':
                $this->checkAuth();
                include 'templates/reporte_inventario.php';
                break;
            case 'ocupacion':
                $this->checkAuth();
                include 'templates/estado_ocupacion.php';
                break;
            case 'movimientos':
                $this->checkAuth();
                include 'templates/historial_movimientos.php';
                break;
            case 'mapa':
                $this->checkAuth();
                include 'templates/mapa_almacen.php';
                break;
            default:
                header("Location: index.php?url=login");
                break;
        }
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?url=login");
            exit();
        }
    }
}
