<?php
/**
 * Plantilla de contenido para el PDF de resultado individual.
 *
 * NO se renderiza con View::render() (no lleva header.php/footer.php del
 * sitio); su HTML se captura con ob_start()/ob_get_clean() en
 * resultadosController::pdf_individual() y se pasa como $content a BeePdf,
 * que internamente usa Dompdf. Por ello el CSS va en <style> embebido
 * (Dompdf no carga hojas de estilo externas por defecto, y su soporte CSS
 * es limitado — se evita flexbox/grid, sólo tablas y bloques simples).
 *
 * Variables esperadas ($d construido a mano en pdf_individual(), misma
 * conversión a stdClass que usa Bee):
 *   $d->aplicacion -- aplicacionModel::by_id()
 *   $d->guia       -- guiaModel::by_id()
 *   $d->resultado  -- resultadoModel::por_aplicacion()
 *   $d->detalle    -- resultadoDetalleModel::por_resultado(), con 'nombre' ya resuelto
 */
$etiquetasNivel =
[
  'nulo'     => 'Nulo o despreciable',
  'bajo'     => 'Bajo',
  'medio'    => 'Medio',
  'alto'     => 'Alto',
  'muy_alto' => 'Muy alto'
];
$coloresNivel =
[
  'nulo'     => '#00A86B',
  'bajo'     => '#3B82F6',
  'medio'    => '#F59E0B',
  'alto'     => '#F97316',
  'muy_alto' => '#DC2626'
];

$categorias = array_filter($d->detalle ?? [], fn($fila) => $fila->nivel_agregacion === 'categoria');
$dominios   = array_filter($d->detalle ?? [], fn($fila) => $fila->nivel_agregacion === 'dominio');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: Arial, sans-serif; color: #212529; font-size: 12px; }
    h1 { color: #9F2241; font-size: 18px; margin-bottom: 2px; }
    .marca { color: #965F36; font-size: 11px; margin-top: 0; margin-bottom: 20px; }
    .encabezado { border-bottom: 3px solid #BC955B; padding-bottom: 10px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { text-align: left; padding: 6px 8px; border-bottom: 1px solid #ddd; font-size: 11px; }
    th { background-color: #FBF4F5; color: #7A1A32; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px; }
    .etiqueta { color: #6c757d; width: 220px; }
    .calificacion-final { font-size: 36px; font-weight: bold; color: #212529; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 4px; color: #fff; font-weight: bold; font-size: 11px; }
    .text-center { text-align: center; }
    .seccion-titulo { font-size: 13px; font-weight: bold; color: #7A1A32; margin-bottom: 8px; border-left: 4px solid #9F2241; padding-left: 8px; }
    .footer-nota { font-size: 9px; color: #999; margin-top: 30px; }
  </style>
</head>
<body>
  <div class="encabezado">
    <h1>Resultado individual &mdash; NOM-035-STPS-2018</h1>
    <p class="marca">Secretaría de Cultura y Turismo del Estado de México</p>
  </div>

  <?php if (empty($d->aplicacion)): ?>
    <p>Esta aplicación no existe.</p>
  <?php else: ?>

    <div class="seccion-titulo">Identidad del encuestado</div>
    <table>
      <tr><td class="etiqueta">Nombre</td><td><?php echo htmlspecialchars($d->aplicacion->nombre); ?></td></tr>
      <tr><td class="etiqueta">Número de servidor público</td><td><?php echo htmlspecialchars($d->aplicacion->numero_servidor_publico); ?></td></tr>
      <tr><td class="etiqueta">Guía aplicada</td><td><?php echo htmlspecialchars($d->guia->nombre ?? '—'); ?></td></tr>
      <tr><td class="etiqueta">Fecha de envío</td><td><?php echo htmlspecialchars($d->aplicacion->updated_at); ?></td></tr>
    </table>

    <?php if (empty($d->resultado)): ?>
      <p>Esta aplicación todavía no tiene un resultado calculado (estado: <?php echo htmlspecialchars($d->aplicacion->estado); ?>).</p>
    <?php else: ?>

      <div class="seccion-titulo">Calificación final</div>
      <table>
        <tr>
          <td style="width: 50%;">
            <span class="calificacion-final"><?php echo (int) $d->resultado->calificacion_final; ?></span> puntos
          </td>
          <td class="text-center">
            <span class="badge" style="background-color: <?php echo $coloresNivel[$d->resultado->nivel_riesgo] ?? '#6c757d'; ?>;">
              <?php echo $etiquetasNivel[$d->resultado->nivel_riesgo] ?? htmlspecialchars($d->resultado->nivel_riesgo); ?>
            </span>
          </td>
        </tr>
      </table>

      <div class="seccion-titulo">Desglose por categoría</div>
      <table>
        <thead>
          <tr><th>Categoría</th><th class="text-center">Calificación</th><th class="text-center">Nivel</th></tr>
        </thead>
        <tbody>
          <?php foreach ($categorias as $fila): ?>
            <tr>
              <td><?php echo htmlspecialchars($fila->nombre); ?></td>
              <td class="text-center"><?php echo (int) $fila->calificacion; ?></td>
              <td class="text-center">
                <span class="badge" style="background-color: <?php echo $coloresNivel[$fila->nivel_riesgo] ?? '#6c757d'; ?>;">
                  <?php echo $etiquetasNivel[$fila->nivel_riesgo] ?? htmlspecialchars($fila->nivel_riesgo); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="seccion-titulo">Desglose por dominio</div>
      <table>
        <thead>
          <tr><th>Dominio</th><th class="text-center">Calificación</th><th class="text-center">Nivel</th></tr>
        </thead>
        <tbody>
          <?php foreach ($dominios as $fila): ?>
            <tr>
              <td><?php echo htmlspecialchars($fila->nombre); ?></td>
              <td class="text-center"><?php echo (int) $fila->calificacion; ?></td>
              <td class="text-center">
                <span class="badge" style="background-color: <?php echo $coloresNivel[$fila->nivel_riesgo] ?? '#6c757d'; ?>;">
                  <?php echo $etiquetasNivel[$fila->nivel_riesgo] ?? htmlspecialchars($fila->nivel_riesgo); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    <?php endif; ?>
  <?php endif; ?>

  <p class="footer-nota">Generado el <?php echo date('d/m/Y H:i'); ?> &mdash; documento confidencial, uso exclusivo de la Secretaría.</p>
</body>
</html>
