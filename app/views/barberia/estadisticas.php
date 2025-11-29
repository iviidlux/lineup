<?php $viewPath = __FILE__; ?>

<div class="py-4">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 mb-0"><i class="bi bi-graph-up me-2"></i>Estadísticas y Reportes</h1>
        <p class="text-muted mb-0"><?= e($barberia['nombre']) ?></p>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalExportar">
          <i class="bi bi-file-earmark-pdf me-1"></i> Exportar PDF
        </button>
        <a href="<?= base_url('barberia/panel') ?>" class="btn btn-outline-dark">
          <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
      </div>
    </div>
    
    <!-- Filtro de Fechas -->
    <div class="tarjeta-fondo p-3 mb-4">
      <form method="GET" action="<?= base_url('barberia/estadisticas') ?>" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="barberia/estadisticas">
        <div class="col-md-3">
          <label class="form-label small text-muted">Fecha Inicio</label>
          <input type="date" name="fecha_inicio" class="form-control" value="<?= $_GET['fecha_inicio'] ?? date('Y-m-01') ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small text-muted">Fecha Fin</label>
          <input type="date" name="fecha_fin" class="form-control" value="<?= $_GET['fecha_fin'] ?? date('Y-m-d') ?>">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-funnel me-1"></i> Filtrar
          </button>
          <a href="<?= base_url('barberia/estadisticas') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i> Limpiar
          </a>
        </div>
        <div class="col-md-3 text-end">
          <span class="badge bg-light text-dark fs-6">
            <i class="bi bi-calendar-range me-1"></i>
            <?= isset($_GET['fecha_inicio']) ? date('d/m/Y', strtotime($_GET['fecha_inicio'])) . ' - ' . date('d/m/Y', strtotime($_GET['fecha_fin'])) : 'Todos los datos' ?>
          </span>
        </div>
      </form>
    </div>
    
    <!-- Contenido para exportar -->
    <div id="contenido-exportar">
    
    <?php 
    // Calcular totales para verificar coherencia
    $total_citas_completadas = $stats['resumen']['citas_completadas'] ?? 0;
    $total_ingresos = $stats['resumen']['ingresos_totales'] ?? 0;
    
    // Totales de barberos
    $total_citas_barberos = array_sum(array_column($stats['barberos_ranking'] ?? [], 'total_citas'));
    $total_ingresos_barberos = array_sum(array_column($stats['barberos_ranking'] ?? [], 'ingresos'));
    
    // Totales de servicios
    $total_citas_servicios = array_sum(array_column($stats['servicios_populares'] ?? [], 'total_citas'));
    $total_ingresos_servicios = array_sum(array_column($stats['servicios_populares'] ?? [], 'ingresos'));
    
    // Totales de estados
    $total_citas_estados = array_sum(array_column($stats['citas_por_estado'] ?? [], 'total'));
    
    // Traducción de días y estados
    $dias_es = ['Sunday' => 'Domingo', 'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles', 'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado'];
    $estados_es = ['pendiente' => 'Pendiente', 'confirmada' => 'Confirmada', 'en_proceso' => 'En Proceso', 'completada' => 'Completada', 'cancelada' => 'Cancelada', 'no_asistio' => 'No Asistió'];
    ?>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- RESUMEN GENERAL -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-4 border-bottom pb-2"><i class="bi bi-speedometer2 me-2"></i>Resumen General de la Barbería</h4>
      
      <div class="row g-3">
        <div class="col-md-3 col-sm-6">
          <div class="bg-primary bg-opacity-10 rounded p-3 h-100 border-start border-primary border-4">
            <p class="text-muted small mb-1">Barberos Activos</p>
            <h2 class="mb-0 text-primary"><?= number_format($stats['resumen']['total_barberos'] ?? 0) ?></h2>
            <small class="text-muted">trabajando actualmente</small>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="bg-success bg-opacity-10 rounded p-3 h-100 border-start border-success border-4">
            <p class="text-muted small mb-1">Clientes Atendidos</p>
            <h2 class="mb-0 text-success"><?= number_format($stats['resumen']['total_clientes'] ?? 0) ?></h2>
            <small class="text-muted">clientes únicos</small>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="bg-info bg-opacity-10 rounded p-3 h-100 border-start border-info border-4">
            <p class="text-muted small mb-1">Citas Completadas</p>
            <h2 class="mb-0 text-info"><?= number_format($total_citas_completadas) ?></h2>
            <small class="text-muted">servicios realizados</small>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="bg-warning bg-opacity-10 rounded p-3 h-100 border-start border-warning border-4">
            <p class="text-muted small mb-1">Ticket Promedio</p>
            <h2 class="mb-0 text-warning">$<?= number_format($stats['resumen']['ticket_promedio'] ?? 0, 2) ?></h2>
            <small class="text-muted">por servicio</small>
          </div>
        </div>
      </div>
      
      <div class="row g-3 mt-2">
        <div class="col-md-4">
          <div class="bg-light rounded p-3 h-100">
            <p class="text-muted small mb-1"><i class="bi bi-cash-stack me-1"></i>Ingresos Totales</p>
            <h2 class="mb-0 text-success">$<?= number_format($total_ingresos, 2) ?></h2>
            <small class="text-muted">acumulado histórico</small>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bg-light rounded p-3 h-100">
            <p class="text-muted small mb-1"><i class="bi bi-calendar-month me-1"></i>Ingresos Este Mes</p>
            <h2 class="mb-0 text-primary">$<?= number_format($stats['resumen']['ingresos_mes'] ?? 0, 2) ?></h2>
            <?php if (($tendencia['tendencia'] ?? 0) != 0): ?>
              <small class="<?= $tendencia['tendencia'] > 0 ? 'text-success' : 'text-danger' ?>">
                <i class="bi bi-arrow-<?= $tendencia['tendencia'] > 0 ? 'up' : 'down' ?>"></i>
                <?= abs($tendencia['tendencia']) ?>% vs mes anterior
              </small>
            <?php else: ?>
              <small class="text-muted">mes actual</small>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bg-light rounded p-3 h-100">
            <p class="text-muted small mb-1"><i class="bi bi-calendar-week me-1"></i>Citas Hoy / Esta Semana</p>
            <h2 class="mb-0"><?= $stats['resumen']['citas_hoy'] ?? 0 ?> <span class="text-muted fs-4">/</span> <?= $stats['resumen']['citas_semana'] ?? 0 ?></h2>
            <small class="text-muted">programadas</small>
          </div>
        </div>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 1. ESTADÍSTICA: INGRESOS MENSUALES -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-cash-coin me-2"></i>1. Ingresos Mensuales
        <span class="badge bg-success ms-2">$<?= number_format(array_sum(array_column($stats['ingresos_mensuales'] ?? [], 'ingresos')), 2) ?> total</span>
      </h4>
      <p class="text-muted mb-4">Evolución de los ingresos por citas completadas en los últimos 12 meses.</p>
      
      <div class="row">
        <!-- Gráfica -->
        <div class="col-lg-8">
          <canvas id="chartIngresos" height="120"></canvas>
        </div>
        <!-- Tabla de datos -->
        <div class="col-lg-4">
          <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table class="table table-sm table-hover">
              <thead class="table-light sticky-top">
                <tr>
                  <th>Mes</th>
                  <th class="text-end">Citas</th>
                  <th class="text-end">Ingresos</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($stats['ingresos_mensuales'] ?? [] as $mes): ?>
                <tr>
                  <td><?= e($mes['mes_nombre']) ?></td>
                  <td class="text-end"><?= number_format($mes['total_citas']) ?></td>
                  <td class="text-end text-success fw-bold">$<?= number_format($mes['ingresos'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($stats['ingresos_mensuales'])): ?>
                <tr><td colspan="3" class="text-center text-muted">Sin datos</td></tr>
                <?php endif; ?>
              </tbody>
              <tfoot class="table-light">
                <tr class="fw-bold">
                  <td>TOTAL</td>
                  <td class="text-end"><?= number_format(array_sum(array_column($stats['ingresos_mensuales'] ?? [], 'total_citas'))) ?></td>
                  <td class="text-end text-success">$<?= number_format(array_sum(array_column($stats['ingresos_mensuales'] ?? [], 'ingresos')), 2) ?></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 2. ESTADÍSTICA: ESTADO DE CITAS -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-pie-chart me-2"></i>2. Distribución de Citas por Estado
        <span class="badge bg-info ms-2"><?= number_format($total_citas_estados) ?> citas totales</span>
      </h4>
      <p class="text-muted mb-4">Clasificación de todas las citas según su estado actual.</p>
      
      <div class="row align-items-center">
        <!-- Gráfica -->
        <div class="col-lg-5">
          <canvas id="chartEstadoCitas"></canvas>
        </div>
        <!-- Tabla de datos -->
        <div class="col-lg-7">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>Estado</th>
                  <th class="text-end">Cantidad</th>
                  <th class="text-end">Porcentaje</th>
                  <th style="width: 30%;">Distribución</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $colores_estados = ['pendiente' => 'warning', 'confirmada' => 'info', 'en_proceso' => 'primary', 'completada' => 'success', 'cancelada' => 'danger', 'no_asistio' => 'secondary'];
                foreach ($stats['citas_por_estado'] ?? [] as $estado): 
                  $porcentaje = $total_citas_estados > 0 ? ($estado['total'] / $total_citas_estados) * 100 : 0;
                ?>
                <tr>
                  <td>
                    <span class="badge bg-<?= $colores_estados[$estado['estatus']] ?? 'secondary' ?>"><?= $estados_es[$estado['estatus']] ?? $estado['estatus'] ?></span>
                  </td>
                  <td class="text-end fw-bold"><?= number_format($estado['total']) ?></td>
                  <td class="text-end"><?= number_format($porcentaje, 1) ?>%</td>
                  <td>
                    <div class="progress" style="height: 20px;">
                      <div class="progress-bar bg-<?= $colores_estados[$estado['estatus']] ?? 'secondary' ?>" style="width: <?= $porcentaje ?>%">
                        <?= $porcentaje > 10 ? number_format($porcentaje, 0) . '%' : '' ?>
                      </div>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($stats['citas_por_estado'])): ?>
                <tr><td colspan="4" class="text-center text-muted">Sin datos</td></tr>
                <?php endif; ?>
              </tbody>
              <tfoot class="table-light">
                <tr class="fw-bold">
                  <td>TOTAL</td>
                  <td class="text-end"><?= number_format($total_citas_estados) ?></td>
                  <td class="text-end">100%</td>
                  <td></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 3. ESTADÍSTICA: RENDIMIENTO POR BARBERO -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-people me-2"></i>3. Rendimiento por Barbero
        <span class="badge bg-primary ms-2"><?= number_format($total_citas_barberos) ?> citas</span>
        <span class="badge bg-success ms-1">$<?= number_format($total_ingresos_barberos, 2) ?></span>
      </h4>
      <p class="text-muted mb-4">Desempeño de cada barbero basado en citas completadas e ingresos generados.</p>
      
      <div class="row">
        <!-- Gráfica -->
        <div class="col-lg-6">
          <h6 class="text-muted mb-3"><i class="bi bi-bar-chart me-1"></i> Citas por Barbero</h6>
          <canvas id="chartBarberosCitas" height="150"></canvas>
        </div>
        <div class="col-lg-6">
          <h6 class="text-muted mb-3"><i class="bi bi-currency-dollar me-1"></i> Ingresos por Barbero</h6>
          <canvas id="chartBarberosIngresos" height="150"></canvas>
        </div>
      </div>
      
      <!-- Tabla de datos -->
      <div class="table-responsive mt-4">
        <table class="table table-hover">
          <thead class="table-light">
            <tr>
              <th style="width: 50px;">#</th>
              <th>Barbero</th>
              <th class="text-end">Citas Realizadas</th>
              <th class="text-end">Ingresos Generados</th>
              <th class="text-end">Ticket Promedio</th>
              <th class="text-end">% de Citas</th>
              <th class="text-end">% de Ingresos</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($stats['barberos_ranking'] ?? [] as $i => $b): 
              $pct_citas = $total_citas_barberos > 0 ? ($b['total_citas'] / $total_citas_barberos) * 100 : 0;
              $pct_ingresos = $total_ingresos_barberos > 0 ? ($b['ingresos'] / $total_ingresos_barberos) * 100 : 0;
            ?>
            <tr>
              <td>
                <?php if ($i == 0): ?>
                  <span class="badge bg-warning text-dark"><i class="bi bi-trophy"></i> 1°</span>
                <?php elseif ($i == 1): ?>
                  <span class="badge bg-secondary">2°</span>
                <?php elseif ($i == 2): ?>
                  <span class="badge bg-danger">3°</span>
                <?php else: ?>
                  <span class="badge bg-light text-dark"><?= $i + 1 ?>°</span>
                <?php endif; ?>
              </td>
              <td class="fw-bold"><?= e($b['nombre'] . ' ' . $b['apellido']) ?></td>
              <td class="text-end"><?= number_format($b['total_citas']) ?></td>
              <td class="text-end text-success fw-bold">$<?= number_format($b['ingresos'], 2) ?></td>
              <td class="text-end">$<?= number_format($b['ticket_promedio'], 2) ?></td>
              <td class="text-end">
                <div class="d-flex align-items-center justify-content-end">
                  <div class="progress me-2" style="width: 60px; height: 8px;">
                    <div class="progress-bar bg-primary" style="width: <?= $pct_citas ?>%"></div>
                  </div>
                  <?= number_format($pct_citas, 1) ?>%
                </div>
              </td>
              <td class="text-end">
                <div class="d-flex align-items-center justify-content-end">
                  <div class="progress me-2" style="width: 60px; height: 8px;">
                    <div class="progress-bar bg-success" style="width: <?= $pct_ingresos ?>%"></div>
                  </div>
                  <?= number_format($pct_ingresos, 1) ?>%
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($stats['barberos_ranking'])): ?>
            <tr><td colspan="7" class="text-center text-muted">Sin datos disponibles</td></tr>
            <?php endif; ?>
          </tbody>
          <tfoot class="table-light">
            <tr class="fw-bold">
              <td></td>
              <td>TOTAL</td>
              <td class="text-end"><?= number_format($total_citas_barberos) ?></td>
              <td class="text-end text-success">$<?= number_format($total_ingresos_barberos, 2) ?></td>
              <td class="text-end">$<?= $total_citas_barberos > 0 ? number_format($total_ingresos_barberos / $total_citas_barberos, 2) : '0.00' ?></td>
              <td class="text-end">100%</td>
              <td class="text-end">100%</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 4. ESTADÍSTICA: SERVICIOS REALIZADOS -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-scissors me-2"></i>4. Servicios Realizados
        <span class="badge bg-primary ms-2"><?= number_format($total_citas_servicios) ?> servicios</span>
        <span class="badge bg-success ms-1">$<?= number_format($total_ingresos_servicios, 2) ?></span>
      </h4>
      <p class="text-muted mb-4">Detalle de los servicios más solicitados y su aporte a los ingresos.</p>
      
      <div class="row">
        <!-- Gráfica -->
        <div class="col-lg-6">
          <h6 class="text-muted mb-3"><i class="bi bi-bar-chart me-1"></i> Popularidad de Servicios (por citas)</h6>
          <canvas id="chartServiciosCitas" height="180"></canvas>
        </div>
        <div class="col-lg-6">
          <h6 class="text-muted mb-3"><i class="bi bi-currency-dollar me-1"></i> Ingresos por Servicio</h6>
          <canvas id="chartServiciosIngresos" height="180"></canvas>
        </div>
      </div>
      
      <!-- Tabla de datos -->
      <div class="table-responsive mt-4">
        <table class="table table-hover">
          <thead class="table-light">
            <tr>
              <th style="width: 50px;">#</th>
              <th>Servicio</th>
              <th class="text-end">Veces Solicitado</th>
              <th class="text-end">Ingresos Generados</th>
              <th class="text-end">Precio Promedio</th>
              <th class="text-end">% de Citas</th>
              <th class="text-end">% de Ingresos</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($stats['servicios_populares'] ?? [] as $i => $s): 
              $pct_citas = $total_citas_servicios > 0 ? ($s['total_citas'] / $total_citas_servicios) * 100 : 0;
              $pct_ingresos = $total_ingresos_servicios > 0 ? ($s['ingresos'] / $total_ingresos_servicios) * 100 : 0;
              $precio_promedio = $s['total_citas'] > 0 ? $s['ingresos'] / $s['total_citas'] : 0;
            ?>
            <tr>
              <td>
                <?php if ($i == 0): ?>
                  <span class="badge bg-success"><i class="bi bi-star-fill"></i> 1°</span>
                <?php elseif ($i == 1): ?>
                  <span class="badge bg-success bg-opacity-75">2°</span>
                <?php elseif ($i == 2): ?>
                  <span class="badge bg-success bg-opacity-50">3°</span>
                <?php else: ?>
                  <span class="badge bg-light text-dark"><?= $i + 1 ?>°</span>
                <?php endif; ?>
              </td>
              <td class="fw-bold"><?= e($s['nombre']) ?></td>
              <td class="text-end"><?= number_format($s['total_citas']) ?></td>
              <td class="text-end text-success fw-bold">$<?= number_format($s['ingresos'], 2) ?></td>
              <td class="text-end">$<?= number_format($precio_promedio, 2) ?></td>
              <td class="text-end">
                <div class="d-flex align-items-center justify-content-end">
                  <div class="progress me-2" style="width: 80px; height: 10px;">
                    <div class="progress-bar bg-primary" style="width: <?= $pct_citas ?>%"></div>
                  </div>
                  <?= number_format($pct_citas, 1) ?>%
                </div>
              </td>
              <td class="text-end">
                <div class="d-flex align-items-center justify-content-end">
                  <div class="progress me-2" style="width: 80px; height: 10px;">
                    <div class="progress-bar bg-success" style="width: <?= $pct_ingresos ?>%"></div>
                  </div>
                  <?= number_format($pct_ingresos, 1) ?>%
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($stats['servicios_populares'])): ?>
            <tr><td colspan="7" class="text-center text-muted">Sin datos disponibles</td></tr>
            <?php endif; ?>
          </tbody>
          <tfoot class="table-light">
            <tr class="fw-bold">
              <td></td>
              <td>TOTAL</td>
              <td class="text-end"><?= number_format($total_citas_servicios) ?></td>
              <td class="text-end text-success">$<?= number_format($total_ingresos_servicios, 2) ?></td>
              <td class="text-end">$<?= $total_citas_servicios > 0 ? number_format($total_ingresos_servicios / $total_citas_servicios, 2) : '0.00' ?></td>
              <td class="text-end">100%</td>
              <td class="text-end">100%</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 5. ESTADÍSTICA: ACTIVIDAD SEMANAL -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <?php $total_actividad = array_sum(array_column($stats['actividad_semanal'] ?? [], 'total')); ?>
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-calendar3 me-2"></i>5. Actividad por Día de la Semana
        <span class="badge bg-primary ms-2"><?= number_format($total_actividad) ?> citas (últimos 3 meses)</span>
      </h4>
      <p class="text-muted mb-4">Análisis de los días con mayor demanda para optimizar horarios de trabajo.</p>
      
      <div class="row">
        <!-- Gráfica -->
        <div class="col-lg-8">
          <canvas id="chartSemanal" height="100"></canvas>
        </div>
        <!-- Tabla de datos -->
        <div class="col-lg-4">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>Día</th>
                  <th class="text-end">Citas</th>
                  <th class="text-end">%</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($stats['actividad_semanal'] ?? [] as $dia): 
                  $pct = $total_actividad > 0 ? ($dia['total'] / $total_actividad) * 100 : 0;
                ?>
                <tr>
                  <td><strong><?= $dias_es[$dia['dia']] ?? $dia['dia'] ?></strong></td>
                  <td class="text-end"><?= number_format($dia['total']) ?></td>
                  <td class="text-end">
                    <span class="badge bg-primary"><?= number_format($pct, 1) ?>%</span>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($stats['actividad_semanal'])): ?>
                <tr><td colspan="3" class="text-center text-muted">Sin datos</td></tr>
                <?php endif; ?>
              </tbody>
              <tfoot class="table-light">
                <tr class="fw-bold">
                  <td>TOTAL</td>
                  <td class="text-end"><?= number_format($total_actividad) ?></td>
                  <td class="text-end">100%</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 6. ESTADÍSTICA: HORAS PICO -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <?php $total_horas = array_sum(array_column($horas_pico ?? [], 'total')); ?>
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-clock me-2"></i>6. Horarios con Mayor Demanda
        <span class="badge bg-info ms-2"><?= number_format($total_horas) ?> citas analizadas</span>
      </h4>
      <p class="text-muted mb-4">Identificación de las horas con mayor afluencia de clientes.</p>
      
      <div class="row">
        <!-- Gráfica -->
        <div class="col-lg-8">
          <canvas id="chartHoras" height="100"></canvas>
        </div>
        <!-- Tabla de datos -->
        <div class="col-lg-4">
          <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table class="table table-sm table-hover">
              <thead class="table-light sticky-top">
                <tr>
                  <th>Hora</th>
                  <th class="text-end">Citas</th>
                  <th class="text-end">%</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                // Ordenar por hora
                $horas_ordenadas = $horas_pico ?? [];
                usort($horas_ordenadas, function($a, $b) { return $a['hora'] - $b['hora']; });
                foreach ($horas_ordenadas as $h): 
                  $pct = $total_horas > 0 ? ($h['total'] / $total_horas) * 100 : 0;
                ?>
                <tr>
                  <td><strong><?= str_pad($h['hora'], 2, '0', STR_PAD_LEFT) ?>:00 - <?= str_pad($h['hora'] + 1, 2, '0', STR_PAD_LEFT) ?>:00</strong></td>
                  <td class="text-end"><?= number_format($h['total']) ?></td>
                  <td class="text-end">
                    <span class="badge bg-info"><?= number_format($pct, 1) ?>%</span>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($horas_pico)): ?>
                <tr><td colspan="3" class="text-center text-muted">Sin datos</td></tr>
                <?php endif; ?>
              </tbody>
              <tfoot class="table-light">
                <tr class="fw-bold">
                  <td>TOTAL</td>
                  <td class="text-end"><?= number_format($total_horas) ?></td>
                  <td class="text-end">100%</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
    
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- 7. ESTADÍSTICA: CLIENTES FRECUENTES -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <?php 
    $total_visitas_clientes = array_sum(array_column($stats['clientes_frecuentes'] ?? [], 'total_visitas'));
    $total_gastado_clientes = array_sum(array_column($stats['clientes_frecuentes'] ?? [], 'total_gastado'));
    ?>
    <div class="tarjeta-fondo p-4 mb-4">
      <h4 class="mb-3 border-bottom pb-2">
        <i class="bi bi-person-hearts me-2"></i>7. Clientes Más Frecuentes
        <span class="badge bg-primary ms-2"><?= number_format($total_visitas_clientes) ?> visitas</span>
        <span class="badge bg-success ms-1">$<?= number_format($total_gastado_clientes, 2) ?></span>
      </h4>
      <p class="text-muted mb-4">Top 10 de clientes con más visitas y mayor gasto en la barbería.</p>
      
      <div class="row">
        <!-- Gráfica -->
        <div class="col-lg-6">
          <h6 class="text-muted mb-3"><i class="bi bi-bar-chart me-1"></i> Visitas por Cliente</h6>
          <canvas id="chartClientesVisitas" height="180"></canvas>
        </div>
        <div class="col-lg-6">
          <h6 class="text-muted mb-3"><i class="bi bi-currency-dollar me-1"></i> Gasto por Cliente</h6>
          <canvas id="chartClientesGasto" height="180"></canvas>
        </div>
      </div>
      
      <!-- Tabla de datos -->
      <div class="table-responsive mt-4">
        <table class="table table-hover">
          <thead class="table-light">
            <tr>
              <th style="width: 50px;">#</th>
              <th>Cliente</th>
              <th>Correo</th>
              <th class="text-end">Total Visitas</th>
              <th class="text-end">Total Gastado</th>
              <th class="text-end">Promedio por Visita</th>
              <th>Última Visita</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($stats['clientes_frecuentes'] ?? [] as $i => $c): 
              $promedio = $c['total_visitas'] > 0 ? $c['total_gastado'] / $c['total_visitas'] : 0;
            ?>
            <tr>
              <td>
                <?php if ($i == 0): ?>
                  <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> 1°</span>
                <?php elseif ($i == 1): ?>
                  <span class="badge bg-secondary">2°</span>
                <?php elseif ($i == 2): ?>
                  <span class="badge bg-danger">3°</span>
                <?php else: ?>
                  <span class="badge bg-light text-dark"><?= $i + 1 ?>°</span>
                <?php endif; ?>
              </td>
              <td class="fw-bold"><?= e($c['nombre'] . ' ' . $c['apellido']) ?></td>
              <td><small class="text-muted"><?= e($c['email']) ?></small></td>
              <td class="text-end"><?= number_format($c['total_visitas']) ?></td>
              <td class="text-end text-success fw-bold">$<?= number_format($c['total_gastado'], 2) ?></td>
              <td class="text-end">$<?= number_format($promedio, 2) ?></td>
              <td><?= date('d/m/Y', strtotime($c['ultima_visita'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($stats['clientes_frecuentes'])): ?>
            <tr><td colspan="7" class="text-center text-muted">Sin datos disponibles</td></tr>
            <?php endif; ?>
          </tbody>
          <tfoot class="table-light">
            <tr class="fw-bold">
              <td></td>
              <td colspan="2">TOTAL (Top 10)</td>
              <td class="text-end"><?= number_format($total_visitas_clientes) ?></td>
              <td class="text-end text-success">$<?= number_format($total_gastado_clientes, 2) ?></td>
              <td class="text-end">$<?= $total_visitas_clientes > 0 ? number_format($total_gastado_clientes / $total_visitas_clientes, 2) : '0.00' ?></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    
    </div><!-- fin contenido-exportar -->
  </div>
</div>

<!-- Modal Exportar PDF -->
<div class="modal fade" id="modalExportar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-file-earmark-pdf me-2"></i>Exportar Reporte PDF</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Rango de Fechas del Reporte</label>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small text-muted">Desde</label>
              <input type="date" id="pdfFechaInicio" class="form-control" value="<?= $_GET['fecha_inicio'] ?? date('Y-m-01') ?>">
            </div>
            <div class="col-6">
              <label class="form-label small text-muted">Hasta</label>
              <input type="date" id="pdfFechaFin" class="form-control" value="<?= $_GET['fecha_fin'] ?? date('Y-m-d') ?>">
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Orientación</label>
          <select id="pdfOrientacion" class="form-select">
            <option value="portrait">Vertical (Portrait)</option>
            <option value="landscape" selected>Horizontal (Landscape)</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" onclick="generarPDF()">
          <i class="bi bi-download me-1"></i> Generar PDF
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Librerías -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
// Colores
const colores = {
    primary: 'rgb(13, 110, 253)',
    success: 'rgb(25, 135, 84)',
    warning: 'rgb(255, 193, 7)',
    danger: 'rgb(220, 53, 69)',
    info: 'rgb(13, 202, 240)',
    secondary: 'rgb(108, 117, 125)'
};

const coloresPastel = [
    'rgba(13, 110, 253, 0.7)',
    'rgba(25, 135, 84, 0.7)',
    'rgba(255, 193, 7, 0.7)',
    'rgba(220, 53, 69, 0.7)',
    'rgba(13, 202, 240, 0.7)',
    'rgba(108, 117, 125, 0.7)',
    'rgba(111, 66, 193, 0.7)',
    'rgba(253, 126, 20, 0.7)',
    'rgba(102, 16, 242, 0.7)',
    'rgba(214, 51, 132, 0.7)'
];

// Datos PHP a JS
const ingresosMensuales = <?= json_encode($stats['ingresos_mensuales'] ?? []) ?>;
const citasPorEstado = <?= json_encode($stats['citas_por_estado'] ?? []) ?>;
const barberosRanking = <?= json_encode($stats['barberos_ranking'] ?? []) ?>;
const serviciosPopulares = <?= json_encode($stats['servicios_populares'] ?? []) ?>;
const actividadSemanal = <?= json_encode($stats['actividad_semanal'] ?? []) ?>;
const horasPico = <?= json_encode($horas_pico ?? []) ?>;
const clientesFrecuentes = <?= json_encode($stats['clientes_frecuentes'] ?? []) ?>;

// Traducciones
const diasES = {'Sunday': 'Domingo', 'Monday': 'Lunes', 'Tuesday': 'Martes', 'Wednesday': 'Miércoles', 'Thursday': 'Jueves', 'Friday': 'Viernes', 'Saturday': 'Sábado'};
const estadosES = {'pendiente': 'Pendiente', 'confirmada': 'Confirmada', 'en_proceso': 'En Proceso', 'completada': 'Completada', 'cancelada': 'Cancelada', 'no_asistio': 'No Asistió'};
const estadosColores = {'pendiente': colores.warning, 'confirmada': colores.info, 'en_proceso': colores.primary, 'completada': colores.success, 'cancelada': colores.danger, 'no_asistio': colores.secondary};

// ═══════════════════════════════════════════════════════════════
// 1. GRÁFICA: Ingresos Mensuales
// ═══════════════════════════════════════════════════════════════
new Chart(document.getElementById('chartIngresos'), {
    type: 'bar',
    data: {
        labels: ingresosMensuales.map(i => i.mes_nombre),
        datasets: [{
            label: 'Ingresos ($)',
            data: ingresosMensuales.map(i => parseFloat(i.ingresos)),
            backgroundColor: 'rgba(25, 135, 84, 0.7)',
            borderColor: colores.success,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => `$${ctx.raw.toLocaleString('es-MX', {minimumFractionDigits: 2})}`
                }
            }
        },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } }
        }
    }
});

