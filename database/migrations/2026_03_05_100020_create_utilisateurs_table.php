<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('email')->unique();
            $table->string('mot_de_passe');
            $table->string('tel')->nullable();
            
            // Clés étrangères
            $table->unsignedInteger('id_personne')->unique();
            $table->foreign('id_personne')->references('id_personne')->on('personnes')->onDelete('cascade');
            
            $table->unsignedInteger('id_role');
            $table->foreign('id_role')->references('id_role')->on('roles')->onDelete('restrict');

            // Champs par defaut laravel
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
