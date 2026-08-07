<?php
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../helpers/helpers.php';
require_once __DIR__ . '/../../../helpers/auth_helper.php';
require_once __DIR__ . '/../../../models/Usuario.php';
require_once __DIR__ . '/../../../models/PerfilFinanciero.php';
require_once __DIR__ . '/../../../models/GastoIndispensable.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

const PERIODO_PRESUPUESTO_FIJO = 'mensual';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Obtener ID de usuario (por ahora, usamos un parámetro, en producción usarías autenticación real)
$id_usuario = $_GET['id_usuario'] ?? null;

if (!$id_usuario) {
    enviarRespuestaJson(['error' => 'Falta el ID de usuario'], 400);
}

requireAuth($id_usuario);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Obtener datos esenciales
    $perfil = PerfilFinanciero::buscarPorIdUsuario($id_usuario);
    $gastosIndispensables = GastoIndispensable::obtenerPorIdUsuario($id_usuario);

    enviarRespuestaJson([
        'perfil' => $perfil ? $perfil->toArray() : null,
        'gastos_indispensables' => array_map(fn($g) => $g->toArray(), $gastosIndispensables),
    ]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Guardar/actualizar datos esenciales
    $datos = json_decode(file_get_contents('php://input'), true);

    // Validar datos
    if (!isset($datos['ingreso_mensual']) || !isset($datos['total_gastos_indispensables']) ||
        !isset($datos['ahorro_base'])) {
        enviarRespuestaJson(['error' => 'Faltan datos obligatorios'], 400);
    }

    // Si vienen ítems de gastos indispensables, reemplazamos los existentes por los nuevos
    if (isset($datos['gastos_indispensables']) && is_array($datos['gastos_indispensables'])) {
        $resultadoEliminar = GastoIndispensable::eliminarPorIdUsuario($id_usuario);
        if (!$resultadoEliminar['exito']) {
            enviarRespuestaJson(['error' => 'Error al limpiar los gastos indispensables previos'], 500);
        }

        foreach ($datos['gastos_indispensables'] as $item) {
            if (!isset($item['etiqueta']) || !isset($item['monto'])) {
                continue;
            }
            $gastoIndispensable = new GastoIndispensable();
            $gastoIndispensable->setIdUsuario($id_usuario);
            $gastoIndispensable->setEtiqueta($item['etiqueta']);
            $gastoIndispensable->setMonto($item['monto']);
            $gastoIndispensable->setCategoria($item['categoria'] ?? 'otros');
            $gastoIndispensable->setPagadoPeriodo($item['pagado_periodo'] ?? null);
            $resultadoItem = $gastoIndispensable->guardar();

            // Red de seguridad: como los ítems previos ya fueron eliminados,
            // si el insert falla por la columna pagado_periodo (migración 005
            // pendiente), reintentamos sin ella para no perder los datos.
            if (!$resultadoItem['exito'] && !empty($item['pagado_periodo'])) {
                $gastoIndispensable->setPagadoPeriodo(null);
                $resultadoItem = $gastoIndispensable->guardar();
            }

            if (!$resultadoItem['exito']) {
                enviarRespuestaJson(['error' => 'Error al guardar un gasto indispensable'], 500);
            }
        }
    }

    // Guardar/actualizar perfil financiero
    $perfil = PerfilFinanciero::buscarPorIdUsuario($id_usuario);

    if (!$perfil) {
        $perfil = new PerfilFinanciero();
        $perfil->setIdUsuario($id_usuario);
    }
    $perfil->setIngresoMensual($datos['ingreso_mensual']);
    $perfil->setTotalGastosIndispensables($datos['total_gastos_indispensables']);
    $perfil->setAhorroBase($datos['ahorro_base']);
    $perfil->setPeriodoPresupuesto(PERIODO_PRESUPUESTO_FIJO);
    $resultado = $perfil->guardar();

    if (!$resultado['exito']) {
        enviarRespuestaJson(['error' => 'Error al guardar los datos esenciales'], 500);
    }

    $gastosIndispensables = GastoIndispensable::obtenerPorIdUsuario($id_usuario);

    enviarRespuestaJson([
        'exito' => true,
        'perfil' => $perfil->toArray(),
        'gastos_indispensables' => array_map(fn($g) => $g->toArray(), $gastosIndispensables),
    ]);
} else {
    enviarRespuestaJson(['error' => 'Método no permitido'], 405);
}
