<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias_diseno', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->timestamps();
        });

        Schema::create('disenos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 120)->index();
            $table->foreignId('categoria_diseno_id')->constrained('categorias_diseno')->restrictOnDelete();
            $table->text('descripcion')->nullable();
            $table->string('tecnica', 100)->nullable();
            $table->decimal('precio_sugerido', 14, 2)->default(0);
            $table->string('estado', 20)->default('activo')->index();
            $table->timestamps();
        });

        Schema::create('diseno_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diseno_id')->constrained('disenos')->cascadeOnDelete();
            $table->string('ruta');
            $table->unsignedTinyInteger('orden')->comment('De 1 a 3; la 1 es la principal');
            $table->timestamps();
            $table->unique(['diseno_id', 'orden']);
        });

        Schema::create('diseno_materiales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diseno_id')->constrained('disenos')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materiales')->restrictOnDelete();
            $table->unsignedSmallInteger('orden');
            $table->unsignedSmallInteger('cantidad')->comment('Hebras o piezas');
            $table->decimal('medida', 14, 2)->default(1)->comment('Unidad base por hebra o pieza');
            $table->timestamps();
            $table->unique(['diseno_id', 'orden']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE diseno_fotos ADD CONSTRAINT diseno_fotos_maximo CHECK (orden BETWEEN 1 AND 3)');
            DB::statement('ALTER TABLE diseno_materiales ADD CONSTRAINT diseno_materiales_valores CHECK (cantidad > 0 AND medida > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('diseno_materiales');
        Schema::dropIfExists('diseno_fotos');
        Schema::dropIfExists('disenos');
        Schema::dropIfExists('categorias_diseno');
    }
};
