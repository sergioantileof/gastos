<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
/*
Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('inicio');
Route::get('portafolio', [App\Http\Controllers\HomeController::class, 'portafolio'])->name('portafolio');
Route::get('trayectoria', [App\Http\Controllers\HomeController::class, 'trayectoria'])->name('trayectoria');
Route::get('logros/{cargo}', [App\Http\Controllers\HomeController::class, 'logro'])->name('logros');
Route::get('estudio', [App\Http\Controllers\HomeController::class, 'estudio'])->name('estudios');
Route::get('blog', [App\Http\Controllers\HomeController::class, 'blog'])->name('blog');
Route::get('contacto', [App\Http\Controllers\HomeController::class, 'contacto'])->name('contacto');

// Formatos válidos para los parámetros de ruta (cualquier otra cosa responde 404).
Route::pattern('id', '[0-9]+');
Route::pattern('idDet', '[0-9]+');
Route::pattern('estado', '[0-9]+');
Route::pattern('mediopago', '[0-9]+');
Route::pattern('periodo', '[0-9]{4}-?[0-9]{2}-?[0-9]{2}');
Route::pattern('tipo', '[a-z]+');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('configuraciones')->group(function () {

    Route::get('/', [App\Http\Controllers\ConfiguracionController::class, 'index'])->name('configuraciones');

});


Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('compras')->group(function () {

    Route::get('/', [App\Http\Controllers\CompraController::class, 'index'])->name('compras');
    Route::get('show/{slug}', [App\Http\Controllers\CompraController::class, 'show'])->name('compras.detalle');
    Route::get('create', [App\Http\Controllers\CompraController::class, 'create'])->name('compras.crear');  
    Route::get('edit/{slug}', [App\Http\Controllers\CompraController::class, 'edit'])->name('compras.editar');
    Route::post('store', [App\Http\Controllers\CompraController::class, 'store']);
    Route::post('update', [App\Http\Controllers\CompraController::class, 'update']);    

});


Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('comprasDetalles')->group(function () {

    Route::get('/', [App\Http\Controllers\CompraDetalleController::class, 'index'])->name('comprasDetalles');
    Route::get('show/{slug}', [App\Http\Controllers\CompraDetalleController::class, 'show'])->name('comprasDetalles.detalle');
    Route::get('create/{id}', [App\Http\Controllers\CompraDetalleController::class, 'create'])->name('comprasDetalles.crear');  
    Route::get('edit/{slug}', [App\Http\Controllers\CompraDetalleController::class, 'edit'])->name('comprasDetalles.editar');
    Route::post('store', [App\Http\Controllers\CompraDetalleController::class, 'store']);
    Route::post('update', [App\Http\Controllers\CompraDetalleController::class, 'update']);    

    Route::get('copiar/{id}', [App\Http\Controllers\CompraDetalleController::class, 'copiar'])->name('comprasDetalles.copiar');
    Route::post('storeCopiar', [App\Http\Controllers\CompraDetalleController::class, 'storeCopiar']);
});


Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('productos')->group(function () {

    Route::get('/', [App\Http\Controllers\ProductoController::class, 'index'])->name('productos');
    Route::get('show/{slug}', [App\Http\Controllers\ProductoController::class, 'show'])->name('productos.detalle');
    Route::get('create', [App\Http\Controllers\ProductoController::class, 'create'])->name('productos.crear');  
    Route::get('edit/{slug}', [App\Http\Controllers\ProductoController::class, 'edit'])->name('productos.editar');
    Route::post('store', [App\Http\Controllers\ProductoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\ProductoController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('categorias')->group(function () {

    Route::get('/', [App\Http\Controllers\CategoriaController::class, 'index'])->name('categorias');
    Route::get('show/{slug}', [App\Http\Controllers\CategoriaController::class, 'show'])->name('categorias.detalle');
    Route::get('create', [App\Http\Controllers\CategoriaController::class, 'create'])->name('categorias.crear');  
    Route::get('edit/{slug}', [App\Http\Controllers\CategoriaController::class, 'edit'])->name('categorias.editar');
    Route::post('store', [App\Http\Controllers\CategoriaController::class, 'store']);
    Route::post('update', [App\Http\Controllers\CategoriaController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('estados')->group(function () {

    Route::get('/', [App\Http\Controllers\EstadoController::class, 'index'])->name('estados');
    Route::get('show/{slug}', [App\Http\Controllers\EstadoController::class, 'show'])->name('estados.detalle');
    // Los estados son globales (todos los usuarios los comparten): solo administradores.
    Route::middleware('can:admin')->group(function () {
        Route::get('create', [App\Http\Controllers\EstadoController::class, 'create'])->name('estados.crear');
        Route::get('edit/{slug}', [App\Http\Controllers\EstadoController::class, 'edit'])->name('estados.editar');
        Route::post('store', [App\Http\Controllers\EstadoController::class, 'store']);
        Route::post('update', [App\Http\Controllers\EstadoController::class, 'update']);
    });

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('tipogastos')->group(function () {

    Route::get('/', [App\Http\Controllers\TipoGastoController::class, 'index'])->name('tipo.gastos');
    Route::get('show/{slug}', [App\Http\Controllers\TipoGastoController::class, 'show'])->name('tipo.gastos.detalle');
    Route::get('create', [App\Http\Controllers\TipoGastoController::class, 'create'])->name('tipo.gastos.crear');  
    Route::get('edit/{slug}', [App\Http\Controllers\TipoGastoController::class, 'edit'])->name('tipo.gastos.editar');
    Route::post('store', [App\Http\Controllers\TipoGastoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\TipoGastoController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('tipoingresos')->group(function () {

    Route::get('/', [App\Http\Controllers\TipoIngresoController::class, 'index'])->name('tipo.ingresos');
    Route::get('show/{slug}', [App\Http\Controllers\TipoIngresoController::class, 'show'])->name('tipo.ingresos.detalle');
    Route::get('create', [App\Http\Controllers\TipoIngresoController::class, 'create'])->name('tipo.ingresos.crear');  
    Route::get('edit/{slug}', [App\Http\Controllers\TipoIngresoController::class, 'edit'])->name('tipo.ingresos.editar');
    Route::post('store', [App\Http\Controllers\TipoIngresoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\TipoIngresoController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('categoriagastos')->group(function () {

    Route::get('/', [App\Http\Controllers\CategoriaGastoController::class, 'index'])->name('categoria.gastos');
    Route::get('show/{slug}', [App\Http\Controllers\CategoriaGastoController::class, 'show'])->name('categoria.gastos.detalle');
    Route::get('create', [App\Http\Controllers\CategoriaGastoController::class, 'create'])->name('categoria.gastos.crear'); 
    Route::get('edit/{slug}', [App\Http\Controllers\CategoriaGastoController::class, 'edit'])->name('categoria.gastos.editar');
    Route::post('store', [App\Http\Controllers\CategoriaGastoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\CategoriaGastoController::class, 'update']);    

});


Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('proveedores')->group(function () {

    Route::get('/', [App\Http\Controllers\ProveedoreController::class, 'index'])->name('proveedores');
    Route::get('show/{slug}', [App\Http\Controllers\ProveedoreController::class, 'show'])->name('proveedores.detalle');
    Route::get('create', [App\Http\Controllers\ProveedoreController::class, 'create'])->name('proveedores.crear'); 
    Route::get('edit/{slug}', [App\Http\Controllers\ProveedoreController::class, 'edit'])->name('proveedores.editar');
    Route::post('store', [App\Http\Controllers\ProveedoreController::class, 'store']);
    Route::post('update', [App\Http\Controllers\ProveedoreController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('mediopagos')->group(function () {

    Route::get('/', [App\Http\Controllers\MedioPagoController::class, 'index'])->name('mediopagos');
    Route::get('show/{slug}', [App\Http\Controllers\MedioPagoController::class, 'show'])->name('mediopagos.detalle');
    Route::get('create', [App\Http\Controllers\MedioPagoController::class, 'create'])->name('mediopagos.crear'); 
    Route::get('edit/{slug}', [App\Http\Controllers\MedioPagoController::class, 'edit'])->name('mediopagos.editar');
    Route::post('store', [App\Http\Controllers\MedioPagoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\MedioPagoController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('movimientos')->group(function () {

    Route::get('/', [App\Http\Controllers\MovimientoController::class, 'index'])->name('movimientos');
    Route::get('show/{id}', [App\Http\Controllers\MovimientoController::class, 'show'])->name('movimientos.detalle');
    Route::get('create', [App\Http\Controllers\MovimientoController::class, 'create'])->name('movimientos.crear'); 
    Route::get('edit/{id}', [App\Http\Controllers\MovimientoController::class, 'edit'])->name('movimientos.editar');
    Route::post('store', [App\Http\Controllers\MovimientoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\MovimientoController::class, 'update']);    

    Route::get('copiar/{id}', [App\Http\Controllers\MovimientoController::class, 'copiar'])->name('movimientos.copiar');
    Route::post('copiarStore', [App\Http\Controllers\MovimientoController::class, 'copiarStore']);
	
    Route::get('periodos', [App\Http\Controllers\MovimientoController::class, 'periodos'])->name('movimientos.periodos');
    Route::get('proyeccion/{tipo}', [App\Http\Controllers\MovimientoController::class, 'proyeccion'])->name('movimientos.proyeccion');	
    Route::get('compartidos', [App\Http\Controllers\MovimientoController::class, 'compartidos'])->name('movimientos.compartidos');

    Route::get('exportar', [App\Http\Controllers\MovimientoController::class, 'exportar'])->name('movimientos.exportar');
    Route::post('exportarExcel', [App\Http\Controllers\MovimientoController::class, 'exportarExcel'])->middleware('throttle:10,1');

});


Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('ingresos')->group(function () {

    Route::get('/', [App\Http\Controllers\IngresoController::class, 'index'])->name('ingresos');
    Route::get('show/{id}', [App\Http\Controllers\IngresoController::class, 'show'])->name('ingresos.detalle');
    Route::get('create', [App\Http\Controllers\IngresoController::class, 'create'])->name('ingresos.crear'); 
    Route::get('edit/{id}', [App\Http\Controllers\IngresoController::class, 'edit'])->name('ingresos.editar');
    Route::post('store', [App\Http\Controllers\IngresoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\IngresoController::class, 'update']);    

    Route::get('periodos', [App\Http\Controllers\IngresoController::class, 'periodos'])->name('ingresos.periodos');
    Route::get('proyeccion', [App\Http\Controllers\IngresoController::class, 'proyeccion'])->name('ingresos.proyeccion');	
    Route::get('compartidos', [App\Http\Controllers\IngresoController::class, 'compartidos'])->name('ingresos.compartidos');

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('movimientodetalles')->group(function () {

    Route::get('/', [App\Http\Controllers\MovimientoDetalleController::class, 'index'])
                ->name('movimientodetalles');
    Route::get('show/{id}', [App\Http\Controllers\MovimientoDetalleController::class, 'show'])
                ->name('movimientodetalles.detalle');
    Route::get('create', [App\Http\Controllers\MovimientoDetalleController::class, 'create'])
                ->name('movimientodetalles.crear'); 
    Route::get('edit/{id}/{idDet}/{estado}', [App\Http\Controllers\MovimientoDetalleController::class, 'edit'])
                ->name('movimientodetalles.editar');
    Route::post('store', [App\Http\Controllers\MovimientoDetalleController::class, 'store']);
    Route::post('update', [App\Http\Controllers\MovimientoDetalleController::class, 'update']);    

    Route::get('mes/{periodo}/{estado}', [App\Http\Controllers\MovimientoDetalleController::class, 'mes'])
                ->name('movimientodetalles.mes.editar');

    Route::get('mesResumen/{periodo}', [App\Http\Controllers\MovimientoDetalleController::class, 'mesResumen'])
                ->name('movimientodetalles.mesResumen');

    Route::get('mesEstado/{estado}/{periodo}', [App\Http\Controllers\MovimientoDetalleController::class, 'mesEstado'])
                ->name('movimientodetalles.mesEstado');

    Route::get('mesEstadoDetalle/{estado}/{mediopago}/{periodo}', [App\Http\Controllers\MovimientoDetalleController::class, 'mesEstadoDetalle'])
                ->name('movimientodetalles.mesEstadoDetalle');

    Route::get('agregar/{id}', [App\Http\Controllers\MovimientoDetalleController::class, 'agregar'])
                ->name('movimientodetalles.agregar');
	Route::post('storeAgregar', [App\Http\Controllers\MovimientoDetalleController::class, 'storeAgregar']);

    Route::post('modificar', [App\Http\Controllers\MovimientoDetalleController::class, 'modificar'])
                ->name('movimientodetalles.modificar');
	Route::post('updateModificar', [App\Http\Controllers\MovimientoDetalleController::class, 'updateModificar']);

    Route::get('detalle/{id}/{tipo}/{periodo}', [App\Http\Controllers\MovimientoDetalleController::class, 'detalle'])->name('movimientodetalles.detalleTipo');

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('usuarioacceso')->group(function () {

    Route::get('/', [App\Http\Controllers\UserAccesoController::class, 'index'])->name('usuarioacceso');
    Route::get('show/{slug}', [App\Http\Controllers\UserAccesoController::class, 'show'])->name('usuarioacceso.detalle');
    Route::get('create', [App\Http\Controllers\UserAccesoController::class, 'create'])->name('usuarioacceso.crear'); 
    Route::get('edit/{slug}', [App\Http\Controllers\UserAccesoController::class, 'edit'])->name('usuarioacceso.editar');
    Route::post('store', [App\Http\Controllers\UserAccesoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\UserAccesoController::class, 'update']);    

});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])->prefix('saldos')->group(function () {

    Route::get('/', [App\Http\Controllers\SaldoController::class, 'index'])->name('saldos');
    Route::get('show/{slug}', [App\Http\Controllers\SaldoController::class, 'show'])->name('saldos.detalle');
    Route::get('create', [App\Http\Controllers\SaldoController::class, 'create'])->name('saldos.crear'); 
    Route::get('edit/{slug}', [App\Http\Controllers\SaldoController::class, 'edit'])->name('saldos.editar');
    Route::post('store', [App\Http\Controllers\SaldoController::class, 'store']);
    Route::post('update', [App\Http\Controllers\SaldoController::class, 'update']);    

});
