@extends('layouts.app')

@section('title', 'Registrazione - PalestraPro')

@section('content')
    <h2>Crea il tuo account</h2>

    <p>Registrati qui</p>

    {{-- Form di registrazione per la creazione di nuovi account --}}
    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nome completo</label>
            <input type="text" id="name" name="name" required value="{{ old('name') }}">

            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Indirizzo email</label>
            <input type="email" id="email" name="email" required value="{{ old('email') }}">

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Conferma password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit">Registrati</button>
    </form>

    <p>Hai già un account? <a href="{{ route('login') }}">Accedi</a></p>

@endsection
