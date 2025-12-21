<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name');          // Nom de la salle ou équipement
            $table->string('type');          // "room" ou "equipment"
            $table->integer('capacity')->nullable();  // Capacité de la salle
            $table->string('location')->nullable();   // Localisation
            $table->json('metadata')->nullable();     // Infos supplémentaires
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};

