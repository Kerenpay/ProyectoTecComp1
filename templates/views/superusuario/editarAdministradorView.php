<?php require_once INCLUDES . 'admin/dashboardTop.php'; ?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-6">

    <a href="<?php echo get_base_url(); ?>superusuario/administradores"
       class="btn btn-sm btn-outline-secondary mb-3">
      <i class="fas fa-arrow-left mr-1"></i> Volver
    </a>

    <div class="card">
      <div class="card-header card-header-institucional">
        <i class="fas fa-edit mr-1"></i> Editar administrador
      </div>
      <div class="card-body">
        <form action="<?php echo get_base_url(); ?>superusuario/post_editar_administrador" method="post">
          <?php echo insert_inputs(); ?>
          <input type="hidden" name="id" value="<?php echo isset($d->administrador->id) ? htmlspecialchars($d->administrador->id) : ''; ?>">

          <div class="mb-3">
            <label for="username" class="form-label text-dark">
              Nombre de usuario <span class="text-danger">*</span>
            </label>
            <input
              type="text"
              class="form-control"
              id="username"
              name="username"
              value="<?php echo isset($d->administrador->username) ? htmlspecialchars($d->administrador->username) : ''; ?>"
              required
              autocomplete="username"
            >
            <small class="form-text text-muted">
              Sin espacios ni caracteres especiales.
            </small>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label text-dark">
              Correo electrónico <span class="text-danger">*</span>
            </label>
            <input
              type="email"
              class="form-control"
              id="email"
              name="email"
              value="<?php echo isset($d->administrador->email) ? htmlspecialchars($d->administrador->email) : ''; ?>"
              required
              autocomplete="email"
            >
            <small class="form-text text-muted">
              Debe ser un correo institucional.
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
