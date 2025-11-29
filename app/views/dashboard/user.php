<?php $viewPath = __FILE__; ?>
<div class="card p-4">
  <h3 class="mb-3">Panel — Usuario</h3>
  <?php $user = getCurrentUser(); ?>
  <p>Has iniciado sesión como <b><?= e($user['nombre']) ?></b> (<?= e($user['role_name']) ?>).</p>
  <p>Tu barbería asignada: <?= e($user['barbershop_name'] ?? 'N/A') ?></p>
</div>
