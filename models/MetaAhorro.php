<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/helpers.php';

class MetaAhorro {
    private $id_meta;
    private $id_usuario;
    private $nombre;
    private $monto_objetivo;
    private $monto_actual;
    private $created_at;

    public function __construct($datos = []) {
        if (!empty($datos)) {
            $this->id_meta = $datos['id_meta'] ?? $datos['ID_META'] ?? null;
            $this->id_usuario = $datos['id_usuario'] ?? $datos['ID_USUARIO'] ?? null;
            $this->nombre = $datos['nombre'] ?? $datos['NOMBRE'] ?? null;
            $this->monto_objetivo = $datos['monto_objetivo'] ?? $datos['MONTO_OBJETIVO'] ?? null;
            $this->monto_actual = $datos['monto_actual'] ?? $datos['MONTO_ACTUAL'] ?? 0;
            $this->created_at = $datos['created_at'] ?? $datos['CREATED_AT'] ?? null;
        }
    }

    // Getters
    public function getIdMeta() { return $this->id_meta; }
    public function getIdUsuario() { return $this->id_usuario; }
    public function getNombre() { return $this->nombre; }
    public function getMontoObjetivo() { return $this->monto_objetivo; }
    public function getMontoActual() { return $this->monto_actual; }
    public function getCreatedAt() { return $this->created_at; }

    // Setters
    public function setIdUsuario($id_usuario) { $this->id_usuario = $id_usuario; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setMontoObjetivo($monto_objetivo) { $this->monto_objetivo = $monto_objetivo; }
    public function setMontoActual($monto_actual) { $this->monto_actual = $monto_actual; }

    /**
     * Crea una meta de ahorro
     * @return array
     */
    public function guardar() {
        $datos = [
            'id_usuario' => $this->id_usuario,
            'nombre' => $this->nombre,
            'monto_objetivo' => $this->monto_objetivo,
            'monto_actual' => $this->monto_actual ?? 0
        ];
        return supabaseRequest('POST', 'metas_ahorro', $datos);
    }

    /**
     * Obtiene todas las metas de ahorro de un usuario
     * @param int $id_usuario
     * @return MetaAhorro[]
     */
    public static function obtenerPorIdUsuario($id_usuario) {
        $respuesta = supabaseRequest('GET', 'metas_ahorro', [], ['id_usuario' => "eq.$id_usuario", 'order' => 'created_at.asc']);
        $metas = [];
        if ($respuesta['exito']) {
            foreach ($respuesta['datos'] as $dato) {
                $metas[] = new MetaAhorro($dato);
            }
        }
        return $metas;
    }

    /**
     * Actualiza una meta (solo si pertenece al usuario)
     * @param int $id_meta
     * @param int $id_usuario
     * @param array $datos Campos a actualizar
     * @return array
     */
    public static function actualizar($id_meta, $id_usuario, $datos) {
        return supabaseRequest('PATCH', 'metas_ahorro', $datos, [
            'id_meta' => "eq.$id_meta",
            'id_usuario' => "eq.$id_usuario"
        ]);
    }

    /**
     * Elimina una meta (solo si pertenece al usuario)
     * @param int $id_meta
     * @param int $id_usuario
     * @return array
     */
    public static function eliminar($id_meta, $id_usuario) {
        return supabaseRequest('DELETE', 'metas_ahorro', [], [
            'id_meta' => "eq.$id_meta",
            'id_usuario' => "eq.$id_usuario"
        ]);
    }

    public function toArray() {
        return [
            'id_meta' => $this->id_meta,
            'id_usuario' => $this->id_usuario,
            'nombre' => $this->nombre,
            'monto_objetivo' => $this->monto_objetivo,
            'monto_actual' => $this->monto_actual,
            'created_at' => $this->created_at
        ];
    }
}
