<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/helpers.php';

class GastoIndispensable {
    private $id_gastoindispensable;
    private $id_usuario;
    private $etiqueta;
    private $monto;
    private $categoria;
    private $pagado_periodo;
    private $created_at;

    public function __construct($datos = []) {
        if (!empty($datos)) {
            $this->id_gastoindispensable = $datos['id_gastoindispensable'] ?? $datos['ID_GASTOINDISPENSABLE'] ?? null;
            $this->id_usuario = $datos['id_usuario'] ?? $datos['ID_USUARIO'] ?? null;
            $this->etiqueta = $datos['etiqueta'] ?? $datos['ETIQUETA'] ?? null;
            $this->monto = $datos['monto'] ?? $datos['MONTO'] ?? null;
            $this->categoria = $datos['categoria'] ?? $datos['CATEGORIA'] ?? 'otros';
            $this->pagado_periodo = $datos['pagado_periodo'] ?? $datos['PAGADO_PERIODO'] ?? null;
            $this->created_at = $datos['created_at'] ?? $datos['CREATED_AT'] ?? null;
        }
    }

    // Getters
    public function getIdGastoIndispensable() { return $this->id_gastoindispensable; }
    public function getIdUsuario() { return $this->id_usuario; }
    public function getEtiqueta() { return $this->etiqueta; }
    public function getMonto() { return $this->monto; }
    public function getCategoria() { return $this->categoria; }
    public function getPagadoPeriodo() { return $this->pagado_periodo; }
    public function getCreatedAt() { return $this->created_at; }

    // Setters
    public function setIdUsuario($id_usuario) { $this->id_usuario = $id_usuario; }
    public function setEtiqueta($etiqueta) { $this->etiqueta = $etiqueta; }
    public function setMonto($monto) { $this->monto = $monto; }
    public function setCategoria($categoria) { $this->categoria = $categoria; }
    public function setPagadoPeriodo($pagado_periodo) { $this->pagado_periodo = $pagado_periodo; }

    /**
     * Crea un gasto indispensable
     * @return array
     */
    public function guardar() {
        $datos = [
            'id_usuario' => $this->id_usuario,
            'etiqueta' => $this->etiqueta,
            'monto' => $this->monto,
            'categoria' => $this->categoria ?? 'otros'
        ];
        // Solo se incluye si viene con valor: permite operar aunque la columna
        // aun no exista en la BD (migracion 005 pendiente de aplicar).
        if ($this->pagado_periodo !== null && $this->pagado_periodo !== '') {
            $datos['pagado_periodo'] = $this->pagado_periodo;
        }
        return supabaseRequest('POST', 'gastos_indispensables', $datos);
    }

    /**
     * Obtiene todos los gastos indispensables de un usuario
     * @param int $id_usuario
     * @return GastoIndispensable[]
     */
    public static function obtenerPorIdUsuario($id_usuario) {
        $respuesta = supabaseRequest('GET', 'gastos_indispensables', [], ['id_usuario' => "eq.$id_usuario", 'order' => 'created_at.desc']);
        $gastos = [];
        if ($respuesta['exito']) {
            foreach ($respuesta['datos'] as $dato) {
                $gastos[] = new GastoIndispensable($dato);
            }
        }
        return $gastos;
    }

    /**
     * Elimina todos los gastos indispensables de un usuario
     * @param int $id_usuario
     * @return array
     */
    public static function eliminarPorIdUsuario($id_usuario) {
        return supabaseRequest('DELETE', 'gastos_indispensables', [], ['id_usuario' => "eq.$id_usuario"]);
    }

    public function toArray() {
        return [
            'id_gastoindispensable' => $this->id_gastoindispensable,
            'id_usuario' => $this->id_usuario,
            'etiqueta' => $this->etiqueta,
            'monto' => $this->monto,
            'categoria' => $this->categoria,
            'pagado_periodo' => $this->pagado_periodo,
            'created_at' => $this->created_at
        ];
    }
}