// ═══════════════════════════════════════════════════════════════
// 2. GRÁFICA: Estado de Citas (Doughnut)
// ═══════════════════════════════════════════════════════════════
new Chart(document.getElementById('chartEstadoCitas'), {
    type: 'doughnut',
    data: {
        labels: citasPorEstado.map(c => estadosES[c.estatus] || c.estatus),
        datasets: [{
            data: citasPorEstado.map(c => parseInt(c.total)),
            backgroundColor: citasPorEstado.map(c => estadosColores[c.estatus] || colores.secondary)
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: ctx => `${ctx.label}: ${ctx.raw} citas`
                }
            }
        }
    }
});

// ═══════════════════════════════════════════════════════════════
// 3. GRÁFICAS: Barberos (Citas e Ingresos)
// ═══════════════════════════════════════════════════════════════
new Chart(document.getElementById('chartBarberosCitas'), {
    type: 'bar',
    data: {
        labels: barberosRanking.map(b => b.nombre + ' ' + b.apellido),
        datasets: [{
            label: 'Citas',
            data: barberosRanking.map(b => parseInt(b.total_citas)),
            backgroundColor: coloresPastel
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true } }
    }
});

new Chart(document.getElementById('chartBarberosIngresos'), {
    type: 'bar',
    data: {
        labels: barberosRanking.map(b => b.nombre + ' ' + b.apellido),
        datasets: [{
            label: 'Ingresos ($)',
            data: barberosRanking.map(b => parseFloat(b.ingresos)),
            backgroundColor: 'rgba(25, 135, 84, 0.7)'
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } } }
    }
});

