<?php
function base_url(string $path = ''): string {
    $base = rtrim(BASE_URL, '/');
    if (empty($path)) {
        return $base;
    }
    return "{$base}/?page={$path}";
}

function asset_url(string $path = ''): string {
    $base = rtrim(BASE_URL, '/');
    if (empty($path)) {
        return $base;
    }
    $path = ltrim($path, '/');
    return "{$base}/{$path}";
}

/**
 * Genera la URL correcta para una imagen de barbería
 * Maneja tanto rutas completas (assets/img/...) como solo nombres de archivo
 */
function barberia_img($imagen, $default = null) {
    if (empty($imagen)) {
        return $default;
    }
    
    // Si ya tiene la ruta completa (assets/img/...)
    if (strpos($imagen, 'assets/') === 0) {
        return asset_url($imagen);
    }
    
    // Solo tiene el nombre del archivo (formato antiguo)
    return asset_url('assets/img/' . $imagen);
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function hasRole($roles): bool {
    if (!isLoggedIn()) {
        return false;
    }
    $roles = is_array($roles) ? $roles : [$roles];
    return in_array($_SESSION['user']['role_key'] ?? '', $roles);
}
