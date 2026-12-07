<?php

namespace Database\Seeders;

use App\Models\Corso;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Popola il database con i dati iniziali dell'applicazione,
     * generando utenti, corsi e prenotazioni di prova.
     */
    public function run(): void
    {
        DB::transaction(function () {

            // Configura l'amministratore di prova.
            User::factory()->admin()->create([
                'name' => 'Admin PalestraPro',
                'email' => 'admin@palestrapro.example',
            ]);

            // Genera i soci e i corsi da associare alle prenotazioni.
            $soci = User::factory()->count(15)->create();
            $corsi = Corso::factory()->count(6)->create();

            // Scorre i soci e seleziona i corsi da prenotare.
            foreach ($soci as $socio) {

                // Filtra i corsi confrontando il numero delle prenotazioni
                // con la capienza massima, escludendo quelli completi.
                $corsiDisponibili = $corsi->filter(
                    fn ($corso) => $corso->prenotazioni()->count() < $corso->capienza
                );

                if ($corsiDisponibili->count() >= 2) {
                    $corsiSelezionati = $corsiDisponibili->random(2);

                    foreach ($corsiSelezionati as $corsoSelezionato) {
                        $corsoSelezionato->prenotazioni()->create([
                            'user_id' => $socio->id,
                        ]);
                    }

                } else {
                    throw new \RuntimeException('Corsi disponibili insufficienti.');
                }
            }
        });
    }
}
