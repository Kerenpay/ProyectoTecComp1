<?php require_once INCLUDES . 'admin/dashboardTop.php'; ?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-6">

    <a href="<?php echo get_base_url(); ?>administrador/centros_trabajo"
       class="btn btn-sm btn-outline-secondary mb-3">
      <i class="fas fa-arrow-left mr-1"></i> Volver
    </a>

    <div class="card">
      <div class="card-header card-header-institucional">
        <i class="fas fa-edit mr-1"></i> Editar centro de trabajo
      </div>
      <div class="card-body">
        <form action="<?php echo get_base_url(); ?>administrador/post_editar_centro_trabajo" method="post">
          <?php echo insert_inputs(); ?>
          <input type="hidden" name="id" value="<?php echo isset($d->centro->id) ? htmlspecialchars($d->centro->id) : ''; ?>">

          <div class="mb-3">
            <label for="nombre" class="form-label text-dark">
              Nombre del centro de trabajo <span class="text-danger">*</span>
            </label>
            <input
              type="text"
              class="form-control"
              id="nombre"
              name="nombre"
              value="<?php echo isset($d->centro->nombre) ? htmlspecialchars($d->centro->nombre) : ''; ?>"
              required
            >
          </div>

          <div class="mb-3">
            <label for="num_trabajadores" class="form-label text-dark">
              Número de trabajadores <span class="text-danger">*</span>
            </label>
            <input
              type="number"
              class="form-control"
              id="num_trabajadores"
              name="num_trabajadores"
              value="<?php echo isset($d->centro->num_trabajadores) ? (int) $d->centro->num_trabajadores : ''; ?>"
              min="1"
              required
            >
            <small class="form-text text-muted">
              16 a 50 trabajadores: Guía II. Más de 50: Guía III. 15 o menos: no requiere cuestionario (RF-00) y la edición se rechazará.
            </small>
          </div>

          <button class="btn btn-guinda" type="submit">
            Guardar cambios
          </button>
        </form>
      </div>
    </div>

  </div>
</div>

<?php require_once INCLUDES . 'admin/dashboardBottom.php'; ?>
