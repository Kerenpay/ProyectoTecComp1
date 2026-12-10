<?php require_once INCLUDES . 'header.php'; ?>
<?php require_once INCLUDES . 'navbar.php'; ?>

<!--
  Vista de acceso público al cuestionario NOM-035.
  El encuestado captura su token de acceso y su identificación mínima
  (nombre y número de servidor público, RF-03).
-->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">

      <!-- Flash notifications de Bee Framework -->
      <?php echo Flasher::flash(); ?>

      <!-- Tarjeta principal de acceso -->
      <div class="card shadow-sm border-0">
        <div style="height: 6px; background: linear-gradient(90deg, var(--edomex-guinda), var(--edomex-cafe), var(--edomex-oro));"></div>
        <div class="card-body p-4 p-md-5">

          <div class="text-center mb-4">
            <div class="icon-circle bg-guinda-50 text-guinda mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.5rem;">
              <i class="fas fa-id-card-alt"></i>
            </div>
            <h1 class="h4 fw-bold text-dark mb-2">Cuestionario NOM-035</h1>
            <p class="small text-muted mb-0">
              Identificación de factores de riesgo psicosocial y evaluación del entorno organizacional
            </p>
          </div>

          <form action="<?php echo get_base_url(); ?>cuestionario/post_acceso" method="post">
            <?php echo insert_inputs(); // csrf + campos ocultos requeridos por Bee ?>

            <!-- Token de acceso -->
            <div class="mb-3">
              <label for="token" class="small fw-bold text-uppercase text-muted">
                Token de acceso <span class="text-guinda">*</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="fas fa-key text-muted"></i></span>
                <input
                  type="text"
                  id="token"
                  name="token"
                  required
                  placeholder="Ej. TKN-CT-2026-X8A"
                  class="form-control text-uppercase fw-bold"
                  style="font-family: monospace; letter-spacing: 0.5px;"
                  autocomplete="off"
                >
              </div>
              <small class="form-text text-muted">
                Proporcionado por el administrador de tu centro de trabajo.
              </small>
            </div>

            <!-- Nombre completo -->
            <div class="mb-3">
              <label for="nombre" class="small fw-bold text-uppercase text-muted">
                Nombre completo <span class="text-guinda">*</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                <input
                  type="text"
                  id="nombre"
                  name="nombre"
                  required
                  placeholder="Nombre(s) y Apellidos"
                  class="form-control"
                  autocomplete="name"
                >
              </div>
            </div>

            <!-- Número de servidor público -->
            <div class="mb-4">
              <label for="numero_servidor_publico" class="small fw-bold text-uppercase text-muted">
                Número de Servidor Público <span class="text-guinda">*</span>
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="fas fa-hashtag text-muted"></i></span>
                <input
                  type="text"
                  id="numero_servidor_publico"
                  name="numero_servidor_publico"
                  required
                  placeholder="Ej. 10458923"
                  class="form-control"
                  autocomplete="off"
                >
              </div>
            </div>

            <!-- Aviso de Privacidad y Confidencialidad (RNF-01) -->
            <div class="rounded p-3 mb-4 small d-flex" style="background-color: var(--edomex-arena-light); border: 1px solid var(--edomex-arena);">
              <i class="fas fa-shield-alt text-guinda me-2 mt-1"></i>
              <div class="text-dark">
                <strong>Aviso de Confidencialidad:</strong> Tus respuestas son confidenciales y serán tratadas exclusivamente con fines estadísticos y de diagnóstico conforme a la NOM-035-STPS-2018.
              </div>
            </div>

            <!-- Botón de Envío -->
            <button type="submit" class="btn btn-guinda w-100 py-2 fw-bold">
              Comenzar cuestionario <i class="fas fa-arrow-right ms-1"></i>
            </button>
          </form>
        </div>
      </div>

      <!-- Indicador inferior de soporte -->
      <p class="text-center small text-muted mt-3 mb-1">
        ¿Tienes problemas para acceder? Contacta a la coordinación administrativa de tu centro de trabajo.
      </p>

      <!--
        Enlace secundario al login administrativo — discreto y separado del
        CTA principal a propósito, para no mezclar los dos puntos de acceso
        (encuestado por token vs. administrador/súper usuario por cuenta).
      -->
      <p class="text-center">
        <a href="<?php echo get_base_url(); ?>login" class="small text-muted">
          Acceso administrativo
        </a>
      </p>

    </div>
  </div>
</div>

<?php require_once INCLUDES . 'footer.php'; ?>
