# App Gastos: migraciones

Estas migraciones reconstruyen la base `dbgastos01` a partir del esquema exportado el 2026-12-07. Tienen las mismas tablas y columnas (en el mismo orden), los mismos tipos y largos, los mismos nulos y valores por defecto, y las mismas claves foráneas (`ON UPDATE/DELETE RESTRICT`).

| Archivo | Tablas |
|---|---|
| `0001_01_01_000000_create_users_table` | users, password_reset_tokens, sessions |
| `0001_01_01_000002_create_failed_jobs_table` | failed_jobs |
| `0001_01_01_000003_create_personal_access_tokens_table` | personal_access_tokens |
| `2021_01_01_000001_create_estados_table` | estados |
| `2021_01_01_000002_create_catalogos_gastos_tables` | categoria_gastos, tipo_gastos, medio_pagos, proveedores, tipo_ingresos, instituciones, categorias |
| `2021_01_01_000003_create_movimientos_table` | movimientos |
| `2021_01_01_000004_create_movimiento_detalles_table` | movimiento_detalles |
| `2021_01_01_000005_create_ingresos_table` | ingresos |
| `2021_01_01_000006_create_saldos_table` | saldos |
| `2021_01_01_000007_create_compras_tables` | productos, compras, compra_detalles |
| `2021_01_01_000008_create_user_accesos_table` | user_accesos |
| `2026_12_07_000000_add_performance_indexes` | índices (ya existía) |

## Instalación nueva (local, pruebas, otro servidor)

```bash
php artisan migrate
```

Después hay que cargar los estados (IDs 1 a 4), porque el código depende de ellos.

## Base de producción existente

Las tablas ya existen, así que **no ejecutes `migrate` primero**. El orden es este:

```bash
# 1. Respaldo
pg_dump -U postgres -d dbgastos01 -Fc -f respaldo_$(date +%F).dump

# 2. Registrar las migraciones como ejecutadas (no toca las tablas)
psql -U postgres -d dbgastos01 -f database/sql/produccion_registrar_migraciones.sql

# 3. (Opcional, recomendado) Corregir diferencias de la base actual
psql -U postgres -d dbgastos01 -f database/sql/produccion_reparar_esquema.sql

# 4. Debe indicar que no hay nada pendiente
php artisan migrate:status
```

`produccion_reparar_esquema.sql` corrige tres cosas:

1. **`personal_access_tokens` no tiene clave primaria ni secuencia.** Crear un token de API fallaría.
2. **`sessions` no tiene clave primaria ni índices.** Con `SESSION_DRIVER=database`, cada petición recorre la tabla entera.
3. **Hay 23 columnas `trialNNN` repartidas en todas las tablas** que la aplicación no usa. Parecen agregadas por la versión de prueba de una herramienta de conversión de bases de datos.

También trae, comentada, la eliminación de la tabla antigua `password_resets`.

Ambos scripts se pueden ejecutar más de una vez sin problema, y el de reparación corre dentro de una transacción.

## Diferencias que se mantuvieron a propósito

Estas diferencias se dejaron igual que en producción. Cambiarlas en las migraciones haría que una instalación nueva no coincidiera con producción, así que conviene hacerlo en migraciones nuevas y probarlo antes:

- **`estado_id` no tiene clave foránea a `estados`** en ninguna tabla.
- **`ingresos` no tiene ninguna clave foránea** (`user_id`, `tipo_ingreso_id` ni `proveedor_id`).
- **`user_accesos.user_invitado_id` no tiene clave foránea a `users`.**
- **Los montos usan `double precision`.** Para dinero conviene `numeric(14,2)` para evitar errores de redondeo.
- **`users` no tiene las columnas de doble factor** (`two_factor_secret`, etc.), aunque Fortify tiene `twoFactorAuthentication` activo. Además, el modelo `User` no usa el trait `TwoFactorAuthenticatable`. Si alguien intenta activar 2FA desde su perfil, dará error.
- **Borrar una cuenta no funciona en la práctica.** Jetstream tiene `accountDeletion` activo, pero las claves foráneas `RESTRICT` lo impiden si el usuario tiene datos.
- **La tabla `visitas` no existe**, aunque `Helpers::Visita()` la usa. Esa función no se llama desde ningún lugar, así que no se creó.
