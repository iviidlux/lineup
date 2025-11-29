<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container">
    <div class="row mb-4">
      <div class="col">
        <h1 class="h3">Agendar Cita</h1>
        <p class="text-muted">Reserva tu cita en <?= e($barberia['nombre']) ?></p>
      </div>
      <div class="col-auto">
        <a href="<?= base_url('home/barberia/' . $barberia['id_barberia']) ?>" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-2"></i>Volver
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
    
    <div class="row">
      <div class="col-lg-8">
        <div class="tarjeta-fondo p-4">
          <form method="POST" action="<?= base_url('cliente/guardar_cita') ?>" id="formAgendarCita">
            <input type="hidden" name="id_barberia" value="<?= e($barberia['id_barberia']) ?>">
            
            <!-- Seleccionar Servicio -->
            <div class="mb-4">
              <h5 class="mb-3"><i class="bi bi-scissors me-2"></i>1. Selecciona un Servicio</h5>
              
              <?php if (!empty($servicios)): ?>
                <div class="row g-3">
                  <?php foreach ($servicios as $servicio): ?>
                    <div class="col-md-6">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="id_servicio" 
                               id="servicio<?= $servicio['id_servicio'] ?>" 
                               value="<?= $servicio['id_servicio'] ?>"
                               data-duracion="<?= $servicio['duracion'] ?>"
                               data-precio="<?= $servicio['precio'] ?>"
                               required>
                        <label class="form-check-label w-100" for="servicio<?= $servicio['id_servicio'] ?>">
                          <div class="border rounded p-3">
                            <div class="d-flex justify-content-between align-items-start">
                              <div>
                                <h6 class="mb-1"><?= e($servicio['nombre']) ?></h6>
                                <small class="text-muted"><?= e($servicio['duracion']) ?> minutos</small>
                              </div>
                              <span class="badge bg-primary">$<?= number_format($servicio['precio'], 2) ?></span>
                            </div>
                            <?php if (!empty($servicio['descripcion'])): ?>
                              <p class="mb-0 mt-2 small text-muted"><?= e($servicio['descripcion']) ?></p>
                            <?php endif; ?>
                          </div>
                        </label>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="alert alert-warning">
                  No hay servicios disponibles en esta barbería actualmente.
                </div>
              <?php endif; ?>
            </div>
            
            <!-- Seleccionar Barbero -->
            <div class="mb-4">
              <h5 class="mb-3"><i class="bi bi-person me-2"></i>2. Selecciona tu Barbero</h5>
              
              <?php if (!empty($barberos)): ?>
                <div class="row g-3">
                  <?php foreach ($barberos as $barbero): ?>
                    <div class="col-md-6">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="id_barbero" 
                               id="barbero<?= $barbero['id_barbero'] ?>" 
                               value="<?= $barbero['id_barbero'] ?>"
                               required>
                        <label class="form-check-label w-100" for="barbero<?= $barbero['id_barbero'] ?>">
                          <div class="border rounded p-3">
                            <div class="d-flex align-items-center">
                              <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px">
                                <i class="bi bi-person fs-4"></i>
                              </div>
                              <div>
                                <h6 class="mb-0"><?= e($barbero['nombre']) ?> <?= e($barbero['apellido']) ?></h6>
                                <?php if (!empty($barbero['especialidades'])): ?>
                                  <small class="text-muted"><?= e($barbero['especialidades']) ?></small>
                                <?php endif; ?>
                                <?php if (!empty($barbero['anos_experiencia'])): ?>
                                  <br><small class="text-muted"><?= e($barbero['anos_experiencia']) ?> años de experiencia</small>
                                <?php endif; ?>
                              </div>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="alert alert-warning">
                  No hay barberos disponibles en esta barbería actualmente.
                </div>
              <?php endif; ?>
            </div>
            
            <!-- Fecha y Hora -->
            <div class="mb-4">
              <h5 class="mb-3"><i class="bi bi-calendar me-2"></i>3. Selecciona Fecha y Hora</h5>
              
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Fecha de la Cita *</label>
                  <input type="date" name="fecha_cita" class="form-control" 
                         min="<?= date('Y-m-d') ?>" 
                         max="<?= date('Y-m-d', strtotime('+30 days')) ?>"
                         required>
                  <small class="text-muted">Puedes agendar hasta 30 días adelante</small>
                </div>
                
                <div class="col-md-6">
                  <label class="form-label">Hora de Inicio *</label>
                  <select name="hora_inicio" class="form-select" required>
                    <option value="">Selecciona una hora</option>
                    <?php 
                      $apertura = strtotime($barberia['horario_apertura']);
                      $cierre = strtotime($barberia['horario_cierre']);
                      for ($hora = $apertura; $hora < $cierre; $hora += 1800): // intervalos de 30 min
                    ?>
                      <option value="<?= date('H:i', $hora) ?>"><?= date('g:i A', $hora) ?></option>
                    <?php endfor; ?>
                  </select>
                  <small class="text-muted">
                    Horario: <?= date('g:i A', strtotime($barberia['horario_apertura'])) ?> - 
                    <?= date('g:i A', strtotime($barberia['horario_cierre'])) ?>
                  </small>
                </div>
              </div>
            </div>
            
            <!-- Notas Adicionales -->
            <div class="mb-4">
              <h5 class="mb-3"><i class="bi bi-chat-left-text me-2"></i>4. Notas Adicionales (Opcional)</h5>
              <textarea name="notas" class="form-control" rows="3" 
                        placeholder="¿Alguna preferencia o instrucción especial para el barbero?"></textarea>
            </div>
            
            <?php if (!empty($servicios) && !empty($barberos)): ?>
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                  <i class="bi bi-calendar-check me-2"></i>Confirmar Reserva
                </button>
                <a href="<?= base_url('home/barberia/' . $barberia['id_barberia']) ?>" class="btn btn-outline-secondary">
                  Cancelar
                </a>
              </div>
            <?php endif; ?>
          </form>
        </div>
      </div>
      
      <!-- Resumen de la Reserva -->
      <div class="col-lg-4">
        <div class="tarjeta-fondo p-4 position-sticky" style="top: 20px;">
          <h5 class="mb-3">Resumen de tu Cita</h5>
          
          <div class="mb-3">
            <strong class="d-block mb-2"><i class="bi bi-shop me-2"></i>Barbería</strong>
            <p class="mb-1"><?= e($barberia['nombre']) ?></p>
            <small class="text-muted"><?= e($barberia['direccion'] ?? '') ?></small>
          </div>
          
          <hr>
          
          <div id="resumenServicio" class="mb-3" style="display:none;">
            <strong class="d-block mb-2"><i class="bi bi-scissors me-2"></i>Servicio</strong>
            <p class="mb-1" id="nombreServicio">-</p>
            <small class="text-muted">
              <span id="duracionServicio">-</span> min • 
              <span class="text-primary fw-bold">$<span id="precioServicio">-</span></span>
            </small>
          </div>
          
          <div id="resumenBarbero" class="mb-3" style="display:none;">
            <strong class="d-block mb-2"><i class="bi bi-person me-2"></i>Barbero</strong>
            <p class="mb-0" id="nombreBarbero">-</p>
          </div>
          
          <div id="resumenFechaHora" class="mb-3" style="display:none;">
            <strong class="d-block mb-2"><i class="bi bi-calendar me-2"></i>Fecha y Hora</strong>
            <p class="mb-1" id="fechaCita">-</p>
            <small class="text-muted" id="horaCita">-</small>
          </div>
          
          <hr>
          
          <div class="d-flex justify-content-between align-items-center">
            <strong>Total:</strong>
            <h4 class="mb-0 text-primary">$<span id="totalPrecio">0.00</span></h4>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Actualizar resumen cuando se selecciona un servicio
