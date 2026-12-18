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
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();

            // Utilisateur propriétaire du CV
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Informations principales du CV
            $table->string('titre')->nullable();
            $table->string('profession')->nullable();
            $table->text('description')->nullable();

            // Photo de profil
            $table->string('photo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};

