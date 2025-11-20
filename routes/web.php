<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\SalidaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\CodigoBarraController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
|  RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

//  Login y Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
|  RUTAS PROTEGIDAS (solo usuarios autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    |  Inicio PRINCIPAL
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    |  MÓDULO DE ENTRADAS
    |--------------------------------------------------------------------------
    */
    Route::prefix('entradas')->name('entradas.')->group(function () {
        Route::get('/', fn() => redirect()->route('entradas.escaneo'))->name('index');
        Route::get('/escaneo', [EntradaController::class, 'escaneo'])->name('escaneo');
        Route::post('/registrar', [EntradaController::class, 'registrarEscaneo'])->name('registrar');
        Route::delete('/{entrada}', [EntradaController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    |  MÓDULO DE SALIDAS
    |--------------------------------------------------------------------------
    */
    Route::prefix('salidas')->name('salidas.')->group(function () {
        Route::get('/', fn() => redirect()->route('salidas.escaneo'))->name('index');
        Route::get('/escaneo', [SalidaController::class, 'escaneo'])->name('escaneo');
        Route::post('/registrar', [SalidaController::class, 'registrarSalida'])->name('registrar');
        Route::delete('/{salida}', [SalidaController::class, 'destroy'])->name('destroy');

        // 🧪 Ruta de prueba
        Route::get('/test', function () {
            return response()->json(['success' => true, 'message' => '✅ Servidor responde correctamente']);
        })->name('test');
    });

    /*
    |--------------------------------------------------------------------------
    |  GENERADOR DE CÓDIGOS DE BARRAS (OME)
    |--------------------------------------------------------------------------
    */
    Route::prefix('generador')->name('generador.')->group(function () {
        Route::get('/', [CodigoBarraController::class, 'index'])->name('index');
        Route::post('/generar', [CodigoBarraController::class, 'generar'])->name('generar');
        Route::get('/imprimir', [CodigoBarraController::class, 'imprimir'])->name('imprimir');
        Route::get('/imprimir/{id}', [CodigoBarraController::class, 'imprimirIndividual'])->name('imprimirIndividual');
        Route::delete('/limpiar', [CodigoBarraController::class, 'limpiarTodo'])->name('limpiar');
    });

    /*
    |--------------------------------------------------------------------------
    | 📚 CATÁLOGOS DE INSUMOS
    |--------------------------------------------------------------------------
    */
    Route::prefix('catalogo')->name('catalogo.')->group(function () {
        Route::get('/', [CatalogoController::class, 'index'])->name('index');
        Route::get('/amarilla', [CatalogoController::class, 'amarilla'])->name('amarilla');
        Route::get('/verde', [CatalogoController::class, 'verde'])->name('verde');
        Route::get('/roja', [CatalogoController::class, 'roja'])->name('roja');
        Route::get('/morada', [CatalogoController::class, 'morada'])->name('morada');
    });

    /*
    |--------------------------------------------------------------------------
    | 📒 KARDEX GENERAL
    |--------------------------------------------------------------------------
    */
    Route::get('/kardex', [KardexController::class, 'index'])->name('kardex.index');
    Route::get('/kardex/descargar', [KardexController::class, 'descargar'])->name('kardex.descargar');
    Route::get('/kardex/exportar-general', [KardexController::class, 'exportarGeneral'])->name('kardex.exportarGeneral');
});  