<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('matricule_solde')->unique();
            $table->string('lieu_affectation');
            $table->enum('type_affectation', ['direction','ufr','rectorat','vice_rectorat']);
            $table->date('date_prise_service');
            $table->enum('type_contrat', ['titulaire','contractuel'])->default('titulaire');
            $table->enum('genre', ['homme','femme'])->default('homme');
            $table->integer('nombre_enfants')->default(0);
            $table->integer('conges_annee_precedente')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('agents'); }
};
