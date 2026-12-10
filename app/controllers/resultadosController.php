<?php
/**
 * Plantilla general de controladores
 * @version 1.1.0
 *
 * Controlador de resultados
 *
 * Módulo de RESULTADOS Y REPORTES: individual y agregado; PDF (BeePdf),
 * exportación a Excel y tablero con gráficas (RF-13, RF-14). Compartido
 * entre administrador (resultados de su(s) centro(s) de trabajo) y
 * súper usuario (resultados de toda su secretaría).
 *
 * Requiere sesión de Bee activa (Auth::validate()); a diferencia de
 * administradorController/superusuarioController, aquí NO se exige un único
 * rol de contexto vía requiere_rol() porque ambos roles pueden entrar — en
 * su lugar, el ALCANCE de los datos (qué centros de trabajo puede ver cada
 * quién) se filtra por rol en cada método (ver centrosTrabajoPermitidos() y
 * verificarAccesoCentroTrabajo()).
 *
 * Rutas (ejemplos):
 *   /resultados/individual/{aplicacionId}     -> individual()
 *   /resultados/agregado/{centroTrabajoId}    -> agregado()
 *   /resultados/tablero/{centroTrabajoId}     -> tablero()          gráficas en pantalla
 *   /resultados/pdf-individual/{aplicacionId} -> pdf_individual()   descarga PDF (BeePdf)
 *   /resultados/pdf-agregado/{centroTrabajoId} -> pdf_agregado()    descarga PDF (BeePdf)
 *   /resultados/excel/{centroTrabajoId}       -> excel()            exportación a Excel
 *   /resultados/datos-grafica/{centroTrabajoId} -> datos_grafica()  JSON para el tablero
 *
 * @see docs/ARQUITECTURA.md
 */
class resultadosController extends Controller implements ControllerInterface
{
  function __construct()
  {
    // Validación de sesión de usuario. A propósito NO se usa requiere_rol()
    // aquí: tanto 'administrador' como 'superusuario' pueden consultar
    // resultados, sólo cambia su alcance de datos (ver centrosTrabajoPermitidos()).
    if (!Auth::validate()) {
      Flasher::new('Debes iniciar sesión primero.', 'danger');
      Redirect::to('login');
    }

    // Si la sesión es válida pero no tiene rol de contexto asignado
    // (usuarioModel), no hay alcance de datos posible: se deniega.
    // ruta_tablero_segun_rol() regresa 'admin' (panel nativo de Bee) en este
    // caso exacto — más correcto que expulsar al formulario público del
    // encuestado a alguien que sí tiene una sesión de Bee activa.
    if (obtener_rol_usuario_actual() === null) {
      Flasher::deny(2); // 'Permisos denegados.'
      Redirect::to(ruta_tablero_segun_rol());
    }

    // Ejecutar la funcionalidad del Controller padre
    parent::__construct();
  }

  /**
   * Regresa los IDs de centro_trabajo que el usuario en sesión puede
   * consultar, según su rol de contexto (usuarioModel):
   *   - administrador: únicamente los centros de trabajo que él mismo dio de alta
   *   - superusuario: todos los centros de trabajo de su secretaría
   *
   * TODO (fase de Desarrollo): una vez existan las tablas, confirmar que
   * centroTrabajoModel::por_administrador()/por_secretaria() cubren el caso
   * de un administrador con múltiples secretarías si llegara a aplicar.
   *
   * @return array<int>
   */
  private function centrosTrabajoPermitidos()
  {
    $usuario = obtener_usuario_actual();
    $rol     = $usuario['rol'] ?? null;

    if ($rol === 'administrador') {
      $centros = centroTrabajoModel::por_administrador($usuario['id'] ?? null);
    } elseif ($rol === 'superusuario') {
      $centros = centroTrabajoModel::por_secretaria($usuario['secretaria_id'] ?? null);
    } else {
      $centros = [];
    }

    return array_column($centros, 'id');
  }

