<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Esegue la migrazione per la creazione della tabella corsi.
     */
    public function up(): void
    {
        // Crea la tabella corsi organizzati dalla palestra, memorizzando le informazioni relative all'istruttore, alla programmazione e alla capienza massima.
        Schema::create('corsi', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('istruttore');
            $table->date('giorno');
            $table->time('ora');
            $table->unsignedInteger('capienza');
            $table->timestamps();
        });
    }

    /**
     * Annulla la migrazione eliminando la tabella corsi.
     */
    public function down(): void
    {
        Schema::dropIfExists('corsi');
    }
};
