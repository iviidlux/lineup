<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Gestión de Citas</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/citas_form') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Nueva Cita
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
    
    <div class="tarjeta-fondo p-4 mb-4">
      <form method="GET" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Barbería</label>
          <select name="barberia" class="form-select">
            <option value="">Todas</option>
            <?php foreach ($barberias as $b): ?>
              <option value="<?= $b['id_barberia'] ?>" <?= ($_GET['barberia'] ?? '') == $b['id_barberia'] ? 'selected' : '' ?>>
                <?= e($b['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Estado</label>
          <select name="estatus" class="form-select">
            <option value="">Todos</option>
            <option value="pendiente" <?= ($_GET['estatus'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="confirmada" <?= ($_GET['estatus'] ?? '') === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
            <option value="completada" <?= ($_GET['estatus'] ?? '') === 'completada' ? 'selected' : '' ?>>Completada</option>
            <option value="cancelada" <?= ($_GET['estatus'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Fecha</label>
          <input type="date" name="fecha" class="form-control" value="<?= $_GET['fecha'] ?? '' ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-search me-2"></i>Filtrar
          </button>
        </div>
      </form>
    </div>
    
    <div class="tarjeta-fondo p-4">
      <?php if (!empty($citas)): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Cliente</th>
                <th>Barbería</th>
                <th>Barbero</th>
                <th>Servicio</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($citas as $cita): ?>
                <tr>
                  <td><?= e($cita['id_cita']) ?></td>
                  <td><?= date('d/m/Y', strtotime($cita['fecha'])) ?></td>
                  <td><?= date('g:i A', strtotime($cita['hora_inicio'])) ?></td>
                  <td><?= e($cita['cliente_nombre']) ?> <?= e($cita['cliente_apellido']) ?></td>
                  <td><?= e($cita['barberia_nombre']) ?></td>
                  <td><?= e($cita['barbero_nombre']) ?> <?= e($cita['barbero_apellido']) ?></td>
                  <td><?= e($cita['servicio_nombre']) ?></td>
                  <td>$<?= number_format($cita['precio_total'] ?? 0, 2) ?></td>
                  <td>
                    <span class="badge bg-<?= 
                      $cita['estatus'] === 'confirmada' ? 'success' : 
                      ($cita['estatus'] === 'pendiente' ? 'warning' : 
                      ($cita['estatus'] === 'completada' ? 'primary' : 'danger')) 
                    ?>">
                      <?= ucfirst($cita['estatus']) ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?= base_url('admin/citas_form/' . $cita['id_cita']) ?>" class="btn btn-sm btn-info">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <button onclick="confirmarEliminacion(<?= $cita['id_cita'] ?>, '<?= e($cita['cliente_nombre'] . ' - ' . $cita['servicio_nombre']) ?>')" class="btn btn-sm btn-danger">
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
          No se encontraron citas con los filtros aplicados
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function confirmarEliminacion(id, descripcion) {
  if (confirm('¿Estás seguro de cancelar la cita "' + descripcion + '"?')) {
    window.location.href = '<?= base_url('admin/citas_delete/') ?>' + id;
  }
}
</script>
