-- 1) Estado de pago mensual para gastos fijos.
--    Guarda el periodo ('YYYY-MM') en que el gasto fue marcado como pagado.
--    NULL o un periodo distinto al actual = pendiente este mes.
ALTER TABLE GASTOS_INDISPENSABLES
    ADD COLUMN IF NOT EXISTS PAGADO_PERIODO VARCHAR(7);

-- 2) Metas de ahorro con nombre, objetivo y monto acumulado.
CREATE TABLE IF NOT EXISTS METAS_AHORRO (
    ID_META SERIAL PRIMARY KEY,
    ID_USUARIO INTEGER NOT NULL REFERENCES USUARIOS(ID_USUARIO) ON DELETE CASCADE,
    NOMBRE VARCHAR(255) NOT NULL,
    MONTO_OBJETIVO NUMERIC(15, 2) NOT NULL,
    MONTO_ACTUAL NUMERIC(15, 2) NOT NULL DEFAULT 0,
    CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS IDX_METASAHORRO_IDUSUARIO ON METAS_AHORRO(ID_USUARIO);

-- Consistente con el resto del esquema actual (el control de acceso vive en el
-- backend PHP via JWT; RLS queda desactivado como en las demas tablas).
ALTER TABLE METAS_AHORRO DISABLE ROW LEVEL SECURITY;

-- Nota: el historial mensual no requiere tablas nuevas — se calcula a partir
-- de GASTOS_VARIABLES.CREATED_AT que ya existe.
