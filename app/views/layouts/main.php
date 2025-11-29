<?php /** @var string $viewPath */ ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? e($title) : 'LineUp' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/styles.css') ?>" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial,'Noto Sans',sans-serif}
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= base_url() ?>">LineUp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainnav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainnav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <?php if(!isLoggedIn()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>"><i class="bi bi-house"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/login') ?>"><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/signup') ?>"><i class="bi bi-person-plus"></i> Crear cuenta</a></li>
        <?php else: ?>
          <?php $user = getCurrentUser(); ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>"><i class="bi bi-house"></i> Inicio</a></li>
          
          <?php if($user['role_key'] === 'SUPER_ADMIN'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/panel') ?>"><i class="bi bi-gear"></i> Administrar</a></li>
          <?php elseif($user['role_key'] === 'BARBER_ADMIN'): ?>
            <li class="nav-item">
              <a class="nav-link btn btn-primary text-white px-3 ms-2" href="<?= base_url('barberia/panel') ?>">
                <i class="bi bi-speedometer2"></i> Mi Panel
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('cliente/panel') ?>"><i class="bi bi-person-circle"></i> Mi Panel</a></li>
          <?php endif; ?>
          
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person"></i> <?= e($user['nombre'] ?? 'Usuario') ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><span class="dropdown-item-text small"><span class="badge bg-secondary"><?= e($user['role_name'] ?? 'Usuario') ?></span></span></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Salir</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main>
  <?php include $viewPath; ?>
</main>

<footer class="bg-dark text-white py-4 mt-5">
  <div class="container text-center">
    <p class="mb-0">&copy; <?= date('Y') ?> LineUp. Todos los derechos reservados.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
