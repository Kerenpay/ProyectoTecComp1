<?php if (defined('CONTROLLER') && CONTROLLER === 'cuestionario'): ?>
<!-- Encabezado Institucional Edoméx - Módulo Cuestionario -->
<header class="topbar-institucional" style="border-bottom: 4px solid var(--edomex-oro);">
  <div class="container py-2 d-flex flex-column flex-sm-row align-items-center justify-content-between">
    <div class="d-flex align-items-center mb-2 mb-sm-0">
      <!--
        El escudo de Edoméx (assets/images/escudoEdomex.svg) es un lockup
        horizontal en tonos oscuros — igual que en el sidebar (institucional.css
        fuerza fondo blanco en .sidebar-brand) y en loginView.php (panel
        crema), necesita una base clara detrás para verse bien; nunca va
        directo sobre el guinda.
      -->
      <div class="d-flex align-items-center justify-content-center bg-white rounded shadow-sm me-3" style="width: 112px; height: 42px; padding: 5px 10px;">
        <img src="<?php echo URL; ?>assets/images/escudoEdomex.svg" alt="Estado de México" style="max-width: 100%; max-height: 100%;">
      </div>
      <div>
        <span class="d-block text-uppercase fw-bold" style="font-size: 0.68rem; letter-spacing: 1px; color: var(--edomex-arena-light);">Gobierno del Estado de México</span>
        <span class="d-block fw-bold">Secretaría de Cultura y Turismo</span>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <span class="badge me-2" style="background-color: rgba(255,255,255,0.15); color: var(--edomex-arena-light); border: 1px solid rgba(255,255,255,0.3);">
        <i class="fas fa-shield-alt me-1" style="color: var(--edomex-oro);"></i> NOM-035-STPS-2018
      </span>
      <span class="d-none d-md-inline small" style="color: rgba(255,255,255,0.75);">Factores de Riesgo Psicosocial</span>
    </div>
  </div>
</header>
<main class="flex-grow-1">
<?php else: ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="<?php echo get_base_url(); ?>">
      <img src="<?php echo get_logo(); ?>" alt="<?php echo get_sitename(); ?>" width="100px">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="<?php echo get_base_url(); ?>">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tienda">Tienda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link position-relative" href="carrito"><i class="fas fa-shopping-cart fa-fw"></i>
            <span class="position-absolute start-100 translate-middle badge rounded-pill bg-danger d-none d-lg-inline" style="top: 10px;">
              <?php echo $d->cart->totalItems; ?>
              <span class="visually-hidden">Carrito de compras</span>
            </span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="main_wrapper" style="min-height: 95vh;">
<?php endif; ?>