<?php

namespace Tests\Feature;

use App\Models\Corso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminCorsoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica l'isolamento del database prima
     * di eseguire le operazioni di preparazione dei test.
     */
    protected function beforeRefreshingDatabase(): void
    {
        if (
            app()->environment() !== 'testing' ||
            config('database.default') !== 'sqlite' ||
            DB::connection()->getDriverName() !== 'sqlite' ||
            DB::connection()->getDatabaseName() !== ':memory:'
        ) {
            throw new \RuntimeException(
                'I test devono utilizzare SQLite in memoria.'
            );
        }
    }

    /**
     * Verifica che un ospite non possa accedere
     * alla lista corsi.
     */
    public function test_guest_cannot_access_courses_index(): void
    {
        $response = $this->get(route('admin.corsi.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Verifica che un socio non possa accedere
     * alla lista corsi.
     */
    public function test_socio_cannot_access_courses_index(): void
    {
        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $response = $this->actingAs($utente)
            ->get(route('admin.corsi.index'));

        $response->assertForbidden();
    }

    /**
     * Verifica che un amministratore possa accedere
     * alla lista corsi.
     */
    public function test_admin_can_access_courses_index(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.index'));

        $response->assertOk();
        $response->assertSee('Gestione corsi');
    }

    /**
     * Verifica la visualizzazione dell'elenco
     * in assenza di corsi.
     */
    public function test_admin_can_view_empty_courses_index(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.index'));

        $response->assertOk();
        $response->assertViewIs('admin.corsi.index');
        $response->assertViewHas('corsi');

        $corsi = $response->viewData('corsi');

        $this->assertCount(0, $corsi);

        $response->assertSee('Nessun corso disponibile.');
    }

    /**
     * Verifica l'ordine cronologico dei corsi.
     */
    public function test_courses_are_ordered_by_date_and_time(): void
    {
        $admin = User::factory()->admin()->create();

        $spinning = Corso::factory()->create([
            'nome' => 'Spinning',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '18:00',
        ]);

        $pilates = Corso::factory()->create([
            'nome' => 'Pilates',
            'giorno' => today()->addDays(2)->toDateString(),
            'ora' => '09:00',
        ]);

        $yoga = Corso::factory()->create([
            'nome' => 'Yoga',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '09:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.index'));

        $response->assertOk();
        $response->assertViewHas('corsi');

        $corsi = $response->viewData('corsi');

        $this->assertCount(3, $corsi);

        $ordineAtteso = [$yoga->id, $spinning->id, $pilates->id];

        $ordineEffettivo = $corsi->pluck('id')->all();

        $this->assertSame($ordineAtteso, $ordineEffettivo);
    }

    /**
     * Verifica il conteggio delle prenotazioni
     * associate a ciascun corso.
     */
    public function test_courses_index_displays_booking_count(): void
    {
        $admin = User::factory()->admin()->create();

        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $utente2 = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $yoga = Corso::factory()->create([
            'nome' => 'Yoga',
            'capienza' => 5,
        ]);

        $pilates = Corso::factory()->create([
            'nome' => 'Pilates',
            'capienza' => 5,
        ]);

        $yoga->utenti()->attach([$utente->id, $utente2->id]);

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.index'));

        $response->assertOk();
        $response->assertViewHas('corsi');

        $corsi = $response->viewData('corsi');

        $this->assertCount(2, $corsi);

        $yogaVisualizzato = $corsi->firstWhere('id', $yoga->id);
        $pilatesVisualizzato = $corsi->firstWhere('id', $pilates->id);

        $this->assertNotNull($yogaVisualizzato);
        $this->assertNotNull($pilatesVisualizzato);

        $this->assertSame(2, $yogaVisualizzato->prenotazioni_count);
        $this->assertSame(0, $pilatesVisualizzato->prenotazioni_count);
    }

    /**
     * Verifica la visualizzazione del dettaglio
     * del corso e degli utenti iscritti.
     */
    public function test_admin_can_view_course_details_and_members(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create([
            'nome' => 'Boxe',
            'capienza' => 5,
        ]);

        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $utente2 = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $utente3 = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso->utenti()->attach([$utente->id, $utente2->id]);

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.show', ['corso' => $corso->id]));

        $response->assertOk();
        $response->assertViewIs('admin.corsi.show');
        $response->assertViewHas('corso');

        $corsoVisualizzato = $response->viewData('corso');

        $this->assertCount(2, $corsoVisualizzato->utenti);
        $this->assertSame($corso->id, $corsoVisualizzato->id);

        $response->assertSee($corso->nome);
        $response->assertSee($utente->name);
        $response->assertSee($utente->email);
        $response->assertSee($utente2->name);
        $response->assertSee($utente2->email);
        $response->assertDontSee($utente3->email);
    }

    /**
     * Verifica che un amministratore possa accedere
     * al form di creazione dei corsi.
     */
    public function test_admin_can_view_course_creation_form(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.create'));

        $response->assertOk();
        $response->assertViewIs('admin.corsi.create');
        $response->assertSee('Crea un nuovo corso');
    }

    /**
     * Verifica che un amministratore possa creare
     * un nuovo corso con dati validi.
     */
    public function test_admin_can_create_course(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = [
            'nome' => 'Kickboxing',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '17:30',
            'capienza' => 20,
        ];

        $response = $this->actingAs($admin)
            ->post(route('admin.corsi.store'), $corso);

        $response->assertRedirect(route('admin.corsi.index'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success', 'Corso creato con successo.');

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'nome' => $corso['nome'],
            'istruttore' => $corso['istruttore'],
            'capienza' => $corso['capienza'],
        ]);

        $corsoSalvato = Corso::firstOrFail();

        $this->assertSame($corso['giorno'], $corsoSalvato->giorno->format('Y-m-d'));
        $this->assertSame($corso['ora'], substr($corsoSalvato->ora, 0, 5));
    }

    /**
     * Verifica che la creazione di un corso
     * con dati non validi venga rifiutata.
     */
    public function test_admin_cannot_create_course_with_invalid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = [
            'nome' => '',
            'istruttore' => '',
            'giorno' => today()->subDay()->toDateString(),
            'ora' => '25:00',
            'capienza' => -1,
        ];

        $response = $this->actingAs($admin)
            ->from(route('admin.corsi.create'))
            ->post(route('admin.corsi.store'), $corso);

        $response->assertRedirect(route('admin.corsi.create'));
        $response->assertSessionHasErrors(array_keys($corso));

        $this->assertDatabaseCount('corsi', 0);
    }

    /**
     * Verifica che un amministratore possa accedere
     * al form di modifica di un corso esistente.
     */
    public function test_admin_can_view_course_edit_form(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create();

        $response = $this->actingAs($admin)
            ->get(route('admin.corsi.edit', ['corso' => $corso->id]));

        $response->assertOk();
        $response->assertViewIs('admin.corsi.edit');
        $response->assertViewHas('corso');

        $corsoVisualizzato = $response->viewData('corso');

        $this->assertSame($corso->id, $corsoVisualizzato->id);

        $response->assertSee('Modifica corso');
        $response->assertSee($corso->nome);
        $response->assertSee($corso->istruttore);
    }

    /**
     * Verifica che un amministratore possa aggiornare
     * un corso esistente con dati validi.
     */
    public function test_admin_can_update_course(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create([
            'nome' => 'Yoga',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '10:00',
            'capienza' => 15,
        ]);

        $datiAggiornati = [
            'nome' => 'Pilates',
            'istruttore' => 'Luca Bianchi',
            'giorno' => today()->addDays(2)->toDateString(),
            'ora' => '18:30',
            'capienza' => 25,
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.corsi.update', ['corso' => $corso->id]), $datiAggiornati);

        $response->assertRedirect(route('admin.corsi.index'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success', 'Corso modificato con successo.');

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
            'nome' => $datiAggiornati['nome'],
            'istruttore' => $datiAggiornati['istruttore'],
            'capienza' => $datiAggiornati['capienza'],
        ]);

        $corsoAggiornato = Corso::findOrFail($corso->id);

        $this->assertSame($datiAggiornati['giorno'], $corsoAggiornato->giorno->format('Y-m-d'));
        $this->assertSame($datiAggiornati['ora'], substr($corsoAggiornato->ora, 0, 5));
    }

    /**
     * Verifica che l'aggiornamento di un corso
     * con dati non validi venga rifiutato.
     */
    public function test_admin_cannot_update_course_with_invalid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create([
            'nome' => 'Boxe',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '10:00',
            'capienza' => 10,
        ]);

        $datiInvalidi = [
            'nome' => 123,
            'istruttore' => 9.7,
            'giorno' => today()->subDay()->toDateString(),
            'ora' => '25:00',
            'capienza' => 'x',
        ];

        $response = $this->actingAs($admin)
            ->from(route('admin.corsi.edit', ['corso' => $corso->id]))
            ->put(route('admin.corsi.update', ['corso' => $corso->id]), $datiInvalidi);

        $response->assertRedirect(route('admin.corsi.edit', ['corso' => $corso->id]));
        $response->assertSessionHasErrors(array_keys($datiInvalidi));

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
            'nome' => $corso->nome,
            'istruttore' => $corso->istruttore,
            'capienza' => $corso->capienza,
        ]);

        $corsoSalvato = Corso::findOrFail($corso->id);

        $this->assertSame($corso->giorno->format('Y-m-d'), $corsoSalvato->giorno->format('Y-m-d'));
        $this->assertSame(substr($corso->ora, 0, 5), substr($corsoSalvato->ora, 0, 5));
    }

    /**
     * Verifica che la capienza non possa essere ridotta
     * al di sotto del numero degli iscritti.
     */
    public function test_admin_cannot_reduce_capacity_below_booking_count(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create([
            'giorno' => today()->addDay()->toDateString(),
            'capienza' => 5,
        ]);

        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $utente2 = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso->utenti()->attach([$utente->id, $utente2->id]);

        $datiAggiornati = [
            'nome' => $corso->nome,
            'istruttore' => $corso->istruttore,
            'giorno' => $corso->giorno->format('Y-m-d'),
            'ora' => substr($corso->ora, 0, 5),
            'capienza' => 1,
        ];

        $response = $this->actingAs($admin)
            ->from(route('admin.corsi.edit', ['corso' => $corso->id]))
            ->put(route('admin.corsi.update', ['corso' => $corso->id]), $datiAggiornati);

        $response->assertRedirect(route('admin.corsi.edit', ['corso' => $corso->id]));
        $response->assertSessionHasErrors([
            'capienza' => 'La capienza non può essere inferiore al numero degli iscritti.',
        ]);

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
            'capienza' => 5,
        ]);
        $this->assertDatabaseCount('prenotazioni', 2);
        $this->assertDatabaseHas('prenotazioni', [
            'corso_id' => $corso->id,
            'user_id' => $utente->id,
        ]);
        $this->assertDatabaseHas('prenotazioni', [
            'corso_id' => $corso->id,
            'user_id' => $utente2->id,
        ]);
    }

    /**
     * Verifica che la capienza possa essere ridotta
     * fino al numero degli iscritti.
     */
    public function test_admin_can_reduce_capacity_to_booking_count(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create([
            'giorno' => today()->addDay()->toDateString(),
            'capienza' => 5,
        ]);

        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $utente2 = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso->utenti()->attach([$utente->id, $utente2->id]);

        $datiAggiornati = [
            'nome' => $corso->nome,
            'istruttore' => $corso->istruttore,
            'giorno' => $corso->giorno->format('Y-m-d'),
            'ora' => substr($corso->ora, 0, 5),
            'capienza' => 2,
        ];

        $response = $this->actingAs($admin)
            ->from(route('admin.corsi.edit', ['corso' => $corso->id]))
            ->put(route('admin.corsi.update', ['corso' => $corso->id]), $datiAggiornati);

        $response->assertRedirect(route('admin.corsi.index'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success', 'Corso modificato con successo.');

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
            'capienza' => 2,
        ]);
        $this->assertDatabaseCount('prenotazioni', 2);
        $this->assertDatabaseHas('prenotazioni', [
            'corso_id' => $corso->id,
            'user_id' => $utente->id,
        ]);
        $this->assertDatabaseHas('prenotazioni', [
            'corso_id' => $corso->id,
            'user_id' => $utente2->id,
        ]);
    }

    /**
     * Verifica che un amministratore possa eliminare
     * un corso esistente.
     */
    public function test_admin_can_delete_course(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.corsi.destroy', ['corso' => $corso->id]));

        $response->assertRedirect(route('admin.corsi.index'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success', 'Corso eliminato con successo.');

        $this->assertDatabaseMissing('corsi', [
            'id' => $corso->id,
        ]);
        $this->assertDatabaseCount('corsi', 0);
    }

    /**
     * Verifica che l'eliminazione di un corso comporti
     * la cancellazione delle prenotazioni associate,
     * preservando gli account degli utenti.
     */
    public function test_deleting_course_cascades_bookings(): void
    {
        $admin = User::factory()->admin()->create();

        $corso = Corso::factory()->create([
            'capienza' => 5,
        ]);

        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $utente2 = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso->utenti()->attach([$utente->id, $utente2->id]);

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseCount('prenotazioni', 2);
        $this->assertDatabaseCount('users', 3);

        $response = $this->actingAs($admin)
            ->delete(route('admin.corsi.destroy', ['corso' => $corso->id]));

        $response->assertRedirect(route('admin.corsi.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('corsi', [
            'id' => $corso->id,
        ]);

        $this->assertDatabaseCount('corsi', 0);
        $this->assertDatabaseCount('prenotazioni', 0);
        $this->assertDatabaseCount('users', 3);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $utente->id,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $utente2->id,
        ]);
    }

    /**
     * Verifica che un socio non possa eliminare
     * un corso esistente.
     */
    public function test_socio_cannot_delete_course(): void
    {
        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso = Corso::factory()->create();

        $response = $this->actingAs($utente)
            ->delete(route('admin.corsi.destroy', ['corso' => $corso->id]));

        $response->assertForbidden();

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
        ]);
    }

    /**
     * Verifica che un socio non possa creare
     * un corso.
     */
    public function test_socio_cannot_create_course(): void
    {
        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso = [
            'nome' => 'Boxe',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '15:00',
            'capienza' => 15,
        ];

        $response = $this->actingAs($utente)
            ->post(route('admin.corsi.store'), $corso);

        $response->assertForbidden();

        $this->assertDatabaseCount('corsi', 0);
    }

    /**
     * Verifica che un socio non possa modificare
     * un corso.
     */
    public function test_socio_cannot_update_course(): void
    {
        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso = Corso::factory()->create([
            'nome' => 'Spinning',
            'istruttore' => 'Luca Bianchi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '12:00',
            'capienza' => 12,
        ]);

        $datiAggiornati = [
            'nome' => 'Boxe',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDays(2)->toDateString(),
            'ora' => '13:30',
            'capienza' => 10,
        ];

        $response = $this->actingAs($utente)
            ->put(route('admin.corsi.update', ['corso' => $corso->id]), $datiAggiornati);

        $response->assertForbidden();

        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
            'nome' => $corso->nome,
            'istruttore' => $corso->istruttore,
            'capienza' => $corso->capienza,
        ]);

        $corsoSalvato = Corso::findOrFail($corso->id);

        $this->assertSame($corso->giorno->format('Y-m-d'), $corsoSalvato->giorno->format('Y-m-d'));
        $this->assertSame(substr($corso->ora, 0, 5), substr($corsoSalvato->ora, 0, 5));
    }

    /**
     * Verifica che un ospite non possa eliminare
     * un corso.
     */
    public function test_guest_cannot_delete_course(): void
    {
        $corso = Corso::factory()->create();

        $response = $this->delete(route('admin.corsi.destroy', ['corso' => $corso->id]));

        $response->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
        ]);
    }

    /**
     * Verifica che un ospite non possa creare
     * un corso.
     */
    public function test_guest_cannot_create_course(): void
    {
        $corso = [
            'nome' => 'Boxe',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '15:00',
            'capienza' => 15,
        ];

        $response = $this->post(route('admin.corsi.store'), $corso);

        $response->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertDatabaseCount('corsi', 0);
    }

    /**
     * Verifica che un ospite non possa modificare
     * un corso.
     */
    public function test_guest_cannot_update_course(): void
    {
        $corso = Corso::factory()->create([
            'nome' => 'Spinning',
            'istruttore' => 'Luca Bianchi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '12:00',
            'capienza' => 12,
        ]);

        $datiAggiornati = [
            'nome' => 'Boxe',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDays(2)->toDateString(),
            'ora' => '13:30',
            'capienza' => 10,
        ];

        $response = $this->put(route('admin.corsi.update', ['corso' => $corso->id]), $datiAggiornati);

        $response->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertDatabaseCount('corsi', 1);
        $this->assertDatabaseHas('corsi', [
            'id' => $corso->id,
            'nome' => $corso->nome,
            'istruttore' => $corso->istruttore,
            'capienza' => $corso->capienza,
        ]);

        $corsoSalvato = Corso::findOrFail($corso->id);

        $this->assertSame($corso->giorno->format('Y-m-d'), $corsoSalvato->giorno->format('Y-m-d'));
        $this->assertSame(substr($corso->ora, 0, 5), substr($corsoSalvato->ora, 0, 5));
    }

    /**
     * Verifica che un ospite non possa accedere
     * alle restanti viste amministrative dei corsi.
     */
    public function test_guest_cannot_access_admin_course_pages(): void
    {
        $corso = Corso::factory()->create();

        $rotte = [
            route('admin.corsi.create'),
            route('admin.corsi.show', ['corso' => $corso->id]),
            route('admin.corsi.edit', ['corso' => $corso->id]),
        ];

        foreach ($rotte as $rotta) {
            $response = $this->get($rotta);

            $response->assertRedirect(route('login'));

            $this->assertGuest();
        }
    }

    /**
     * Verifica che un socio non possa accedere
     * alle restanti viste amministrative dei corsi.
     */
    public function test_socio_cannot_access_admin_course_pages(): void
    {
        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $corso = Corso::factory()->create();

        $rotte = [
            route('admin.corsi.create'),
            route('admin.corsi.show', ['corso' => $corso->id]),
            route('admin.corsi.edit', ['corso' => $corso->id]),
        ];

        foreach ($rotte as $rotta) {
            $response = $this->actingAs($utente)
                ->get($rotta);

            $response->assertForbidden();

            $this->assertAuthenticatedAs($utente);
        }
    }

    /**
     * Verifica che la visualizzazione o l'accesso al form
     * di modifica di un corso inesistente restituiscono un errore 404.
     */
    public function test_admin_cannot_access_nonexistent_course_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $idInesistente = 999999;

        $rotte = [
            route('admin.corsi.show', ['corso' => $idInesistente]),
            route('admin.corsi.edit', ['corso' => $idInesistente]),
        ];

        foreach ($rotte as $rotta) {
            $response = $this->actingAs($admin)
                ->get($rotta);

            $response->assertNotFound();
        }
    }

    /**
     * Verifica che l'aggiornamento e l'eliminazione
     * di un corso inesistente restituiscano un errore 404.
     */
    public function test_admin_cannot_update_or_delete_nonexistent_course(): void
    {
        $admin = User::factory()->admin()->create();

        $idInesistente = 999999;

        $datiValidi = [
            'nome' => 'Boxe',
            'istruttore' => 'Mario Rossi',
            'giorno' => today()->addDay()->toDateString(),
            'ora' => '15:00',
            'capienza' => 10,
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.corsi.update', ['corso' => $idInesistente]), $datiValidi);

        $response->assertNotFound();

        $response = $this->actingAs($admin)
            ->delete(route('admin.corsi.destroy', ['corso' => $idInesistente]));

        $response->assertNotFound();

        $this->assertDatabaseCount('corsi', 0);
    }
}
