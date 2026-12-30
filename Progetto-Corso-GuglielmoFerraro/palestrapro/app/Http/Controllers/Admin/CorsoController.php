<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Corso;
use Illuminate\Http\Request;

class CorsoController extends Controller
{
    /**
     * Mostra l'elenco dei corsi con il numero delle prenotazioni.
     */
    public function index()
    {
        $corsi = Corso::withCount('prenotazioni')
            ->orderBy('giorno')
            ->orderBy('ora')
            ->get();

        return view('admin.corsi.index', [
            'corsi' => $corsi,
        ]);
    }

    /**
     * Mostra il form di creazione dei nuovi corsi.
     */
    public function create()
    {
        return view('admin.corsi.create');
    }

    /**
     * Valida i dati ricevuti e crea un nuovo corso.
     */
    public function store(Request $request)
    {
        $datiValidati = $request->validate($this->regoleCorso());

        Corso::create($datiValidati);

        return redirect()->route('admin.corsi.index')
            ->with('success', 'Corso creato con successo.');
    }

    /**
     * Mostra il corso selezionato.
     */
    public function show(Corso $corso)
    {
        $corso->load('utenti');

        return view('admin.corsi.show', [
            'corso' => $corso,
        ]);
    }

    /**
     * Mostra il form di modifica del corso selezionato.
     */
    public function edit(Corso $corso)
    {
        return view('admin.corsi.edit', [
            'corso' => $corso,
        ]);
    }

    /**
     * Valida i dati ricevuti e aggiorna il corso selezionato.
     */
    public function update(Request $request, Corso $corso)
    {
        $datiValidati = $request->validate($this->regoleCorso());

        $numeroPrenotazioni = $corso->prenotazioni()->count();

        if ($datiValidati['capienza'] < $numeroPrenotazioni) {
            return back()->withErrors([
                'capienza' => 'La capienza non può essere inferiore al numero degli iscritti.',
            ])->withInput();
        }

        $corso->update($datiValidati);

        return redirect()->route('admin.corsi.index')
            ->with('success', 'Corso modificato con successo.');
    }

    /**
     * Elimina il corso selezionato dal database.
     */
    public function destroy(Corso $corso)
    {
        $corso->delete();

        return redirect()->route('admin.corsi.index')
            ->with('success', 'Corso eliminato con successo.');
    }

    /**
     * Definisce le regole comuni per la validazione
     * dei dati relativi ai corsi.
     */
    private function regoleCorso(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'istruttore' => 'required|string|max:255',
            'giorno' => 'required|date_format:Y-m-d|after_or_equal:today',
            'ora' => 'required|date_format:H:i',
            'capienza' => 'required|integer|min:0|max:4294967295',
        ];
    }
}
