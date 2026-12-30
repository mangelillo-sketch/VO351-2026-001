@extends('layouts.app')

@section('title', 'Dettaglio corso - PalestraPro')

@section('content')
    <h2>Dettagli corso</h2>

    <table>
        <thead>
            <tr>
                <th scope="col">Nome</th>
                <th scope="col">Istruttore</th>
                <th scope="col">Giorno</th>
                <th scope="col">Ora</th>
                <th scope="col">Capienza</th>
                <th scope="col">Prenotazioni</th>
                <th scope="col">Posti disponibili</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>{{ $corso->nome }}</td>
                <td>{{ $corso->istruttore }}</td>
                <td>{{ $corso->giorno->format('d/m/Y') }}</td>
                <td>{{ $corso->ora }}</td>
                <td>{{ $corso->capienza }}</td>
                <td>{{ $corso->utenti->count() }}</td>
                <td>{{ $corso->capienza - $corso->utenti->count() }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Elenco iscritti</h2>

    <table>
        <thead>
            <tr>
                <th scope="col">Nome</th>
                <th scope="col">Indirizzo email</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($corso->utenti as $utente)
                <tr>
                    <td>{{ $utente->name }}</td>
                    <td>{{ $utente->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Nessun utente iscritto a questo corso.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Ritorna alla <a href="{{ route('admin.corsi.index') }}">lista dei corsi</a>.</p>

    <p><a href="{{ route('admin.corsi.edit', ['corso' => $corso->id]) }}">Modifica corso</a></p>

    <form id="form-eliminazione" action="{{ route('admin.corsi.destroy', ['corso' => $corso->id]) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">Elimina corso</button>
    </form>

    <script>
        const formEliminazione = document.getElementById('form-eliminazione');

        formEliminazione.addEventListener('submit', function (event) {
            const confermaEliminazione = confirm('Vuoi eliminare questo corso e tutte le prenotazioni associate?');

            if (!confermaEliminazione) {
                event.preventDefault();
            }
        });
    </script>
@endsection
