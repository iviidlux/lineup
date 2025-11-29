<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Gestión de Barberos</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/barberos_form') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Nuevo Barbero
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
      <?php if (!empty($barberos)): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Barbería</th>
                <th>Especialidades</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($barberos as $barb): ?>
                <tr>
                  <td><?= e($barb['id_barbero']) ?></td>
                  <td><?= e($barb['nombre']) ?> <?= e($barb['apellido']) ?></td>
                  <td><?= e($barb['email'] ?? '-') ?></td>
                  <td><?= e($barb['telefono'] ?? '-') ?></td>
                  <td>
                    <span class="badge bg-info text-dark">
                      <i class="bi bi-shop me-1"></i><?= e($barb['barberia_nombre'] ?? 'Sin asignar') ?>
                    </span>
                  </td>
                  <td><?= e($barb['especialidades'] ?? '-') ?></td>
                  <td>
                    <span class="badge bg-<?= $barb['estado_barbero'] === 'activo' ? 'success' : 'danger' ?>">
                      <?= ucfirst($barb['estado_barbero']) ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?= base_url('admin/barberos_form/' . $barb['id_barbero']) ?>" class="btn btn-sm btn-info">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <button onclick="confirmarEliminacion(<?= $barb['id_barbero'] ?>, '<?= e($barb['nombre'] . ' ' . $barb['apellido']) ?>')" class="btn btn-sm btn-danger">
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
          No hay barberos registrados en el sistema
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function confirmarEliminacion(id, nombre) {
  if (confirm('¿Estás seguro de eliminar al barbero "' + nombre + '"?')) {
    window.location.href = '<?= base_url('admin/barberos_delete/') ?>' + id;
  }
}
</script>
