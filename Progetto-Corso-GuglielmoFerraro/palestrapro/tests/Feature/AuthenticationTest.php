<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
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
     * Verifica che i test utilizzino un database temporaneo
     * separato dall'ambiente di sviluppo.
     */
    public function test_testing_environment_is_isolated(): void
    {
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertSame('array', config('session.driver'));
        $this->assertSame('array', config('cache.default'));
    }

    /**
     * Verifica la registrazione di un nuovo socio.
     */
    public function test_user_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Mario Rossi',
            'email' => 'mario.rossi@example.com',
            'password' => 'PalestraTest123!',
            'password_confirmation' => 'PalestraTest123!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Mario Rossi',
            'email' => 'mario.rossi@example.com',
            'ruolo' => 'socio',
        ]);

        $utente = User::where('email', 'mario.rossi@example.com')->firstOrFail();

        $this->assertNotSame('PalestraTest123!', $utente->password);
        $this->assertTrue(
            Hash::check('PalestraTest123!', $utente->password)
        );

        $this->assertGuest();
    }

    /**
     * Verifica che la registrazione con un indirizzo
     * email già esistente venga rifiutata.
     */
    public function test_user_cannot_register_with_duplicate_email(): void
    {
        $utente = User::factory()->create([
            'name' => 'Mario Rossi',
            'email' => 'mario.rossi@example.com',
        ]);

        $response = $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Luca Bianchi',
                'email' => 'mario.rossi@example.com',
                'password' => 'PalestraTest123!',
                'password_confirmation' => 'PalestraTest123!',
            ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'id' => $utente->id,
            'name' => 'Mario Rossi',
            'email' => 'mario.rossi@example.com',
        ]);

        $this->assertGuest();
    }

    /**
     * Verifica l'autenticazione di un utente
     * con credenziali valide.
     */
    public function test_user_can_login(): void
    {
        $utente = User::factory()->create([
            'email' => 'mario.rossi@example.com',
            'password' => Hash::make('PalestraTest123!'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $utente->email,
            'password' => 'PalestraTest123!',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($utente);
    }

    /**
     * Verifica che il login con credenziali
     * non valide venga rifiutato.
     */
    public function test_user_cannot_login_with_invalid_password(): void
    {
        $utente = User::factory()->create([
            'email' => 'mario.rossi@example.com',
            'password' => Hash::make('PalestraTest123!'),
        ]);

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $utente->email,
                'password' => 'TestPalestra123!',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * Verifica la disconnessione dell'utente
     * e l'invalidazione della sessione.
     */
    public function test_user_can_logout(): void
    {
        $utente = User::factory()->create();

        $this->actingAs($utente);
        $this->withSession([
            'dato_test' => 'valore_temporaneo',
        ]);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('dato_test');

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $utente->id,
        ]);
    }

    /**
     * Verifica che un ospite non possa eseguire il logout.
     */
    public function test_guest_cannot_logout(): void
    {
        $this->withSession([
            'dato_test' => 'valore_temporaneo',
        ]);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('dato_test', 'valore_temporaneo');

        $this->assertGuest();
    }

    /**
     * Registra una rotta temporanea per verificare
     * i permessi di accesso amministrativi.
     */
    private function registerAdminTestRoute(): void
    {
        Route::get('/admin/test', function () {
            return 'Accesso consentito.';
        })->middleware(['web', 'auth', 'admin']);
    }

    /**
     * Verifica che un ospite non possa accedere
     * alle funzionalità amministrative.
     */
    public function test_guest_cannot_access_admin_area(): void
    {
        $this->registerAdminTestRoute();

        $response = $this->get('/admin/test');

        $response->assertRedirect(route('login'));
    }

    /**
     * Verifica che un socio non possa accedere
     * alle funzionalità amministrative.
     */
    public function test_socio_cannot_access_admin_area(): void
    {
        $this->registerAdminTestRoute();

        $utente = User::factory()->create([
            'ruolo' => 'socio',
        ]);

        $response = $this->actingAs($utente)
            ->get('/admin/test');

        $response->assertForbidden();
    }

    /**
     * Verifica che un amministratore possa accedere
     * alle funzionalità amministrative.
     */
    public function test_admin_can_access_admin_area(): void
    {
        $this->registerAdminTestRoute();

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get('/admin/test');

        $response->assertOk();
        $response->assertSee('Accesso consentito.');
    }

    /**
     * Verifica la limitazione dei tentativi di login
     * e il ripristino dell'accesso dopo l'intervallo previsto.
     */
    public function test_login_is_rate_limited(): void
    {
        $utente = User::factory()->create([
            'email' => 'mario.rossi@example.com',
            'password' => 'PalestraTest123!',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $response = $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $utente->email,
                    'password' => 'TestPalestra123!',
                ]);

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors('email');
        }

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $utente->email,
                'password' => 'PalestraTest123!',
            ]);

        $response->assertTooManyRequests();

        $this->assertGuest();
        $this->travel(61)->seconds();

        $response = $this->post(route('login.store'), [
            'email' => $utente->email,
            'password' => 'PalestraTest123!',
        ]);

        $response->assertRedirect('/');

        $this->assertAuthenticatedAs($utente);
    }

    /**
     * Verifica che la registrazione rifiuti password
     * non compatibili con i requisiti bcrypt.
     */
    public function test_registration_rejects_invalid_password_format(): void
    {
        $passwordNonValide = [
            str_repeat('a', 73),
            "Palestra\0Test123!",
        ];

        foreach ($passwordNonValide as $passwordNonValida) {
            $response = $this->from(route('register'))
                ->post(route('register.store'), [
                    'name' => 'Mario Rossi',
                    'email' => 'mario.rossi@example.com',
                    'password' => $passwordNonValida,
                    'password_confirmation' => $passwordNonValida,
                ]);

            $response->assertRedirect(route('register'));
            $response->assertSessionHasErrors('password');

            $this->assertDatabaseCount('users', 0);
            $this->assertGuest();
        }
    }

    /**
     * Verifica che il login rifiuti password
     * non compatibili con i requisiti bcrypt.
     */
    public function test_login_rejects_invalid_password_format(): void
    {
        $passwordValida = str_repeat('a', 72);

        $utente = User::factory()->create([
            'name' => 'Mario Rossi',
            'email' => 'mario.rossi@example.com',
            'password' => Hash::make($passwordValida),
        ]);

        $passwordNonValide = [
            $passwordValida.'!',
            "Palestra\0Test123!",
        ];

        foreach ($passwordNonValide as $passwordNonValida) {
            $response = $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $utente->email,
                    'password' => $passwordNonValida,
                ]);

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors('password');

            $this->assertGuest();

        }
    }
}
