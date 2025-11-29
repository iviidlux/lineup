<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Gestión de Citas</h1>
        <p class="text-muted">Administra todas las citas de tu barbería</p>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('barberia/nueva_cita') ?>" class="btn btn-primary">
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
    
    <!-- Filtros -->
    <div class="tarjeta-fondo p-4 mb-4">
      <form method="GET" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Estado</label>
          <select name="estatus" class="form-select">
            <option value="">Todos</option>
            <option value="pendiente" <?= ($_GET['estatus'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="confirmada" <?= ($_GET['estatus'] ?? '') === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
            <option value="en_proceso" <?= ($_GET['estatus'] ?? '') === 'en_proceso' ? 'selected' : '' ?>>En Proceso</option>
            <option value="completada" <?= ($_GET['estatus'] ?? '') === 'completada' ? 'selected' : '' ?>>Completada</option>
            <option value="cancelada" <?= ($_GET['estatus'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Fecha</label>
          <input type="date" name="fecha" class="form-control" value="<?= $_GET['fecha'] ?? date('Y-m-d') ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">Barbero</label>
          <select name="barbero" class="form-select">
            <option value="">Todos</option>
            <!-- Se cargarían los barberos de la barbería -->
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-search me-2"></i>Filtrar
          </button>
        </div>
      </form>
    </div>
    
    <!-- Lista de Citas -->
    <div class="tarjeta-fondo p-4">
      <?php if (!empty($citas)): ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Hora</th>
                <th>Cliente</th>
                <th>Barbero</th>
                <th>Servicio</th>
                <th>Duración</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($citas as $cita): ?>
                <tr>
                  <td>
                    <strong><?= date('g:i A', strtotime($cita['hora_inicio'])) ?></strong><br>
                    <small class="text-muted"><?= date('g:i A', strtotime($cita['hora_fin'])) ?></small>
                  </td>
                  <td>
                    <strong><?= e($cita['cliente_nombre']) ?> <?= e($cita['cliente_apellido']) ?></strong><br>
                    <small class="text-muted"><?= e($cita['cliente_telefono'] ?? 'Sin teléfono') ?></small>
                  </td>
                  <td><?= e($cita['barbero_nombre']) ?> <?= e($cita['barbero_apellido']) ?></td>
                  <td><?= e($cita['servicio_nombre']) ?></td>
                  <td><?= e($cita['duracion_minutos']) ?> min</td>
                  <td>$<?= number_format($cita['precio_total'] ?? 0, 2) ?></td>
                  <td>
                    <select class="form-select form-select-sm" onchange="cambiarEstatus(<?= $cita['id_cita'] ?>, this.value)">
                      <option value="pendiente" <?= $cita['estatus'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                      <option value="confirmada" <?= $cita['estatus'] === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                      <option value="en_proceso" <?= $cita['estatus'] === 'en_proceso' ? 'selected' : '' ?>>En Proceso</option>
                      <option value="completada" <?= $cita['estatus'] === 'completada' ? 'selected' : '' ?>>Completada</option>
                      <option value="cancelada" <?= $cita['estatus'] === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                      <option value="no_asistio" <?= $cita['estatus'] === 'no_asistio' ? 'selected' : '' ?>>No Asistió</option>
                    </select>
                  </td>
                  <td>
                    <div class="btn-group btn-group-sm">
                      <a href="<?= base_url('barberia/cita/' . $cita['id_cita']) ?>" class="btn btn-outline-primary" title="Ver detalles">
                        <i class="bi bi-eye"></i>
                      </a>
                      <a href="<?= base_url('barberia/editar_cita/' . $cita['id_cita']) ?>" class="btn btn-outline-info" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info text-center">
          <i class="bi bi-calendar-x fs-1 text-muted"></i>
          <h5 class="mt-3">No hay citas para mostrar</h5>
          <p class="text-muted">No se encontraron citas con los filtros seleccionados</p>
          <a href="<?= base_url('barberia/nueva_cita') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Crear primera cita
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function cambiarEstatus(id_cita, nuevo_estatus) {
  if (confirm('¿Cambiar el estado de la cita?')) {
    // Enviar petición AJAX para cambiar el estado
    fetch('<?= base_url('barberia/cambiar_estatus_cita') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        id_cita: id_cita,
        estatus: nuevo_estatus
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error al cambiar el estado');
      }
    });
  }
}
</script>