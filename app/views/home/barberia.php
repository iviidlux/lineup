<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4 mb-4">
          <?php 
          // Preparar lista de imágenes (galería + imagen principal si no hay galería)
          $todas_imagenes = [];
          if (!empty($imagenes)) {
              foreach ($imagenes as $img) {
                  $todas_imagenes[] = [
                      'src' => barberia_img($img['ruta']),
                      'titulo' => $img['titulo'] ?? '',
                      'descripcion' => $img['descripcion'] ?? ''
                  ];
              }
          } elseif (!empty($barberia['imagen'])) {
              $todas_imagenes[] = [
                  'src' => barberia_img($barberia['imagen']),
                  'titulo' => $barberia['nombre'],
                  'descripcion' => ''
              ];
          }
          ?>
          
          <?php if (count($todas_imagenes) > 1): ?>
            <!-- Carrusel de imágenes -->
            <div id="carouselBarberia" class="carousel slide mb-3" data-bs-ride="false">
              <!-- Indicadores -->
              <div class="carousel-indicators">
                <?php foreach ($todas_imagenes as $i => $img): ?>
                  <button type="button" data-bs-target="#carouselBarberia" data-bs-slide-to="<?= $i ?>" 
                          <?= $i === 0 ? 'class="active" aria-current="true"' : '' ?>
                          aria-label="Imagen <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
              </div>
              
              <!-- Slides -->
              <div class="carousel-inner rounded">
                <?php foreach ($todas_imagenes as $i => $img): ?>
                  <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                    <img src="<?= $img['src'] ?>" 
                         class="d-block w-100" 
                         alt="<?= e($img['titulo'] ?: $barberia['nombre']) ?>"
                         style="height: 350px; object-fit: cover;">
                    <?php if (!empty($img['titulo']) || !empty($img['descripcion'])): ?>
                      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <?php if (!empty($img['titulo'])): ?>
                          <h6 class="mb-1"><?= e($img['titulo']) ?></h6>
                        <?php endif; ?>
                        <?php if (!empty($img['descripcion'])): ?>
                          <p class="mb-0 small"><?= e($img['descripcion']) ?></p>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
              
              <!-- Controles -->
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselBarberia" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselBarberia" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
              </button>
            </div>
            
            <!-- Miniaturas -->
            <div class="d-flex gap-2 mb-3 overflow-auto pb-2">
              <?php foreach ($todas_imagenes as $i => $img): ?>
                <img src="<?= $img['src'] ?>" 
                     class="rounded cursor-pointer border border-2 miniatura-galeria <?= $i === 0 ? 'border-primary' : 'border-transparent' ?>" 
                     style="width: 80px; height: 60px; object-fit: cover; cursor: pointer; opacity: <?= $i === 0 ? '1' : '0.6' ?>;"
                     onclick="cambiarSlide(<?= $i ?>)"
                     data-index="<?= $i ?>"
                     alt="Miniatura <?= $i + 1 ?>">
              <?php endforeach; ?>
            </div>
            
          <?php elseif (count($todas_imagenes) === 1): ?>
            <!-- Una sola imagen -->
            <img src="<?= $todas_imagenes[0]['src'] ?>" 
                 alt="<?= e($barberia['nombre']) ?>" 
                 class="img-fluid rounded mb-3" 
                 style="max-height: 350px; width: 100%; object-fit: cover;">
          <?php endif; ?>
          
          <h1 class="h3 mb-3"><?= e($barberia['nombre']) ?></h1>
          <?php if (!empty($barberia['descripcion'])): ?>
            <p class="text-muted mb-3"><?= e($barberia['descripcion']) ?></p>
          <?php endif; ?>
          
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <p class="mb-2"><i class="bi bi-geo-alt me-2"></i><?= e($barberia['direccion'] ?? 'Sin dirección') ?></p>
              <p class="mb-2"><i class="bi bi-telephone me-2"></i><?= e($barberia['telefono'] ?? 'Sin teléfono') ?></p>
            </div>
            <div class="col-md-6">
              <p class="mb-2"><i class="bi bi-clock me-2"></i>
                <?= date('g:i A', strtotime($barberia['horario_apertura'])) ?> - 
                <?= date('g:i A', strtotime($barberia['horario_cierre'])) ?>
              </p>
              <?php if (!empty($barberia['calificacion_promedio'])): ?>
                <p class="mb-2">
                  <i class="bi bi-star-fill text-warning me-2"></i>
                  <?= number_format($barberia['calificacion_promedio'], 1) ?> 
                  <small class="text-muted">(<?= $barberia['total_calificaciones'] ?> opiniones)</small>
                </p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        
        <div class="tarjeta-fondo p-4 mb-4">
          <h5 class="mb-3"><i class="bi bi-scissors me-2"></i>Servicios Disponibles</h5>
          <?php if (!empty($servicios)): ?>
            <div class="row g-3">
              <?php foreach ($servicios as $servicio): ?>
                <div class="col-md-6">
                  <div class="border rounded p-3">
                    <div class="d-flex justify-content-between align-items-start">
                      <div>
                        <h6 class="mb-1"><?= e($servicio['nombre']) ?></h6>
                        <small class="text-muted"><?= e($servicio['duracion'] ?? '30') ?> min</small>
                        <?php if (!empty($servicio['descripcion'])): ?>
                          <p class="mb-0 mt-2 small"><?= e($servicio['descripcion']) ?></p>
                        <?php endif; ?>
                      </div>
                      <span class="badge bg-primary">$<?= number_format($servicio['precio'] ?? 0, 2) ?></span>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-info">
              No hay servicios disponibles actualmente
            </div>
          <?php endif; ?>
        </div>
        
        <div class="tarjeta-fondo p-4">
          <h5 class="mb-3"><i class="bi bi-people me-2"></i>Nuestros Barberos</h5>
          <?php if (!empty($barberos)): ?>
            <div class="row g-3">
              <?php foreach ($barberos as $barbero): ?>
                <div class="col-md-6">
                  <div class="d-flex align-items-center border rounded p-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:60px;height:60px">
                      <i class="bi bi-person fs-3"></i>
                    </div>
                    <div>
                      <h6 class="mb-0"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></h6>
                      <?php if (!empty($barbero['especialidades'])): ?>
                        <small class="text-muted"><?= e($barbero['especialidades']) ?></small>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-warning">
              No hay barberos disponibles actualmente
            </div>
          <?php endif; ?>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="tarjeta-fondo p-4 position-sticky" style="top: 20px;">
          <h5 class="mb-3">Agendar Cita</h5>
          <?php if (isLoggedIn()): ?>
            <?php 
              $user = getCurrentUser();
              $roleKey = $user['role_key'] ?? '';
            ?>
            <?php if ($roleKey === 'USER'): ?>
              <a href="<?= base_url('cliente/agendar/' . $barberia['id_barberia']) ?>" class="btn btn-primary w-100">
                <i class="bi bi-calendar-plus me-2"></i>Reservar Ahora
              </a>
            <?php else: ?>
              <div class="alert alert-warning">
                Tu cuenta no tiene permisos para agendar citas como cliente.
              </div>
            <?php endif; ?>
          <?php else: ?>
            <div class="alert alert-info">
              <a href="<?= base_url('auth/login') ?>" class="alert-link">Inicia sesión</a> o 
              <a href="<?= base_url('auth/signup') ?>" class="alert-link">regístrate</a> 
              para agendar una cita
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($imagenes) && count($imagenes) > 1): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.getElementById('carouselBarberia');
    const miniaturas = document.querySelectorAll('.miniatura-galeria');
    
    // Función para cambiar slide desde miniaturas
    window.cambiarSlide = function(index) {
        const bsCarousel = bootstrap.Carousel.getOrCreateInstance(carousel);
        bsCarousel.to(index);
    };
    
    // Actualizar miniaturas cuando cambia el slide
    carousel.addEventListener('slide.bs.carousel', function(e) {
        miniaturas.forEach((mini, i) => {
            if (i === e.to) {
                mini.classList.remove('border-transparent');
                mini.classList.add('border-primary');
                mini.style.opacity = '1';
            } else {
                mini.classList.remove('border-primary');
                mini.classList.add('border-transparent');
                mini.style.opacity = '0.6';
            }
        });
    });
});
</script>
<style>
.carousel-control-prev,
.carousel-control-next {
    width: 10%;
    background: linear-gradient(to right, rgba(0,0,0,0.3), transparent);
}
.carousel-control-next {
    background: linear-gradient(to left, rgba(0,0,0,0.3), transparent);
}
.miniatura-galeria:hover {
    opacity: 1 !important;
    transform: scale(1.05);
    transition: all 0.2s ease;
}
.border-transparent {
    border-color: transparent !important;
}
</style>
<?php endif; ?>