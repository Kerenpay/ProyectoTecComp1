<!-- Fuentes Institucionales: Montserrat (títulos) e Inter (cuerpo) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- CSS Framework (Bootstrap 5) -->
<?php echo get_css_framework(); ?>

<!-- Font awesome 6 -->
<?php echo get_fontawesome(); ?>

<!-- Todo plugin adicional debe ir debajo de está línea -->

<!-- Sweet alert 2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css">

<!-- Toastr css -->
<?php echo get_toastr('styles'); ?>

<!-- Waitme css -->
<?php echo get_waitMe('styles'); ?>

<!-- Lightbox -->
<?php echo get_lightbox('styles'); ?>

<!-- CDN Vue js 3 | definido en settings.php -->
<?php echo get_vuejs(); ?>

<!-- Identidad institucional Edomex -->
<link rel="stylesheet" href="<?php echo CSS; ?>institucional.css">

<!-- Estilos registrados manualmente -->
<?php echo load_styles(); ?>