  /**
   * Deniega y redirige si el centro de trabajo solicitado no está dentro del
   * alcance del usuario en sesión (ver centrosTrabajoPermitidos()). "Falla
   * cerrado": un $centroTrabajoId nulo o no encontrado también se deniega.
   *
   * @param mixed $centroTrabajoId
   * @return void
   */
  private function verificarAccesoCentroTrabajo($centroTrabajoId)
  {
    if ($centroTrabajoId === null || !in_array($centroTrabajoId, $this->centrosTrabajoPermitidos())) {
      Flasher::deny(2); // 'Permisos denegados.'
      Redirect::to(ruta_tablero_segun_rol());
    }
  }

  /**
   * Página de entrada del módulo de resultados: listado real de todas las
   * aplicaciones con resultado calculado, dentro del alcance del usuario en
   * sesión (sus propios centros si es administrador, toda la secretaría si
   * es súper usuario — mismo criterio que centrosTrabajoPermitidos()), con
   * un enlace directo a individual() por cada una. Antes era un stub con
   * 3 tarjetas sin datos reales.
   */
  function index()
  {
    $centrosIds   = $this->centrosTrabajoPermitidos();
    $resultados   = [];
    $distribucion = ['nulo' => 0, 'bajo' => 0, 'medio' => 0, 'alto' => 0, 'muy_alto' => 0];

    foreach ($centrosIds as $centroId) {
      $centro = centroTrabajoModel::by_id($centroId);

      foreach (aplicacionModel::por_centro_trabajo($centroId) as $aplicacion) {
        $resultado = resultadoModel::por_aplicacion($aplicacion['id']);
        if (empty($resultado)) {
          continue; // completada pero sin resultado todavía (no debería pasar en la práctica)
        }

        $resultados[] = [
          'aplicacion_id' => $aplicacion['id'],
          'nombre'        => $aplicacion['nombre'],
          'centro_nombre' => $centro['nombre'] ?? '—',
          'calificacion'  => $resultado['calificacion_final'],
          'nivel_riesgo'  => $resultado['nivel_riesgo'],
          'fecha'         => $aplicacion['updated_at']
        ];

        $distribucion[$resultado['nivel_riesgo']] = ($distribucion[$resultado['nivel_riesgo']] ?? 0) + 1;
      }
    }

    // Más recientes primero
    usort($resultados, fn($a, $b) => strcmp($b['fecha'], $a['fecha']));

    $this->addToData('resultados', $resultados);
    $this->addToData('distribucion', $distribucion);
    $this->addToData('total_centros', count($centrosIds));

    $this->setTitle('Resultados y reportes');
    $this->setView('index'); // templates/views/resultados/indexView.php
    $this->render();
  }

  /**
   * Resultado individual de una aplicación/encuestado (RF-13): identidad,
   * guía, calificación final + nivel de riesgo, y el desglose por dominio y
   * categoría (resultado_detalle). Si la aplicación todavía no tiene
   * resultado calculado (ej. sigue 'en_progreso'), se muestra un estado
   * vacío explícito en vez de romper — ver individualView.php.
   *
   * @param mixed $aplicacionId
   */
  function individual($aplicacionId = null)
  {
    // `aplicacion` no tiene centro_trabajo_id propio (ver docs/DDL/ddl.sql):
    // se resuelve vía JOIN con `token` en aplicacionModel::centro_trabajo_id_de().
    // Falla cerrado: si la aplicación no existe, regresa null y se deniega.
    $centroTrabajoId = aplicacionModel::centro_trabajo_id_de($aplicacionId);
    $this->verificarAccesoCentroTrabajo($centroTrabajoId);

    registrar_auditoria('consulta_resultado_individual', 'aplicacion', $aplicacionId); // RF-12, RNF-01

    $aplicacion = aplicacionModel::by_id($aplicacionId);
    $guia       = !empty($aplicacion) ? guiaModel::by_id($aplicacion['guia_id']) : [];
    $resultado  = resultadoModel::por_aplicacion($aplicacionId);

    $detalle = [];
    if (!empty($resultado)) {
      foreach (resultadoDetalleModel::por_resultado($resultado['id']) as $fila) {
        // Nombra el renglón según a qué nivel pertenece — resultado_detalle
        // guarda categoria_id XOR dominio_id, nunca ambos (ver docblock del
        // modelo), así que sólo uno de los dos by_id() aplica por fila.
        $fila['nombre'] = $fila['nivel_agregacion'] === 'categoria'
          ? (categoriaModel::by_id($fila['categoria_id'])['nombre'] ?? '—')
          : (dominioModel::by_id($fila['dominio_id'])['nombre'] ?? '—');
        $detalle[]      = $fila;
      }
    }

    // El botón "Volver" depende del rol: el administrador drilleó hasta aquí
    // desde los tokens/aplicaciones de ESE centro (tiene esa página); el
    // súper usuario no tiene un equivalente por centro todavía (fuera de
    // alcance de esta tarea), así que regresa a su propio tablero.
    $volverUrl = obtener_rol_usuario_actual() === 'administrador'
      ? 'administrador/tokens/' . $centroTrabajoId
      : ruta_tablero_segun_rol();

    $this->setTitle('Resultado individual');
    $this->addToData('aplicacion_id', $aplicacionId);
    $this->addToData('aplicacion', $aplicacion);
    $this->addToData('guia', $guia);
    $this->addToData('resultado', $resultado);
    $this->addToData('detalle', $detalle);
    $this->addToData('volver_url', $volverUrl);
    $this->setView('individual'); // templates/views/resultados/individualView.php
    $this->render();
  }

