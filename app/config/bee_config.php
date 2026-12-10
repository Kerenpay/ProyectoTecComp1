<?php

/**
 * Constantes migradas de settings.php
 * a este archivo para cuando se deba realizar una actualización del sistema
 * o corrección, las credenciales de la base de datos no queden expuestas ni
 * sean modificadas en el proceso por accidente así como el basepath y otras constantes que requieran
 * configuración especial en producción
 *
 * Pasada 17 — SEGURIDAD: las credenciales reales de producción (DB_HOST,
 * DB_NAME, DB_USER, DB_PASS) se movieron de este archivo a
 * app/config/bee_config.secrets.php (excluido en .gitignore). Este archivo
 * SÍ se versiona en git, así que nunca debe contener un secreto real otra
 * vez — la contraseña que antes vivía aquí ya había quedado commiteada en
 * el historial (ver docs/BITACORA_CAMBIOS.md sección de esta pasada).
 */
define('IS_LOCAL'     , in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']));
define('DEV_PATH', '/cuestionario/');
define('LIVE_PATH'    , '/cuestionario'); // Ruta del proyecto en producción
define('BASEPATH'     , IS_LOCAL ? DEV_PATH : LIVE_PATH);
define('IS_DEMO'      , false); // Si es requerida añadir funcionalidad DEMO en tu sistema, puedes usarlo con esta constante

// En caso de implementación de pagos en línea para definir si se está trabajando con pasarelas en modo sandbox / prueba o producción
define('SANDBOX'      , true); // true o false para ambientes live/producción o sandbox/pruebas

// Credenciales de producción (DB_ENGINE, DB_HOST, DB_NAME, DB_USER, DB_PASS,
// DB_CHARSET): viven en app/config/bee_config.secrets.php, NUNCA aquí. En
// local no hacen falta (Db.php usa LDB_* de app/core/settings.php), así que
// sólo se exige el archivo de secretos cuando IS_LOCAL es false.
if (!IS_LOCAL) {
  $secretsFile = __DIR__ . '/bee_config.secrets.php';
  if (!is_file($secretsFile)) {
    die('Falta app/config/bee_config.secrets.php con las credenciales reales de producción. Copia bee_config.secrets.example.php a ese nombre y llena tus valores.');
  }
  require_once $secretsFile;
}
