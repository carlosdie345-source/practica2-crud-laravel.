<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGestiondeproyectosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gestiondeproyectos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_proyecto')->nullable();
            $table->decimal('presupuesto',10,2)->nullable();
            $table->enum('estado',['pendiente','prosceso','finalizado']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gestiondeproyectos');
    }
}
