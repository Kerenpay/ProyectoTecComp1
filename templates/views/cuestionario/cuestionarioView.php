<?php require_once INCLUDES . 'header.php'; ?>
<?php require_once INCLUDES . 'navbar.php'; ?>

<!--
  Flujo de preguntas del cuestionario NOM-035 (Guía II o III)
  RF-01: Escala Likert de 5 opciones (Siempre a Nunca).
  RF-02: Lógica condicional por preguntas-filtro (Clientes / Jefatura).
  RF-04: Validación de obligatoriedad antes del envío (autoritativa en el
  servidor — ver cuestionarioController::post_responder() — el JS de aquí
  sólo es para que, en el camino normal, no se pueda avanzar sin responder).
  RNF-03: Una pregunta a la vez (estilo wizard) para que no se sienta
  eterno — en vez de las ~40 preguntas apiladas en una sola página.
-->

<?php
// Reactivos obligatorios y opciones de la escala Likert: datos reales del
// instrumento (reactivoModel/opcionRespuestaModel), inyectados por
// cuestionarioController::responder(). Si llegan vacíos no se inventan
// preguntas de relleno — se muestra un estado vacío explícito más abajo.
$reactivosList  = $d->reactivos ?? [];
$opcionesLikert = $d->opciones ?? [];
$filtros        = $d->filtros ?? []; // [0] = clientes (orden 1), [1] = jefe (orden 2), ver preguntaFiltroModel
?>

<style>
  /* Wizard de una pregunta a la vez: oculto por defecto, el JS muestra sólo
     el paso activo. Separado de las utilidades d-none/d-flex de Bootstrap
     a propósito (ambas usan !important sobre display, combinarlas en el
     mismo elemento es ambiguo). */
  .wizard-step { display: none; }
  .wizard-step.is-active { display: block; }
</style>

<!-- Barra de progreso flotante / sticky -->
<div class="sticky-top bg-white border-bottom shadow-sm">
  <div class="container py-2 d-flex align-items-center justify-content-between" style="gap: 1rem;">
    <div class="d-flex align-items-center text-truncate">
      <span class="icon-circle bg-guinda-50 text-guinda me-2 flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.7rem;">
        <i class="fas fa-tasks"></i>
      </span>
      <span id="stepCounter" class="small fw-bold text-dark text-truncate">Comencemos</span>
    </div>
    <div class="d-flex align-items-center flex-shrink-0" style="width: 160px; max-width: 45%;">
      <div class="progress flex-grow-1 me-2" style="height: 8px;">
        <div id="progressBar" class="progress-bar bg-guinda" role="progressbar" style="width: 0%;"></div>
      </div>
      <span id="progressText" class="small fw-bold text-guinda" style="min-width: 2.5rem; text-align: right;">0%</span>
    </div>
  </div>
</div>

