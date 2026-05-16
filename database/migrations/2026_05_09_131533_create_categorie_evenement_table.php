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
        Schema::create('categorie_evenement', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_categorie');
            $table->unsignedInteger('id_evenement');
            $table->timestamps();

            $table->foreign('id_categorie')->references('id_categorie')->on('categories')->onDelete('cascade');
            $table->foreign('id_evenement')->references('id_evenement')->on('evenements')->onDelete('cascade');
            $table->unique(['id_categorie', 'id_evenement']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorie_evenement');
    }
};
