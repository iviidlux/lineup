<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Gestión de Clientes</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/clientes_form') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Nuevo Cliente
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
      <?php if (!empty($clientes)): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Fecha Registro</th>
                <th>Total Citas</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($clientes as $cli): ?>
                <tr>
                  <td><?= e($cli['id_cliente']) ?></td>
                  <td><?= e($cli['nombre']) ?> <?= e($cli['apellido']) ?></td>
                  <td><?= e($cli['email'] ?? '-') ?></td>
                  <td><?= e($cli['telefono'] ?? '-') ?></td>
                  <td><?= date('d/m/Y', strtotime($cli['fecha_registro'])) ?></td>
                  <td><?= e($cli['total_visitas'] ?? 0) ?></td>
                  <td>
                    <span class="badge bg-<?= $cli['estado_cliente'] === 'activo' ? 'success' : 'danger' ?>">
                      <?= ucfirst($cli['estado_cliente']) ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?= base_url('admin/clientes_form/' . $cli['id_cliente']) ?>" class="btn btn-sm btn-info">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <button onclick="confirmarEliminacion(<?= $cli['id_cliente'] ?>, '<?= e($cli['nombre'] . ' ' . $cli['apellido']) ?>')" class="btn btn-sm btn-danger">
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
          No hay clientes registrados en el sistema
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function confirmarEliminacion(id, nombre) {
  if (confirm('¿Estás seguro de eliminar al cliente "' + nombre + '"?')) {
    window.location.href = '<?= base_url('admin/clientes_delete/') ?>' + id;
  }
}
</script>
