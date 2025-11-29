<?php $viewPath = __FILE__; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><?= $servicio ? 'Editar' : 'Agregar' ?> Servicio</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('barberia/servicio_save') ?>">
                        <?php if ($servicio): ?>
                            <input type="hidden" name="id_barberia_servicio" value="<?= $servicio['id_barberia_servicio'] ?>">
                            <input type="hidden" name="id_servicio" value="<?= $servicio['id_servicio'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Nombre del Servicio *</label>
                                <input type="text" name="nombre" class="form-control" 
                                       value="<?= e($servicio['nombre']) ?>" required>
                                <small class="form-text text-muted">Puedes personalizar el nombre para tu barbería</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="2"><?= e($servicio['descripcion'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duración (minutos) *</label>
                                <input type="number" name="duracion_minutos" class="form-control" 
                                       value="<?= $servicio['duracion'] ?? $servicio['duracion_minutos'] ?? '30' ?>" 
                                       min="5" max="300" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Precio *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="precio" class="form-control" 
                                           value="<?= e($servicio['precio']) ?>" 
                                           min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="disponible" class="form-check-input" 
                                           id="disponible" <?= ($servicio['disponible'] ?? 1) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="disponible">
                                        Servicio disponible
                                    </label>
                                </div>
                            </div>

                        <?php else: ?>
                            <?php
                            // Obtener todos los servicios disponibles
                            $servicioModel = new \App\Models\Servicio();
                            $todos_servicios = $servicioModel->getAll();
                            
                            // Obtener servicios ya agregados a esta barbería
                            $servicios_barberia = $servicioModel->getByBarberia($barberia_id);
                            $ids_agregados = array_column($servicios_barberia, 'id_servicio');
                            
                            // Filtrar servicios disponibles
                            $servicios_disponibles = array_filter($todos_servicios, function($s) use ($ids_agregados) {
                                return !in_array($s['id_servicio'], $ids_agregados);
                            });
                            ?>

                            <?php if (empty($servicios_disponibles)): ?>
                                <div class="alert alert-info">
                                    Todos los servicios disponibles ya han sido agregados a tu barbería.
                                </div>
                            <?php else: ?>
                                <div class="mb-3">
                                    <label class="form-label">Seleccionar Servicio *</label>
                                    <select name="id_servicio" class="form-select" id="select-servicio" required>
                                        <option value="">-- Seleccionar --</option>
                                        <?php foreach ($servicios_disponibles as $s): ?>
                                            <option value="<?= $s['id_servicio'] ?>" 
                                                    data-descripcion="<?= e($s['descripcion'] ?? '') ?>"
                                                    data-duracion="<?= $s['duracion_minutos'] ?? 30 ?>"
                                                    data-precio="<?= $s['precio_base'] ?? 0 ?>">
                                                <?= e($s['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div id="info-servicio" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">Descripción</label>
                                        <textarea class="form-control" id="descripcion-servicio" rows="2" readonly></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Duración</label>
                                        <input type="text" class="form-control" id="duracion-servicio" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Precio para tu barbería *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="precio" class="form-control" 
                                                   id="precio-servicio" min="0" step="0.01" required>
                                        </div>
                                        <small class="form-text text-muted">Puedes ajustar el precio según tu barbería</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($servicio || !empty($servicios_disponibles)): ?>
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Guardar
                            </button>
                            <a href="<?= base_url('barberia/servicios') ?>" class="btn btn-secondary">
                                Cancelar
                            </a>
                            <?php if ($servicio): ?>
                            <a href="<?= base_url('barberia/eliminar_servicio/' . $servicio['id_barberia_servicio']) ?>" 
                               class="btn btn-danger ms-auto"
                               onclick="return confirm('¿Estás seguro de eliminar este servicio de tu barbería?')">
                                <i class="bi bi-trash me-2"></i>Eliminar
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div class="mt-3">
                            <a href="<?= base_url('barberia/servicios') ?>" class="btn btn-secondary">
                                Volver
                            </a>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('select-servicio')?.addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    const infoDiv = document.getElementById('info-servicio');
    
    if (this.value) {
        document.getElementById('descripcion-servicio').value = option.dataset.descripcion;
        document.getElementById('duracion-servicio').value = option.dataset.duracion + ' minutos';
        document.getElementById('precio-servicio').value = option.dataset.precio;
        infoDiv.style.display = 'block';
    } else {
        infoDiv.style.display = 'none';
    }
});
</script>