// ═══════════════════════════════════════════════════════════════
// 4. GRÁFICAS: Servicios (Citas e Ingresos)
// ═══════════════════════════════════════════════════════════════
new Chart(document.getElementById('chartServiciosCitas'), {
    type: 'bar',
    data: {
        labels: serviciosPopulares.map(s => s.nombre),
        datasets: [{
            label: 'Citas',
            data: serviciosPopulares.map(s => parseInt(s.total_citas)),
            backgroundColor: coloresPastel
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true } }
    }
});

new Chart(document.getElementById('chartServiciosIngresos'), {
    type: 'bar',
    data: {
        labels: serviciosPopulares.map(s => s.nombre),
        datasets: [{
            label: 'Ingresos ($)',
            data: serviciosPopulares.map(s => parseFloat(s.ingresos)),
            backgroundColor: 'rgba(25, 135, 84, 0.7)'
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } } }
    }
});

// ═══════════════════════════════════════════════════════════════
// 5. GRÁFICA: Actividad Semanal
// ═══════════════════════════════════════════════════════════════
new Chart(document.getElementById('chartSemanal'), {
    type: 'bar',
    data: {
        labels: actividadSemanal.map(a => diasES[a.dia] || a.dia),
        datasets: [{
            label: 'Citas',
            data: actividadSemanal.map(a => parseInt(a.total)),
            backgroundColor: 'rgba(13, 110, 253, 0.7)',
            borderColor: colores.primary,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// ═══════════════════════════════════════════════════════════════
// 6. GRÁFICA: Horas Pico
// ═══════════════════════════════════════════════════════════════
const horasOrdenadas = [...horasPico].sort((a, b) => a.hora - b.hora);
new Chart(document.getElementById('chartHoras'), {
    type: 'line',
    data: {
        labels: horasOrdenadas.map(h => h.hora + ':00'),
        datasets: [{
            label: 'Citas',
            data: horasOrdenadas.map(h => parseInt(h.total)),
            fill: true,
            backgroundColor: 'rgba(13, 202, 240, 0.2)',
            borderColor: colores.info,
            tension: 0.4,
            pointBackgroundColor: colores.info
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// ═══════════════════════════════════════════════════════════════
// 7. GRÁFICAS: Clientes Frecuentes
// ═══════════════════════════════════════════════════════════════
new Chart(document.getElementById('chartClientesVisitas'), {
    type: 'bar',
    data: {
        labels: clientesFrecuentes.map(c => c.nombre + ' ' + c.apellido.charAt(0) + '.'),
        datasets: [{
            label: 'Visitas',
            data: clientesFrecuentes.map(c => parseInt(c.total_visitas)),
            backgroundColor: coloresPastel
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true } }
    }
});

new Chart(document.getElementById('chartClientesGasto'), {
    type: 'bar',
    data: {
        labels: clientesFrecuentes.map(c => c.nombre + ' ' + c.apellido.charAt(0) + '.'),
        datasets: [{
            label: 'Gasto ($)',
            data: clientesFrecuentes.map(c => parseFloat(c.total_gastado)),
            backgroundColor: 'rgba(25, 135, 84, 0.7)'
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } } }
    }
});

// ═══════════════════════════════════════════════════════════════
// Función para generar PDF
// ═══════════════════════════════════════════════════════════════
async function generarPDF() {
    const { jsPDF } = window.jspdf;
    
    const fechaInicio = document.getElementById('pdfFechaInicio').value;
    const fechaFin = document.getElementById('pdfFechaFin').value;
    const orientacion = document.getElementById('pdfOrientacion').value;
    const nombreBarberia = '<?= addslashes($barberia['nombre']) ?>';
    
    const btnGenerar = document.querySelector('#modalExportar .btn-success');
    const textoOriginal = btnGenerar.innerHTML;
    btnGenerar.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generando...';
    btnGenerar.disabled = true;
    
    try {
        const pdf = new jsPDF({ orientation: orientacion, unit: 'mm', format: 'a4' });
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 15;
        let yPos = margin;
        
        // Encabezado
        pdf.setFontSize(20);
        pdf.setTextColor(33, 37, 41);
        pdf.text(nombreBarberia + ' - Reporte de Estadísticas', margin, yPos);
        yPos += 10;
        
        pdf.setFontSize(11);
        pdf.setTextColor(108, 117, 125);
        pdf.text(`Período: ${new Date(fechaInicio + 'T00:00:00').toLocaleDateString('es-MX')} al ${new Date(fechaFin + 'T00:00:00').toLocaleDateString('es-MX')}`, margin, yPos);
        yPos += 5;
        pdf.text(`Generado: ${new Date().toLocaleString('es-MX')}`, margin, yPos);
        yPos += 10;
        
        pdf.setDrawColor(200, 200, 200);
        pdf.line(margin, yPos, pageWidth - margin, yPos);
        yPos += 10;
        
        // Capturar contenido
        const contenido = document.getElementById('contenido-exportar');
        const canvas = await html2canvas(contenido, { scale: 2, useCORS: true, logging: false, backgroundColor: '#f8f9fa' });
        
        const imgData = canvas.toDataURL('image/jpeg', 0.95);
        const imgWidth = pageWidth - (margin * 2);
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        
        let heightLeft = imgHeight;
        let position = yPos;
        const maxHeight = pageHeight - margin - yPos;
        
        if (imgHeight <= maxHeight) {
            pdf.addImage(imgData, 'JPEG', margin, position, imgWidth, imgHeight);
        } else {
            let currentPage = 0;
            while (heightLeft > 0) {
                if (currentPage > 0) { pdf.addPage(); position = margin; }
                pdf.addImage(imgData, 'JPEG', margin, position - (currentPage * maxHeight), imgWidth, imgHeight);
                heightLeft -= maxHeight;
                currentPage++;
                if (currentPage >= 15) break;
            }
        }
        
        // Pie de página
        const totalPages = pdf.internal.getNumberOfPages();
        for (let i = 1; i <= totalPages; i++) {
            pdf.setPage(i);
            pdf.setFontSize(9);
            pdf.setTextColor(150, 150, 150);
            pdf.text(`Página ${i} de ${totalPages}`, pageWidth - margin - 25, pageHeight - 10);
            pdf.text(nombreBarberia + ' - LineUp', margin, pageHeight - 10);
        }
        
        pdf.save(`${nombreBarberia.replace(/\s+/g, '_')}_Estadisticas_${fechaInicio}_${fechaFin}.pdf`);
        bootstrap.Modal.getInstance(document.getElementById('modalExportar')).hide();
        
    } catch (error) {
        console.error('Error generando PDF:', error);
        alert('Error al generar el PDF. Por favor intente de nuevo.');
    } finally {
        btnGenerar.innerHTML = textoOriginal;
        btnGenerar.disabled = false;
    }
}
</script>
