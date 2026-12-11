<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
| Integración con otros sistemas (Caprixo). Token fijo en INTEGRACION_API_TOKEN; ver config/integracion.php.
*/
Route::middleware(['throttle:60,1', \App\Http\Middleware\IntegracionToken::class])->prefix('integracion')->group(function () {
    Route::get('/catalogos', [\App\Http\Controllers\Api\IntegracionController::class, 'catalogos']);
    Route::post('/gastos', [\App\Http\Controllers\Api\IntegracionController::class, 'crearGasto']);
});
