<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Mis Citas</h1>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('home') ?>" class="btn btn-primary">
          <i class="bi bi-calendar-plus me-2"></i>Agendar Nueva Cita
        </a>
      </div>
    </div>
    
    <ul class="nav nav-tabs mb-4">
      <li class="nav-item">
        <a class="nav-link <?= ($filtro ?? 'proximas') === 'proximas' ? 'active' : '' ?>" 
           href="<?= base_url('cliente/citas?filtro=proximas') ?>">
          Próximas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= ($filtro ?? '') === 'pasadas' ? 'active' : '' ?>" 
           href="<?= base_url('cliente/citas?filtro=pasadas') ?>">
          Pasadas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= ($filtro ?? '') === 'canceladas' ? 'active' : '' ?>" 
           href="<?= base_url('cliente/citas?filtro=canceladas') ?>">
          Canceladas
        </a>
      </li>
    </ul>
    
    <?php if (isset($_SESSION['mensaje'])): ?>
      <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?> alert-dismissible fade show">
        <?= $_SESSION['mensaje'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>
    
    <?php if (!empty($citas)): ?>
      <div class="row g-3">
        <?php foreach ($citas as $cita): ?>
          <div class="col-12">
            <div class="tarjeta-fondo p-4">
              <div class="row align-items-center">
                <div class="col-md-8">
                  <h5 class="mb-2"><?= e($cita['barberia_nombre']) ?></h5>
                  <p class="mb-1">
                    <i class="bi bi-scissors me-2"></i>
                    <strong><?= e($cita['servicio_nombre']) ?></strong>
                  </p>
                  <p class="mb-1">
                    <i class="bi bi-person me-2"></i>
                    Con <?= e($cita['barbero_nombre']) ?> <?= e($cita['barbero_apellido']) ?>
                  </p>
                  <p class="mb-1">
                    <i class="bi bi-calendar-event me-2"></i>
                    <?= date('l, d \de F \de Y', strtotime($cita['fecha'])) ?>
                  </p>
                  <p class="mb-1">
                    <i class="bi bi-clock me-2"></i>
                    <?= date('g:i A', strtotime($cita['hora_inicio'])) ?> - 
                    <?= date('g:i A', strtotime($cita['hora_fin'])) ?>
                  </p>
                </div>
                <div class="col-md-4 text-md-end">
                  <h4 class="mb-3">$<?= number_format($cita['precio_total'], 2) ?></h4>
                  <span class="badge bg-<?= 
                    $cita['estatus'] === 'confirmada' ? 'success' : 
                    ($cita['estatus'] === 'pendiente' ? 'warning' : 
                    ($cita['estatus'] === 'completada' ? 'primary' : 'danger')) 
                  ?> mb-3">
                    <?= ucfirst($cita['estatus']) ?>
                  </span>
                  
                  <?php if ($cita['estatus'] === 'pendiente' || $cita['estatus'] === 'confirmada'): ?>
                    <?php if (strtotime($cita['fecha'] . ' ' . $cita['hora_inicio']) > time()): ?>
                      <div>
                        <button onclick="cancelarCita(<?= $cita['id'] ?>)" class="btn btn-sm btn-danger">
                          <i class="bi bi-x-circle me-1"></i>Cancelar
                        </button>
                      </div>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="tarjeta-fondo p-5 text-center">
        <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
        <h5>No tienes citas <?= $filtro ?? 'próximas' ?></h5>
        <p class="text-muted mb-3">Explora nuestras barberías y agenda tu primera cita</p>
        <a href="<?= base_url('home') ?>" class="btn btn-primary">
          <i class="bi bi-search me-2"></i>Buscar Barberías
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
function cancelarCita(id) {
  if (confirm('¿Estás seguro de cancelar esta cita?')) {
    window.location.href = '<?= base_url('cliente/cancelar_cita/') ?>' + id;
  }
}
</script>
