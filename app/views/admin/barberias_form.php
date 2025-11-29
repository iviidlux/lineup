<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3"><?= isset($barberia) ? 'Editar' : 'Nueva' ?> Barbería</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/barberias') ?>" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4">
          <form method="POST" action="<?= base_url('admin/barberias_save') ?>">
            <?php if (isset($barberia)): ?>
              <input type="hidden" name="id_barberia" value="<?= e($barberia['id_barberia']) ?>">
            <?php endif; ?>
            
            <?php if (isset($errors)): ?>
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label">Nombre *</label>
              <input type="text" name="nombre" class="form-control" 
                     value="<?= e($barberia['nombre'] ?? $_POST['nombre'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Dueño / Administrador</label>
              <select name="id_dueno" class="form-select" id="selectDueno">
                <option value="">-- Sin asignar --</option>
                <?php if (!empty($barberos_disponibles)): ?>
                  <?php foreach ($barberos_disponibles as $barbero): ?>
                    <option value="<?= $barbero['id_usuario'] ?>" 
                            <?= ($barberia['id_dueno'] ?? '') == $barbero['id_usuario'] ? 'selected' : '' ?>>
                      <?= e($barbero['nombre'] . ' ' . $barbero['apellido']) ?> (<?= e($barbero['email']) ?>)
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
              <div class="form-text">El barbero que administrará esta barbería</div>
            </div>
            
            <?php if (isset($barberia) && !empty($barberia['id_dueno'])): ?>
            <div class="card border-warning mb-3">
              <div class="card-header bg-warning text-dark">
                <i class="bi bi-key me-2"></i>Cambiar Contraseña del Dueño
              </div>
              <div class="card-body">
                <p class="text-muted small mb-3">
                  <i class="bi bi-info-circle me-1"></i>
                  Deja estos campos vacíos si no deseas cambiar la contraseña.
                </p>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Nueva Contraseña</label>
                    <div class="input-group">
                      <input type="password" name="nueva_password" id="nuevaPassword" class="form-control" 
                             placeholder="Mínimo 6 caracteres" minlength="6">
                      <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('nuevaPassword')">
                        <i class="bi bi-eye"></i>
                      </button>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Confirmar Contraseña</label>
                    <div class="input-group">
                      <input type="password" name="confirmar_password" id="confirmarPassword" class="form-control" 
                             placeholder="Repetir contraseña">
                      <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmarPassword')">
                        <i class="bi bi-eye"></i>
                      </button>
                    </div>
                  </div>
                </div>
                <div id="passwordError" class="text-danger small" style="display:none;">
                  <i class="bi bi-exclamation-triangle me-1"></i>Las contraseñas no coinciden
                </div>
              </div>
            </div>
            <?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label">Dirección</label>
              <input type="text" name="direccion" class="form-control" 
                     value="<?= e($barberia['direccion'] ?? $_POST['direccion'] ?? '') ?>">
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Teléfono</label>
                <input type="tel" name="telefono" class="form-control" 
                       value="<?= e($barberia['telefono'] ?? $_POST['telefono'] ?? '') ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= e($barberia['email'] ?? $_POST['email'] ?? '') ?>">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Horario Apertura *</label>
                <input type="time" name="horario_apertura" class="form-control" 
                       value="<?= e($barberia['horario_apertura'] ?? $_POST['horario_apertura'] ?? '09:00') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Horario Cierre *</label>
                <input type="time" name="horario_cierre" class="form-control" 
                       value="<?= e($barberia['horario_cierre'] ?? $_POST['horario_cierre'] ?? '20:00') ?>" required>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Estado</label>
              <select name="estado_barberia" class="form-select">
                <option value="activa" <?= ($barberia['estado_barberia'] ?? ($_POST['estado_barberia'] ?? 'activa')) === 'activa' ? 'selected' : '' ?>>Activa</option>
                <option value="inactiva" <?= ($barberia['estado_barberia'] ?? ($_POST['estado_barberia'] ?? '')) === 'inactiva' ? 'selected' : '' ?>>Inactiva</option>
                <option value="proxima_apertura" <?= ($barberia['estado_barberia'] ?? ($_POST['estado_barberia'] ?? '')) === 'proxima_apertura' ? 'selected' : '' ?>>Próxima apertura</option>
                <option value="en_remodelacion" <?= ($barberia['estado_barberia'] ?? ($_POST['estado_barberia'] ?? '')) === 'en_remodelacion' ? 'selected' : '' ?>>En remodelación</option>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" class="form-control" rows="3"><?= e($barberia['descripcion'] ?? $_POST['descripcion'] ?? '') ?></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
              <a href="<?= base_url('admin/barberias') ?>" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary" id="btnGuardar">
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
function togglePassword(inputId) {
  const input = document.getElementById(inputId);
  const icon = input.nextElementSibling.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bi-eye');
    icon.classList.add('bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('bi-eye-slash');
    icon.classList.add('bi-eye');
  }
}

// Validar contraseñas antes de enviar
document.querySelector('form').addEventListener('submit', function(e) {
  const nueva = document.getElementById('nuevaPassword');
  const confirmar = document.getElementById('confirmarPassword');
  const errorDiv = document.getElementById('passwordError');
  
  if (nueva && confirmar) {
    if (nueva.value || confirmar.value) {
      if (nueva.value !== confirmar.value) {
        e.preventDefault();
        errorDiv.style.display = 'block';
        confirmar.classList.add('is-invalid');
        confirmar.focus();
        return false;
      }
      if (nueva.value.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres');
        nueva.focus();
        return false;
      }
    }
    errorDiv.style.display = 'none';
    confirmar.classList.remove('is-invalid');
  }
});

// Validación en tiempo real
if (document.getElementById('confirmarPassword')) {
  document.getElementById('confirmarPassword').addEventListener('input', function() {
    const nueva = document.getElementById('nuevaPassword').value;
    const confirmar = this.value;
    const errorDiv = document.getElementById('passwordError');
    
    if (confirmar && nueva !== confirmar) {
      errorDiv.style.display = 'block';
      this.classList.add('is-invalid');
    } else {
      errorDiv.style.display = 'none';
      this.classList.remove('is-invalid');
    }
  });
}
</script>
