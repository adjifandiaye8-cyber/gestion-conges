<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->integer('annee');
            $table->date('date_absence');
            $table->integer('nombre_jours');
            $table->enum('type_absence', ['ordinaire','mariage','bapteme','deces_proche','maladie','autre'])->default('ordinaire');
            $table->boolean('deductible')->default(true);
            $table->string('reference_autorisation')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('absences'); }
};
