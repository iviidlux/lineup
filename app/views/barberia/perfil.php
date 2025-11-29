<?php $viewPath = __FILE__; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Editar Perfil de la Barbería</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('barberia/panel') ?>">Panel</a></li>
                    <li class="breadcrumb-item active">Editar Perfil</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url('barberia/panel') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver al Panel
        </a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>

    <form action="<?= base_url('barberia/guardar_perfil') ?>" method="POST">
        <div class="row g-4">
            <!-- Información Principal -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-shop me-2"></i>Información Principal
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre de la Barbería <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" 
                                       value="<?= e($barberia['nombre'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" name="telefono" class="form-control" 
                                       value="<?= e($barberia['telefono'] ?? '') ?>"
                                       placeholder="(999) 999-9999">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= e($barberia['email'] ?? '') ?>"
                                       placeholder="contacto@mibarberia.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Capacidad Máxima (barberos simultáneos)</label>
                                <input type="number" name="capacidad_maxima" class="form-control" 
                                       value="<?= e($barberia['capacidad_maxima'] ?? 1) ?>" min="1" max="20">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="4"
                                          placeholder="Describe tu barbería, servicios destacados, ambiente..."><?= e($barberia['descripcion'] ?? '') ?></textarea>
                                <div class="form-text">Esta descripción se mostrará en tu página pública</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-geo-alt me-2"></i>Ubicación
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="direccion" class="form-control" 
                                       value="<?= e($barberia['direccion'] ?? '') ?>"
                                       placeholder="Calle, número, colonia">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ciudad</label>
                                <input type="text" name="ciudad" class="form-control" 
                                       value="<?= e($barberia['ciudad'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Estado</label>
                                <input type="text" name="estado" class="form-control" 
                                       value="<?= e($barberia['estado'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Código Postal</label>
                                <input type="text" name="codigo_postal" class="form-control" 
                                       value="<?= e($barberia['codigo_postal'] ?? '') ?>"
                                       maxlength="10">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clock me-2"></i>Horario de Atención
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Hora de Apertura</label>
                                <input type="time" name="horario_apertura" class="form-control" 
                                       value="<?= e($barberia['horario_apertura'] ?? '09:00') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hora de Cierre</label>
                                <input type="time" name="horario_cierre" class="form-control" 
                                       value="<?= e($barberia['horario_cierre'] ?? '20:00') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Días Laborales</label>
                                <?php 
                                $dias_laborales = explode(',', $barberia['dias_laborales'] ?? 'lunes,martes,miercoles,jueves,viernes,sabado');
                                $dias_semana = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
                                ?>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($dias_semana as $dia): ?>
                                        <div class="form-check form-check-inline">
                                            <input type="checkbox" name="dias_laborales[]" 
                                                   value="<?= $dia ?>" 
                                                   class="form-check-input"
                                                   id="dia_<?= $dia ?>"
                                                   <?= in_array($dia, $dias_laborales) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="dia_<?= $dia ?>">
                                                <?= ucfirst($dia) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-toggle-on me-2"></i>Estado
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Estado de la Barbería</label>
                            <select name="estado_barberia" class="form-select">
                                <option value="activa" <?= ($barberia['estado_barberia'] ?? '') === 'activa' ? 'selected' : '' ?>>
                                    Activa (visible al público)
                                </option>
                                <option value="inactiva" <?= ($barberia['estado_barberia'] ?? '') === 'inactiva' ? 'selected' : '' ?>>
                                    Inactiva (oculta temporalmente)
                                </option>
                                <option value="mantenimiento" <?= ($barberia['estado_barberia'] ?? '') === 'mantenimiento' ? 'selected' : '' ?>>
                                    En Mantenimiento
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-image me-2"></i>Imagen Principal
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <?php if (!empty($barberia['imagen'])): ?>
                            <img src="<?= barberia_img($barberia['imagen']) ?>" 
                                 alt="<?= e($barberia['nombre']) ?>" 
                                 class="img-fluid rounded mb-3"
                                 style="max-height: 200px; object-fit: cover; width: 100%;">
                        <?php else: ?>
                            <div class="text-muted py-4">
                                <i class="bi bi-image" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="mt-2 mb-0">Sin imagen</p>
                            </div>
                        <?php endif; ?>
                        <a href="<?= base_url('barberia/imagenes') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-camera me-1"></i>Gestionar Imágenes
                        </a>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-sticky me-2"></i>Notas Internas
                        </h5>
                    </div>
                    <div class="card-body">
                        <textarea name="notas" class="form-control" rows="4"
                                  placeholder="Notas privadas sobre la barbería..."><?= e($barberia['notas'] ?? '') ?></textarea>
                        <div class="form-text">Solo visible para administradores</div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-2"></i>Guardar Cambios
                    </button>
                    <a href="<?= base_url('barberia/panel') ?>" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
