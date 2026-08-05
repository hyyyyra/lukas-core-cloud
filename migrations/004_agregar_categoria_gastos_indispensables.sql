-- Agrega la columna CATEGORIA a GASTOS_INDISPENSABLES para poder clasificar
-- cada gasto fijo (vivienda, servicios, transporte, salud, educacion,
-- creditos, suscripciones, otros), igual que ya existe en GASTOS_VARIABLES.
--
-- El DEFAULT se mantiene a proposito: permite que clientes que aun no envian
-- la categoria sigan insertando sin romperse (despliegues escalonados,
-- versiones antiguas del frontend, etc.).
ALTER TABLE GASTOS_INDISPENSABLES
    ADD COLUMN IF NOT EXISTS CATEGORIA VARCHAR(50) NOT NULL DEFAULT 'otros';

-- Si una version previa de esta migracion quito el DEFAULT, lo restauramos.
ALTER TABLE GASTOS_INDISPENSABLES
    ALTER COLUMN CATEGORIA SET DEFAULT 'otros';
