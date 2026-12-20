<?php

use App\Http\Controllers\AjusteInventarioController;
use App\Http\Controllers\Auth\SesionController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CategoriaDisenoController;
use App\Http\Controllers\CategoriaGastoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DisenoController;
use App\Http\Controllers\GananciaController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TipoAccesorioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::view('/', 'portada')->name('portada');
    Route::get('/login', [SesionController::class, 'create'])->name('login');
    Route::post('/login', [SesionController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'cuenta.activa'])->group(function (): void {
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');
    Route::get('/inicio', InicioController::class)->name('inicio');

    Route::middleware('can:materiales')->group(function (): void {
        Route::resource('materiales', MaterialController::class)->parameters(['materiales' => 'material']);
        Route::post('materiales/{material}/ajustes', [AjusteInventarioController::class, 'store'])->name('materiales.ajustes.store');
        Route::resource('categorias', CategoriaController::class)->except('show');
        Route::resource('colores', ColorController::class)->parameters(['colores' => 'color'])->except('show');
        Route::resource('tipos-accesorio', TipoAccesorioController::class)->parameters(['tipos-accesorio' => 'tipo'])->except('show');
    });

    Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor'])->middleware('can:proveedores');
    Route::resource('clientes', ClienteController::class)->middleware('can:clientes');
    Route::middleware('can:compras')->group(function (): void {
        Route::resource('compras', CompraController::class);
        Route::post('compras/{compra}/confirmar', [CompraController::class, 'confirmar'])->name('compras.confirmar');
        Route::post('compras/{compra}/anular', [CompraController::class, 'anular'])->name('compras.anular');
    });

    Route::middleware('can:disenos')->group(function (): void {
        Route::get('disenos/costo', [DisenoController::class, 'costo'])->name('disenos.costo');
        Route::resource('disenos', DisenoController::class)->parameters(['disenos' => 'diseno']);
        Route::resource('categorias-diseno', CategoriaDisenoController::class)->parameters(['categorias-diseno' => 'id'])->except('show');
    });

    Route::middleware('can:produccion')->group(function (): void {
        Route::get('producciones/calculo', [ProduccionController::class, 'calculo'])->name('producciones.calculo');
        Route::resource('producciones', ProduccionController::class)->parameters(['producciones' => 'produccion'])->only(['index', 'create', 'store', 'show']);
        Route::post('producciones/{produccion}/anular', [ProduccionController::class, 'anular'])->name('producciones.anular');
    });

    Route::middleware('can:productos')->group(function (): void {
        Route::resource('productos', ProductoController::class)->only(['index', 'show', 'edit', 'update']);
        Route::post('productos/{producto}/ajustes', [ProductoController::class, 'ajustar'])->name('productos.ajustes.store');
    });

    Route::middleware('can:ventas')->group(function (): void {
        Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('ventas/{venta}/anular', [VentaController::class, 'anular'])->name('ventas.anular');
        Route::resource('metodos-pago', MetodoPagoController::class)->parameters(['metodos-pago' => 'id'])->except('show');
    });

    Route::middleware('can:gastos')->group(function (): void {
        Route::resource('gastos', GastoController::class)->except('show');
        Route::resource('categorias-gasto', CategoriaGastoController::class)->parameters(['categorias-gasto' => 'id'])->except('show');
    });

    Route::get('ganancias', GananciaController::class)->name('ganancias.index')->middleware('can:ganancias');

    Route::middleware('can:reportes')->group(function (): void {
        Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('reportes/{reporte}', [ReporteController::class, 'show'])->name('reportes.show');
        Route::get('reportes/{reporte}/imprimir', [ReporteController::class, 'imprimir'])->name('reportes.imprimir');
        Route::get('reportes/{reporte}/excel', [ReporteController::class, 'excel'])->name('reportes.excel');
    });

    Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy'])->middleware('can:usuarios');

    if (app()->environment('local', 'testing')) {
        Route::view('/componentes', 'componentes')->name('componentes');
    }
});
