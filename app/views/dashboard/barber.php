<?php $viewPath = __FILE__; ?>
<div class="container py-4">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-1">Panel — Administrador de Barbería</h3>
        <p class="text-muted mb-0">Gestiona: <b><?= e($_SESSION['user']['barbershop_name'] ?? '—') ?></b></p>
      </div>
      <a href="<?= base_url('barberia/panel') ?>" class="btn btn-primary">
        <i class="bi bi-speedometer2 me-2"></i>Ir al Panel Completo
      </a>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100 border-primary">
          <div class="card-body text-center">
            <i class="bi bi-calendar-check text-primary" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Gestionar Citas</h5>
            <p class="text-muted small">Ver y administrar todas las citas de tu barbería</p>
            <a href="<?= base_url('barberia/citas') ?>" class="btn btn-outline-primary">
              <i class="bi bi-arrow-right-circle me-1"></i>Acceder
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-success">
          <div class="card-body text-center">
            <i class="bi bi-people text-success" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Barberos</h5>
            <p class="text-muted small">Administra el equipo de barberos</p>
            <a href="<?= base_url('barberia/barberos') ?>" class="btn btn-outline-success">
              <i class="bi bi-arrow-right-circle me-1"></i>Acceder
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-info">
          <div class="card-body text-center">
            <i class="bi bi-scissors text-info" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Servicios</h5>
            <p class="text-muted small">Configura los servicios que ofreces</p>
            <a href="<?= base_url('barberia/servicios') ?>" class="btn btn-outline-info">
              <i class="bi bi-arrow-right-circle me-1"></i>Acceder
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-warning">
          <div class="card-body text-center">
            <i class="bi bi-images text-warning" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Galería</h5>
            <p class="text-muted small">Sube y gestiona imágenes de tu barbería</p>
            <a href="<?= base_url('barberia/imagenes') ?>" class="btn btn-outline-warning">
              <i class="bi bi-arrow-right-circle me-1"></i>Acceder
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-secondary">
          <div class="card-body text-center">
            <i class="bi bi-gear text-secondary" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Configuración</h5>
            <p class="text-muted small">Información y horarios de la barbería</p>
            <a href="<?= base_url('barberia/panel') ?>" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-right-circle me-1"></i>Acceder
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-danger">
          <div class="card-body text-center">
            <i class="bi bi-graph-up text-danger" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Estadísticas</h5>
            <p class="text-muted small">Consulta las métricas de tu barbería</p>
            <a href="<?= base_url('barberia/panel') ?>" class="btn btn-outline-danger">
              <i class="bi bi-arrow-right-circle me-1"></i>Ver Stats
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
