<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Gestión de Barberías</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/barberias_form') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Nueva Barbería
        </a>
      </div>
    </div>
    
    <?php if (isset($_SESSION['mensaje'])): ?>
      <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?> alert-dismissible fade show">
        <?= $_SESSION['mensaje'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>
    
    <div class="tarjeta-fondo p-4">
      <?php if (!empty($barberias)): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Dueño/Admin</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Horario</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($barberias as $b): ?>
                <tr>
                  <td><?= e($b['id_barberia']) ?></td>
                  <td><?= e($b['nombre']) ?></td>
                  <td>
                    <?php if (!empty($b['dueno_nombre'])): ?>
                      <span class="badge bg-primary">
                        <i class="bi bi-person-fill me-1"></i><?= e($b['dueno_nombre'] . ' ' . ($b['dueno_apellido'] ?? '')) ?>
                      </span>
                      <br><small class="text-muted"><?= e($b['dueno_email'] ?? '') ?></small>
                    <?php else: ?>
                      <span class="badge bg-secondary">Sin asignar</span>
                    <?php endif; ?>
                  </td>
                  <td><?= e($b['direccion'] ?? '-') ?></td>
                  <td><?= e($b['telefono'] ?? '-') ?></td>
                  <td>
                    <?php if (!empty($b['horario_apertura']) && !empty($b['horario_cierre'])): ?>
                      <?= date('g:i A', strtotime($b['horario_apertura'])) ?> - 
                      <?= date('g:i A', strtotime($b['horario_cierre'])) ?>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="badge bg-<?= ($b['estado_barberia'] ?? 'activa') === 'activa' ? 'success' : 'danger' ?>">
                      <?= ucfirst($b['estado_barberia'] ?? 'activa') ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?= base_url('admin/barberias_form/' . $b['id_barberia']) ?>" class="btn btn-sm btn-info">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <button onclick="confirmarEliminacion(<?= $b['id_barberia'] ?>, '<?= e($b['nombre']) ?>')" class="btn btn-sm btn-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info">
          No hay barberías registradas en el sistema
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function confirmarEliminacion(id, nombre) {
  if (confirm('¿Estás seguro de eliminar la barbería "' + nombre + '"?')) {
    window.location.href = '<?= base_url('admin/barberias_delete/') ?>' + id;
  }
}
</script>
