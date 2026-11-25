<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('matricule', 50)->nullable()->unique()->after('id');
            $table->string('role', 30)->default('etudiant')->after('email');
            $table->foreignId('filiere_id')->nullable()->after('role')->constrained('filieres')->nullOnDelete();
            $table->boolean('est_actif')->default(true)->after('filiere_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['filiere_id']);
            $table->dropColumn(['matricule', 'role', 'filiere_id', 'est_actif']);
        });
    }
};