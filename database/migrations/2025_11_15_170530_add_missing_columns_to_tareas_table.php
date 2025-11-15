<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tareas', function (Blueprint $table) {
            // Añade solo las columnas que faltan
            if (!Schema::hasColumn('tareas', 'titulo')) {
                $table->string('titulo');
            }
            if (!Schema::hasColumn('tareas', 'descripcion')) {
                $table->text('descripcion')->nullable();
            }
            if (!Schema::hasColumn('tareas', 'estado')) {
                $table->string('estado')->default('pendiente');
            }
            if (!Schema::hasColumn('tareas', 'categoria')) {
                $table->string('categoria')->nullable();
            }
            if (!Schema::hasColumn('tareas', 'fecha_vencimiento')) {
                $table->dateTime('fecha_vencimiento')->nullable();
            }
            if (!Schema::hasColumn('tareas', 'prioridad')) {
                $table->string('prioridad')->default('media');
            }
        });
    }

    public function down()
    {
        Schema::table('tareas', function (Blueprint $table) {
            $table->dropColumn(['titulo', 'descripcion', 'estado', 'categoria', 'fecha_vencimiento', 'prioridad']);
        });
    }
};