  /**
   * Resultado agregado de un centro de trabajo (RF-13): promedio del grupo
   * por dominio/categoría/total, cada uno traducido a nivel de riesgo con
   * las mismas tablas de `umbral` del individual — ver el docblock de
   * resultadoModel::agregado_con_detalle(), que concentra todo el cálculo
   * (también lo usarán pdf_agregado()/excel() más adelante, sin duplicarlo).
   *
   * @param mixed $centroTrabajoId
   */
  function agregado($centroTrabajoId = null)
  {
    $this->verificarAccesoCentroTrabajo($centroTrabajoId);

    registrar_auditoria('consulta_resultado_agregado', 'centro_trabajo', $centroTrabajoId); // RF-12, RNF-01

    $centro    = centroTrabajoModel::by_id($centroTrabajoId);
    $agregado  = resultadoModel::agregado_con_detalle($centroTrabajoId);

    $this->setTitle('Resultado agregado');
    $this->addToData('centro', $centro);
    $this->addToData('centro_trabajo_id', $centroTrabajoId);
    $this->addToData('guia', $agregado['guia']);
    $this->addToData('total_resultados', $agregado['total_resultados']);
    $this->addToData('promedio_final', $agregado['promedio_final']);
    $this->addToData('nivel_promedio_final', $agregado['nivel_promedio_final']);
    $this->addToData('distribucion_final', $agregado['distribucion_final']);
    $this->addToData('detalle_dominio', $agregado['detalle_dominio']);
    $this->addToData('detalle_categoria', $agregado['detalle_categoria']);
    $this->setView('agregado'); // templates/views/resultados/agregadoView.php
    $this->render();
  }

  /**
   * Tablero en pantalla con gráficas (RF-14) de un centro de trabajo
   * específico. La vista consume datos_grafica() vía fetch() — Chart.js
   * (v2.9.4, assets/js/admin/Chart.min.js) se registra aquí para que esté
   * disponible en el `<script>` de tableroView.php.
   *
   * @param mixed $centroTrabajoId
   */
  function tablero($centroTrabajoId = null)
  {
    $this->verificarAccesoCentroTrabajo($centroTrabajoId);

    register_scripts([JS . 'admin/Chart.min.js'], 'Chart.js para el tablero de resultados');

    $this->setTitle('Tablero de resultados');
    $this->addToData('centro', centroTrabajoModel::by_id($centroTrabajoId));
    $this->addToData('centro_trabajo_id', $centroTrabajoId);
    $this->setView('tablero'); // templates/views/resultados/tableroView.php
    $this->render();
  }

