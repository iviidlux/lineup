<?php $viewPath = __FILE__; ?>

<header class="py-4 heroe-busqueda">
  <div class="container">
    <div class="row g-3 align-items-center">
      <div class="col-lg-8">
        <h1 class="h3 fw-bold mb-2">Las mejores Barberías en Villahermosa</h1>
        <div class="etiquetas mb-3">
          <?php 
          // Mostrar los primeros 4 servicios más comunes
          if (!empty($todos_servicios)):
            $servicios_populares = array_slice($todos_servicios, 0, 4);
            foreach ($servicios_populares as $idx => $servicio):
              $es_activo = $servicio_id == $servicio['id_servicio'] ? 'etiqueta--active' : '';
          ?>
            <a href="<?= base_url() ?>?servicio=<?= $servicio['id_servicio'] ?>" 
               class="etiqueta <?= $es_activo ?>" 
               style="cursor: pointer; text-decoration: none; color: inherit;">
              <?= e($servicio['nombre']) ?>
            </a>
          <?php 
            endforeach;
          endif;
          ?>
        </div>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="#resultados-barberias" class="btn btn-outline-light btn-borde-pastilla">
          <i class="bi bi-list-ul me-1"></i> Ver resultados
        </a>
      </div>
    </div>
  </div>
</header>

