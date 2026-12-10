<?php require_once INCLUDES . 'admin/dashboardTop.php'; ?>

<?php
// Mismo criterio de color/etiqueta que individualView.php — de menor a mayor riesgo.
$badgesNivel =
[
  'nulo'     => 'badge-riesgo-nulo',
  'bajo'     => 'badge-riesgo-bajo',
  'medio'    => 'badge-riesgo-medio',
  'alto'     => 'badge-riesgo-alto',
  'muy_alto' => 'badge-riesgo-muyalto'
];
$etiquetasNivel =
[
  'nulo'     => 'Nulo o despreciable',
  'bajo'     => 'Bajo',
  'medio'    => 'Medio',
  'alto'     => 'Alto',
  'muy_alto' => 'Muy alto'
];
?>

<!-- Barra de acciones -->
<div class="row mb-3">
  <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
    <a href="<?php echo get_base_url(); ?>administrador/centros_trabajo"
       class="btn btn-sm btn-outline-secondary mb-2">
      <i class="fas fa-arrow-left mr-1"></i> Volver
    </a>
    <div class="mb-2">
      <a href="<?php echo get_base_url(); ?>resultados/pdf-agregado/<?php echo (int) $d->centro_trabajo_id; ?>"
         class="btn btn-sm btn-outline-danger">
        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF
      </a>
      <a href="<?php echo get_base_url(); ?>resultados/excel/<?php echo (int) $d->centro_trabajo_id; ?>"
         class="btn btn-sm btn-outline-success">
        <i class="fas fa-file-excel mr-1"></i> Exportar a Excel
      </a>
    </div>
  </div>
</div>

<div class="row">
  <!-- Identidad del centro de trabajo -->
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header card-header-institucional">
        <h2 class="h5 mb-0 font-weight-bold">Centro de trabajo</h2>
      </div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-3 text-muted">Nombre</dt>
          <dd class="col-sm-9"><?php echo htmlspecialchars($d->centro->nombre ?? '—'); ?></dd>

          <dt class="col-sm-3 text-muted">Número de trabajadores</dt>
          <dd class="col-sm-9"><?php echo (int) ($d->centro->num_trabajadores ?? 0); ?></dd>

          <dt class="col-sm-3 text-muted">Guía aplicada</dt>
          <dd class="col-sm-9 mb-0"><?php echo htmlspecialchars($d->guia->nombre ?? '—'); ?></dd>
        </dl>
      </div>
    </div>
  </div>

  <?php if (empty($d->total_resultados)): ?>
    <div class="col-12">
      <div class="alert alert-warning">
        Todavía no hay ninguna aplicación completada en este centro de trabajo — el resultado agregado estará disponible en cuanto al menos un encuestado responda el cuestionario.
      </div>
    </div>
  <?php else: ?>

    <!-- Calificación promedio final -->
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header card-header-institucional">
          <h2 class="h5 mb-0 font-weight-bold">Calificación promedio del grupo</h2>
        </div>
        <div class="card-body">
          <div class="d-flex align-items-center flex-wrap">
            <div class="mr-4">
              <span class="display-4 font-weight-bold text-dark">
                <?php echo (int) $d->promedio_final; ?>
              </span>
              <span class="text-muted ml-2">puntos</span>
            </div>
            <div>
              <span class="badge badge-lg <?php echo $badgesNivel[$d->nivel_promedio_final] ?? 'bg-secondary'; ?> p-3">
                <?php echo $etiquetasNivel[$d->nivel_promedio_final] ?? htmlspecialchars($d->nivel_promedio_final ?? '—'); ?>
              </span>
            </div>
          </div>
          <p class="text-muted small mb-0 mt-3">
            Calculado sobre <?php echo (int) $d->total_resultados; ?> encuestado(s) que ya completaron el cuestionario en este centro.
          </p>
        </div>
      </div>
    </div>

    <!-- Distribución de niveles de riesgo -->
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header card-header-institucional">
          <h2 class="h5 mb-0 font-weight-bold">Distribución de niveles de riesgo</h2>
        </div>
        <div class="card-body">
          <div class="row text-center">
            <?php foreach ($etiquetasNivel as $nivel => $etiqueta): ?>
              <div class="mb-3" style="flex: 0 0 20%; max-width: 20%;">
                <div class="h3 mb-1 font-weight-bold text-dark"><?php echo (int) ($d->distribucion_final->$nivel ?? 0); ?></div>
                <span class="badge <?php echo $badgesNivel[$nivel]; ?>"><?php echo $etiqueta; ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Desglose por dominio -->
    <div class="col-12 col-lg-6 mb-4">
      <div class="card">
        <div class="card-header card-header-institucional">
          <h2 class="h5 mb-0 font-weight-bold">Desglose por dominio</h2>
        </div>
        <div class="card-body p-0">
          <?php if (empty($d->detalle_dominio)): ?>
            <div class="text-center text-muted py-4">Sin datos todavía.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="bg-light">
                  <tr>
                    <th class="border-top-0">Dominio</th>
                    <th class="border-top-0 text-center">Promedio</th>
                    <th class="border-top-0 text-center">Nivel</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($d->detalle_dominio as $fila): ?>
                    <tr>
                      <td class="align-middle"><?php echo htmlspecialchars($fila->nombre); ?></td>
                      <td class="align-middle text-center font-weight-bold"><?php echo (int) $fila->calificacion; ?></td>
                      <td class="align-middle text-center">
                        <span class="badge <?php echo $badgesNivel[$fila->nivel_riesgo] ?? 'bg-secondary'; ?>">
                          <?php echo $etiquetasNivel[$fila->nivel_riesgo] ?? htmlspecialchars($fila->nivel_riesgo); ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Desglose por categoría -->
    <div class="col-12 col-lg-6 mb-4">
      <div class="card">
        <div class="card-header card-header-institucional">
          <h2 class="h5 mb-0 font-weight-bold">Desglose por categoría</h2>
        </div>
        <div class="card-body p-0">
          <?php if (empty($d->detalle_categoria)): ?>
            <div class="text-center text-muted py-4">Sin datos todavía.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="bg-light">
                  <tr>
                    <th class="border-top-0">Categoría</th>
                    <th class="border-top-0 text-center">Promedio</th>
                    <th class="border-top-0 text-center">Nivel</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($d->detalle_categoria as $fila): ?>
                    <tr>
                      <td class="align-middle"><?php echo htmlspecialchars($fila->nombre); ?></td>
                      <td class="align-middle text-center font-weight-bold"><?php echo (int) $fila->calificacion; ?></td>
                      <td class="align-middle text-center">
                        <span class="badge <?php echo $badgesNivel[$fila->nivel_riesgo] ?? 'bg-secondary'; ?>">
                          <?php echo $etiquetasNivel[$fila->nivel_riesgo] ?? htmlspecialchars($fila->nivel_riesgo); ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

  <?php endif; ?>
</div>

<?php require_once INCLUDES . 'admin/dashboardBottom.php'; ?>
