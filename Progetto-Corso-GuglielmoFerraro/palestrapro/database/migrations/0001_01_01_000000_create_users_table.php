<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea le tabelle degli utenti, del recupero delle password e delle sessioni.
     */
    public function up(): void
    {
        // Crea la tabella degli utenti, contenente i dati anagrafici, le informazioni di autenticazione e il ruolo di accesso.
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('ruolo', ['socio', 'admin'])->default('socio');
            $table->rememberToken();
            $table->timestamps();
        });

        // Crea la tabella per la gestione del recupero delle password, memorizzando i token di sicurezza degli utenti.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Crea la tabella per la gestione delle sessioni, memorizzando le informazioni relative alla navigazione e all'autenticazione degli utenti.
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Annulla la migrazione eliminando le tabelle create.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