<div class="py-4">
  <div class="container diseño">
    <div class="row g-4">
      
      <aside class="col-lg-3 diseño__sidebar">
        <div class="panel-filtros p-3">
          <h2 class="panel-filtros__title mb-3">Filtra por</h2>

          <form method="GET" id="form-filtros">
            <div class="grupo-filtro">
              <p class="mb-2 fw-semibold">Servicio ofrecido por</p>
              <div class="etiquetas">
                <button type="button" class="etiqueta <?= empty($filtro_tipo) ? 'etiqueta--active' : '' ?> btn" onclick="filtrarPorTipo('')">Todos</button>
                <button type="button" class="etiqueta <?= $filtro_tipo === 'Barbería' ? 'etiqueta--active' : '' ?> btn" onclick="filtrarPorTipo('Barbería')">Barbería</button>
                <button type="button" class="etiqueta <?= $filtro_tipo === 'Peluquería' ? 'etiqueta--active' : '' ?> btn" onclick="filtrarPorTipo('Peluquería')">Peluquería</button>
                <button type="button" class="etiqueta <?= $filtro_tipo === 'Salón' ? 'etiqueta--active' : '' ?> btn" onclick="filtrarPorTipo('Salón')">Salón de belleza</button>
              </div>
              <input type="hidden" name="tipo" id="filtro_tipo" value="<?= e($filtro_tipo) ?>">
            </div>

            <div class="grupo-filtro">
              <p class="mb-2 fw-semibold">Rango de precio</p>
              <div class="d-flex align-items-center gap-2 entradas-precio">
                <input type="number" name="precio_min" class="form-control" placeholder="$0" value="<?= $precio_min ?? '' ?>" min="0" />
                <span class="text-muted">—</span>
                <input type="number" name="precio_max" class="form-control" placeholder="$1,000" value="<?= $precio_max ?? '' ?>" min="0" />
              </div>
              <button type="submit" class="btn btn-dark btn-borde-pastilla mt-2 w-100">Aplicar</button>
            </div>

            <?php if (!empty($todos_servicios)): ?>
            <div class="grupo-filtro">
              <p class="mb-2 fw-semibold">Servicio específico</p>
              <select name="servicio" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos los servicios</option>
                <?php 
                $servicios_unicos = [];
                foreach ($todos_servicios as $s) {
                  if (!isset($servicios_unicos[$s['nombre']])) {
                    $servicios_unicos[$s['nombre']] = $s;
                  }
                }
                ?>
                <?php foreach ($servicios_unicos as $servicio): ?>
                  <option value="<?= $servicio['id_servicio'] ?>" <?= $servicio_id == $servicio['id_servicio'] ? 'selected' : '' ?>>
                    <?= e($servicio['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php endif; ?>

            <?php if (!empty($filtro_tipo) || $precio_min || $precio_max || $servicio_id): ?>
            <div class="mt-3">
              <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-sm w-100">
                <i class="bi bi-x-circle me-1"></i> Limpiar filtros
              </a>
            </div>
            <?php endif; ?>
          </form>
        </div>

        <script>
        function filtrarPorTipo(tipo) {
          document.getElementById('filtro_tipo').value = tipo;
          document.getElementById('form-filtros').submit();
        }
        </script>
      </aside>

      <section class="col-lg-9">
        <div class="encabezado-resultados mb-3">
          <h2 class="h5 m-0">
            <?php 
            $total = count($barberias);
            echo $total === 1 ? '1 barbería encontrada' : "$total barberías encontradas";
            ?>
          </h2>
          <div class="d-none d-md-flex gap-2">
            <select class="form-select form-select-sm" style="max-width:220px" id="ordenar" onchange="ordenarResultados()">
              <option value="">Ordenar por:</option>
              <option value="nombre">Nombre (A-Z)</option>
              <option value="relevancia">Relevancia</option>
            </select>
          </div>
        </div>

        <div class="row g-3" id="resultados-barberias">
          <?php if (!empty($barberias)): ?>
            <?php foreach ($barberias as $barberia): ?>
              <?php 
              // Preparar imágenes para esta barbería
              $imgs = [];
              if (!empty($barberia['imagenes'])) {
                  foreach ($barberia['imagenes'] as $img) {
                      $imgs[] = barberia_img($img['ruta']);
                  }
              } elseif (!empty($barberia['imagen'])) {
                  $imgs[] = barberia_img($barberia['imagen']);
              } else {
                  $imgs[] = 'https://picsum.photos/seed/b' . $barberia['id_barberia'] . '/800/400';
              }
              $carousel_id = 'carousel-' . $barberia['id_barberia'];
              ?>
              <div class="col-md-6">
                <article class="tarjeta-negocio h-100 d-flex flex-column">
                  <div class="tarjeta-negocio__media position-relative">
                    <?php if (count($imgs) > 1): ?>
                      <!-- Mini carrusel -->
                      <div id="<?= $carousel_id ?>" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner">
                          <?php foreach ($imgs as $i => $img_src): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                              <img src="<?= $img_src ?>" alt="<?= e($barberia['nombre']) ?>"/>
                            </div>
                          <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carousel_id ?>" data-bs-slide="prev">
                          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carousel_id ?>" data-bs-slide="next">
                          <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                        <!-- Contador de imágenes -->
                        <div class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75">
                          <i class="bi bi-images me-1"></i><?= count($imgs) ?>
                        </div>
                      </div>
                    <?php else: ?>
                      <img src="<?= $imgs[0] ?>" alt="<?= e($barberia['nombre']) ?>"/>
                    <?php endif; ?>
                  </div>
                  <div class="tarjeta-negocio__body">
                    <h3 class="tarjeta-negocio__title"><?= e($barberia['nombre']) ?></h3>
                    <p class="tarjeta-negocio__meta mb-2">
                      <i class="bi bi-geo-alt me-1"></i> 
                      <?= e($barberia['direccion'] ?? $barberia['ciudad']) ?>
                    </p>
                    <p class="text-muted mb-3">
                      <?php if ($barberia['horario_apertura'] && $barberia['horario_cierre']): ?>
                        <i class="bi bi-clock me-1"></i>
                        <?= date('g:i A', strtotime($barberia['horario_apertura'])) ?> - 
                        <?= date('g:i A', strtotime($barberia['horario_cierre'])) ?>
                      <?php endif; ?>
                    </p>
                    <div class="d-flex gap-2 mt-auto">
                      <?php if ($barberia['telefono']): ?>
                        <a class="btn btn-outline-dark btn-borde-pastilla" href="tel:<?= e($barberia['telefono']) ?>">
                          <i class="bi bi-telephone-outbound me-1"></i> Ver teléfono
                        </a>
                      <?php endif; ?>
                      <a class="btn btn-dark btn-borde-pastilla" href="<?= base_url('home/barberia/' . $barberia['id_barberia']) ?>">
                        <i class="bi bi-info-circle me-1"></i> Detalles
                      </a>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="alert alert-info">
                <h5 class="alert-heading"><i class="bi bi-info-circle me-2"></i>No se encontraron barberías</h5>
                <p class="mb-0">No hay barberías que coincidan con los filtros seleccionados. Intenta ajustar tus criterios de búsqueda.</p>
                <?php if (!empty($filtro_tipo) || $precio_min || $precio_max || $servicio_id): ?>
                <hr>
                <a href="<?= base_url() ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-arrow-counterclockwise me-1"></i> Ver todas las barberías
                </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <?php if (!empty($todos_servicios)): ?>
        <h3 class="h5 titulo-seccion mt-4">Descubre servicios relacionados</h3>
        <div class="etiquetas mb-4">
          <?php 
          // Mostrar servicios únicos (máximo 8)
          $servicios_mostrados = [];
          $contador = 0;
          foreach ($todos_servicios as $servicio): 
            if (!in_array($servicio['nombre'], $servicios_mostrados) && $contador < 8):
              $servicios_mostrados[] = $servicio['nombre'];
              $contador++;
              $es_activo = $servicio_id == $servicio['id_servicio'] ? 'etiqueta--active' : '';
          ?>
            <a href="<?= base_url() ?>?servicio=<?= $servicio['id_servicio'] ?>" 
               class="etiqueta <?= $es_activo ?>" 
               style="cursor: pointer; text-decoration: none;">
              <?= e($servicio['nombre']) ?>
            </a>
          <?php 
            endif;
          endforeach; 
          ?>
        </div>
        <?php endif; ?>

        <h3 class="h5 titulo-seccion">Descubre otros servicios en Tabasco</h3>
        <div class="etiquetas">
          <a href="<?= base_url() ?>?tipo=Clínica" class="etiqueta" style="text-decoration: none;">Clínicas Odontológicas</a>
          <a href="<?= base_url() ?>?tipo=Estética" class="etiqueta" style="text-decoration: none;">Centros de Estética</a>
          <a href="<?= base_url() ?>?tipo=Peluquería" class="etiqueta" style="text-decoration: none;">Peluquería mascotas</a>
          <a href="<?= base_url() ?>?tipo=Spa" class="etiqueta" style="text-decoration: none;">Spa y Terapia</a>
          <a href="<?= base_url() ?>?tipo=Gym" class="etiqueta" style="text-decoration: none;">Centros Deportivos</a>
          <a href="<?= base_url() ?>?tipo=Salón" class="etiqueta" style="text-decoration: none;">Salón de belleza</a>
        </div>
      </section>
    </div>
  </div>
</div>

<style>
/* Estilos para mini carruseles en tarjetas */
.tarjeta-negocio__media .carousel-control-prev,
.tarjeta-negocio__media .carousel-control-next {
    width: 15%;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.tarjeta-negocio__media:hover .carousel-control-prev,
.tarjeta-negocio__media:hover .carousel-control-next {
    opacity: 1;
}
.tarjeta-negocio__media .carousel-control-prev-icon,
.tarjeta-negocio__media .carousel-control-next-icon {
    width: 1.5rem;
    height: 1.5rem;
    background-color: rgba(0,0,0,0.5);
    border-radius: 50%;
    padding: 0.5rem;
}
.tarjeta-negocio__media .carousel-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>