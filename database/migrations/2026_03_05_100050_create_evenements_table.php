<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->increments('id_evenement');
            $table->string('titre');
            $table->text('description');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->string('lieu');
            $table->integer('capacite')->nullable();
            $table->enum('statut', ['En attente', 'Planifié', 'En cours', 'Terminé', 'Annulé'])->default('En attente')->index();

            // Clés étrangères
            $table->unsignedInteger('id_categorie')->nullable()->index();
            $table->foreign('id_categorie')->references('id_categorie')->on('categories')->onDelete('set null');

            $table->unsignedInteger('id_organisateur')->nullable()->index();
            $table->foreign('id_organisateur')->references('id_user')->on('utilisateurs')->onDelete('set null');

            $table->index('date_debut');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
