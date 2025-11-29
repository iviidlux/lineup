<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-12">
        <h1 class="h3 mb-4">Mi Panel</h1>
      </div>
      
      <div class="col-md-4">
        <div class="tarjeta-fondo p-4">
                    <div class="d-flex align-items-center mb-3">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
              <i class="bi bi-person fs-2"></i>
            </div>
            <div>
              <?php $user = getCurrentUser(); ?>
              <h5 class="mb-0"><?= e($user['nombre']) ?> <?= e($user['apellido']) ?></h5>
              <p class="text-muted small mb-0"><?= e($user['email']) ?></p>
            </div>
          </div>
          <hr>
          <div class="d-grid gap-2">
            <a href="<?= base_url('cliente/citas') ?>" class="btn btn-outline-primary">
              <i class="bi bi-calendar-check me-2"></i>Mis Citas
            </a>
            <a href="<?= base_url() ?>" class="btn btn-outline-dark">
              <i class="bi bi-search me-2"></i>Buscar Barberías
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-md-8">
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3">Próximas Citas</h5>
          <?php if (!empty($citas)): ?>
            <div class="list-group">
              <?php foreach (array_slice($citas, 0, 5) as $cita): ?>
                <div class="list-group-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <h6 class="mb-1"><?= e($cita['servicio_nombre']) ?></h6>
                      <p class="mb-1 small text-muted">
                        <i class="bi bi-building me-1"></i><?= e($cita['barberia_nombre']) ?>
                      </p>
                      <p class="mb-1 small">
                        <i class="bi bi-calendar me-1"></i><?= date('d/m/Y', strtotime($cita['fecha_cita'])) ?>
                        <i class="bi bi-clock ms-2 me-1"></i><?= date('g:i A', strtotime($cita['hora_inicio'])) ?>
                      </p>
                      <p class="mb-0 small text-muted">
                        <i class="bi bi-person me-1"></i>Barbero: <?= e($cita['barbero_nombre']) ?> <?= e($cita['barbero_apellido']) ?>
                      </p>
                    </div>
                    <span class="badge bg-<?= $cita['estatus'] === 'confirmada' ? 'success' : 'secondary' ?>">
                      <?= ucfirst($cita['estatus']) ?>
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <a href="<?= base_url('cliente/citas') ?>" class="btn btn-sm btn-link mt-2">Ver todas mis citas →</a>
          <?php else: ?>
            <div class="alert alert-info">
              <p class="mb-2"><i class="bi bi-info-circle me-2"></i>No tienes citas agendadas</p>
              <a href="<?= base_url() ?>" class="btn btn-sm btn-primary">Agendar una cita</a>
            </div>
          <?php endif; ?>
        </div>
        
        <?php if (!empty($cliente)): ?>
          <div class="tarjeta-fondo p-4 mt-4">
            <h5 class="mb-3">Estadísticas</h5>
            <div class="row text-center">
              <div class="col-6">
                <div class="p-3">
                  <h3 class="text-primary mb-0"><?= $cliente['total_visitas'] ?></h3>
                  <small class="text-muted">Visitas totales</small>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3">
                  <h3 class="text-success mb-0"><?= $cliente['cliente_frecuente'] ? 'Sí' : 'No' ?></h3>
                  <small class="text-muted">Cliente frecuente</small>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