<div class="container py-4 py-md-5">

  <!-- Notificaciones de Bee Framework -->
  <?php echo Flasher::flash(); ?>

  <!-- Aviso de validación del lado del cliente (atajo de UX; la validación
       real y autoritativa ocurre siempre en el servidor) -->
  <div id="wizardWarning" class="alert alert-warning d-none mx-auto" style="max-width: 640px;" role="alert"></div>

  <form id="formCuestionario" action="<?php echo get_base_url(); ?>cuestionario/post_responder" method="post">
    <?php echo insert_inputs(); ?>
    <input type="hidden" name="token" value="<?php echo isset($d->token) ? htmlspecialchars($d->token) : ''; ?>">

    <div id="wizardStage">

      <!-- Paso 0: introducción -->
      <div class="wizard-step is-active" data-kind="intro">
        <div class="card border-0 shadow-sm mx-auto" style="max-width: 640px;">
          <div style="height: 4px; background: var(--edomex-oro);"></div>
          <div class="card-body p-4 p-md-5 text-center">
            <div class="icon-circle bg-guinda-50 text-guinda mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.3rem;">
              <i class="fas fa-clipboard-list"></i>
            </div>
            <h1 class="h5 fw-bold text-dark mb-1">
              <?php echo isset($d->guia_nombre) ? htmlspecialchars($d->guia_nombre) : 'Cuestionario de Clima Laboral (NOM-035)'; ?>
            </h1>
            <p class="text-muted small mb-4">
              <?php echo count($reactivosList); ?> preguntas · se responde una por una, a tu ritmo
            </p>
            <p class="mb-2">
              Para responder, considera las condiciones de tu trabajo durante las <strong>últimas cuatro semanas</strong>.
            </p>
            <p class="text-muted small mb-4">
              Selecciona con total sinceridad la opción que mejor refleje tu situación diaria. No hay respuestas correctas ni incorrectas, y puedes retroceder para corregir cualquier respuesta antes de enviar.
            </p>
            <button type="button" class="btn btn-guinda px-4 py-2 fw-bold" id="btnComenzar">
              Comenzar <i class="fas fa-arrow-right ms-1"></i>
            </button>
          </div>
        </div>
      </div>

      <?php if (empty($reactivosList)): ?>
        <div class="wizard-step" data-kind="reactivo">
          <div class="card border-0 shadow-sm mx-auto text-center text-muted p-4" style="max-width: 640px;">
            No hay preguntas disponibles para este cuestionario en este momento.
          </div>
        </div>
      <?php endif; ?>

      <!-- Preguntas regulares -->
      <?php foreach ($reactivosList as $reactivo): ?>
        <div class="wizard-step" data-kind="reactivo" data-required-name="respuestas[<?php echo $reactivo->id; ?>]">
          <div class="card border-0 shadow-sm mx-auto" style="max-width: 640px;">
            <div class="card-body p-4 p-md-5 text-center">
              <?php if (!empty($reactivo->categoria_nombre)): ?>
                <span class="badge bg-light text-muted mb-3"><?php echo htmlspecialchars($reactivo->categoria_nombre); ?></span>
              <?php endif; ?>
              <h2 class="h4 fw-bold text-dark mb-4"><?php echo htmlspecialchars($reactivo->texto); ?></h2>

              <div class="d-flex flex-wrap justify-content-center gap-2">
                <?php foreach ($opcionesLikert as $opcion): ?>
                  <input
                    type="radio"
                    id="r<?php echo $reactivo->id; ?>_o<?php echo $opcion->id; ?>"
                    name="respuestas[<?php echo $reactivo->id; ?>]"
                    value="<?php echo $opcion->id; ?>"
                    class="btn-check wizard-answer"
                    autocomplete="off"
                  >
                  <label class="btn btn-outline-primary btn-lg" style="flex: 1 1 auto; min-width: 110px;"
                         for="r<?php echo $reactivo->id; ?>_o<?php echo $opcion->id; ?>">
                    <?php echo htmlspecialchars($opcion->etiqueta); ?>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mx-auto mt-3" style="max-width: 640px;">
            <button type="button" class="btn btn-link text-muted wizard-prev">
              <i class="fas fa-arrow-left me-1"></i> Anterior
            </button>
            <button type="button" class="btn btn-guinda px-4 wizard-next" disabled>
              Siguiente <i class="fas fa-arrow-right ms-1"></i>
            </button>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- PREGUNTAS-FILTRO (RF-02): clientes (orden 1) y jefatura (orden 2).
           Cada una habilita/deshabilita su propio bloque de pasos
           condicionales según la respuesta Sí/No. -->
      <?php foreach ($filtros as $bloque):
        $filtro      = $bloque->pregunta;
        $esClientes  = (int) $filtro->orden === 1;
        $nombreCampo = $esClientes ? 'atiende_clientes' : 'es_jefe';
        $icono       = $esClientes ? 'fa-users' : 'fa-user-tie';
      ?>
        <div class="wizard-step" data-kind="filtro" data-required-name="<?php echo $nombreCampo; ?>">
          <div class="card border-0 shadow-sm mx-auto" style="max-width: 640px; border: 2px solid var(--edomex-arena) !important; background-color: var(--edomex-arena-50);">
            <div class="card-body p-4 p-md-5 text-center">
              <div class="icon-circle mx-auto mb-3" style="background-color: rgba(188,149,91,0.2); color: var(--edomex-cafe);">
                <i class="fas <?php echo $icono; ?>"></i>
              </div>
              <span class="d-block text-uppercase fw-bold text-cafe mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Pregunta de Clasificación</span>
              <h2 class="h4 fw-bold text-dark mb-4"><?php echo htmlspecialchars($filtro->texto); ?></h2>

              <div class="d-flex justify-content-center gap-2">
                <input type="radio" class="btn-check wizard-answer wizard-filtro" name="<?php echo $nombreCampo; ?>" id="<?php echo $nombreCampo; ?>_si" value="1" autocomplete="off">
                <label class="btn btn-outline-primary btn-lg" style="min-width: 140px;" for="<?php echo $nombreCampo; ?>_si">Sí</label>

                <input type="radio" class="btn-check wizard-answer wizard-filtro" name="<?php echo $nombreCampo; ?>" id="<?php echo $nombreCampo; ?>_no" value="0" autocomplete="off" checked>
                <label class="btn btn-outline-secondary btn-lg" style="min-width: 140px;" for="<?php echo $nombreCampo; ?>_no">No</label>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mx-auto mt-3" style="max-width: 640px;">
            <button type="button" class="btn btn-link text-muted wizard-prev">
              <i class="fas fa-arrow-left me-1"></i> Anterior
            </button>
            <button type="button" class="btn btn-guinda px-4 wizard-next">
              Siguiente <i class="fas fa-arrow-right ms-1"></i>
            </button>
          </div>
        </div>

        <!-- Reactivos condicionales: sólo entran en la secuencia de
             navegación si el filtro de arriba quedó en "Sí" -->
        <?php foreach ($bloque->reactivos as $reactivo): ?>
          <div class="wizard-step" data-kind="reactivo" data-required-name="respuestas[<?php echo $reactivo->id; ?>]" data-conditional-on="<?php echo $nombreCampo; ?>">
            <div class="card border-0 shadow-sm mx-auto" style="max-width: 640px;">
              <div class="card-body p-4 p-md-5 text-center">
                <span class="badge mb-3" style="background-color: var(--edomex-arena-light); color: var(--edomex-cafe);">Pregunta adicional</span>
                <h2 class="h4 fw-bold text-dark mb-4"><?php echo htmlspecialchars($reactivo->texto); ?></h2>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                  <?php foreach ($opcionesLikert as $opcion): ?>
                    <input
                      type="radio"
                      id="r<?php echo $reactivo->id; ?>_o<?php echo $opcion->id; ?>"
                      name="respuestas[<?php echo $reactivo->id; ?>]"
                      value="<?php echo $opcion->id; ?>"
                      class="btn-check wizard-answer"
                      autocomplete="off"
                    >
                    <label class="btn btn-outline-primary btn-lg" style="flex: 1 1 auto; min-width: 110px;"
                           for="r<?php echo $reactivo->id; ?>_o<?php echo $opcion->id; ?>">
                      <?php echo htmlspecialchars($opcion->etiqueta); ?>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mx-auto mt-3" style="max-width: 640px;">
              <button type="button" class="btn btn-link text-muted wizard-prev">
                <i class="fas fa-arrow-left me-1"></i> Anterior
              </button>
              <button type="button" class="btn btn-guinda px-4 wizard-next" disabled>
                Siguiente <i class="fas fa-arrow-right ms-1"></i>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>

      <!-- Paso final: confirmación y envío -->
      <div class="wizard-step" data-kind="final">
        <div class="card border-0 shadow mx-auto p-4 p-md-5 text-center" style="max-width: 640px; background: linear-gradient(135deg, #2b2b2b 0%, #1a1a1a 100%);">
          <div class="icon-circle bg-white bg-opacity-10 text-white mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.3rem;">
            <i class="fas fa-paper-plane"></i>
          </div>
          <h2 class="h5 fw-bold text-white mb-2">¿Has completado todas tus respuestas?</h2>
          <p class="small mb-4" style="color: rgba(255,255,255,0.65);">
            Una vez enviado el cuestionario no se podrán modificar las respuestas.
          </p>
          <button type="submit" id="btnEnviar" class="btn btn-guinda px-4 py-2 fw-bold">
            <i class="fas fa-paper-plane me-2"></i> Enviar cuestionario
          </button>
        </div>

        <div class="text-center mt-3">
          <button type="button" class="btn btn-link text-muted wizard-prev">
            <i class="fas fa-arrow-left me-1"></i> Revisar la última pregunta
          </button>
        </div>
      </div>

    </div>
  </form>