  /**
   * Endpoint JSON con los datos para alimentar las gráficas del tablero
   * (RF-14), a partir del mismo cálculo que usa agregado()
   * (resultadoModel::agregado_con_detalle() — ver su docblock). Colores en
   * el mismo orden/significado que `.badge-riesgo-*` de institucional.css,
   * para que la gráfica use la misma paleta semántica que el resto del
   * sistema (nulo=verde ... muy_alto=rojo).
   *
   * @param mixed $centroTrabajoId
   */
  function datos_grafica($centroTrabajoId = null)
  {
    $this->verificarAccesoCentroTrabajo($centroTrabajoId);

    $agregado = resultadoModel::agregado_con_detalle($centroTrabajoId);

    $coloresPorNivel =
    [
      'nulo'     => '#00A86B',
      'bajo'     => '#3B82F6',
      'medio'    => '#F59E0B',
      'alto'     => '#F97316',
      'muy_alto' => '#DC2626'
    ];
    $etiquetasPorNivel =
    [
      'nulo'     => 'Nulo o despreciable',
      'bajo'     => 'Bajo',
      'medio'    => 'Medio',
      'alto'     => 'Alto',
      'muy_alto' => 'Muy alto'
    ];

    $data =
    [
      'total_resultados'   => $agregado['total_resultados'],
      'distribucion_final' =>
      [
        'labels'  => array_values($etiquetasPorNivel),
        'data'    => array_values($agregado['distribucion_final']),
        'colores' => array_values($coloresPorNivel)
      ],
      'detalle_dominio' =>
      [
        'labels' => array_column($agregado['detalle_dominio'], 'nombre'),
        'data'   => array_column($agregado['detalle_dominio'], 'calificacion')
      ],
      'detalle_categoria' =>
      [
        'labels' => array_column($agregado['detalle_categoria'], 'nombre'),
        'data'   => array_column($agregado['detalle_categoria'], 'calificacion')
      ]
    ];

    json_output(json_build(200, $data, 'Datos de gráfica.'));
  }

  /**
   * Genera el PDF del resultado individual usando BeePdf/Dompdf (RF-14).
   *
   * OJO — patrón real de uso de BeePdf (app/classes/BeePdf.php, núcleo de
   * Bee, no se modifica): el TODO original sugería
   * `new BeePdf($html, true, false)`, pero el constructor con contenido
   * tiene un defecto real — crea una instancia SEPARADA vía `new self()` y
   * hace `return $pdf;` dentro del constructor, algo que PHP ignora (un
   * constructor siempre regresa la instancia que se está construyendo,
   * nunca lo que se le pase a `return`); además `create()` sólo hace
   * stream si `$this->streamPdf` ya es `true`, y el constructor lo deja en
   * `false` (su valor por defecto) antes de llamar a `create()`. Resultado:
   * ese patrón arma el PDF pero nunca lo manda al navegador. El patrón que
   * sí funciona: instanciar vacío, activar `streamPdf(true)` PRIMERO, y
   * llamar a `create()` manualmente después.
   *
   * @param mixed $aplicacionId
   */
  function pdf_individual($aplicacionId = null)
  {
    // Ver nota de individual() sobre aplicacionModel::centro_trabajo_id_de()
    $this->verificarAccesoCentroTrabajo(aplicacionModel::centro_trabajo_id_de($aplicacionId));

    registrar_auditoria('descarga_pdf_individual', 'aplicacion', $aplicacionId);

    $aplicacion = aplicacionModel::by_id($aplicacionId);
    $guia       = !empty($aplicacion) ? guiaModel::by_id($aplicacion['guia_id']) : [];
    $resultado  = resultadoModel::por_aplicacion($aplicacionId);

    $detalle = [];
    if (!empty($resultado)) {
      foreach (resultadoDetalleModel::por_resultado($resultado['id']) as $fila) {
        $fila['nombre'] = $fila['nivel_agregacion'] === 'categoria'
          ? (categoriaModel::by_id($fila['categoria_id'])['nombre'] ?? '—')
          : (dominioModel::by_id($fila['dominio_id'])['nombre'] ?? '—');
        $detalle[]      = $fila;
      }
    }

    // pdfIndividualView.php NO se renderiza con View::render() (sin
    // header.php/footer.php del sitio) — se arma $d a mano, misma
    // conversión que usa Bee en Controller::render() (json_decode(json_encode()),
    // ver View::renderBeeTemplate()), para que la vista acceda igual
    // ($d->aplicacion->nombre, no $d->aplicacion['nombre']).
    $d = json_decode(json_encode([
      'aplicacion' => $aplicacion,
      'guia'       => $guia,
      'resultado'  => $resultado,
      'detalle'    => $detalle
    ]));

    ob_start();
    require VIEWS . 'resultados' . DS . 'pdfIndividualView.php';
    $html = ob_get_clean();

    $pdf = new BeePdf();
    $pdf->streamPdf(true);
    $pdf->create('resultado-individual-' . $aplicacionId, $html, true, false);
    exit;
  }

