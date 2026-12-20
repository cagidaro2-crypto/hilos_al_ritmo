<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producciones', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->foreignId('diseno_id')->constrained('disenos')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha')->index();
            $table->unsignedInteger('cantidad');
            $table->decimal('costo_materiales', 14, 2)->default(0);
            $table->decimal('costo_adicional', 14, 2)->default(0);
            $table->decimal('costo_unitario', 16, 6)->default(0);
            $table->string('estado', 20)->default('confirmada')->index();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('detalle_producciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produccion_id')->constrained('producciones')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materiales')->restrictOnDelete();
            $table->decimal('cantidad', 14, 2)->comment('Consumida, en unidad base');
            $table->decimal('costo_unitario', 16, 6);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
            $table->unique(['produccion_id', 'material_id']);
        });

        Schema::create('productos_terminados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->foreignId('diseno_id')->unique()->constrained('disenos')->restrictOnDelete();
            $table->integer('existencia')->default(0);
            $table->decimal('costo_promedio', 16, 6)->default(0);
            $table->decimal('precio_venta', 14, 2)->default(0);
            $table->string('estado', 20)->default('activo')->index();
            $table->timestamps();
        });

        Schema::create('movimientos_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_terminado_id')->constrained('productos_terminados')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->nullableMorphs('origen');
            $table->string('tipo', 20)->index();
            $table->integer('cantidad')->comment('Positiva si entra, negativa si sale');
            $table->integer('saldo_anterior');
            $table->integer('saldo_nuevo');
            $table->decimal('costo_unitario', 16, 6);
            $table->string('observaciones')->nullable();
            $table->dateTime('fecha')->index();
            $table->timestamps();
            $table->index(['producto_terminado_id', 'fecha']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE producciones ADD CONSTRAINT producciones_valores CHECK (cantidad > 0 AND costo_materiales >= 0 AND costo_adicional >= 0 AND costo_unitario >= 0)');
            DB::statement('ALTER TABLE detalle_producciones ADD CONSTRAINT detalle_producciones_valores CHECK (cantidad > 0 AND costo_unitario >= 0 AND subtotal >= 0)');
            DB::statement('ALTER TABLE productos_terminados ADD CONSTRAINT productos_terminados_no_negativos CHECK (existencia >= 0 AND costo_promedio >= 0 AND precio_venta >= 0)');
            DB::statement('ALTER TABLE movimientos_productos ADD CONSTRAINT movimientos_productos_saldo CHECK (saldo_nuevo >= 0 AND saldo_nuevo = saldo_anterior + cantidad)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_productos');
        Schema::dropIfExists('productos_terminados');
        Schema::dropIfExists('detalle_producciones');
        Schema::dropIfExists('producciones');
    }
};
