<?php
namespace Core;

class Controller {
    protected function view(string $view, array $data = []) {
        extract($data);
        $viewPath = APP_PATH . "/views/{$view}.php";
        if (!file_exists($viewPath)) {
            http_response_code(404);
            die("Vista no encontrada: $view");
        }
        include APP_PATH . "/views/layouts/main.php";
    }

    protected function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }

    protected function user() {
        return $_SESSION['user'] ?? null;
    }

    protected function requireRole(array $roles) {
        if (!$this->isLoggedIn() || !in_array($_SESSION['user']['role_key'] ?? '', $roles, true)) {
            header('Location: ' . base_url('auth/login'));
            exit;
        }
    }
}
