<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideogiocoController extends Controller
{
    public function index()
    {
        /*
        ESERCIZIO 1 - Prima risposta testuale
        return 'Benvenuto nel catalogo videogiochi!';
        */

        $titolo = 'La mia collezione';

        // ESERCIZIO 2 - Array e View
        $videogiochi = [
            'Pokemon Heartgold',
            'Minecraft',
            'The Legend Of Zelda',
            'Age Of Empires',
            'Call Of Duty'
        ];

        return view('videogiochi', [
            'titolo' => $titolo,
            'videogiochi' => $videogiochi
        ]);
    }

    public function dettaglio()
    {
        return 'Questa è la pagina di dettaglio del videogioco.';
    }

    //Il parametro Request $request indica a Laravel di fornirci automaticamente l'oggetto che rappresenta la richiesta HTTP corrente.
    //Questo meccanismo si chiama Dependency Injection.
    public function cerca(Request $request)
    {
        $nome = $request->query('nome', 'Nessun videogioco');

        return 'Stai cercando: ' . $nome;
    }

    public function piattaforma(Request $request)
    {
        $console = $request->query('console', 'Non specificata');

        return 'Piattaforma selezionata: ' . $console;
    }

    public function mostraForm()
    {
        return view('aggiungi-videogioco');
    }

    /* Form request
    public function salva(Request $request)
    {
        $nome = $request->input('nome');

        return 'Hai inserito il gioco: ' . $nome;
    }
    */

    public function salva(Request $request)
    {
        $dati = $request->validate([
            'nome' => 'required|string|min:3|max:100'
        ]);

        $nome = $dati['nome'];

        return 'Hai inserito il gioco:' . $nome;
    }

    public function dati()
    {
        $videogiochi = [
            [      
                'nome' => 'Minecraft',
                'genere' => 'Sandbox',
                'anno' => 2011
            ],
            [
                'nome' => 'Age Of Empires',
                'genere' => 'Gestionale',
                'anno' => 1999
            ],
            [
                'nome' => 'Pokemon Heartgold',
                'genere' => 'Videogioco di ruolo',
                'anno' => 2009
            ],
            [
                'nome' => 'The Legend Of Zelda',
                'genere' => 'Avventura',
                'anno' => 1987
            ]
        ];

        return response()->json($videogiochi);
    }
}