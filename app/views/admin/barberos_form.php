<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3"><?= isset($barbero) ? 'Editar' : 'Nuevo' ?> Barbero</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/barberos') ?>" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4">
          <form method="POST" action="<?= base_url('admin/barberos_save') ?>">
            <?php if (isset($barbero)): ?>
              <input type="hidden" name="id_barbero" value="<?= e($barbero['id_barbero']) ?>">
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
            
            <!-- Información Personal -->
            <h5 class="mb-3">Información Personal</h5>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" 
                       value="<?= e($barbero['nombre'] ?? $_POST['nombre'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Apellido *</label>
                <input type="text" name="apellido" class="form-control" 
                       value="<?= e($barbero['apellido'] ?? $_POST['apellido'] ?? '') ?>" required>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= e($barbero['email'] ?? $_POST['email'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Teléfono</label>
                <input type="tel" name="telefono" class="form-control" 
                       value="<?= e($barbero['telefono'] ?? $_POST['telefono'] ?? '') ?>">
              </div>
            </div>
            
            <?php if (!isset($barbero)): ?>
            <div class="mb-3">
              <label class="form-label">Contraseña *</label>
              <input type="password" name="password" class="form-control" 
                     placeholder="Mínimo 6 caracteres" required>
              <small class="text-muted">Solo requerida para nuevos barberos</small>
            </div>
            <?php endif; ?>
            
            <hr class="my-4">
            
            <!-- Información Laboral -->
            <h5 class="mb-3">Información Laboral</h5>
            <div class="mb-3">
              <label class="form-label">Barbería *</label>
              <select name="id_barberia" class="form-select" required>
                <option value="">Selecciona una barbería</option>
                <?php foreach ($barberias as $b): ?>
                  <option value="<?= e($b['id_barberia']) ?>" 
                          <?= (isset($barbero) && $barbero['id_barberia'] == $b['id_barberia']) ? 'selected' : '' ?>>
                    <?= e($b['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Especialidades</label>
              <input type="text" name="especialidades" class="form-control" 
                     value="<?= e($barbero['especialidades'] ?? $_POST['especialidades'] ?? '') ?>"
                     placeholder="Ej: Cortes clásicos, Degradados, Barba">
              <small class="text-muted">Separa por comas</small>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Años de Experiencia</label>
                <input type="number" name="anos_experiencia" class="form-control" min="0"
                       value="<?= e($barbero['anos_experiencia'] ?? $_POST['anos_experiencia'] ?? 0) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Estado</label>
                <select name="estatus" class="form-select">
                  <option value="activo" <?= ($barbero['estatus'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
                  <option value="inactivo" <?= ($barbero['estatus'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Horario Inicio</label>
                <input type="time" name="horario_inicio" class="form-control"
                       value="<?= e($barbero['horario_inicio'] ?? $_POST['horario_inicio'] ?? '09:00') ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Horario Fin</label>
                <input type="time" name="horario_fin" class="form-control"
                       value="<?= e($barbero['horario_fin'] ?? $_POST['horario_fin'] ?? '18:00') ?>">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Notas</label>
              <textarea name="notas" class="form-control" rows="3"><?= e($barbero['notas'] ?? $_POST['notas'] ?? '') ?></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
              <a href="<?= base_url('admin/barberos') ?>" class="btn btn-secondary">Cancelar</a>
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