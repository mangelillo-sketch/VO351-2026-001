@extends('layouts.app')

@section('title', 'Gestione corsi - PalestraPro')

@section('content')
    <h2>Gestione corsi</h2>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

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
            @forelse ($corsi as $corso)
                <tr>
                    <td><a href="{{ route('admin.corsi.show', ['corso' => $corso->id]) }}">{{ $corso->nome }}</a></td>
                    <td>{{ $corso->istruttore }}</td>
                    <td>{{ $corso->giorno->format('d/m/Y') }}</td>
                    <td>{{ $corso->ora }}</td>
                    <td>{{ $corso->capienza }}</td>
                    <td>{{ $corso->prenotazioni_count }}</td>
                    <td>{{ $corso->capienza - $corso->prenotazioni_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Nessun corso disponibile.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('admin.corsi.create') }}">Crea corso</a></p>
@endsection
