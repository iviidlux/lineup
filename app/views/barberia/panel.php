<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="h3 mb-0"><?= e($barberia['nombre']) ?></h1>
          <span class="badge bg-<?= $barberia['estado_barberia'] === 'activa' ? 'success' : 'warning' ?> fs-6">
            <?= ucfirst($barberia['estado_barberia']) ?>
          </span>
        </div>
      </div>
      
      <!-- Estadísticas Rápidas -->
      <div class="col-md-3">
        <div class="tarjeta-fondo p-3 text-center">
          <div class="text-primary mb-2"><i class="bi bi-people fs-1"></i></div>
          <h4 class="mb-1"><?= $stats['total_barberos'] ?></h4>
          <small class="text-muted">Barberos</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="tarjeta-fondo p-3 text-center">
          <div class="text-success mb-2"><i class="bi bi-calendar-day fs-1"></i></div>
          <h4 class="mb-1"><?= $stats['citas_hoy'] ?></h4>
          <small class="text-muted">Citas Hoy</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="tarjeta-fondo p-3 text-center">
          <div class="text-info mb-2"><i class="bi bi-calendar-week fs-1"></i></div>
          <h4 class="mb-1"><?= $stats['citas_semana'] ?></h4>
          <small class="text-muted">Esta Semana</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="tarjeta-fondo p-3 text-center">
          <div class="text-warning mb-2"><i class="bi bi-calendar-month fs-1"></i></div>
          <h4 class="mb-1"><?= $stats['citas_mes'] ?></h4>
          <small class="text-muted">Este Mes</small>
        </div>
      </div>
      
      <div class="col-md-8">
        <div class="tarjeta-fondo p-4 mb-4">
          <h5 class="mb-3"><i class="bi bi-calendar-day me-2"></i>Citas de Hoy</h5>
          <?php if (!empty($citas_hoy)): ?>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Barbero</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($citas_hoy as $cita): ?>
                    <tr>
                      <td><?= date('g:i A', strtotime($cita['hora_inicio'])) ?></td>
                      <td><?= e($cita['cliente_nombre']) ?> <?= e($cita['cliente_apellido']) ?></td>
                      <td><?= e($cita['servicio_nombre']) ?></td>
                      <td><?= e($cita['barbero_nombre']) ?> <?= e($cita['barbero_apellido']) ?></td>
                      <td><span class="badge bg-<?= $cita['estatus'] === 'confirmada' ? 'success' : 'secondary' ?>"><?= ucfirst($cita['estatus']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="alert alert-info">
              No hay citas programadas para hoy
            </div>
          <?php endif; ?>
        </div>
        
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-people me-2"></i>Barberos del Equipo</h5>
          <?php if (!empty($barberos)): ?>
            <div class="row g-3">
              <?php foreach ($barberos as $barbero): ?>
                <div class="col-md-6">
                  <div class="d-flex align-items-center p-3 border rounded">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px">
                      <i class="bi bi-person fs-4"></i>
                    </div>
                    <div>
                      <h6 class="mb-0"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></h6>
                      <small class="text-muted"><?= e($barbero['especialidades'] ?? 'Sin especialidades') ?></small>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-warning">
              No hay barberos asignados a esta barbería
            </div>
          <?php endif; ?>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="tarjeta-fondo p-4 mb-4">
          <h5 class="mb-3">Información</h5>
          <p class="mb-2"><i class="bi bi-geo-alt me-2"></i><?= e($barberia['direccion'] ?? 'Sin dirección') ?></p>
          <p class="mb-2"><i class="bi bi-telephone me-2"></i><?= e($barberia['telefono'] ?? 'Sin teléfono') ?></p>
          <p class="mb-2"><i class="bi bi-envelope me-2"></i><?= e($barberia['email'] ?? 'Sin email') ?></p>
          <p class="mb-0">
            <i class="bi bi-clock me-2"></i>
            <?= date('g:i A', strtotime($barberia['horario_apertura'])) ?> - 
            <?= date('g:i A', strtotime($barberia['horario_cierre'])) ?>
          </p>
        </div>
        
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3">Acciones Rápidas</h5>
          <div class="d-grid gap-2">
            <a href="<?= base_url('barberia/estadisticas') ?>" class="btn btn-primary">
              <i class="bi bi-graph-up me-2"></i>Ver Estadísticas
            </a>
            <a href="<?= base_url('barberia/perfil') ?>" class="btn btn-outline-dark">
              <i class="bi bi-pencil-square me-2"></i>Editar Perfil
            </a>
            <a href="<?= base_url('barberia/citas') ?>" class="btn btn-success">
              <i class="bi bi-calendar-check me-2"></i>Ver todas las citas
            </a>
            <a href="<?= base_url('barberia/barberos') ?>" class="btn btn-info">
              <i class="bi bi-people me-2"></i>Gestionar barberos
            </a>
            <a href="<?= base_url('barberia/servicios') ?>" class="btn btn-warning">
              <i class="bi bi-scissors me-2"></i>Gestionar servicios
            </a>
            <a href="<?= base_url('barberia/imagenes') ?>" class="btn btn-secondary">
              <i class="bi bi-images me-2"></i>Galería de imágenes
            </a>
            <button class="btn btn-outline-primary" onclick="window.print()">
              <i class="bi bi-printer me-2"></i>Imprimir horario
            </button>
          </div>
        </div>
        
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3">Estado del Día</h5>
          <div class="progress mb-3">
            <div class="progress-bar" role="progressbar" 
                 style="width: <?= $stats['citas_hoy'] > 0 ? min(($stats['citas_hoy'] / 10) * 100, 100) : 0 ?>%">
              <?= $stats['citas_hoy'] ?>/10 citas
            </div>
          </div>
          <small class="text-muted">
            <i class="bi bi-clock me-1"></i>
            Próxima cita: 
            <?php if (!empty($citas_hoy)): ?>
              <?= date('g:i A', strtotime($citas_hoy[0]['hora_inicio'])) ?>
            <?php else: ?>
              Sin citas programadas
            <?php endif; ?>
          </small>
        </div>
      </div>
    </div>
  </div>
</div>
