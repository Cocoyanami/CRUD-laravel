<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grupos_linea', function (Blueprint $table) {
            $table->id(); // Tu 'id' (Integer, primary_key, index)
            $table->string('clave', 10);
            $table->string('descripcion', 255);
            $table->string('tipo', 50);
            $table->string('estatus', 20);
            
            // Esto crea 'created_at' y 'updated_at'
            // que equivalen a tu 'creado' y 'updated_at'
            $table->timestamps(); 
        });
    }

    public function down()
    {
        Schema::dropIfExists('grupos_linea');
    }
};