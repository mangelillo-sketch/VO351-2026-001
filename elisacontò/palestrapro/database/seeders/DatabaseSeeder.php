<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Corso;
use App\Models\Prenotazione;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin di prova',
            'email' => 'admin@example.com',
            'ruolo' => 'admin',
        ]);

        $soci = User::factory(15)->create();

        $corsi = [];

        $corsi[] = Corso::create([
            'nome' => 'Pilates',
            'istruttore' => 'Luisa',
            'giorno' => 'Martedì',
            'ora' => '18:00:00',
            'capienza' => 15,
        ]);

        $corsi[] = Corso::create([
            'nome' => 'Yoga',
            'istruttore' => 'Marilena',
            'giorno' => 'Martedì',
            'ora' => '19:00:00',
            'capienza' => 15,
        ]);

        $corsi[] = Corso::create([
            'nome' => 'Pilates',
            'istruttore' => 'Luisa',
            'giorno' => 'Martedì',
            'ora' => '19:00:00',
            'capienza' => 15,
        ]);

        $corsi[] = Corso::create([
            'nome' => 'Yoga',
            'istruttore' => 'Marilena',
            'giorno' => 'Martedì',
            'ora' => '17:00:00',
            'capienza' => 15,
        ]);

        $corsi[] = Corso::create([
            'nome' => 'CrossFit',
            'istruttore' => 'Adriana',
            'giorno' => 'Martedì',
            'ora' => '15:00:00',
            'capienza' => 15,
        ]);

        $corsi[] = Corso::create([
            'nome' => 'CrossFit',
            'istruttore' => 'Adriana',
            'giorno' => 'Martedì',
            'ora' => '16:30:00',
            'capienza' => 15,
        ]);

        foreach ($corsi as $corso) {
            foreach ($soci->take(5) as $socio) {
              Prenotazione::create([
                'user_id' => $socio->id,
                'corso_id' => $corso->id,
                ]);  
            }
        }

        

    }
}
