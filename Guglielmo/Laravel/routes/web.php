<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudenteController;
use App\Http\Controllers\VideogiocoController;

//Route principale
Route::get('/', function () {
    return view('home');
});

Route::get('/saluto', function() {
    return 'Ciao! Questa è la mia prima Route su Laravel!';
});

Route::get('/studente', function() {
    return 'Sto studiando Laravel per diventare Full Stack Developer!';
});

//Route con Controller
Route::get('/presentazione', [StudenteController::class, 'presentazione']);

/* Route::get => Gestisce richieste HTTP GET
   '/presentazione => Indirizzo della pagina
   StudenteController::class => Classe Controller da utilizzare
   'presentazione' => Nome del metodo da eseguire
*/

Route::get('/videogiochi', [VideogiocoController::class, 'index']);

Route::get('/videogiochi/dettaglio', [VideogiocoController::class, 'dettaglio']);

Route::get('/contatti', function () {
    return view('contatti');
});

//Route request
Route::get('/cerca', [VideogiocoController::class, 'cerca']);

Route::get('/piattaforma', [VideogiocoController::class, 'piattaforma']);

//Mostra il modulo
Route::get('/videogiochi/aggiungi', [VideogiocoController::class, 'mostraForm']);

//Riceve i dati del modulo
Route::post('/videogiochi/aggiungi', [VideogiocoController::class, 'salva']);

Route::get('/api/videogioco', [VideogiocoController::class, 'dati']);