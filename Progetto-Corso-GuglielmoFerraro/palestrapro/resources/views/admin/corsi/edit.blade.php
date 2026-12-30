@extends('layouts.app')

@section('title', 'Modifica corso - PalestraPro')

@section('content')
    <h2>Modifica corso</h2>

    <form action="{{ route('admin.corsi.update', ['corso' => $corso->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="nome">Nome corso</label>
            <input type="text" id="nome" name="nome" required value="{{ old('nome', $corso->nome) }}">

            @error('nome')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="istruttore">Nome istruttore</label>
            <input type="text" id="istruttore" name="istruttore" required value="{{ old('istruttore', $corso->istruttore) }}">

            @error('istruttore')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="giorno">Data corso</label>
            <input type="date" id="giorno" name="giorno" required value="{{ old('giorno', $corso->giorno->format('Y-m-d')) }}">

            @error('giorno')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ora">Orario corso</label>
            <input type="time" id="ora" name="ora" required value="{{ old('ora', substr($corso->ora, 0, 5)) }}">

            @error('ora')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="capienza">Capienza corso</label>
            <input type="number" id="capienza" name="capienza" min="0" required value="{{ old('capienza', $corso->capienza) }}">

            @error('capienza')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Salva modifiche</button>
        <button type="reset">Annulla modifiche</button>
    </form>

    <p>Ritorna alla <a href="{{ route('admin.corsi.index') }}">lista dei corsi</a>.</p>
@endsection
