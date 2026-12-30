@extends('layouts.app')

@section('title', 'Creazione corsi - PalestraPro')

@section('content')
    <h2>Crea un nuovo corso</h2>

    <form action="{{ route('admin.corsi.store') }}" method="POST">
        @csrf

        <div>
            <label for="nome">Nome corso</label>
            <input type="text" id="nome" name="nome" required value="{{ old('nome') }}">

            @error('nome')
                <p> {{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="istruttore">Nome istruttore</label>
            <input type="text" id="istruttore" name="istruttore" required value="{{ old('istruttore') }}">

            @error('istruttore')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="giorno">Data corso</label>
            <input type="date" id="giorno" name="giorno" required value="{{ old('giorno') }}">

            @error('giorno')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ora">Orario corso</label>
            <input type="time" id="ora" name="ora" required value="{{ old('ora') }}">

            @error('ora')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="capienza">Capienza corso</label>
            <input type="number" id="capienza" name="capienza" min="0" required value="{{ old('capienza') }}">

            @error('capienza')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Crea corso</button>
    </form>

    <p>Ritorna alla <a href="{{ route('admin.corsi.index') }}">lista dei corsi</a>.</p>
@endsection
