<?php $viewPath = __FILE__; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><?= $barbero ? 'Editar' : 'Agregar' ?> Barbero</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('barberia/barbero_save') ?>">
                        <?php if ($barbero): ?>
                            <input type="hidden" name="id_barbero" value="<?= $barbero['id_barbero'] ?>">
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre *</label>
                                <input type="text" name="nombre" class="form-control" 
                                       value="<?= e($barbero['nombre'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Apellido *</label>
                                <input type="text" name="apellido" class="form-control" 
                                       value="<?= e($barbero['apellido'] ?? '') ?>" required>
                            </div>

                            <?php if (!$barbero): ?>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                                <small class="form-text text-muted">Para acceder al sistema</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Contraseña *</label>
                                <input type="password" name="password" class="form-control" 
                                       value="123456" required>
                                <small class="form-text text-muted">Contraseña inicial: 123456</small>
                            </div>
                            <?php endif; ?>

                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" name="telefono" class="form-control" 
                                       value="<?= e($barbero['telefono'] ?? '') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Estado</label>
                                <select name="estatus" class="form-select">
                                    <option value="activo" <?= ($barbero['estatus'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
                                    <option value="inactivo" <?= ($barbero['estatus'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Especialidades</label>
                                <textarea name="especialidades" class="form-control" rows="2" 
                                          placeholder="Ej: Fade, Corte clásico, Arreglo de barba"><?= e($barbero['especialidades'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Horario de Trabajo</label>
                                <input type="text" name="horario_trabajo" class="form-control" 
                                       value="<?= e($barbero['horario_trabajo'] ?? '') ?>"
                                       placeholder="Ej: Lunes a Viernes 9:00 AM - 6:00 PM">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Comisión (%)</label>
                                <input type="number" name="comision_porcentaje" class="form-control" 
                                       value="<?= e($barbero['comision_porcentaje'] ?? 0) ?>"
                                       min="0" max="100" step="0.01">
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Guardar
                            </button>
                            <a href="<?= base_url('barberia/barberos') ?>" class="btn btn-secondary">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
