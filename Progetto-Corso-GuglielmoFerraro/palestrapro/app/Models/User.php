<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Definisce gli attributi assegnabili in massa e quelli da escludere dalla serializzazione.
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

// Rappresenta gli utenti dell'applicazione e gestisce le funzionalità legate all'autenticazione.
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Definisce le conversioni automatiche degli attributi, gestendo le date e l'hashing della password.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Definisce la relazione uno a molti tra l'utente e le prenotazioni da lui effettuate.
    public function prenotazioni(): HasMany
    {
        return $this->hasMany(Prenotazione::class);
    }

    // Definisce la relazione molti a molti tra l'utente e i corsi a cui è iscritto.
    public function corsi(): BelongsToMany
    {
        return $this->belongsToMany(
            Corso::class,
            'prenotazioni',
            'user_id',
            'corso_id'
        );
    }
}
