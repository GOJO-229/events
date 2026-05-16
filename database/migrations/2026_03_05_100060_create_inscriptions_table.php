<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->increments('id_inscription');
            $table->dateTime('date_inscription');
            $table->enum('statut', ['En attente', 'Confirmée', 'Annulée'])->default('En attente');
            
            // Clés étrangères
            $table->unsignedInteger('id_participant');
            $table->foreign('id_participant')->references('id_participant')->on('participants')->onDelete('cascade');
            
            $table->unsignedInteger('id_evenement');
            $table->foreign('id_evenement')->references('id_evenement')->on('evenements')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
