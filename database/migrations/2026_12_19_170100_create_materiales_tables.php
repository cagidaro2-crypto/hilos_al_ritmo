<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('clasificacion', 20);
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('tipos_accesorio', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->timestamps();
        });

        Schema::create('colores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->unique();
            $table->char('codigo_hex', 7);
            $table->timestamps();
        });

        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120)->index();
            $table->string('empresa', 120)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('correo')->nullable();
            $table->string('direccion')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 120)->index();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->foreignId('color_id')->nullable()->constrained('colores')->restrictOnDelete();
            $table->foreignId('tipo_accesorio_id')->nullable()->constrained('tipos_accesorio')->restrictOnDelete();
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->restrictOnDelete();
            $table->text('descripcion')->nullable();
            $table->string('unidad_base', 10)->comment('cm o unidad');
            $table->decimal('cm_por_rollo', 14, 2)->nullable();
            $table->decimal('existencia', 14, 2)->default(0)->comment('En unidad base');
            $table->decimal('stock_minimo', 14, 2)->default(0)->comment('En unidad base');
            $table->decimal('precio_compra', 14, 2)->default(0)->comment('Precio de referencia por unidad de compra');
            $table->string('unidad_compra', 10);
            $table->decimal('costo_promedio', 16, 6)->default(0)->comment('Por unidad base');
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materiales')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->nullableMorphs('origen');
            $table->string('tipo', 20)->index();
            $table->decimal('cantidad', 14, 2)->comment('Positiva si entra, negativa si sale');
            $table->decimal('saldo_anterior', 14, 2);
            $table->decimal('saldo_nuevo', 14, 2);
            $table->decimal('costo_unitario', 16, 6);
            $table->string('observaciones')->nullable();
            $table->dateTime('fecha')->index();
            $table->timestamps();
            $table->index(['material_id', 'fecha']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE materiales ADD CONSTRAINT materiales_no_negativos CHECK (existencia >= 0 AND stock_minimo >= 0 AND precio_compra >= 0 AND costo_promedio >= 0 AND (cm_por_rollo IS NULL OR cm_por_rollo > 0))');
            DB::statement('ALTER TABLE movimientos_inventario ADD CONSTRAINT movimientos_inventario_saldo CHECK (saldo_nuevo >= 0 AND saldo_nuevo = saldo_anterior + cantidad)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('proveedores');
        Schema::dropIfExists('colores');
        Schema::dropIfExists('tipos_accesorio');
        Schema::dropIfExists('categorias');
    }
};
