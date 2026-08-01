<?php
/**
 * Archivo de configuración para la conexión a Supabase.
 * Los valores reales se leen de variables de entorno (Railway) o de un
 * archivo .env local (no versionado) — ver .env.example.
 */

$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if (getenv($key) === false) {
            putenv("$key=$value");
        }
    }
}

define('SUPABASE_URL', getenv('SUPABASE_URL') ?: '');
define('SUPABASE_KEY', getenv('SUPABASE_KEY') ?: '');
define('SUPABASE_SCHEMA', getenv('SUPABASE_SCHEMA') ?: 'public');
define('DEBUG_MODE', getenv('DEBUG_MODE') === 'true');
define('JWT_SECRET', getenv('JWT_SECRET') ?: '');

if (SUPABASE_URL === '' || SUPABASE_KEY === '' || JWT_SECRET === '') {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Configuración del servidor incompleta: faltan SUPABASE_URL / SUPABASE_KEY / JWT_SECRET']);
    exit;
}
