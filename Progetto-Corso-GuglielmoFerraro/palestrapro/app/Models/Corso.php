<?php

namespace App\Models;

use Database\Factories\CorsoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Rappresenta i corsi organizzati dalla palestra e permette di gestirne i dati attraverso Eloquent.
#[Fillable(['nome', 'istruttore', 'giorno', 'ora', 'capienza'])]
class Corso extends Model
{
    /** @use HasFactory<CorsoFactory> */
    use HasFactory;

    protected $table = 'corsi';

    /**
     * Definisce le conversioni automatiche degli attributi del modello Corso.
     */
    protected function casts(): array
    {
        return [
            'giorno' => 'date',
            'capienza' => 'integer',
        ];
    }

    // Definisce la relazione uno a molti tra il corso e le prenotazioni ad esso associate.
    public function prenotazioni(): HasMany
    {
        return $this->hasMany(Prenotazione::class);
    }

    // Definisce la relazione molti a molti tra il corso e gli utenti ad esso iscritti.
    public function utenti(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'prenotazioni',
            'corso_id',
            'user_id'
        );
    }
}
