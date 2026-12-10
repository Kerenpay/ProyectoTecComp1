<?php
/**
 * Plantilla de contenido para el PDF de resultado agregado por centro de
 * trabajo. NO se renderiza con View::render(); su HTML se captura con
 * ob_start()/ob_get_clean() en resultadosController::pdf_agregado() y se
 * pasa como $content a BeePdf (Dompdf) — ver el docblock de pdf_individual()
 * en el controlador para el patrón real de uso de BeePdf.
 *
 * Variables esperadas ($d construido a mano en pdf_agregado(), misma
 * conversión a stdClass que usa Bee — ver resultadoModel::agregado_con_detalle()):
 *   $d->centro               -- centroTrabajoModel::by_id()
 *   $d->guia                 -- guiaModel::by_id()
 *   $d->total_resultados     -- int
 *   $d->promedio_final       -- int
 *   $d->nivel_promedio_final -- string|null
 *   $d->distribucion_final   -- objeto con 'nulo'/'bajo'/'medio'/'alto'/'muy_alto' => int
 *   $d->detalle_dominio      -- array de {nombre, calificacion, nivel_riesgo}
 *   $d->detalle_categoria    -- array de {nombre, calificacion, nivel_riesgo}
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
    <h1>Resultado agregado &mdash; NOM-035-STPS-2018</h1>
    <p class="marca">Secretaría de Cultura y Turismo del Estado de México</p>
  </div>

  <div class="seccion-titulo">Centro de trabajo</div>
  <table>
    <tr><td class="etiqueta">Nombre</td><td><?php echo htmlspecialchars($d->centro->nombre ?? '—'); ?></td></tr>
    <tr><td class="etiqueta">Número de trabajadores</td><td><?php echo (int) ($d->centro->num_trabajadores ?? 0); ?></td></tr>
    <tr><td class="etiqueta">Guía aplicada</td><td><?php echo htmlspecialchars($d->guia->nombre ?? '—'); ?></td></tr>
  </table>

  <?php if (empty($d->total_resultados)): ?>
    <p>Todavía no hay ninguna aplicación completada en este centro de trabajo.</p>
  <?php else: ?>

    <div class="seccion-titulo">Calificación promedio del grupo</div>
    <table>
      <tr>
        <td style="width: 50%;">
          <span class="calificacion-final"><?php echo (int) $d->promedio_final; ?></span> puntos
        </td>
        <td class="text-center">
          <span class="badge" style="background-color: <?php echo $coloresNivel[$d->nivel_promedio_final] ?? '#6c757d'; ?>;">
            <?php echo $etiquetasNivel[$d->nivel_promedio_final] ?? htmlspecialchars($d->nivel_promedio_final ?? '—'); ?>
          </span>
        </td>
      </tr>
    </table>
    <p>Calculado sobre <?php echo (int) $d->total_resultados; ?> encuestado(s) que ya completaron el cuestionario en este centro.</p>

    <div class="seccion-titulo">Distribución de niveles de riesgo</div>
    <table>
      <thead>
        <tr>
          <?php foreach ($etiquetasNivel as $etiqueta): ?>
            <th class="text-center"><?php echo $etiqueta; ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <tr>
          <?php foreach ($etiquetasNivel as $nivel => $etiqueta): ?>
            <td class="text-center" style="font-size: 16px; font-weight: bold;">
              <?php echo (int) ($d->distribucion_final->$nivel ?? 0); ?>
            </td>
          <?php endforeach; ?>
        </tr>
      </tbody>
    </table>

    <div class="seccion-titulo">Desglose por dominio</div>
    <table>
      <thead>
        <tr><th>Dominio</th><th class="text-center">Promedio</th><th class="text-center">Nivel</th></tr>
      </thead>
      <tbody>
        <?php foreach (($d->detalle_dominio ?? []) as $fila): ?>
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

    <div class="seccion-titulo">Desglose por categoría</div>
    <table>
      <thead>
        <tr><th>Categoría</th><th class="text-center">Promedio</th><th class="text-center">Nivel</th></tr>
      </thead>
      <tbody>
        <?php foreach (($d->detalle_categoria ?? []) as $fila): ?>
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

  <p class="footer-nota">Generado el <?php echo date('d/m/Y H:i'); ?> &mdash; documento confidencial, uso exclusivo de la Secretaría.</p>
</body>
</html>
