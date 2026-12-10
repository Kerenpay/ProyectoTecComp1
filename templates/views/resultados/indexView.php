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

// $d->resultados / $d->distribucion llegan como arrays asociativos de PHP
// convertidos a stdClass (Bee hace json_decode(json_encode($data))), por
// eso el acceso es ->campo, no ['campo'].
$resultados = $d->resultados ?? [];
$totalResultados = count($resultados);
?>

<!-- Bienvenida + explicación del módulo -->
<div class="card border-0 mb-4" style="background: linear-gradient(135deg, var(--edomex-guinda) 0%, var(--edomex-guinda-dark) 100%);">
  <div class="card-body text-white py-4">
    <h1 class="h4 font-weight-bold mb-2 text-white">
      <i class="fas fa-chart-bar mr-2"></i>Resultados y reportes
    </h1>
    <p class="mb-0" style="opacity: 0.9;">
      Aquí ves todas las aplicaciones ya respondidas, con su calificación y
      nivel de riesgo psicosocial, dentro de los centros de trabajo que
      tienes a tu cargo. Haz clic en cualquier fila para ver el detalle
      completo y descargar el PDF.
    </p>
  </div>
</div>

<!-- Resumen en números -->
<div class="row">
  <div class="col-12 col-md-3 mb-4">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center">
        <div class="icon-circle bg-guinda-50 text-guinda mr-3">
          <i class="fas fa-clipboard-check"></i>
        </div>
        <div>
          <div class="h3 mb-0 font-weight-bold text-dark"><?php echo (int) $totalResultados; ?></div>
          <div class="small text-muted">Resultado(s) calculado(s)</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-3 mb-4">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center">
        <div class="icon-circle bg-arena text-cafe mr-3">
          <i class="fas fa-building"></i>
        </div>
        <div>
          <div class="h3 mb-0 font-weight-bold text-dark"><?php echo (int) ($d->total_centros ?? 0); ?></div>
          <div class="small text-muted">Centro(s) de trabajo a tu cargo</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-3 mb-4">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center">
        <div class="icon-circle mr-3" style="background-color: #FEF3C7; color: #B45309;">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
          <div class="h3 mb-0 font-weight-bold text-dark">
            <?php echo (int) (($d->distribucion->alto ?? 0) + ($d->distribucion->muy_alto ?? 0)); ?>
          </div>
          <div class="small text-muted">Con riesgo alto o muy alto</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-3 mb-4">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center">
        <div class="icon-circle mr-3" style="background-color: #D1FAE5; color: #047857;">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div>
          <div class="h3 mb-0 font-weight-bold text-dark">
            <?php echo (int) (($d->distribucion->nulo ?? 0) + ($d->distribucion->bajo ?? 0)); ?>
          </div>
          <div class="small text-muted">Con riesgo nulo o bajo</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Listado de resultados -->
<div class="card">
  <div class="card-header card-header-institucional">
    <i class="fas fa-list mr-1"></i> Todas las aplicaciones respondidas
  </div>
  <div class="card-body p-0">
    <?php if (empty($resultados)): ?>
      <div class="text-center text-muted py-5">
        <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
        <p class="mb-0">Todavía no hay resultados calculados en tus centros de trabajo.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="bg-light">
            <tr>
              <th class="border-top-0">Encuestado</th>
              <th class="border-top-0">Centro de trabajo</th>
              <th class="border-top-0 text-center">Calificación</th>
              <th class="border-top-0 text-center">Nivel de riesgo</th>
              <th class="border-top-0">Fecha</th>
              <th class="border-top-0 text-right">Detalle</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($resultados as $fila): ?>
              <tr>
                <td class="align-middle"><?php echo htmlspecialchars($fila->nombre); ?></td>
                <td class="align-middle"><?php echo htmlspecialchars($fila->centro_nombre); ?></td>
                <td class="align-middle text-center font-weight-bold">
                  <?php echo (int) $fila->calificacion; ?>
                </td>
                <td class="align-middle text-center">
                  <span class="badge <?php echo $badgesNivel[$fila->nivel_riesgo] ?? 'bg-secondary'; ?>">
                    <?php echo $etiquetasNivel[$fila->nivel_riesgo] ?? htmlspecialchars($fila->nivel_riesgo); ?>
                  </span>
                </td>
                <td class="align-middle text-muted small"><?php echo htmlspecialchars($fila->fecha); ?></td>
                <td class="align-middle text-right">
                  <a href="<?php echo get_base_url(); ?>resultados/individual/<?php echo (int) $fila->aplicacion_id; ?>"
                     class="btn btn-sm btn-outline-guinda">
                    Ver <i class="fas fa-arrow-right ml-1"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once INCLUDES . 'admin/dashboardBottom.php'; ?>
