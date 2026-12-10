<?php require_once INCLUDES . 'header.php'; ?>
<?php require_once INCLUDES . 'navbar.php'; ?>

<!-- Pantalla de confirmación tras el envío exitoso del cuestionario -->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

      <div class="card border-0 shadow text-center">
        <div style="height: 6px; background: linear-gradient(90deg, #10B981, var(--edomex-oro), var(--edomex-guinda));"></div>
        <div class="card-body p-4 p-md-5">

          <!-- Icono de éxito -->
          <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
               style="width: 80px; height: 80px; background-color: #ECFDF5; color: #059669; font-size: 2rem; border: 1px solid #D1FAE5;">
            <i class="fas fa-check-circle"></i>
          </div>

          <span class="badge mb-3" style="background-color: #D1FAE5; color: #065F46; padding: 0.5rem 0.9rem;">
            <i class="fas fa-lock me-1"></i> Registro Concluido
          </span>

          <h1 class="h3 fw-bold text-dark mb-3">
            ¡Gracias por tu participación!
          </h1>

          <p class="text-muted mb-4">
            Tus respuestas han sido capturadas con éxito. Tu colaboración es fundamental para identificar factores de riesgo y promover un entorno laboral favorable en la <strong class="text-dark">Secretaría de Cultura y Turismo</strong>.
          </p>

          <!-- Tarjeta informativa de confidencialidad -->
          <div class="rounded p-3 mb-4 text-start bg-light border small">
            <div class="fw-bold text-dark mb-2">
              <i class="fas fa-info-circle text-guinda me-1"></i> Información sobre tu aplicación
            </div>
            <ul class="text-muted mb-0 ps-3">
              <li>Los resultados individuales se evalúan de forma confidencial conforme a la norma oficial.</li>
              <li>El reporte se integrará de forma agregada para el diagnóstico de tu centro de trabajo.</li>
              <li>Ya puedes cerrar esta ventana con total seguridad.</li>
            </ul>
          </div>

          <!-- Acción final -->
          <a href="<?php echo get_base_url(); ?>cuestionario" class="btn btn-outline-secondary px-4 py-2">
            <i class="fas fa-sign-out-alt me-2"></i> Finalizar y salir
          </a>

        </div>
      </div>

    </div>
  </div>
</div>

<?php require_once INCLUDES . 'footer.php'; ?>
