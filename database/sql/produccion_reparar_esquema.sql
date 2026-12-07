-- =====================================================================
-- App Gastos: corrige diferencias de la base actual (OPCIONAL)
-- =====================================================================
-- Deja la base de producción igual a lo que crean las migraciones.
-- Ejecutar como DUEÑO de las tablas (o postgres). Hacer respaldo antes:
--   pg_dump -U postgres -d dbgastos01 -Fc -f respaldo_antes_reparar.dump
--   psql -U postgres -d dbgastos01 -f produccion_reparar_esquema.sql
-- Es seguro ejecutarlo más de una vez. Si algo falla, no se aplica nada.
-- =====================================================================

BEGIN;

-- ---------------------------------------------------------------------
-- 1. personal_access_tokens no tiene clave primaria ni secuencia:
--    cualquier intento de crear un token de API fallaría (id NULL).
-- ---------------------------------------------------------------------
CREATE SEQUENCE IF NOT EXISTS personal_access_tokens_id_seq OWNED BY personal_access_tokens.id;
SELECT setval('personal_access_tokens_id_seq', COALESCE((SELECT MAX(id) FROM personal_access_tokens), 0) + 1, false);
ALTER TABLE personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('personal_access_tokens_id_seq');

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_constraint
                   WHERE conrelid = 'personal_access_tokens'::regclass AND contype = 'p') THEN
        ALTER TABLE personal_access_tokens ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);
    END IF;
END $$;

CREATE UNIQUE INDEX IF NOT EXISTS personal_access_tokens_token_unique
    ON personal_access_tokens (token);
CREATE INDEX IF NOT EXISTS personal_access_tokens_tokenable_type_tokenable_id_index
    ON personal_access_tokens (tokenable_type, tokenable_id);

-- ---------------------------------------------------------------------
-- 2. sessions no tiene clave primaria ni índices: con SESSION_DRIVER=
--    database cada petición busca la sesión recorriendo la tabla entera.
-- ---------------------------------------------------------------------
-- Si hubiera ids de sesión repetidos (no debería), se conserva el más reciente.
DELETE FROM sessions a USING sessions b
WHERE a.id = b.id AND a.last_activity < b.last_activity;

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_constraint
                   WHERE conrelid = 'sessions'::regclass AND contype = 'p') THEN
        ALTER TABLE sessions ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);
    END IF;
END $$;

CREATE INDEX IF NOT EXISTS sessions_user_id_index ON sessions (user_id);
CREATE INDEX IF NOT EXISTS sessions_last_activity_index ON sessions (last_activity);

-- ---------------------------------------------------------------------
-- 3. Columnas "trialNNN" (character(1)), que la aplicación no usa.
--    Las suele agregar la versión de prueba de alguna herramienta de
--    conversión o migración de bases de datos.
-- ---------------------------------------------------------------------
DO $$
DECLARE
    c record;
BEGIN
    FOR c IN
        SELECT table_name, column_name
        FROM information_schema.columns
        WHERE table_schema = 'public'
          AND column_name ~ '^trial[0-9]+$'
          AND data_type = 'character'
    LOOP
        EXECUTE format('ALTER TABLE public.%I DROP COLUMN %I', c.table_name, c.column_name);
        RAISE NOTICE 'Eliminada %.%', c.table_name, c.column_name;
    END LOOP;
END $$;

-- ---------------------------------------------------------------------
-- 4. password_resets es la tabla antigua (Laravel <= 9); Laravel 13 usa
--    password_reset_tokens. Quita el comentario para eliminarla.
-- ---------------------------------------------------------------------
-- DROP TABLE IF EXISTS password_resets;

COMMIT;
