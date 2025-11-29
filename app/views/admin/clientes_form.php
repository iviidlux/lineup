<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3"><?= isset($cliente) ? 'Editar' : 'Nuevo' ?> Cliente</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('admin/clientes') ?>" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4">
          <form method="POST" action="<?= base_url('admin/clientes_save') ?>">
            <?php if (isset($cliente)): ?>
              <input type="hidden" name="id_cliente" value="<?= e($cliente['id_cliente']) ?>">
              <input type="hidden" name="id_usuario" value="<?= e($cliente['id_usuario']) ?>">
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
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" 
                       value="<?= e($cliente['nombre'] ?? $_POST['nombre'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Apellido *</label>
                <input type="text" name="apellido" class="form-control" 
                       value="<?= e($cliente['apellido'] ?? $_POST['apellido'] ?? '') ?>" required>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= e($cliente['email'] ?? $_POST['email'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Teléfono</label>
                <input type="tel" name="telefono" class="form-control" 
                       value="<?= e($cliente['telefono'] ?? $_POST['telefono'] ?? '') ?>">
              </div>
            </div>
            
            <?php if (!isset($cliente)): ?>
            <div class="mb-3">
              <label class="form-label">Contraseña *</label>
              <input type="password" name="password" class="form-control" 
                     placeholder="Mínimo 6 caracteres" required>
              <small class="text-muted">Solo requerida para nuevos clientes</small>
            </div>
            <?php endif; ?>
            
            <div class="mb-3">
              <label class="form-label">Preferencias</label>
              <textarea name="preferencias" class="form-control" rows="2" 
                        placeholder="Ej: Prefiere citas por la mañana"><?= e($cliente['preferencias'] ?? $_POST['preferencias'] ?? '') ?></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tipo de Cabello</label>
                <select name="tipo_cabello" class="form-select">
                  <option value="">Seleccionar...</option>
                  <option value="graso" <?= ($cliente['tipo_cabello'] ?? '') === 'graso' ? 'selected' : '' ?>>Graso</option>
                  <option value="seco" <?= ($cliente['tipo_cabello'] ?? '') === 'seco' ? 'selected' : '' ?>>Seco</option>
                  <option value="mixto" <?= ($cliente['tipo_cabello'] ?? '') === 'mixto' ? 'selected' : '' ?>>Mixto</option>
                  <option value="rizado" <?= ($cliente['tipo_cabello'] ?? '') === 'rizado' ? 'selected' : '' ?>>Rizado</option>
                  <option value="liso" <?= ($cliente['tipo_cabello'] ?? '') === 'liso' ? 'selected' : '' ?>>Liso</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Estado</label>
                <select name="estado_cliente" class="form-select">
                  <option value="activo" <?= ($cliente['estado_cliente'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
                  <option value="inactivo" <?= ($cliente['estado_cliente'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Alergias</label>
              <textarea name="alergias" class="form-control" rows="2" 
                        placeholder="Ej: Alérgico a ciertos productos"><?= e($cliente['alergias'] ?? $_POST['alergias'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Notas</label>
              <textarea name="notas" class="form-control" rows="2" 
                        placeholder="Notas adicionales"><?= e($cliente['notas'] ?? $_POST['notas'] ?? '') ?></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
              <a href="<?= base_url('admin/clientes') ?>" class="btn btn-secondary">Cancelar</a>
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