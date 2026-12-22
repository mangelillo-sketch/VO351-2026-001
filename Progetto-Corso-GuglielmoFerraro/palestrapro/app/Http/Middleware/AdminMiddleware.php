<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Verifica che l'utente autenticato possieda
     * il ruolo di amministratore.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $utente = $request->user();

        if ($utente === null || $utente->ruolo !== 'admin') {
            abort(403, 'Accesso non autorizzato');
        }

        return $next($request);
    }
}