document.querySelectorAll('input[name="id_servicio"]').forEach(radio => {
  radio.addEventListener('change', function() {
    const duracion = this.dataset.duracion;
    const precio = this.dataset.precio;
    const nombre = this.nextElementSibling.querySelector('h6').textContent;
    
    document.getElementById('resumenServicio').style.display = 'block';
    document.getElementById('nombreServicio').textContent = nombre;
    document.getElementById('duracionServicio').textContent = duracion;
    document.getElementById('precioServicio').textContent = parseFloat(precio).toFixed(2);
    document.getElementById('totalPrecio').textContent = parseFloat(precio).toFixed(2);
  });
});

// Actualizar resumen cuando se selecciona un barbero
document.querySelectorAll('input[name="id_barbero"]').forEach(radio => {
  radio.addEventListener('change', function() {
    const nombre = this.nextElementSibling.querySelector('h6').textContent;
    
    document.getElementById('resumenBarbero').style.display = 'block';
    document.getElementById('nombreBarbero').textContent = nombre;
  });
});

// Actualizar resumen cuando se selecciona fecha y hora
document.querySelector('input[name="fecha_cita"]').addEventListener('change', function() {
  actualizarFechaHora();
});

document.querySelector('select[name="hora_inicio"]').addEventListener('change', function() {
  actualizarFechaHora();
});

function actualizarFechaHora() {
  const fecha = document.querySelector('input[name="fecha_cita"]').value;
  const hora = document.querySelector('select[name="hora_inicio"]').value;
  
  if (fecha && hora) {
    const fechaObj = new Date(fecha + 'T00:00:00');
    const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
    const fechaFormateada = fechaObj.toLocaleDateString('es-MX', opciones);
    
    document.getElementById('resumenFechaHora').style.display = 'block';
    document.getElementById('fechaCita').textContent = fechaFormateada;
    document.getElementById('horaCita').textContent = hora;
  }
}
</script>
