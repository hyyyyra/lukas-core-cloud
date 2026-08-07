<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/helpers.php';
require_once __DIR__ . '/../../helpers/auth_helper.php';
require_once __DIR__ . '/../../models/MetaAhorro.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$id_usuario = $_GET['id_usuario'] ?? null;

if (!$id_usuario) {
    enviarRespuestaJson(['error' => 'Falta el ID de usuario'], 400);
}

requireAuth($id_usuario);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $metas = MetaAhorro::obtenerPorIdUsuario($id_usuario);

    enviarRespuestaJson([
        'metas' => array_map(fn($m) => $m->toArray(), $metas),
    ]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['nombre']) || !isset($datos['monto_objetivo']) ||
        !is_numeric($datos['monto_objetivo']) || $datos['monto_objetivo'] <= 0) {
        enviarRespuestaJson(['error' => 'Faltan datos obligatorios (nombre y monto objetivo mayor a 0)'], 400);
    }

    $meta = new MetaAhorro();
    $meta->setIdUsuario($id_usuario);
    $meta->setNombre($datos['nombre']);
    $meta->setMontoObjetivo($datos['monto_objetivo']);
    $meta->setMontoActual(is_numeric($datos['monto_actual'] ?? null) ? $datos['monto_actual'] : 0);
    $resultado = $meta->guardar();

    if (!$resultado['exito']) {
        enviarRespuestaJson(['error' => 'Error al crear la meta de ahorro'], 500);
    }

    enviarRespuestaJson(['meta' => $resultado['datos'][0]]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id_meta = $_GET['id'] ?? null;
    if (!$id_meta) {
        enviarRespuestaJson(['error' => 'Falta el ID de la meta'], 400);
    }

    $datos = json_decode(file_get_contents('php://input'), true);
    $cambios = [];

    if (isset($datos['nombre']) && $datos['nombre'] !== '') {
        $cambios['nombre'] = $datos['nombre'];
    }
    if (isset($datos['monto_objetivo']) && is_numeric($datos['monto_objetivo']) && $datos['monto_objetivo'] > 0) {
        $cambios['monto_objetivo'] = $datos['monto_objetivo'];
    }
    if (isset($datos['monto_actual']) && is_numeric($datos['monto_actual']) && $datos['monto_actual'] >= 0) {
        $cambios['monto_actual'] = $datos['monto_actual'];
    }

    if (empty($cambios)) {
        enviarRespuestaJson(['error' => 'No hay cambios válidos para aplicar'], 400);
    }

    $resultado = MetaAhorro::actualizar($id_meta, $id_usuario, $cambios);

    if (!$resultado['exito']) {
        enviarRespuestaJson(['error' => 'Error al actualizar la meta de ahorro'], 500);
    }
    if (empty($resultado['datos'])) {
        enviarRespuestaJson(['error' => 'Meta no encontrada'], 404);
    }

    enviarRespuestaJson(['meta' => $resultado['datos'][0]]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id_meta = $_GET['id'] ?? null;
    if (!$id_meta) {
        enviarRespuestaJson(['error' => 'Falta el ID de la meta'], 400);
    }

    $resultado = MetaAhorro::eliminar($id_meta, $id_usuario);

    if (!$resultado['exito']) {
        enviarRespuestaJson(['error' => 'Error al eliminar la meta de ahorro'], 500);
    }

    enviarRespuestaJson(['exito' => true]);
} else {
    enviarRespuestaJson(['error' => 'Método no permitido'], 405);
}
