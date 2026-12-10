<?php require_once INCLUDES . 'admin/dashboardTop.php'; ?>

<!-- Tablero en pantalla con gráficas (RF-14), alimentado por
     resultados/datos-grafica/{centroTrabajoId} (JSON) -->

<!-- Barra de acciones -->
<div class="row mb-3">
  <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
    <a href="<?php echo get_base_url(); ?>administrador/centros_trabajo"
       class="btn btn-sm btn-outline-secondary mb-2">
      <i class="fas fa-arrow-left mr-1"></i> Volver
    </a>
    <a href="<?php echo get_base_url(); ?>resultados/agregado/<?php echo (int) $d->centro_trabajo_id; ?>"
       class="btn btn-sm btn-outline-guinda mb-2">
      <i class="fas fa-table mr-1"></i> Ver tabla de resultado agregado
    </a>
  </div>
</div>

<div class="row">
  <div class="col-12 mb-3">
    <h1 class="h5 font-weight-bold text-dark mb-0">
      Tablero de resultados — <?php echo htmlspecialchars($d->centro->nombre ?? ''); ?>
    </h1>
  </div>

  <div id="tableroEstadoVacio" class="col-12 d-none">
    <div class="alert alert-warning">
      Todavía no hay ninguna aplicación completada en este centro de trabajo — las gráficas estarán disponibles en cuanto al menos un encuestado responda el cuestionario.
    </div>
  </div>

  <div id="tableroGraficas" class="d-none" style="display: contents;">
    <div class="col-12 col-lg-5 mb-4">
      <div class="card h-100">
        <div class="card-header card-header-institucional">
          <h2 class="h6 mb-0 font-weight-bold">Distribución por nivel de riesgo</h2>
        </div>
        <div class="card-body">
          <canvas id="graficaNivelRiesgo"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-7 mb-4">
      <div class="card h-100">
        <div class="card-header card-header-institucional">
          <h2 class="h6 mb-0 font-weight-bold">Promedio por dominio</h2>
        </div>
        <div class="card-body">
          <canvas id="graficaDominios"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header card-header-institucional">
          <h2 class="h6 mb-0 font-weight-bold">Promedio por categoría</h2>
        </div>
        <div class="card-body">
          <canvas id="graficaCategorias"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const centroTrabajoId = <?php echo (int) $d->centro_trabajo_id; ?>;

  fetch('<?php echo get_base_url(); ?>resultados/datos-grafica/' + centroTrabajoId)
    .then(response => response.json())
    .then(payload => {
      const data = payload.data;

      if (!data || data.total_resultados === 0) {
        document.getElementById('tableroEstadoVacio').classList.remove('d-none');
        return;
      }

      document.getElementById('tableroGraficas').classList.remove('d-none');

      // Distribución por nivel de riesgo — dona, con la misma paleta
      // semántica que .badge-riesgo-* en todo el sistema.
      new Chart(document.getElementById('graficaNivelRiesgo').getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: data.distribucion_final.labels,
          datasets: [{
            data: data.distribucion_final.data,
            backgroundColor: data.distribucion_final.colores
          }]
        },
        options: {
          legend: { position: 'bottom' }
        }
      });

      // Promedio por dominio — barras horizontales (nombres largos)
      new Chart(document.getElementById('graficaDominios').getContext('2d'), {
        type: 'horizontalBar',
        data: {
          labels: data.detalle_dominio.labels,
          datasets: [{
            label: 'Calificación promedio',
            data: data.detalle_dominio.data,
            backgroundColor: '#9F2241'
          }]
        },
        options: {
          legend: { display: false },
          scales: {
            xAxes: [{ ticks: { beginAtZero: true } }]
          }
        }
      });

      // Promedio por categoría — barras horizontales
      new Chart(document.getElementById('graficaCategorias').getContext('2d'), {
        type: 'horizontalBar',
        data: {
          labels: data.detalle_categoria.labels,
          datasets: [{
            label: 'Calificación promedio',
            data: data.detalle_categoria.data,
            backgroundColor: '#BC955B'
          }]
        },
        options: {
          legend: { display: false },
          scales: {
            xAxes: [{ ticks: { beginAtZero: true } }]
          }
        }
      });
    });
});
</script>

<?php require_once INCLUDES . 'admin/dashboardBottom.php'; ?>
