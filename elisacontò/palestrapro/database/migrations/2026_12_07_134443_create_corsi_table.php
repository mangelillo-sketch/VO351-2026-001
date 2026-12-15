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
        Schema::create('corsi', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('istruttore');
            $table->string('giorno');
            $table->time('ora');
            $table->unsignedInteger('capienza');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corsi');
    }
};