</div>

<!-- Script del wizard: navegación paso a paso, avance automático al
     responder, lógica condicional de los filtros y progreso real. -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const steps         = Array.from(document.querySelectorAll('.wizard-step'));
  const progressBar   = document.getElementById('progressBar');
  const progressText  = document.getElementById('progressText');
  const stepCounterEl = document.getElementById('stepCounter');
  const warningEl     = document.getElementById('wizardWarning');
  const stage         = document.getElementById('wizardStage');
  let currentIndex    = steps.findIndex(s => s.dataset.kind === 'intro');

  // Un paso condicional (reactivo dentro de un bloque de filtro) sólo
  // cuenta como parte de la secuencia si su filtro quedó en "Sí".
  function isStepActive(step) {
    const condOn = step.dataset.conditionalOn;
    if (!condOn) return true;
    const checked = document.querySelector('input[name="' + condOn + '"]:checked');
    return !!checked && checked.value === '1';
  }

  function stepHasAnswer(step) {
    const kind = step.dataset.kind;
    if (kind === 'intro' || kind === 'final') return true;
    const name = step.dataset.requiredName;
    return !!document.querySelector('input[name="' + name + '"]:checked');
  }

  function getActiveQuestionSteps() {
    return steps.filter(s => s.dataset.kind !== 'intro' && s.dataset.kind !== 'final' && isStepActive(s));
  }

  function findNext(from) {
    for (let i = from + 1; i < steps.length; i++) {
      if (isStepActive(steps[i])) return i;
    }
    return null;
  }

  function findPrev(from) {
    for (let i = from - 1; i >= 0; i--) {
      if (isStepActive(steps[i])) return i;
    }
    return null;
  }

  function updateNextButtonState(step) {
    const btn = step.querySelector('.wizard-next');
    if (btn) btn.disabled = !stepHasAnswer(step);
  }

  function updateProgress() {
    const step   = steps[currentIndex];
    const kind   = step.dataset.kind;
    const active = getActiveQuestionSteps();
    const total  = active.length;
    let posicion;

    if (kind === 'intro') {
      posicion = 0;
      stepCounterEl.textContent = 'Comencemos';
    } else if (kind === 'final') {
      posicion = total;
      stepCounterEl.textContent = '¡Listo para enviar!';
    } else {
      posicion = active.indexOf(step) + 1;
      stepCounterEl.textContent = 'Pregunta ' + posicion + ' de ' + total;
    }

    const porcentaje = total > 0 ? Math.round((posicion / total) * 100) : 0;
    progressBar.style.width = porcentaje + '%';
    progressText.textContent = porcentaje + '%';
  }

  function showStep(index) {
    steps[currentIndex].classList.remove('is-active');
    currentIndex = index;
    const step = steps[currentIndex];
    step.classList.add('is-active');
    updateNextButtonState(step);
    updateProgress();
    warningEl.classList.add('d-none');
    try {
      stage.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (e) {
      // navegadores muy antiguos sin scrollIntoView con opciones: no es crítico
    }
  }

  function goNext() {
    const n = findNext(currentIndex);
    if (n !== null) showStep(n);
  }

  function goPrev() {
    const p = findPrev(currentIndex);
    if (p !== null) showStep(p);
  }

  document.getElementById('btnComenzar').addEventListener('click', goNext);
  document.querySelectorAll('.wizard-next').forEach(btn => btn.addEventListener('click', goNext));
  document.querySelectorAll('.wizard-prev').forEach(btn => btn.addEventListener('click', goPrev));

  // Al responder, habilitar "Siguiente" y avanzar automáticamente (con un
  // pequeño retraso para que se vea el estado seleccionado) — la mayoría
  // de las personas no necesitará tocar el botón.
  document.querySelectorAll('.wizard-answer').forEach(radio => {
    radio.addEventListener('change', () => {
      const step = steps[currentIndex];
      updateNextButtonState(step);
      window.setTimeout(() => {
        if (steps[currentIndex] === step) goNext();
      }, 350);
    });
  });

  // Red de seguridad del lado del cliente antes de enviar: si por algún
  // motivo (navegación hacia atrás del navegador, etc.) quedó una
  // pregunta activa sin responder, no se envía — se regresa a esa
  // pregunta. La validación real y definitiva siempre ocurre en el
  // servidor (cuestionarioController::post_responder()).
  document.getElementById('formCuestionario').addEventListener('submit', (e) => {
    const sinResponder = getActiveQuestionSteps().find(s => !stepHasAnswer(s));
    if (sinResponder) {
      e.preventDefault();
      warningEl.textContent = 'Falta responder una pregunta antes de enviar el cuestionario.';
      warningEl.classList.remove('d-none');
      showStep(steps.indexOf(sinResponder));
    }
  });

  updateProgress();
});
</script>

<?php require_once INCLUDES . 'footer.php'; ?>
