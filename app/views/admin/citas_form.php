<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3"><?= isset($cita) ? 'Editar' : 'Nueva' ?> Cita</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/citas') ?>" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4">
          <form method="POST" action="<?= base_url('admin/citas_save') ?>" id="citaForm">
            <?php if (isset($cita)): ?>
              <input type="hidden" name="id_cita" value="<?= e($cita['id_cita']) ?>">
            <?php endif; ?>
            
            <?php if (isset($errors)): ?>
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
            
            <!-- Cliente -->
            <div class="mb-3">
              <label class="form-label">Cliente *</label>
              <select name="id_cliente" class="form-select" required>
                <option value="">Selecciona un cliente</option>
                <?php foreach ($clientes as $c): ?>
                  <option value="<?= e($c['id_cliente']) ?>" 
                          <?= (isset($cita) && $cita['id_cliente'] == $c['id_cliente']) ? 'selected' : '' ?>>
                    <?= e($c['nombre']) ?> <?= e($c['apellido']) ?> - <?= e($c['email']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <!-- Barbería -->
            <div class="mb-3">
              <label class="form-label">Barbería *</label>
              <select name="id_barberia" class="form-select" id="selectBarberia" required>
                <option value="">Selecciona una barbería</option>
                <?php foreach ($barberias as $b): ?>
                  <option value="<?= e($b['id_barberia']) ?>" 
                          <?= (isset($cita) && $cita['id_barberia'] == $b['id_barberia']) ? 'selected' : '' ?>>
                    <?= e($b['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <!-- Barbero (se carga dinámicamente según barbería) -->
            <div class="mb-3">
              <label class="form-label">Barbero *</label>
              <select name="id_barbero" class="form-select" id="selectBarbero" required>
                <option value="">Primero selecciona una barbería</option>
              </select>
            </div>
            
            <!-- Servicio (se carga dinámicamente según barbería) -->
            <div class="mb-3">
              <label class="form-label">Servicio *</label>
              <select name="id_servicio" class="form-select" id="selectServicio" required>
                <option value="">Primero selecciona una barbería</option>
              </select>
            </div>
            
            <!-- Fecha y Hora -->
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Fecha *</label>
                <input type="date" name="fecha_cita" class="form-control" 
                       value="<?= e($cita['fecha'] ?? $_POST['fecha_cita'] ?? date('Y-m-d')) ?>" 
                       min="<?= date('Y-m-d') ?>" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Hora Inicio *</label>
                <input type="time" name="hora_inicio" class="form-control" 
                       value="<?= e($cita['hora_inicio'] ?? $_POST['hora_inicio'] ?? '10:00') ?>" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Hora Fin *</label>
                <input type="time" name="hora_fin" class="form-control" 
                       value="<?= e($cita['hora_fin'] ?? $_POST['hora_fin'] ?? '10:30') ?>" required>
              </div>
            </div>
            
            <!-- Precio y Estado -->
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Precio</label>
                <input type="number" name="precio_final" class="form-control" step="0.01" min="0"
                       value="<?= e($cita['precio_total'] ?? $_POST['precio_final'] ?? '') ?>"
                       placeholder="Se calculará del servicio">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Estado</label>
                <select name="estatus" class="form-select">
                  <option value="pendiente" <?= ($cita['estatus'] ?? 'pendiente') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                  <option value="confirmada" <?= ($cita['estatus'] ?? '') === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                  <option value="en_proceso" <?= ($cita['estatus'] ?? '') === 'en_proceso' ? 'selected' : '' ?>>En Proceso</option>
                  <option value="completada" <?= ($cita['estatus'] ?? '') === 'completada' ? 'selected' : '' ?>>Completada</option>
                  <option value="cancelada" <?= ($cita['estatus'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                  <option value="no_asistio" <?= ($cita['estatus'] ?? '') === 'no_asistio' ? 'selected' : '' ?>>No Asistió</option>
                </select>
              </div>
            </div>
            
            <!-- Notas -->
            <div class="mb-3">
              <label class="form-label">Notas</label>
              <textarea name="notas" class="form-control" rows="3"><?= e($cita['notas'] ?? $_POST['notas'] ?? '') ?></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
              <a href="<?= base_url('admin/citas') ?>" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>Guardar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Cargar barberos y servicios cuando se selecciona una barbería
document.getElementById('selectBarberia').addEventListener('change', function() {
  const barberiaId = this.value;
  const selectBarbero = document.getElementById('selectBarbero');
  const selectServicio = document.getElementById('selectServicio');
  
  if (!barberiaId) {
    selectBarbero.innerHTML = '<option value="">Primero selecciona una barbería</option>';
    selectServicio.innerHTML = '<option value="">Primero selecciona una barbería</option>';
    return;
  }
  
  // Cargar barberos (requiere endpoint AJAX - implementar en el controlador)
  fetch('<?= base_url('admin/get_barberos_by_barberia/') ?>' + barberiaId)
    .then(r => r.json())
    .then(data => {
      selectBarbero.innerHTML = '<option value="">Selecciona un barbero</option>';
      data.forEach(b => {
        selectBarbero.innerHTML += `<option value="${b.id_barbero}">${b.nombre} ${b.apellido}</option>`;
      });
    });
  
  // Cargar servicios
  fetch('<?= base_url('admin/get_servicios_by_barberia/') ?>' + barberiaId)
    .then(r => r.json())
    .then(data => {
      selectServicio.innerHTML = '<option value="">Selecciona un servicio</option>';
      data.forEach(s => {
        selectServicio.innerHTML += `<option value="${s.id_servicio}">${s.nombre} - $${s.precio}</option>`;
      });
    });
});
</script>