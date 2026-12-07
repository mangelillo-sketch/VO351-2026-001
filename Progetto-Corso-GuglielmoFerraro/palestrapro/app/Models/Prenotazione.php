<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Rappresenta le prenotazioni effettuate dagli utenti, associando ciascun utente al corso prenotato.
#[Fillable(['user_id', 'corso_id'])]
class Prenotazione extends Model
{
    protected $table = 'prenotazioni';

    // Definisce la relazione con l'utente che ha effettuato la prenotazione.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Definisce la relazione con il corso associato alla prenotazione.
    public function corso(): BelongsTo
    {
        return $this->belongsTo(Corso::class);
    }
}
