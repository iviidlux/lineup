<?php $viewPath = __FILE__; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Gestionar Horario</h1>
            <p class="text-muted mb-0"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></p>
        </div>
        <a href="<?= base_url('barberia/barberos') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= base_url('barberia/guardar_horario') ?>">
                <input type="hidden" name="id_barbero" value="<?= $barbero['id_barbero'] ?>">

                <h5 class="mb-3"><i class="bi bi-clock me-2"></i>Horario de Trabajo</h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Hora de Inicio</label>
                        <input type="time" name="horario_inicio" class="form-control" 
                               value="<?= e($barbero['horario_inicio'] ?? '09:00') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hora de Fin</label>
                        <input type="time" name="horario_fin" class="form-control" 
                               value="<?= e($barbero['horario_fin'] ?? '18:00') ?>">
                    </div>
                </div>

                <h5 class="mb-3"><i class="bi bi-calendar-week me-2"></i>Días de Trabajo</h5>

                <div class="row g-3 mb-4">
                    <?php
                    $dias = [
                        'lunes' => 'Lunes',
                        'martes' => 'Martes',
                        'miercoles' => 'Miércoles',
                        'jueves' => 'Jueves',
                        'viernes' => 'Viernes',
                        'sabado' => 'Sábado',
                        'domingo' => 'Domingo'
                    ];
                    
                    $dias_trabajo = explode(',', $barbero['dias_trabajo'] ?? 'lunes,martes,miercoles,jueves,viernes,sabado');
                    ?>

                    <?php foreach ($dias as $key => $nombre): ?>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" name="dias_trabajo[]" value="<?= $key ?>" 
                                       class="form-check-input" id="dia_<?= $key ?>"
                                       <?= in_array($key, $dias_trabajo) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="dia_<?= $key ?>">
                                    <?= $nombre ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h5 class="mb-3"><i class="bi bi-calendar-x me-2"></i>Horarios Especiales / Días Libres</h5>

                <div class="mb-3">
                    <label class="form-label">Descripción de Horarios Especiales</label>
                    <textarea name="horario_trabajo" class="form-control" rows="3" 
                              placeholder="Ej: Vacaciones del 20-25 de diciembre, No disponible martes 15"><?= e($barbero['horario_trabajo'] ?? '') ?></textarea>
                    <small class="form-text text-muted">Opcional: Anota aquí días específicos no disponibles o cambios en el horario</small>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Guardar Horario
                    </button>
                    <a href="<?= base_url('barberia/barberos') ?>" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Calendario Visual (Opcional) -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Vista Semanal</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Lunes</th>
                            <th>Martes</th>
                            <th>Miércoles</th>
                            <th>Jueves</th>
                            <th>Viernes</th>
                            <th>Sábado</th>
                            <th>Domingo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($dias as $key => $nombre): ?>
                                <td class="<?= in_array($key, $dias_trabajo) ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' ?>">
                                    <?php if (in_array($key, $dias_trabajo)): ?>
                                        <i class="bi bi-check-circle text-success fs-4"></i>
                                        <div class="small mt-2">
                                            <?= e($barbero['horario_inicio'] ?? '09:00') ?> - <?= e($barbero['horario_fin'] ?? '18:00') ?>
                                        </div>
                                    <?php else: ?>
                                        <i class="bi bi-x-circle text-danger fs-4"></i>
                                        <div class="small mt-2">No disponible</div>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
