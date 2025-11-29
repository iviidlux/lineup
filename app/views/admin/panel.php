<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <h1 class="h3 mb-4">Panel de Administración</h1>
    
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="tarjeta-fondo p-4 text-center">
          <i class="bi bi-building fs-1 text-primary"></i>
          <h3 class="mt-2"><?= $stats['total_barberias'] ?></h3>
          <p class="text-muted mb-0">Barberías</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="tarjeta-fondo p-4 text-center">
          <i class="bi bi-people fs-1 text-success"></i>
          <h3 class="mt-2"><?= $stats['total_barberos'] ?></h3>
          <p class="text-muted mb-0">Barberos</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="tarjeta-fondo p-4 text-center">
          <i class="bi bi-person-check fs-1 text-info"></i>
          <h3 class="mt-2"><?= $stats['total_clientes'] ?></h3>
          <p class="text-muted mb-0">Clientes</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="tarjeta-fondo p-4 text-center">
          <i class="bi bi-calendar-check fs-1 text-warning"></i>
          <h3 class="mt-2"><?= $stats['citas_hoy'] ?></h3>
          <p class="text-muted mb-0">Citas Hoy</p>
        </div>
      </div>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6">
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-building me-2"></i>Gestionar Barberías</h5>
          <p class="text-muted">Administra todas las barberías registradas en el sistema</p>
          <a href="<?= base_url('admin/barberias') ?>" class="btn btn-primary">Ir a Barberías</a>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-people me-2"></i>Gestionar Barberos</h5>
          <p class="text-muted">Administra los barberos y sus asignaciones</p>
          <a href="<?= base_url('admin/barberos') ?>" class="btn btn-success">Ir a Barberos</a>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-person-check me-2"></i>Gestionar Clientes</h5>
          <p class="text-muted">Administra los clientes registrados</p>
          <a href="<?= base_url('admin/clientes') ?>" class="btn btn-info">Ir a Clientes</a>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-calendar-check me-2"></i>Gestionar Citas</h5>
          <p class="text-muted">Administra todas las citas del sistema</p>
          <a href="<?= base_url('admin/citas') ?>" class="btn btn-warning">Ir a Citas</a>
        </div>
      </div>
      
      <div class="col-12">
        <div class="tarjeta-fondo p-4 border-start border-4 border-primary">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h5 class="mb-2"><i class="bi bi-graph-up me-2"></i>Estadísticas y Reportes</h5>
              <p class="text-muted mb-0">Visualiza gráficas de ingresos, servicios, barberías y más</p>
            </div>
            <a href="<?= base_url('admin/estadisticas') ?>" class="btn btn-primary btn-lg">
              <i class="bi bi-bar-chart-line me-2"></i>Ver Estadísticas
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
