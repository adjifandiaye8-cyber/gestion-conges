<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('conges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->integer('annee');
            $table->integer('jours_ouvrables_demandes');
            $table->integer('jours_enfants')->default(0);
            $table->date('date_cessation_service');
            $table->date('date_reprise_service');
            $table->enum('type_conge', ['normal','exceptionnel_deductible','exceptionnel_non_deductible'])->default('normal');
            $table->text('observations')->nullable();
            $table->enum('statut', ['en_attente','approuve','refuse','en_cours','termine'])->default('en_attente');
            $table->foreignId('approuve_par')->nullable()->constrained('users');
            $table->timestamp('date_approbation')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('conges'); }
};
