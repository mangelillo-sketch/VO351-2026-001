<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Gestisce le funzionalità di autenticazione
// degli utenti dell'applicazione.
class AuthController extends Controller
{
    /**
     * Mostra il form di registrazione dei nuovi utenti.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Valida i dati ricevuti e registra un nuovo utente.
     */
    public function register(Request $request)
    {
        $datiValidati = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                ...$this->regolePassword(),
                'min:8',
                'confirmed',
            ],
        ]);

        // Genera l'hash della password ricevuta dal form.
        $datiValidati['password'] = Hash::make($datiValidati['password']);

        // Crea un nuovo account utilizzando i dati validati.
        User::create($datiValidati);

        return redirect()->route('login')
            ->with('success', 'Registrazione completata con successo.');
    }

    /**
     * Mostra il form di accesso all'applicazione.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Verifica le credenziali e autentica l'utente.
     */
    public function login(Request $request)
    {
        $credenziali = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => $this->regolePassword(),
        ]);

        // Verifica le credenziali e autentica l'utente.
        if (Auth::attempt($credenziali)) {
            $request->session()->regenerate();

            return redirect('/');
        } else {
            return back()->withErrors([
                'email' => 'Le credenziali inserite non sono corrette.',
            ])->onlyInput('email');
        }
    }

    /**
     * Disconnette l'utente, invalida la sessione corrente
     * e rigenera il token CSRF.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Definisce le regole comuni per la validazione
     * delle password compatibili con bcrypt.
     */
    private function regolePassword(): array
    {
        return [
            'bail',
            'required',
            'string',
            function ($attribute, $value, $fail) {
                if (strlen($value) > 72) {
                    $fail('La password non può superare i 72 byte.');
                }

                if (str_contains($value, "\0")) {
                    $fail('La password contiene un carattere non consentito.');
                }
            },
        ];
    }
}
