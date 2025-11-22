<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();

            // Aquí definimos la relación (Llave Foránea)
            // 1. Creamos la columna 'student_id'
            // 2. Le decimos que se relacione con la tabla 'student'
            // 3. onDelete('cascade') significa que si borras al estudiante, se borran sus tareas automáticamante.
            $table->foreignId('student_id')
                ->constrained('student')
                ->onDelete('cascade');

            // Campos normales de la tarea
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->boolean('completada')->default(false);

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
