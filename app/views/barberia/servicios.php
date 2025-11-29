<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Servicios de la Barbería</h1>
        <p class="text-muted">Administra los servicios que ofreces</p>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('barberia/servicio_form') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Agregar Servicio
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
    
    <?php if (!empty($servicios)): ?>
      <!-- Servicios por Categoría -->
      <?php 
        $servicios_por_categoria = [];
        foreach ($servicios as $servicio) {
          $categoria = $servicio['categoria'] ?? 'otros';
          $servicios_por_categoria[$categoria][] = $servicio;
        }
        
        $categorias_nombres = [
          'corte' => 'Cortes de Cabello',
          'barba' => 'Arreglo de Barba',
          'tinte' => 'Tintes y Coloración',
          'tratamiento' => 'Tratamientos',
          'diseno' => 'Diseños Especiales',
          'otros' => 'Otros Servicios'
        ];
      ?>
      
      <?php foreach ($servicios_por_categoria as $categoria => $servicios_categoria): ?>
        <div class="mb-5">
          <h4 class="mb-3 text-primary">
            <i class="bi bi-<?= $categoria === 'corte' ? 'scissors' : ($categoria === 'barba' ? 'person' : ($categoria === 'tinte' ? 'palette' : 'star')) ?> me-2"></i>
            <?= $categorias_nombres[$categoria] ?? ucfirst($categoria) ?>
          </h4>
          
          <div class="row g-4">
            <?php foreach ($servicios_categoria as $servicio): ?>
              <div class="col-md-6 col-lg-4">
                <div class="tarjeta-fondo p-4 h-100">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="mb-0"><?= e($servicio['nombre']) ?></h5>
                    <span class="badge bg-<?= $servicio['disponible'] ? 'success' : 'secondary' ?>">
                      <?= $servicio['disponible'] ? 'Disponible' : 'No disponible' ?>
                    </span>
                  </div>
                  
                  <?php if (!empty($servicio['descripcion'])): ?>
                    <p class="text-muted small mb-3"><?= e($servicio['descripcion']) ?></p>
                  <?php endif; ?>
                  
                  <div class="mb-3">
                    <div class="row text-center">
                      <div class="col">
                        <div class="text-primary">
                          <i class="bi bi-currency-dollar fs-4"></i>
                        </div>
                        <strong>$<?= number_format($servicio['precio'], 2) ?></strong>
                        <div class="small text-muted">Precio</div>
                      </div>
                      <div class="col">
                        <div class="text-info">
                          <i class="bi bi-clock fs-4"></i>
                        </div>
                        <strong><?= e($servicio['duracion']) ?> min</strong>
                        <div class="small text-muted">Duración</div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="d-grid gap-2">
                    <?php if (isset($servicio['id_barberia_servicio']) && $servicio['id_barberia_servicio']): ?>
                      <a href="<?= base_url('barberia/servicio_form/' . $servicio['id_barberia_servicio']) ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Editar Precio/Disponibilidad
                      </a>
                    <?php else: ?>
                      <a href="<?= base_url('barberia/servicio_form') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Editar Precio/Disponibilidad
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
      
      <!-- Estadísticas de Servicios -->
      <div class="row mt-5">
        <div class="col-12">
          <h5 class="mb-4">Estadísticas de Servicios</h5>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-primary mb-2"><i class="bi bi-list-check fs-2"></i></div>
            <h4><?= count($servicios) ?></h4>
            <small class="text-muted">Servicios Totales</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-success mb-2"><i class="bi bi-check-circle fs-2"></i></div>
            <h4><?= count(array_filter($servicios, fn($s) => ($s['disponible'] ?? 0))) ?></h4>
            <small class="text-muted">Disponibles</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-info mb-2"><i class="bi bi-currency-dollar fs-2"></i></div>
            <h4>$<?= count($servicios) > 0 ? number_format(array_sum(array_column($servicios, 'precio')) / count($servicios), 0) : 0 ?></h4>
            <small class="text-muted">Precio Promedio</small>
          </div>
        </div>
        <div class="col-md-3">
          <div class="tarjeta-fondo p-3 text-center">
            <div class="text-warning mb-2"><i class="bi bi-clock fs-2"></i></div>
            <h4><?= count($servicios) > 0 ? round(array_sum(array_column($servicios, 'duracion')) / count($servicios)) : 0 ?> min</h4>
            <small class="text-muted">Duración Promedio</small>
          </div>
        </div>
      </div>
      
    <?php else: ?>
      <div class="tarjeta-fondo p-5 text-center">
        <i class="bi bi-scissors fs-1 text-muted mb-3"></i>
        <h5>No hay servicios configurados</h5>
        <p class="text-muted">Agrega los servicios que ofrece tu barbería para empezar a recibir citas</p>
        <a href="<?= base_url('barberia/servicio_form') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Agregar Primer Servicio
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>