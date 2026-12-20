<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120)->index();
            $table->string('telefono', 30)->nullable();
            $table->string('correo')->nullable();
            $table->string('direccion')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('metodos_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->unique();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('metodo_pago_id')->constrained('metodos_pago')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha')->index();
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('descuento', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->string('estado', 20)->default('confirmada')->index();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_terminado_id')->constrained('productos_terminados')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 14, 2);
            $table->decimal('descuento', 14, 2)->default(0);
            $table->decimal('costo_unitario', 16, 6)->comment('Costo en el momento de la venta');
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
            $table->unique(['venta_id', 'producto_terminado_id']);
        });

        Schema::create('categorias_gasto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->timestamps();
        });

        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_gasto_id')->constrained('categorias_gasto')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('descripcion');
            $table->decimal('valor', 14, 2);
            $table->date('fecha')->index();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE ventas ADD CONSTRAINT ventas_valores CHECK (subtotal >= 0 AND descuento >= 0 AND total >= 0)');
            DB::statement('ALTER TABLE detalle_ventas ADD CONSTRAINT detalle_ventas_valores CHECK (cantidad > 0 AND precio_unitario >= 0 AND descuento >= 0 AND costo_unitario >= 0 AND subtotal >= 0)');
            DB::statement('ALTER TABLE gastos ADD CONSTRAINT gastos_valor CHECK (valor > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gastos');
        Schema::dropIfExists('categorias_gasto');
        Schema::dropIfExists('detalle_ventas');
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('metodos_pago');
        Schema::dropIfExists('clientes');
    }
};
