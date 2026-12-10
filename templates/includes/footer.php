<?php if (defined('CONTROLLER') && CONTROLLER === 'cuestionario'): ?>
</main>
<footer class="mt-auto bg-white border-top" style="font-size: 0.8rem; border-top-color: var(--edomex-arena) !important;">
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between" style="gap: 1rem;">
      <div class="d-flex align-items-center text-center text-md-start">
        <img src="<?php echo URL; ?>assets/images/escudoEdomex.svg" alt="Estado de México"
             class="me-3 d-none d-sm-block" style="height: 30px; opacity: 0.8;">
        <div>
          <p class="fw-bold text-dark mb-0">&copy; <?php echo date('Y'); ?> Secretaría de Cultura y Turismo &mdash; Gobierno del Estado de México.</p>
          <p class="text-muted mb-0">Plataforma de Aplicación y Evaluación NOM-035-STPS-2018 &middot; Cumplimiento normativo confidencial</p>
        </div>
      </div>
      <div class="d-flex align-items-center" style="gap: 0.5rem;">
        <span class="badge bg-guinda-50 text-guinda px-3 py-2">
          <i class="fas fa-lock me-1"></i> Datos protegidos
        </span>
        <span class="badge bg-guinda-50 text-guinda px-3 py-2">
          <i class="fas fa-user-shield me-1"></i> Confidencialidad
        </span>
      </div>
    </div>
  </div>
</footer>
<?php else: ?>
</div>
<footer class="bg-light py-3 border-top">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <span>Desarrollado con <i class="fas fa-heart text-danger"></i> por <a class="text-decoration-none text-primary" href="https://www.academy.joystick.com.mx">Joystick</a>.</span>
      <span><?php echo sprintf('Hecho con %s %s', get_bee_name(), get_bee_version()); ?>.</span>
    </div>
  </div>
</footer>
<?php endif; ?>

<!-- footer.php -->
<?php require_once INCLUDES . 'scripts.php'; ?>
</body>

</html>