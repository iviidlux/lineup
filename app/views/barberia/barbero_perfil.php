<?php $viewPath = __FILE__; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Perfil de Barbero</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('barberia/panel') ?>">Panel</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('barberia/barberos') ?>">Barberos</a></li>
                    <li class="breadcrumb-item active">Perfil</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url('barberia/barbero_form/' . $barbero['id_barbero']) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Editar Perfil
        </a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?? 'info' ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Información Personal -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 120px; height: 120px; font-size: 3rem;">
                        <?= strtoupper(substr($barbero['nombre'], 0, 1)) ?>
                    </div>
                    <h4 class="mb-1"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></h4>
                    <p class="text-muted mb-3"><?= e($barbero['email']) ?></p>
                    <span class="badge bg-<?= $barbero['estatus'] === 'activo' ? 'success' : 'secondary' ?> fs-6">
                        <?= ucfirst($barbero['estatus']) ?>
                    </span>

                    <hr class="my-4">

                    <div class="text-start">
                        <h6 class="text-muted mb-3">Información de Contacto</h6>
                        <p class="mb-2">
                            <i class="bi bi-telephone me-2"></i>
                            <?= e($barbero['telefono'] ?? 'No especificado') ?>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-envelope me-2"></i>
                            <?= e($barbero['email']) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detalles Profesionales -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-star me-2"></i>Información Profesional</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Especialidades</label>
                            <p class="mb-0"><?= e($barbero['especialidades'] ?? 'No especificadas') ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Horario de Trabajo</label>
                            <p class="mb-0"><?= e($barbero['horario_trabajo'] ?? 'No especificado') ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Comisión</label>
                            <p class="mb-0"><?= e($barbero['comision_porcentaje'] ?? 0) ?>%</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Años de Experiencia</label>
                            <p class="mb-0">
                                <?php 
                                $fecha_registro = new DateTime($barbero['fecha_registro'] ?? 'now');
                                $ahora = new DateTime();
                                $experiencia = $fecha_registro->diff($ahora);
                                echo $experiencia->y > 0 ? $experiencia->y . ' años' : $experiencia->m . ' meses';
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Estadísticas</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h3 class="text-primary mb-0"><?= $stats['total_citas'] ?? 0 ?></h3>
                                <small class="text-muted">Citas Totales</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h3 class="text-success mb-0"><?= $stats['citas_mes'] ?? 0 ?></h3>
                                <small class="text-muted">Este Mes</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h3 class="text-info mb-0"><?= $stats['citas_completadas'] ?? 0 ?></h3>
                                <small class="text-muted">Completadas</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h3 class="text-warning mb-0">
                                    <?= $stats['total_citas'] > 0 ? round(($stats['citas_completadas'] / $stats['total_citas']) * 100) : 0 ?>%
                                </h3>
                                <small class="text-muted">Tasa Éxito</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Próximas Citas -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Próximas Citas</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($proximas_citas)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Cliente</th>
                                        <th>Servicio</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($proximas_citas, 0, 5) as $cita): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($cita['fecha'])) ?></td>
                                            <td><?= date('g:i A', strtotime($cita['hora_inicio'])) ?></td>
                                            <td><?= e($cita['cliente_nombre']) ?></td>
                                            <td><?= e($cita['servicio_nombre']) ?></td>
                                            <td><span class="badge bg-info"><?= ucfirst($cita['estatus']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No hay citas programadas</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
