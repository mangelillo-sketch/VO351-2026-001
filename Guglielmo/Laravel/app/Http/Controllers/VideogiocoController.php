<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideogiocoController extends Controller
{
    public function index()
    {
        $titolo = 'La mia collezione';

        return view('videogiochi', [
            'titolo' => $titolo
        ]);
       # return 'Benvenuto nel catalogo videogiochi!';
    }

    public function dettaglio()
    {
        return 'Questa è la pagina di dettaglio del videogioco.';
    }
}
