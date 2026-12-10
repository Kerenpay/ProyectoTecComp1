<?php
/**
 * Plantilla de credenciales para Docker — este archivo SÍ se versiona.
 *
 * El archivo real con las credenciales verdaderas es
 * app/config/bee_config.secrets.php (excluido en .gitignore, nunca se sube
 * a git).
 *
 * En Docker, las credenciales se pasan mediante variables de entorno
 * definidas en compose.yaml a partir del archivo .env.
 */
define('DB_ENGINE', 'mysql');
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'db_beeframework');
define('DB_USER', getenv('DB_USER') ?: 'bee_user');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');