  /**
   * Genera el PDF del resultado agregado de un centro de trabajo usando
   * BeePdf/Dompdf (RF-14) — mismo patrón real que pdf_individual() (ver su
   * docblock), y el mismo cálculo que agregado()
   * (resultadoModel::agregado_con_detalle()).
   *
   * @param mixed $centroTrabajoId
   */
  function pdf_agregado($centroTrabajoId = null)
  {
    $this->verificarAccesoCentroTrabajo($centroTrabajoId);

    registrar_auditoria('descarga_pdf_agregado', 'centro_trabajo', $centroTrabajoId);

    $centro   = centroTrabajoModel::by_id($centroTrabajoId);
    $agregado = resultadoModel::agregado_con_detalle($centroTrabajoId);

    $d = json_decode(json_encode([
      'centro'               => $centro,
      'guia'                 => $agregado['guia'],
      'total_resultados'     => $agregado['total_resultados'],
      'promedio_final'       => $agregado['promedio_final'],
      'nivel_promedio_final' => $agregado['nivel_promedio_final'],
      'distribucion_final'   => $agregado['distribucion_final'],
      'detalle_dominio'      => $agregado['detalle_dominio'],
      'detalle_categoria'    => $agregado['detalle_categoria']
    ]));

    ob_start();
    require VIEWS . 'resultados' . DS . 'pdfAgregadoView.php';
    $html = ob_get_clean();

    $pdf = new BeePdf();
    $pdf->streamPdf(true);
    $pdf->create('resultado-agregado-centro-' . $centroTrabajoId, $html, true, false);
    exit;
  }

  /**
   * Exportación a CSV (compatible con Excel) de los resultados de un centro
   * de trabajo (RF-14) — una fila por encuestado, mismos datos que
   * resultados/indexView.php filtrados a este centro. Se eligió CSV sin
   * dependencias nuevas en vez de instalar phpoffice/phpspreadsheet (el
   * composer.json del proyecto no la trae) — Excel abre CSV de forma
   * nativa, y para un listado tabular simple no hace falta un .xlsx real
   * (sin fórmulas, sin múltiples hojas, sin formato condicional).
   *
   * @param mixed $centroTrabajoId
   */
  function excel($centroTrabajoId = null)
  {
    $this->verificarAccesoCentroTrabajo($centroTrabajoId);

    registrar_auditoria('descarga_excel', 'centro_trabajo', $centroTrabajoId);

    $centro = centroTrabajoModel::by_id($centroTrabajoId);

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="resultados-' . $centroTrabajoId . '.csv"');

    // BOM UTF-8: sin esto, Excel en Windows interpreta acentos/ñ como
    // caracteres corruptos al abrir un CSV con texto en español.
    echo "\xEF\xBB\xBF";

    $salida = fopen('php://output', 'w');
    fputcsv($salida, ['Nombre', 'Número de servidor público', 'Calificación', 'Nivel de riesgo', 'Fecha']);

    foreach (aplicacionModel::por_centro_trabajo($centroTrabajoId) as $aplicacion) {
      $resultado = resultadoModel::por_aplicacion($aplicacion['id']);
      if (empty($resultado)) {
        continue;
      }

      fputcsv($salida, [
        $aplicacion['nombre'],
        $aplicacion['numero_servidor_publico'],
        $resultado['calificacion_final'],
        $resultado['nivel_riesgo'],
        $aplicacion['updated_at']
      ]);
    }

    fclose($salida);
    exit;
  }
}
