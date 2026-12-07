-- =====================================================================
-- App Gastos: registrar las migraciones base en la base EXISTENTE
-- =====================================================================
-- Ejecutar UNA vez en producción (o en cualquier base que ya tenga las
-- tablas), ANTES de `php artisan migrate`. Así Laravel las considera
-- ejecutadas y no intenta volver a crear las tablas.
--
-- Es seguro ejecutarlo más de una vez: solo inserta las que faltan.
--   psql -U <usuario> -d dbgastos01 -f produccion_registrar_migraciones.sql
-- =====================================================================

BEGIN;

INSERT INTO migrations (migration, batch)
SELECT m.nombre, (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations)
FROM (VALUES
    ('0001_01_01_000000_create_users_table'),
    ('0001_01_01_000002_create_failed_jobs_table'),
    ('0001_01_01_000003_create_personal_access_tokens_table'),
    ('2021_01_01_000001_create_estados_table'),
    ('2021_01_01_000002_create_catalogos_gastos_tables'),
    ('2021_01_01_000003_create_movimientos_table'),
    ('2021_01_01_000004_create_movimiento_detalles_table'),
    ('2021_01_01_000005_create_ingresos_table'),
    ('2021_01_01_000006_create_saldos_table'),
    ('2021_01_01_000007_create_compras_tables'),
    ('2021_01_01_000008_create_user_accesos_table')
) AS m(nombre)
WHERE NOT EXISTS (SELECT 1 FROM migrations x WHERE x.migration = m.nombre);

COMMIT;

-- Comprobación: deben aparecer las 11 anteriores (y la de índices).
SELECT migration, batch FROM migrations ORDER BY id;
