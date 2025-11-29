<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Equipo de Barberos</h1>
        <p class="text-muted">Administra el equipo de barberos de tu barbería</p>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('barberia/invitar_barbero') ?>" class="btn btn-primary">
          <i class="bi bi-person-plus me-2"></i>Invitar Barbero
        </a>
      </div>
    </div>
    
    <?php if (isset($_SESSION['mensaje'])): ?>
      <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?> alert-dismissible fade show">
        <?= $_SESSION['mensaje'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>
    
    <div class="row g-4">
      <?php if (!empty($barberos)): ?>
        <?php foreach ($barberos as $barbero): ?>
          <div class="col-md-6 col-lg-4">
            <div class="tarjeta-fondo p-4 h-100">
              <div class="text-center mb-3">
                <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                  <i class="bi bi-person fs-1"></i>
                </div>
                <h5 class="mb-1"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></h5>
                <p class="text-muted mb-2"><?= e($barbero['email']) ?></p>
                <span class="badge bg-<?= $barbero['estatus'] === 'activo' ? 'success' : 'secondary' ?>">
                  <?= ucfirst($barbero['estatus']) ?>
                </span>
              </div>
              
              <div class="mb-3">
                <h6 class="mb-2"><i class="bi bi-scissors me-1"></i> Especialidades</h6>
                <p class="small text-muted mb-0">
                  <?= e($barbero['especialidades'] ?? 'Sin especialidades definidas') ?>
                </p>
              </div>
              
              <div class="mb-3">
                <h6 class="mb-2"><i class="bi bi-clock me-1"></i> Horario</h6>
                <p class="small text-muted mb-0">
                  <?php if (isset($barbero['horario_inicio']) && isset($barbero['horario_fin']) && $barbero['horario_inicio'] && $barbero['horario_fin']): ?>
                    <?= date('g:i A', strtotime($barbero['horario_inicio'])) ?> - 
                    <?= date('g:i A', strtotime($barbero['horario_fin'])) ?>
                  <?php else: ?>
                    Sin horario definido
                  <?php endif; ?>
                </p>
              </div>
              
              <div class="mb-3">
                <h6 class="mb-2"><i class="bi bi-star me-1"></i> Experiencia</h6>
                <p class="small text-muted mb-0">
                  <?= isset($barbero['anos_experiencia']) ? e($barbero['anos_experiencia']) : '0' ?> años de experiencia
                </p>
              </div>
              
              <?php if (!empty($barbero['telefono'])): ?>
                <div class="mb-3">
                  <h6 class="mb-2"><i class="bi bi-telephone me-1"></i> Contacto</h6>
                  <p class="small text-muted mb-0"><?= e($barbero['telefono']) ?></p>
                </div>
              <?php endif; ?>
              
              <div class="d-grid gap-2">
                <a href="<?= base_url('barberia/perfil_barbero/' . $barbero['id_barbero']) ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-person-gear me-1"></i> Ver Perfil
                </a>
                <a href="<?= base_url('barberia/horario_barbero/' . $barbero['id_barbero']) ?>" class="btn btn-outline-info btn-sm">
                  <i class="bi bi-calendar-week me-1"></i> Gestionar Horario
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="tarjeta-fondo p-5 text-center">
            <i class="bi bi-people fs-1 text-muted mb-3"></i>
            <h5>No hay barberos en el equipo</h5>
            <p class="text-muted">Invita barberos para que se unan a tu equipo</p>
            <a href="<?= base_url('barberia/invitar_barbero') ?>" class="btn btn-primary">
              <i class="bi bi-person-plus me-2"></i>Invitar Primer Barbero
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>
    
    <!-- Estadísticas del Equipo -->
    <?php if (!empty($barberos)): ?>
      <div class="row mt-5">
        <div class="col-12">
          <h5 class="mb-4">Estadísticas del Equipo</h5>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-success mb-2"><i class="bi bi-people fs-2"></i></div>
            <h4><?= count(array_filter($barberos, fn($b) => ($b['estatus'] ?? '') === 'activo')) ?></h4>
            <small class="text-muted">Barberos Activos</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-info mb-2"><i class="bi bi-star fs-2"></i></div>
            <?php 
            $calificaciones = array_column($barberos, 'calificacion_promedio');
            $suma_calificaciones = array_sum(array_map(function($c) { return $c ?? 0; }, $calificaciones));
            $promedio = count($barberos) > 0 ? round($suma_calificaciones / count($barberos), 1) : 0;
            ?>
            <h4><?= $promedio ?></h4>
            <small class="text-muted">Calificación Promedio</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-warning mb-2"><i class="bi bi-scissors fs-2"></i></div>
            <?php 
            $servicios_totales = array_column($barberos, 'total_servicios');
            $suma_servicios = array_sum(array_map(function($s) { return $s ?? 0; }, $servicios_totales));
            ?>
            <h4><?= $suma_servicios ?></h4>
            <small class="text-muted">Servicios Totales</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-primary mb-2"><i class="bi bi-award fs-2"></i></div>
            <?php 
            $experiencias = array_column($barberos, 'anos_experiencia');
            $suma_experiencias = array_sum(array_map(function($e) { return $e ?? 0; }, $experiencias));
            $promedio_exp = count($barberos) > 0 ? round($suma_experiencias / count($barberos), 1) : 0;
            ?>
            <h4><?= $promedio_exp ?></h4>
            <small class="text-muted">Años Promedio Exp.</small>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>