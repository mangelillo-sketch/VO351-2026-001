<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Esegue la migrazione per la creazione della tabella prenotazioni.
     */
    public function up(): void
    {
        // Crea la tabella delle prenotazioni, associando gli utenti ai corsi attraverso le chiavi esterne, impedendo le prenotazioni duplicate e garantendo l'integrità delle relazioni tra le tabelle.
        Schema::create('prenotazioni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('corso_id')->constrained('corsi')->cascadeOnDelete();
            $table->unique(['user_id', 'corso_id']);
            $table->timestamps();
        });
    }

    /**
     * Annulla la migrazione eliminando la tabella prenotazioni.
     */
    public function down(): void
    {
        Schema::dropIfExists('prenotazioni');
    }
};
