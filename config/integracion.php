<?php

/**
 * API de integración (otros sistemas, p. ej. Caprixo, crean gastos en esta plataforma).
 *
 * .env:
 *   INTEGRACION_API_TOKEN=<cadena larga aleatoria>      (php -r "echo bin2hex(random_bytes(32));")
 *   INTEGRACION_USER_ID=<id del usuario dueño de los gastos que se crean>
 *   INTEGRACION_ESTADO_ID=<id del estado "activo" de movimientos>   (opcional)
 */
return [
    'token'     => env('INTEGRACION_API_TOKEN'),
    'user_id'   => env('INTEGRACION_USER_ID') ? (int) env('INTEGRACION_USER_ID') : null,
    'estado_id' => env('INTEGRACION_ESTADO_ID') ? (int) env('INTEGRACION_ESTADO_ID') : null,
];
