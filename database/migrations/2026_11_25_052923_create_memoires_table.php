<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memoires', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('resume');
            $table->string('mots_cles')->nullable();
            $table->string('fichier_pdf');
            $table->unsignedBigInteger('taille_octets')->default(0);
            $table->string('statut', 30)->default('soumis');
            $table->text('motif_rejet')->nullable();
            $table->date('date_embargo')->nullable();
            $table->boolean('acces_restreint')->default(false);
            $table->unsignedBigInteger('nb_vues')->default(0);

            $table->foreignId('etudiant_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('encadreur_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('validateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('filiere_id')->constrained('filieres')->restrictOnDelete();
            $table->foreignId('annee_academique_id')->constrained('annees_academiques')->restrictOnDelete();

            $table->timestamp('date_validation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoires');
    }
};