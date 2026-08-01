<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/jwt_helper.php';
require_once __DIR__ . '/helpers.php';

JWTHelper::init(JWT_SECRET);

/**
 * Genera un token JWT para un usuario autenticado
 * @param int $id_usuario
 * @param string $email
 * @return string
 */
function generarToken($id_usuario, $email) {
    return JWTHelper::encode([
        'id_usuario' => $id_usuario,
        'email' => $email,
    ]);
}

/**
 * Extrae el token Bearer del header Authorization
 * @return string|null
 */
function obtenerTokenDesdeHeader() {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $auth = $headers['Authorization']
        ?? $headers['authorization']
        ?? $_SERVER['HTTP_AUTHORIZATION']
        ?? null;

    if (!$auth) {
        return null;
    }

    if (preg_match('/Bearer\s+(.+)$/i', $auth, $matches)) {
        return trim($matches[1]);
    }

    return null;
}

/**
 * Exige un token JWT válido. Si se indica $id_usuario_esperado, además exige
 * que el token pertenezca a ese usuario. Corta la ejecución con 401/403 si falla.
 * @param int|string|null $id_usuario_esperado
 * @return array Payload del token
 */
function requireAuth($id_usuario_esperado = null) {
    $token = obtenerTokenDesdeHeader();

    if (!$token) {
        enviarRespuestaJson(['error' => 'Falta el token de autenticación'], 401);
    }

    $payload = JWTHelper::decode($token);

    if (!$payload || !isset($payload['id_usuario'])) {
        enviarRespuestaJson(['error' => 'Token inválido o expirado'], 401);
    }

    if ($id_usuario_esperado !== null && (string)$payload['id_usuario'] !== (string)$id_usuario_esperado) {
        enviarRespuestaJson(['error' => 'No autorizado para acceder a este recurso'], 403);
    }

    return $payload;
}
